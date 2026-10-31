"""Pure distribution boundaries and reproducibility; never touches DB or signing keys."""
import importlib.util
import json
import subprocess
from pathlib import Path
import tempfile
import unittest
from unittest.mock import patch
from types import SimpleNamespace
import zipfile

spec = importlib.util.spec_from_file_location('release', Path(__file__).resolve().parents[1]/'bin/build-release.py')
release = importlib.util.module_from_spec(spec)
spec.loader.exec_module(release)
privacy_spec = importlib.util.spec_from_file_location('privacy', Path(__file__).with_name('distribution-privacy.py'))
privacy = importlib.util.module_from_spec(privacy_spec)
privacy_spec.loader.exec_module(privacy)
docs_spec = importlib.util.spec_from_file_location('documentation', Path(__file__).with_name('documentation-consistency.py'))
documentation = importlib.util.module_from_spec(docs_spec)
docs_spec.loader.exec_module(documentation)
inventory_spec = importlib.util.spec_from_file_location('inventory', Path(__file__).resolve().parents[1]/'bin/docs-inventory.py')
inventory = importlib.util.module_from_spec(inventory_spec)
inventory_spec.loader.exec_module(inventory)


class Distribution(unittest.TestCase):
    def test_inventory_commit_identifies_only_exact_public_head(self):
        with tempfile.TemporaryDirectory(prefix='tendercrm-head-unit-') as directory:
            root=Path(directory);files={'VERSION':b'0.4.0\n','.gitattributes':b'* -text\n'}
            for name,data in files.items():(root/name).write_bytes(data)
            def git(*args):
                return subprocess.run(['git','-c','user.name=Release unit','-c','user.email=unit@example.invalid',
                                       '-C',str(root),*args],capture_output=True,check=True).stdout
            git('init','--quiet','--initial-branch=main');git('add','--all');git('commit','--quiet','-m','Synthetic fixture')
            head=git('rev-parse','HEAD').decode().strip()
            self.assertEqual(inventory.git_identity(root,files),('main',head))
            (root/'.env').write_bytes(b'SYNTHETIC_PRIVATE=fixture\n')
            self.assertEqual(inventory.git_identity(root,files),('main',head))
            changed={**files,'VERSION':b'0.4.1\n'};(root/'VERSION').write_bytes(changed['VERSION']);git('add','VERSION')
            self.assertEqual(inventory.git_identity(root,changed),('main',None))
            self.assertEqual(inventory.git_identity(root,{**files,'docs/new.md':b'New public file\n'}),('main',None))

    def test_repository_inventory_counts_and_hashes_are_verified(self):
        with tempfile.TemporaryDirectory(prefix='tendercrm-inventory-unit-') as directory:
            root=Path(directory);(root/'docs').mkdir();(root/'VERSION').write_bytes(b'0.4.0\n');(root/'RELEASE-MANIFEST.json').write_bytes(b'{}\n')
            value={'version':'0.4.0','files_count':3,'directories_count':1,
                'self_excluded_paths':['docs/REPOSITORY_INVENTORY.json','RELEASE-MANIFEST.json'],
                'files':[{'path':'VERSION','bytes':6,'sha256':release.hashlib.sha256(b'0.4.0\n').hexdigest()},
                         {'path':'RELEASE-MANIFEST.json','bytes':None,'sha256':None},
                         {'path':'docs/REPOSITORY_INVENTORY.json','bytes':None,'sha256':None}],
                'directories':[{'path':'.','files_direct':2,'subdirectories_direct':1,'files_recursive':3,'subdirectories_recursive':1},
                               {'path':'docs','files_direct':1,'subdirectories_direct':0,'files_recursive':1,'subdirectories_recursive':0}]}
            manifest=root/'docs/REPOSITORY_INVENTORY.json';manifest.write_text(json.dumps(value))
            errors=[];documentation.check_repository_inventory(root,errors);self.assertEqual(errors,[])
            (root/'VERSION').write_bytes(b'0.4.0\r\n');errors=[];documentation.check_repository_inventory(root,errors)
            self.assertTrue(any('bytes/SHA256' in error for error in errors))
            (root/'VERSION').write_bytes(b'0.4.0\n');value['directories'][0]['files_recursive']=999;manifest.write_text(json.dumps(value));errors=[]
            documentation.check_repository_inventory(root,errors);self.assertTrue(any('directory counts mismatch' in error for error in errors))

    def test_git_index_equivalence_rejects_eol_drift_and_tracked_secret(self):
        with tempfile.TemporaryDirectory(prefix='tendercrm-index-unit-') as directory:
            root = Path(directory);(root/'RELEASE-MANIFEST.json').write_bytes(b'{}\n')
            def answer(argv,**options):
                if argv[1]=='ls-files':return SimpleNamespace(returncode=0,stdout=b'RELEASE-MANIFEST.json\0VERSION\0')
                return SimpleNamespace(returncode=0,stdout=b'{}\n'if argv[-1]==':RELEASE-MANIFEST.json'else b'0.4.0\n')
            with patch.object(release.subprocess,'run',side_effect=answer):
                release.verify_git_index(root,{'VERSION':b'0.4.0\n'})
                with self.assertRaisesRegex(release.ReleaseError,'Git index bytes differ'):
                    release.verify_git_index(root,{'VERSION':b'0.4.0\r\n'})
            with patch.object(release.subprocess,'run',return_value=SimpleNamespace(returncode=0,stdout=b'.env\0RELEASE-MANIFEST.json\0VERSION\0')):
                with self.assertRaisesRegex(release.ReleaseError,'Git index inventory differs'):
                    release.verify_git_index(root,{'VERSION':b'0.4.0\n'})

    def test_privacy_checks_packed_private_state_and_secret_fingerprints(self):
        with tempfile.TemporaryDirectory(prefix='tendercrm-privacy-unit-') as directory:
            root = Path(directory)
            secret = 'SyntheticOnly!'+'x'*20
            (root/'private.json').write_text(json.dumps({'password': secret}))
            with zipfile.ZipFile(root/'unsafe.zip', 'w') as archive:
                archive.writestr('RELEASE-MANIFEST.json', json.dumps({'distribution':'source'}))
                archive.writestr('.env', 'PASSWORD='+secret)
                archive.writestr('docs/other.md', privacy.PUBLIC_DEMO)
            result = privacy.scan(root/'unsafe.zip', [root/'private.json'])
            self.assertEqual(result['status'], 'failed')
            self.assertEqual(result['findings_filenames_only']['private_path'], ['.env'])
            self.assertEqual(result['findings_filenames_only']['private_credential_fingerprint'], ['.env'])
            self.assertEqual(result['findings_filenames_only']['public_password_outside_allowlist'], ['docs/other.md'])
            self.assertNotIn(secret, json.dumps(result))

    def test_privacy_patterns_do_not_flag_their_own_source(self):
        data = Path(__file__).with_name('distribution-privacy.py').read_bytes()
        for name, pattern in privacy.PATTERNS.items():
            self.assertIsNone(pattern.search(data), name)

    def test_hosting_readme_rebases_only_agreed_links(self):
        source = b'[Install](../INSTALL.html) [License](../LICENSE) [Notice](../NOTICE) [Other](../docs/other.md) [External](https://example.com/LICENSE)'
        output = release.hosting_readme(source)
        self.assertEqual(output, b'[Install](INSTALL.html) [License](LICENSE) [Notice](NOTICE) [Other](../docs/other.md) [External](https://example.com/LICENSE)')

    def test_runtime_and_dotfiles_included(self):
        for name in ['.htaccess', '.user.ini', '.env.example', 'VERSION', 'install.php',
                     'app/installer.php', 'assets/installer.js', 'themes/minimal/main.css',
                     'resources/attribution-public.pem', 'database/schema.sql', 'bin/install.php']:
            self.assertIsNone(release.path_policy(name), name)
            self.assertTrue(release.hosting_path(name), name)

    def test_private_runtime_and_keys_excluded(self):
        for name in ['.env', '.env.local', 'app.env', 'resources/app.env', 'resources/APP.ENV', 'resources/installed.JSON', 'resources/installed.json',
                     'resources/install.lock', 'resources/install-state.json', 'private/key.pem',
                     'resources/private.pem', 'docs/credentials.docx', 'docs/customer.pdf',
                     'tests/.qa-users.json', 'tests/.auth/session.json', 'node_modules/pkg/a.js',
                     'backups/db.sql', 'database/live.sql', 'contracts/dogovora/file.pdf',
                     'tenders/uploads/techdocs/business.zip', 'logs/error.log', 'dist/release.zip']:
            self.assertIsNotNone(release.path_policy(name), name)
            self.assertFalse(release.hosting_path(name), name)

    def test_dev_source_only(self):
        for name in ['tests/e2e/profile-v3.spec.js', '.github/workflows/ci.yml', 'docs/TESTING.md',
                     'assets/docs/architecture.svg', 'screenshots/0.4.0/home.png', 'resources/attribution.template.json', 'bin/build-release.py', 'package.json', 'deploy/router.php']:
            self.assertIsNone(release.path_policy(name), name)
            self.assertFalse(release.hosting_path(name), name)

    def test_unsafe_paths_rejected(self):
        for name in ['../config.php', '/etc/shadow', 'app/../config.php', 'app\\config.php']:
            with self.assertRaises(release.ReleaseError):
                release.path_policy(name)

    def test_manifest_hashes_and_self_exclusion(self):
        value = release.make_manifest('0.4.0', 'source', {'VERSION': b'0.4.0\n', '.htaccess': b'Options -Indexes\n'})
        self.assertEqual(value['file_count'], 2)
        self.assertEqual(value['version'], '0.4.0')
        self.assertNotIn('RELEASE-MANIFEST.json', value['source_hashes'])
        self.assertEqual(len(value['source_hashes']['VERSION']), 64)

    def test_reproducible_flat_zip_bytes(self):
        with tempfile.TemporaryDirectory(prefix='tendercrm-build-unit-') as directory:
            root = Path(directory)
            files = {'VERSION': b'0.4.0\n', '.htaccess': b'Options -Indexes\n', 'app/a.php': b'<?php\n'}
            manifest = release.make_manifest('0.4.0', 'hosting', files)
            release.write_zip(root/'one.zip', files, manifest)
            release.write_zip(root/'two.zip', dict(reversed(list(files.items()))), manifest)
            self.assertEqual((root/'one.zip').read_bytes(), (root/'two.zip').read_bytes())
            with zipfile.ZipFile(root/'one.zip') as archive:
                self.assertIn('.htaccess', archive.namelist())
                self.assertIn('app/a.php', archive.namelist())
                self.assertEqual(json.loads(archive.read('RELEASE-MANIFEST.json')), manifest)

    def test_symlink_and_private_key_content_rejected(self):
        with tempfile.TemporaryDirectory(prefix='tendercrm-build-unit-') as directory:
            root = Path(directory);(root/'resources').mkdir()
            (root/'resources/public.txt').write_text('-----BEGIN PRIVATE KEY-----\nnot-a-real-key\n')
            with self.assertRaisesRegex(release.ReleaseError, 'Private signing material'):
                release.inventory(root)
            (root/'resources/public.txt').unlink()
            try:
                (root/'resources/link').symlink_to(root, target_is_directory=True)
            except (OSError, NotImplementedError):
                return  # Some Windows accounts cannot create links; content gate above still ran.
            with self.assertRaisesRegex(release.ReleaseError, 'Symlink'):
                release.inventory(root)


if __name__ == '__main__':
    unittest.main()
