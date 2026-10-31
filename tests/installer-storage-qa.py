"""Real loopback HTTP canary proof, no DB/credentials; source tree read-only."""
import argparse
from http.server import BaseHTTPRequestHandler,ThreadingHTTPServer
import json
import os
from pathlib import Path
import re
import shutil
import subprocess
import tempfile
import threading

PHP=r'''
require $argv[1].'/app/installer.php';
$root=str_replace('\\','/',$argv[2]);$port=$argv[3];$expected=$argv[4];
$_SERVER=['REMOTE_ADDR'=>'127.0.0.1','SERVER_ADDR'=>'127.0.0.1','SERVER_PORT'=>$port,'HTTP_HOST'=>'127.0.0.1:'.$port,'SERVER_NAME'=>'127.0.0.1','DOCUMENT_ROOT'=>$root];
$storage=TenderInstallStorage::prepare($root);$blocked=false;$hash=null;
try{$hash=TenderInstallStorage::verifyHttp($root,$storage);}catch(RuntimeException $e){$blocked=true;}
if($expected==='deny'){
 if($blocked||!is_string($hash))throw new RuntimeException('proof_failed');
 $file=$storage.'/environment.php';$settings=['STORAGE_MODE'=>'protected','STORAGE_DIR'=>$storage,'STORAGE_GUARD'=>$hash,'DB_PASS'=>"qa'quoted\\value"];
 TenderInstaller::publish($file,TenderInstallStorage::envelope($settings));$read=TenderInstallStorage::readEnvelope($root,$file);
 if($read['TENDERCRM_DB_PASS']!==$settings['DB_PASS'])throw new RuntimeException('envelope_value_changed');
 file_put_contents($storage.'/.htaccess',"changed guard\n");$rejected=false;try{TenderInstallStorage::readEnvelope($root,$file);}catch(RuntimeException $e){$rejected=true;}
 if(!$rejected)throw new RuntimeException('changed_guard_accepted');
 echo json_encode(['status'=>'passed','mode'=>$expected,'http_proof'=>true,'envelope_exact'=>true,'changed_guard_rejected'=>true]);
}else{
 if(!$blocked||file_exists($storage.'/environment.php')||file_exists($storage.'/app.env'))throw new RuntimeException('unprotected_storage_accepted');
 echo json_encode(['status'=>'passed','mode'=>$expected,'blocked_before_secrets'=>true]);
}
'''


def main():
    parser=argparse.ArgumentParser();parser.add_argument('--source-root',type=Path,required=True);parser.add_argument('--php',default='php');args=parser.parse_args()
    source=args.source_root.resolve(strict=True);run=Path(tempfile.mkdtemp(prefix='tendercrm-storage-qa-')).resolve();checks=[]
    if run.parent!=Path(tempfile.gettempdir()).resolve() or not run.name.startswith('tendercrm-storage-qa-'):raise RuntimeError('scope')
    flags=subprocess.CREATE_NO_WINDOW if os.name=='nt' else 0
    environment={key:value for key,value in os.environ.items() if not key.startswith('TENDERCRM_')}
    try:
        for mode in ['deny','public_blocked','private_public','private_redirect']:
            public=run/mode;public.mkdir(mode=0o700)
            class Handler(BaseHTTPRequestHandler):
                def log_message(self,*args):pass
                def do_GET(self):
                    control=re.fullmatch(r'/storage-check-[a-f0-9]{24}\.txt',self.path)
                    if control:
                        if mode=='public_blocked':self.send_response(403);self.end_headers();return
                        data=(public/self.path[1:]).read_bytes();self.send_response(200);self.send_header('Content-Length',str(len(data)));self.end_headers();self.wfile.write(data);return
                    if self.path.startswith('/var/private/'):
                        if mode=='private_redirect':self.send_response(302);self.send_header('Location','/');self.end_headers();return
                        if mode=='private_public':
                            file=public/self.path[1:]
                            data=file.read_bytes() if file.is_file() else b'listing';self.send_response(200);self.end_headers();self.wfile.write(data);return
                        self.send_response(404);self.end_headers();return
                    self.send_response(404);self.end_headers()
            server=ThreadingHTTPServer(('127.0.0.1',0),Handler);thread=threading.Thread(target=server.serve_forever,daemon=True);thread.start()
            try:
                result=subprocess.run([args.php,'-r',PHP,str(source),str(public),str(server.server_port),mode],env=environment,capture_output=True,text=True,timeout=35,creationflags=flags)
                if result.returncode:raise RuntimeError('storage_canary_'+mode)
                check=json.loads(result.stdout)
                if check['status']!='passed':raise RuntimeError('proof_status')
                if list(public.glob('storage-check-*.txt')):raise RuntimeError('public_probe_not_cleaned')
                checks.append(check)
            finally:server.shutdown();server.server_close();thread.join(timeout=3)
        print(json.dumps({'status':'passed','database_used':False,'source_modified':False,'checks':checks}));return 0
    finally:
        if run.parent!=Path(tempfile.gettempdir()).resolve() or run.is_symlink() or not run.name.startswith('tendercrm-storage-qa-'):raise RuntimeError('cleanup_scope')
        shutil.rmtree(run)


if __name__=='__main__':raise SystemExit(main())
