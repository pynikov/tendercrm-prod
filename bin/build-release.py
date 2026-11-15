#!/usr/bin/env python3
"""Build reproducible, root-flat source/hosting ZIPs; never sign, deploy or publish.

Python and PHP are release-maintainer tools only. Hosting users extract the ZIP
and open the browser installer; neither npm, Composer, SSH nor CLI is required.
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

ROOT_FILES = {
    '.editorconfig', '.env.example', '.gitattributes', '.gitignore', '.htaccess', '.user.ini',
    'LICENSE', 'NOTICE', 'README.md', 'SECURITY.md', 'CHANGELOG.md', 'VERSION',
    'INSTALL.html', 'help.html', 'THIRD_PARTY_NOTICES.md', 'robots.txt', 'sitemap.xml',
    'favicon.png', 'package.json', 'package-lock.json', 'playwright.config.js',
    'ЛИЦЕНЗИЯ.md', 'ОПИСАНИЕ.md', 'index.php', 'install.php', 'config.php',
    'archive.php', 'download.php', 'download_backup.php', 'favicon.php',
    'footer.php', 'header.php', 'health.php', 'history.php', 'instruction.php',
    'login.php', 'logout.php', 'pagination.php', 'profile.php', 'settings.php',
    'setup.php', 'fix-permissions.php', 'sync_executors.php', 'theme_config.php',
}
MODULES = {'tenders', 'customers', 'executors', 'responsible_persons', 'contracts',
           'bank_guarantees', 'commercial_offers', 'users', 'settings'}
SOURCE_DIRS = MODULES | {'tools', '.github', 'app', 'assets', 'bin', 'database', 'deploy',
                         'docs', 'resources', 'screenshots', 'tests', 'themes'}
SKIP_DIRS = {'.git', '.idea', '.vscode', '__pycache__', 'node_modules', 'vendor',
             'test-results', 'playwright-report', 'outputs', 'dist', 'build',
             'storage', 'tendercrm-storage', 'private', 'secrets', 'sessions',
             'logs', 'cache', 'backups', 'uploads', '.auth'}
PRIVATE_PATHS = {'resources/installed.json', 'resources/install.lock',
                 'resources/install-state.json', 'app.env', 'RELEASE-MANIFEST.json'}
PRIVATE_PREFIXES = ('contracts/dogovora/', 'bank_guarantees/guarantees/',
                    'commercial_offers/docs/', 'tenders/uploads/')
PRIVATE_SUFFIXES = ('.log', '.bak', '.backup', '.old', '.orig', '.save', '.dump',
                    '.zip', '.tar', '.gz', '.7z', '.key', '.p12', '.pfx', '.sqlite',
                    '.sqlite3', '.db', '.pyc', '.swp', '.swo', '.docx', '.xlsx', '.pdf', '.cnf', '.lock')
HOSTING_ROOT_EXCLUDES = {'.gitattributes', '.gitignore', 'package.json',
                         'package-lock.json', 'playwright.config.js'}
HOSTING_ASSET_EXCLUDES = ('assets/docs/', 'assets/screenshots/', 'assets/fixtures/')
PRIVATE_KEY = re.compile(rb'(?:^|\r?\n)-----BEGIN (?:RSA |EC |OPENSSH |ENCRYPTED )?PRIVATE KEY-----')
FIXED_TIME = (1980, 1, 1, 0, 0, 0)


class ReleaseError(RuntimeError):
    pass


def path_policy(name):
    """Return exclusion reason or None. It never reads secret file contents."""
    pure = PurePosixPath(name)
    if pure.is_absolute() or '\\' in name or ':' in name or any(ord(c)<32 for c in name) or '..' in pure.parts or not pure.parts:
        raise ReleaseError('Unsafe release path')
    if any(part.casefold() in SKIP_DIRS for part in pure.parts):
        return 'private/dependency/generated directory'
    if name.casefold() in {value.casefold() for value in PRIVATE_PATHS} or name.casefold().startswith(PRIVATE_PREFIXES):
        return 'runtime state or generated manifest'
    if any(part.startswith('.env') and part != '.env.example' for part in pure.parts):
        return 'environment configuration'
    if pure.name.lower().endswith('.env'):
        return 'environment configuration'
    if pure.name.startswith('.') and name != '.env.example' and pure.parts[0] not in ('.github',) and name not in ROOT_FILES:
        return 'private hidden file'
    if name.lower().endswith(PRIVATE_SUFFIXES) or pure.name.endswith('~'):
        return 'private/archive/temporary extension'
    if pure.suffix.lower() == '.pem' and name != 'resources/attribution-public.pem':
        return 'non-public key material'
    if pure.suffix.lower() == '.sql' and name != 'database/schema.sql' and not name.startswith('database/migrations/'):
        return 'non-schema SQL'
    if len(pure.parts) == 1:
        return None if name in ROOT_FILES else 'root path outside public allowlist'
    return None if pure.parts[0] in SOURCE_DIRS else 'directory outside public allowlist'


def hosting_path(name):
    if path_policy(name) is not None:
        return False
    parts = PurePosixPath(name).parts
    if len(parts) == 1:
        return name not in HOSTING_ROOT_EXCLUDES
    if parts[0] == 'resources':
        return name in ('resources/attribution.json', 'resources/attribution.sig', 'resources/attribution-public.pem')
    if parts[0] in MODULES | {'app', 'themes'}:
        return True
    if parts[0] == 'assets':
        return not name.startswith(HOSTING_ASSET_EXCLUDES)
    return name in ('bin/install.php', 'bin/migrate.php', 'database/schema.sql') or name.startswith('database/migrations/')


def hosting_readme(data):
    # This source-valid template lives in docs/, while its hosting copy is at /.
    # Rebase only the three explicitly agreed local documentation destinations.
    text = data.decode('utf-8')
    for target in ('INSTALL.html', 'LICENSE', 'NOTICE'):
        text = text.replace('](../'+target+')', ']('+target+')')
        for quote in ('"', "'"):
            text = text.replace('href='+quote+'../'+target+quote, 'href='+quote+target+quote)
    return text.encode('utf-8')


def inventory(root):
    files, excluded = {}, {}
    for base, dirs, names in os.walk(root, topdown=True, followlinks=False):
        current = Path(base)
        for name in list(dirs):
            path = current/name
            relative = path.relative_to(root).as_posix()
            if path.is_symlink():
                raise ReleaseError('Symlink directory rejected: '+relative)
            if name.casefold() in SKIP_DIRS or (current == root and name not in SOURCE_DIRS):
                excluded[relative+'/'] = 'private/dependency/generated/outside allowlist directory'
                dirs.remove(name)
        for name in names:
            path = current/name
            relative = path.relative_to(root).as_posix()
            reason = path_policy(relative)
            if reason:
                excluded[relative] = reason
                continue
            info = path.lstat()
            if not stat.S_ISREG(info.st_mode) or info.st_nlink != 1:
                raise ReleaseError('Nonregular or hardlinked release file: '+relative)
            if info.st_size > 67108864:
                raise ReleaseError('Unexpectedly large public file: '+relative)
            data = path.read_bytes()
            if PRIVATE_KEY.search(data):
                raise ReleaseError('Private signing material rejected: '+relative)
            files[relative] = data
    if len({name.casefold() for name in files}) != len(files):
        raise ReleaseError('Case-colliding public paths are not portable to Windows hosting')
    if sum(map(len, files.values())) > 1073741824:
        raise ReleaseError('Public source exceeds one GiB')
    return dict(sorted(files.items())), dict(sorted(excluded.items()))


def verify_attribution(root, files, php):
    for name in ('app/attribution.php', 'resources/attribution.json',
                 'resources/attribution.sig', 'resources/attribution-public.pem'):
        if name not in files:
            raise ReleaseError('Missing signed attribution artifact: '+name)
    try:
        manifest = json.loads(files['resources/attribution.json'])
        expected = manifest['protected_files']
        if not isinstance(expected, dict) or not expected:
            raise ValueError()
        for name, digest in expected.items():
            if name not in files or hashlib.sha256(files[name]).hexdigest() != digest:
                raise ReleaseError('Signed runtime hash mismatch: '+name)
        environment = {key: value for key, value in os.environ.items() if not key.startswith('TENDERCRM_')}
        result = subprocess.run([php, '-r', 'require $argv[1]; TenderAttribution::verify(); echo "VERIFIED";',
                                 str(root/'app/attribution.php')], env=environment,
                                capture_output=True, timeout=60)
        if result.returncode or result.stdout != b'VERIFIED':
            raise ReleaseError('RSA attribution verification failed; owner must sign the frozen release')
        return len(expected)
    except (KeyError, ValueError, TypeError):
        raise ReleaseError('Invalid attribution manifest') from None


def make_manifest(version, distribution, files):
    return {'schema': 1, 'product': 'TenderCRM', 'version': version,
            'distribution': distribution, 'manifest_self_excluded': True,
            'file_count': len(files), 'total_bytes': sum(map(len, files.values())),
            'source_hashes': {name: hashlib.sha256(data).hexdigest() for name, data in sorted(files.items())}}


def json_bytes(value):
    return (json.dumps(value, ensure_ascii=False, indent=2)+'\n').encode('utf-8')


def verify_git_index(root, files):
    expected = {**files, 'RELEASE-MANIFEST.json': (root/'RELEASE-MANIFEST.json').read_bytes()}
    result = subprocess.run(['git','ls-files','--cached','-z'],cwd=root,capture_output=True,timeout=30)
    if result.returncode or set(result.stdout.decode('utf-8').split('\0'))-{''} != set(expected):
        raise ReleaseError('Git index inventory differs from the complete public source distribution')
    for name,data in sorted(expected.items()):
        blob = subprocess.run(['git','cat-file','blob',':'+name],cwd=root,capture_output=True,timeout=30)
        if blob.returncode or blob.stdout != data:
            raise ReleaseError('Git index bytes differ from the release working tree: '+name)


def write_zip(path, files, manifest):
    members = {**files, 'RELEASE-MANIFEST.json': json_bytes(manifest)}
    with zipfile.ZipFile(path, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        for name, data in sorted(members.items()):
            info = zipfile.ZipInfo(name, FIXED_TIME)
            info.create_system = 3
            info.external_attr = (stat.S_IFREG | 0o644) << 16
            info.compress_type = zipfile.ZIP_DEFLATED
            archive.writestr(info, data, compress_type=zipfile.ZIP_DEFLATED, compresslevel=9)
    with zipfile.ZipFile(path) as archive:
        if archive.testzip() is not None or set(archive.namelist()) != set(members):
            raise ReleaseError('Release ZIP verification failed')
        for name, data in members.items():
            if archive.read(name) != data:
                raise ReleaseError('Release ZIP bytes differ')


def build(root, output, php='php', check=False, write_manifest=False, verify_repository_manifest=False, check_git_index=False):
    files, excluded = inventory(root)
    version = files.get('VERSION', b'').decode('ascii').strip()
    if not re.fullmatch(r'[0-9]+\.[0-9]+\.[0-9]+', version):
        raise ReleaseError('VERSION must contain a plain semantic product version')
    hosting = {name: data for name, data in files.items() if hosting_path(name)}
    if 'docs/HOSTING-README.md' not in files:
        raise ReleaseError('Missing standalone docs/HOSTING-README.md for the hosting archive')
    hosting['README.md'] = hosting_readme(files['docs/HOSTING-README.md'])
    required = {'VERSION', '.htaccess', '.user.ini', '.env.example', 'install.php',
                'app/installer.php', 'index.php', 'config.php', 'database/schema.sql',
                'bin/install.php', 'bin/migrate.php', 'LICENSE', 'NOTICE', 'INSTALL.html'}
    missing = sorted(required - set(hosting))
    if missing:
        raise ReleaseError('Hosting installer artifact missing: '+', '.join(missing))
    signed = verify_attribution(root, files, php)
    protected = json.loads(files['resources/attribution.json'])['protected_files']
    if set(protected) - set(hosting):
        raise ReleaseError('A signed runtime file is missing from the hosting distribution')
    if any(hashlib.sha256(hosting[name]).hexdigest() != digest for name, digest in protected.items()):
        raise ReleaseError('Hosting overlay altered a signed runtime file')
    if verify_repository_manifest:
        try:
            recorded = json.loads((root/'RELEASE-MANIFEST.json').read_bytes())
        except (OSError, ValueError):
            raise ReleaseError('Public repository RELEASE-MANIFEST.json is missing or invalid') from None
        if recorded != make_manifest(version, 'source', files):
            raise ReleaseError('Public repository release manifest differs from the current byte-exact source')
    if check_git_index:
        verify_git_index(root, files)
    report = {'status': 'passed', 'version': version, 'signed_runtime_files': signed,
              'source_files': len(files), 'hosting_files': len(hosting),
              'manifest_self_excluded': True, 'zip_additional_manifest_files': 1,
              'hosting_needs_npm_composer_ssh_cli': False, 'secrets_exported': False,
              'hosting_readme_source': 'docs/HOSTING-README.md',
              'git_index_byte_equivalence_checked': check_git_index,
              'excluded': excluded, 'archives': {}}
    if check:
        return report
    output = output.resolve()
    if output == root or output.is_relative_to(root):
        raise ReleaseError('Release output must be outside the public source tree')
    output.mkdir(parents=True, exist_ok=True)
    for distribution, values in [('source', files), ('hosting', hosting)]:
        manifest = make_manifest(version, distribution, values)
        path = output/f'TenderCRM-{version}-{distribution}.zip'
        write_zip(path, values, manifest)
        report['archives'][path.name] = {'sha256': hashlib.sha256(path.read_bytes()).hexdigest(),
                                       'bytes': path.stat().st_size, 'files': len(values)+1}
        (output/f'TenderCRM-{version}-{distribution}-MANIFEST.json').write_bytes(json_bytes(manifest))
    sums = ''.join(value['sha256']+'  '+name+'\n' for name, value in sorted(report['archives'].items()))
    (output/f'TenderCRM-{version}-SHA256SUMS.txt').write_text(sums, encoding='utf-8', newline='')
    (output/'build-report.json').write_bytes(json_bytes(report))
    if write_manifest:
        (root/'RELEASE-MANIFEST.json').write_bytes(json_bytes(make_manifest(version, 'source', files)))
    return report


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--root', type=Path, default=Path(__file__).resolve().parent.parent)
    parser.add_argument('--output', type=Path, default=Path(__file__).resolve().parent.parent.parent/'release-build')
    parser.add_argument('--php', default=os.environ.get('TENDERCRM_PHP_BINARY', 'php'))
    parser.add_argument('--check', action='store_true', help='Read-only source, installer and signature checks')
    parser.add_argument('--write-manifest', action='store_true', help='Also update the public repository root manifest')
    parser.add_argument('--verify-repository-manifest', action='store_true', help='Require the committed source manifest to match exactly')
    parser.add_argument('--verify-git-index', action='store_true', help='Compare every staged/committed file and byte, catching EOL conversion and tracked secrets')
    args = parser.parse_args()
    try:
        if args.write_manifest and (args.check or args.verify_repository_manifest or args.verify_git_index):
            raise ReleaseError('Write the source manifest first, then stage and run read-only verification separately')
        value = build(args.root.resolve(), args.output, args.php, args.check, args.write_manifest, args.verify_repository_manifest, args.verify_git_index)
        print(json.dumps({key: val for key, val in value.items() if key != 'excluded'}, ensure_ascii=False, indent=2))
    except (ReleaseError, OSError, subprocess.SubprocessError) as error:
        print('Release build failed: '+str(error), file=sys.stderr)
        return 1
    return 0


if __name__ == '__main__':
    raise SystemExit(main())
