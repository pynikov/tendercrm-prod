"""Static route-policy regressions for the shipped Nginx include (not nginx -t)."""
import pathlib
import re
import subprocess
import sys
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
TEXT = (ROOT / 'deploy/nginx.conf.example').read_text(encoding='utf-8')
HEADERS = list(re.finditer(r'^location\s+(?:(=|~\*|~)\s+)?(.+?)\s+\{', TEXT, re.MULTILINE))
LOCATIONS = []
for header in HEADERS:
    depth = 1; cursor = header.end()
    while depth and cursor < len(TEXT):
        depth += (TEXT[cursor] == '{') - (TEXT[cursor] == '}'); cursor += 1
    if depth:raise RuntimeError('Unbalanced shipped Nginx location')
    pattern = header.group(2)
    if len(pattern) >= 2 and pattern[0] == pattern[-1] and pattern[0] in ('"', "'"):
        pattern = pattern[1:-1]
    LOCATIONS.append((header.group(1), pattern, TEXT[header.end():cursor-1]))


def policy(path, method='GET'):
    # Exact locations take precedence over every regex, just as in Nginx.
    matches = [(modifier, pattern, body) for modifier, pattern, body in LOCATIONS
               if modifier == '=' and pattern == path]
    if not matches:
        matches = [(modifier, pattern, body) for modifier, pattern, body in LOCATIONS
                   if modifier in ('~','~*') and re.search(pattern,path,re.I if modifier=='~*' else 0)]
    for modifier, pattern, body in matches:
        if path == '/login.php' and modifier == '=':
            if 'return 307 /;' not in body or 'return 301 /;' not in body:raise RuntimeError('Canonical login policy changed')
            return 'login-preserve-post' if method == 'POST' else 'canonical-login-redirect'
        if body.lstrip().startswith('return 404;'):
            return 'denied'
        if 'fastcgi_pass ' in body:
            return 'guarded-php'
        if 'rewrite ' in body:
            return 'index-rewrite'
        return 'static'
    return 'denied'


class DeploymentRoutes(unittest.TestCase):
    def test_business_and_administration_routes_reach_application_guard(self):
        roots = ['index', 'install', 'logout', 'instruction', 'settings', 'download', 'download_backup', 'sync_executors', 'favicon', 'health', 'profile', 'history', 'archive']
        for name in roots:
            with self.subTest(route=name):
                self.assertEqual(policy('/' + name + '.php'), 'guarded-php')
        for module in ['tenders', 'customers', 'executors', 'contracts', 'bank_guarantees', 'commercial_offers', 'responsible_persons']:
            for page in ['index', 'create', 'edit', 'delete', 'card', 'card_print', 'customer_search']:
                with self.subTest(module=module, page=page):
                    self.assertEqual(policy('/' + module + '/' + page + '.php'), 'guarded-php')
        for route in ['/users/add.php', '/users/edit.php', '/users/delete.php', '/users/toggle.php', '/settings/dict_handler.php', '/settings/check_orphaned_files.php', '/settings/clean_orphaned_files.php']:
            self.assertEqual(policy(route), 'guarded-php')

    def test_private_and_unrecognized_files_are_never_static_or_php(self):
        paths = ['/.env', '/.env.example', '/.git/config', '/.github/workflows/ci.yml', '/app/bootstrap.php', '/app/installer.php', '/bin/install.php', '/database/schema.sql', '/resources/installed.json', '/resources/install.lock', '/resources/attribution-public.pem', '/tests/seed.php', '/tests/.qa-users.json', '/deploy/router.php', '/node_modules/package/index.js', '/test-results/report/index.html', '/backups/private.sql', '/security/file_hashes.json', '/var/a.php', '/var/private/environment.php', '/var/private/tenders/uploads/techdocs/a.zip', '/work/a.txt', '/setup.php', '/fix-permissions.php', '/config.php', '/customers/config.php', '/settings/handlers.php', '/settings/data_loader.php', '/settings/tab_users.php', '/tenders/uploads/techdocs/a.zip', '/contracts/dogovora/a.pdf', '/bank_guarantees/guarantees/a.pdf', '/commercial_offers/docs/a.pdf', '/package.json', '/package-lock.json', '/README.md', '/RELEASE-MANIFEST.json', '/unknown.php', '/login.php/path-info', '/assets/hidden.php', '/themes/default/theme_info.json', '/private.png']
        for path in paths:
            with self.subTest(path=path):
                self.assertEqual(policy(path), 'denied')

    def test_trusted_static_assets_and_directory_index(self):
        self.assertEqual(policy('/'), 'index-rewrite')
        self.assertEqual(policy('/login.php'), 'canonical-login-redirect')
        self.assertEqual(policy('/login.php','POST'), 'login-preserve-post')
        self.assertEqual(policy('/tenders/'), 'index-rewrite')
        for path in ['/assets/app.css', '/assets/app.js', '/themes/default/main.css', '/favicon.png', '/INSTALL.html', '/robots.txt', '/sitemap.xml']:
            self.assertEqual(policy(path), 'static')

    def test_only_exact_nonsecret_storage_control_file_is_static(self):
        self.assertIn('location ~ "^/storage-check-[a-f0-9]{24}\\.txt$" {', TEXT)
        self.assertEqual(policy('/storage-check-'+'a'*24+'.txt'), 'static')
        for value in ['a'*23,'a'*25,'A'*24,'g'*24,'a'*24+'/nested']:
            self.assertEqual(policy('/storage-check-'+value+'.txt'),'denied')

    def test_failed_static_regression_has_nonzero_process_exit(self):
        result=subprocess.run([sys.executable,__file__,'--intentional-failure'],capture_output=True)
        self.assertEqual(result.returncode,1)
        self.assertIn(b'FAILED',result.stderr)


if __name__ == '__main__':
    if '--intentional-failure' in sys.argv:
        suite=unittest.TestSuite([unittest.FunctionTestCase(lambda: (_ for _ in ()).throw(AssertionError('Intentional runner exit regression')))])
        result=unittest.TextTestRunner().run(suite)
        raise SystemExit(0 if result.wasSuccessful() else 1)
    unittest.main()
