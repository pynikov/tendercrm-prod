"""Local monitor regressions with a loopback server; no infrastructure changes."""
import contextlib,io,importlib.util,json,pathlib,tempfile,threading,time,unittest
from unittest.mock import patch
from http.server import BaseHTTPRequestHandler,ThreadingHTTPServer

ROOT=pathlib.Path(__file__).resolve().parents[1]
spec=importlib.util.spec_from_file_location('tendercrm_monitor',ROOT/'deploy/monitor.py');monitor=importlib.util.module_from_spec(spec);spec.loader.exec_module(monitor)

class Handler(BaseHTTPRequestHandler):
    status=200
    def do_GET(self):self.send_response(self.status);self.end_headers();self.wfile.write(json.dumps({'status':'ok'if self.status==200 else'unavailable'}).encode())
    def log_message(self,*args):pass

class Monitoring(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.server=ThreadingHTTPServer(('127.0.0.1',0),Handler);cls.thread=threading.Thread(target=cls.server.serve_forever,daemon=True);cls.thread.start()
    @classmethod
    def tearDownClass(cls):cls.server.shutdown();cls.server.server_close();cls.thread.join()
    def setUp(self):
        self.temp=tempfile.TemporaryDirectory();self.root=pathlib.Path(self.temp.name);self.backup=self.root/'backups';self.backup.mkdir();(self.backup/'tendercrm-20261031-000000.tar.gz').write_bytes(b'owned test marker')
        self.config={'health_url':f'http://127.0.0.1:{self.server.server_port}/health.php','systemd':False,'storage_dir':str(self.root),'backup_dir':str(self.backup),'status_path':str(self.root/'status.json'),'min_free_bytes':0,'max_backup_age_hours':36};Handler.status=200
    def tearDown(self):self.temp.cleanup()
    def test_healthy_and_private_state(self):
        result=monitor.check_server(self.config);self.assertTrue(result['ok']);self.assertFalse(result['external_copy_enabled']);self.assertFalse(result['external_delivery_enabled']);monitor.atomic_json(self.root/'status.json',result);self.assertEqual(json.loads((self.root/'status.json').read_text())['ok'],True)
    def test_http_failure(self):
        Handler.status=503;result=monitor.check_server(self.config);self.assertFalse(result['ok']);self.assertEqual(next(c for c in result['checks']if c['key']=='health')['detail'],'HTTP 503')
    def test_missing_and_old_backup(self):
        path=next(self.backup.iterdir());import os
        os.utime(path,(time.time()-48*3600,time.time()-48*3600));self.assertFalse(next(c for c in monitor.check_server(self.config)['checks']if c['key']=='backup_age')['ok']);path.unlink();self.assertFalse(monitor.check_server(self.config)['ok'])
    def test_disk_threshold(self):
        self.config['min_free_bytes']=10**20;self.assertFalse(next(c for c in monitor.check_server(self.config)['checks']if c['key']=='disk')['ok'])
    def test_unsafe_health_url(self):
        self.config['health_url']='http://example.invalid/health.php';result=monitor.check_server(self.config);self.assertFalse(next(c for c in result['checks']if c['key']=='health')['ok'])
    def test_incremental_5xx_logs(self):
        log=self.root/'access.log';log.write_text('127.0.0.1 - - [old] "GET /old HTTP/1.1" 500 0\n');self.config['access_log']=str(log)
        self.assertTrue(monitor.check_server(self.config)['ok'])
        with log.open('a')as stream:stream.write('127.0.0.1 - - [now] "GET /health.php HTTP/1.1" 503 0\n')
        second=monitor.check_server(self.config);self.assertFalse(next(c for c in second['checks']if c['key']=='http_errors')['ok']);self.assertTrue(monitor.check_server(self.config)['ok'])
    def test_service_timeout_is_published_as_failure(self):
        self.config['systemd']=True
        with patch.object(monitor.subprocess,'run',side_effect=monitor.subprocess.TimeoutExpired('systemctl',10)):
            result=monitor.check_server(self.config)
        self.assertFalse(result['ok']);services=[c for c in result['checks']if c['key']in('nginx','php8.3-fpm','tendercrm-backup.timer','backup_job')]
        self.assertEqual(len(services),4);self.assertTrue(all(not c['ok']and c['detail']=='TimeoutExpired'for c in services))
    def test_corrupt_previous_state_does_not_preserve_old_green(self):
        config=self.root/'config.json';config.write_text(json.dumps(self.config));config.chmod(0o600)
        (self.root/'status.json').write_text('{invalid');Handler.status=503
        captured=io.StringIO()
        with patch('sys.argv',['monitor','--config',str(config)]),contextlib.redirect_stdout(captured):self.assertEqual(monitor.main(),1)
        self.assertEqual(json.loads(captured.getvalue()),{'ok':False,'failed_checks':1})
        state=json.loads((self.root/'status.json').read_text());self.assertFalse(state['ok']);self.assertTrue(state['checked_at'])

if __name__=='__main__':unittest.main()
