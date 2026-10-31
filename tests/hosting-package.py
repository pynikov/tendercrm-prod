#!/usr/bin/env python3
"""Safely extract and verify an actual hosting ZIP before isolated installer QA.

No SQL, web server, npm, deployment or publication. The destination must not exist.
"""
import argparse
import hashlib
import json
import os
from pathlib import Path, PurePosixPath
import re
import stat
import subprocess
import sys
import zipfile


def verify(archive_path, target, php='php'):
    if target.exists() or target.is_symlink() or not target.parent.is_dir():
        raise RuntimeError('Use a new extraction directory inside an existing QA parent')
    with zipfile.ZipFile(archive_path) as archive:
        entries = archive.infolist();names = [item.filename for item in entries]
        if len(entries) > 10000 or len(names) != len(set(names)) or sum(item.file_size for item in entries) > 1073741824:
            raise RuntimeError('Hosting archive inventory is invalid')
        for item in entries:
            name = item.filename;path = PurePosixPath(name)
            mode = item.external_attr >> 16
            if path.is_absolute() or '..' in path.parts or '\\' in name or ':' in name or item.is_dir() or item.flag_bits & 1 or not stat.S_ISREG(mode) or item.file_size > 67108864:
                raise RuntimeError('Hosting archive contains an unsafe entry')
        raw = archive.read('RELEASE-MANIFEST.json')
        if len(raw) > 1048576:raise RuntimeError('Hosting manifest is too large')
        manifest = json.loads(raw)
        hashes = manifest['source_hashes']
        if manifest['schema'] != 1 or manifest['distribution'] != 'hosting' or set(hashes) != set(names)-{'RELEASE-MANIFEST.json'} or manifest['file_count'] != len(hashes):
            raise RuntimeError('Hosting manifest does not cover exactly all archived files')
        required = {'.htaccess','.user.ini','.env.example','VERSION','install.php','app/installer.php',
                    'INSTALL.html','LICENSE','NOTICE','resources/attribution.json','resources/attribution.sig','resources/attribution-public.pem'}
        if not required.issubset(hashes):raise RuntimeError('Incomplete browser-installer package')
        target.mkdir(mode=0o700)
        for item in entries:
            data = archive.read(item)
            if item.filename != 'RELEASE-MANIFEST.json':
                expected = hashes[item.filename]
                if not isinstance(expected,str) or not re.fullmatch(r'[a-f0-9]{64}',expected) or hashlib.sha256(data).hexdigest()!=expected:
                    raise RuntimeError('Hosting file SHA256 mismatch')
            destination = target/item.filename
            destination.parent.mkdir(parents=True,exist_ok=True,mode=0o700)
            with destination.open('xb') as output:output.write(data)
        if (target/'VERSION').read_text().strip() != manifest['version']:raise RuntimeError('Hosting VERSION mismatch')
    environment = {k:v for k,v in os.environ.items() if not k.startswith('TENDERCRM_')}
    linted = 0
    for path in target.rglob('*.php'):
        result = subprocess.run([php,'-l',str(path)],env=environment,capture_output=True,timeout=30)
        if result.returncode:raise RuntimeError('Extracted hosting PHP lint failed')
        linted += 1
    result = subprocess.run([php,'-r','require $argv[1]; TenderAttribution::verify(); echo "VERIFIED";',str(target/'app/attribution.php')],
                            env=environment,capture_output=True,timeout=60)
    if result.returncode or result.stdout != b'VERIFIED':raise RuntimeError('Extracted hosting RSA signature verification failed')
    return {'status':'passed','version':manifest['version'],'files':len(entries),'php_files_linted':linted,
            'archive_sha256':hashlib.sha256(archive_path.read_bytes()).hexdigest(),
            'database_accessed':False,'browser_test_executed':False,'signed_runtime_verified':True}


if __name__=='__main__':
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--archive',required=True,type=Path)
    parser.add_argument('--extract-to',required=True,type=Path)
    parser.add_argument('--php',default=os.environ.get('TENDERCRM_PHP_BINARY','php'))
    args=parser.parse_args()
    try:
        print(json.dumps(verify(args.archive.resolve(),args.extract_to.resolve(),args.php),indent=2))
    except (OSError,RuntimeError,ValueError,KeyError,zipfile.BadZipFile,subprocess.SubprocessError) as error:
        print('Hosting package verification failed: '+str(error),file=sys.stderr);raise SystemExit(1)
