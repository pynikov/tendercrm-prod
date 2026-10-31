#!/usr/bin/env python3
"""Inspect ZIP bytes without extracting, printing credentials or contacting services.

Optional --secrets-file is an operator-local JSON/env file, NEVER a release input.
Only filenames and counts are returned. Screenshots still need visual review.
"""
import argparse
import importlib.util
import json
from pathlib import Path
import re
import sys
import zipfile

spec=importlib.util.spec_from_file_location('release_policy',Path(__file__).resolve().parents[1]/'bin/build-release.py')
policy=importlib.util.module_from_spec(spec);spec.loader.exec_module(policy)
PUBLIC_DEMO=''.join(('Demo-','ReadOnly-','2026!')).encode()
PUBLIC_LOCATIONS={'README.md','login.php','docs/DEMO.md'}
PATTERNS={
    'private_key':policy.PRIVATE_KEY,
    'github_token':re.compile(rb'\bgh[pousr]_[A-Za-z0-9]{25,}\b|\bgithub_pat_[A-Za-z0-9_]{40,}\b'),
    'private_server':re.compile(rb'192\.168\.2\.11|opsadmin\x40|id_ed25519_wdsr_pr[o]d|/var/www/tendercrm[_]usr|D:[/\\]NETWORK[ ]CONFIG|wdsr-pr[o]d'),
}


def private_values(paths):
    values=set()
    def walk(value,key=''):
        if isinstance(value,dict):
            for name,child in value.items():walk(child,str(name))
        elif isinstance(value,list):
            for child in value:walk(child,key)
        elif isinstance(value,str) and re.search(r'password|db_pass|basic_pass|secret|token',key,re.I):
            raw=value.encode()
            if len(raw)>=8 and raw!=PUBLIC_DEMO:values.add(raw)
    for path in paths:
        if not path.is_file() or path.stat().st_size>1048576:raise RuntimeError('Invalid private fingerprint input')
        raw=path.read_text(encoding='utf-8-sig')
        if path.suffix.lower()=='.json':walk(json.loads(raw))
        else:
            for line in raw.splitlines():
                if '=' in line and not line.lstrip().startswith('#'):
                    key,value=line.split('=',1);walk(value.strip().strip('"\''),key)
    return values


def scan(archive_path,secret_files=()):
    forbidden=private_values(secret_files)
    findings={key:[]for key in [*PATTERNS,'private_path','private_credential_fingerprint','public_password_outside_allowlist']}
    with zipfile.ZipFile(archive_path)as archive:
        info=archive.infolist();names=[item.filename for item in info]
        if len(names)!=len(set(names)) or sum(item.file_size for item in info)>1073741824:raise RuntimeError('Invalid ZIP inventory')
        manifest=json.loads(archive.read('RELEASE-MANIFEST.json'));distribution=manifest['distribution']
        if distribution not in('source','hosting'):raise RuntimeError('Unknown distribution')
        for item in info:
            name=item.filename
            if name!='RELEASE-MANIFEST.json':
                if policy.path_policy(name)is not None or(distribution=='hosting'and not policy.hosting_path(name)):
                    findings['private_path'].append(name)
            data=archive.read(item)
            for category,pattern in PATTERNS.items():
                if pattern.search(data):findings[category].append(name)
            if any(value in data or json.dumps(value.decode(),ensure_ascii=False)[1:-1].encode()in data for value in forbidden):
                findings['private_credential_fingerprint'].append(name)
            if PUBLIC_DEMO in data and name not in PUBLIC_LOCATIONS:findings['public_password_outside_allowlist'].append(name)
    return {'status':'failed'if any(findings.values())else'passed','distribution':distribution,
            'files_scanned':len(names),'private_secret_fingerprints_checked':len(forbidden),
            'findings_filenames_only':findings,'credential_values_printed':False,
            'public_demo_password_allowed_only_in':sorted(PUBLIC_LOCATIONS),
            'limits':['Pattern/fingerprint scan does not replace visual screenshot and human source review.']}


if __name__=='__main__':
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--archive',required=True,type=Path)
    parser.add_argument('--secrets-file',action='append',type=Path,default=[])
    args=parser.parse_args()
    try:result=scan(args.archive,args.secrets_file)
    except (OSError,ValueError,KeyError,RuntimeError,zipfile.BadZipFile)as error:
        result={'status':'failed','error_code':'distribution_privacy_input_failed','error_type':type(error).__name__,'credential_values_printed':False}
    print(json.dumps(result,ensure_ascii=False,indent=2));raise SystemExit(result['status']!='passed')
