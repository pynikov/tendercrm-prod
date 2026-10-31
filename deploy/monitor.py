#!/usr/bin/env python3
"""Local server health and backup monitoring. No external delivery or telemetry."""
import argparse,base64,datetime,http.client,json,os,pathlib,re,shutil,socket,ssl,subprocess,tempfile
from urllib.parse import urlsplit

def atomic_json(path,data,mode=0o640):
    path=pathlib.Path(path);path.parent.mkdir(parents=True,exist_ok=True)
    fd,name=tempfile.mkstemp(prefix='.'+path.name+'.',dir=path.parent)
    try:
        with os.fdopen(fd,'w',encoding='utf-8')as stream:json.dump(data,stream,ensure_ascii=False,indent=2);stream.flush();os.fsync(stream.fileno())
        os.chmod(name,mode);os.replace(name,path)
    finally:
        if os.path.exists(name):os.unlink(name)

class LocalHTTPS(http.client.HTTPSConnection):
    def __init__(self,host,port,connect_ip=None,**kwargs):super().__init__(host,port,**kwargs);self.connect_ip=connect_ip
    def connect(self):
        raw=socket.create_connection((self.connect_ip or self.host,self.port),self.timeout)
        self.sock=self._context.wrap_socket(raw,server_hostname=self.host)

def check_server(config):
    checks=[];now=datetime.datetime.now(datetime.timezone.utc)
    def add(key,label,ok,detail=''):checks.append({'key':key,'label':label,'ok':bool(ok),'detail':detail})
    connection=None
    try:
        parsed=urlsplit(config['health_url'])
        if parsed.username or parsed.password or parsed.query or parsed.fragment:raise ValueError('Health URL must not contain credentials/query')
        if parsed.scheme=='https':connection=LocalHTTPS(parsed.hostname,parsed.port or 443,config.get('connect_ip'),timeout=12,context=ssl.create_default_context())
        elif parsed.scheme=='http'and parsed.hostname in('127.0.0.1','localhost','::1'):connection=http.client.HTTPConnection(parsed.hostname,parsed.port or 80,timeout=12)
        else:raise ValueError('HTTPS is required except loopback QA')
        headers={'Host':parsed.netloc,'User-Agent':'TenderCRM-local-monitor/0.3.0','Cache-Control':'no-cache'}
        if config.get('basic_username')is not None:headers['Authorization']='Basic '+base64.b64encode((config['basic_username']+':'+config['basic_password']).encode()).decode()
        connection.request('GET',parsed.path or'/health.php',headers=headers)
        cert=connection.sock.getpeercert()if parsed.scheme=='https'and connection.sock else{}
        response=connection.getresponse();body=response.read(4096)
        add('health','Работоспособность сайта',response.status==200 and json.loads(body).get('status')=='ok','HTTP '+str(response.status))
        if parsed.scheme=='https':
            if cert.get('notAfter'):
                days=(ssl.cert_time_to_seconds(cert['notAfter'])-now.timestamp())/86400
                add('certificate','Срок HTTPS-сертификата',days>=14,str(max(0,int(days)))+' дней')
    except Exception as error:add('health','Работоспособность сайта',False,type(error).__name__)
    finally:
        if connection:connection.close()
    if config.get('systemd',True):
        for unit,label in [('nginx','Веб-сервер'),('php8.3-fpm','Обработчик PHP'),('tendercrm-backup.timer','Расписание резервирования')]:
            try:
                result=subprocess.run(['systemctl','is-active',unit],capture_output=True,text=True,timeout=10)
                add(unit,label,result.returncode==0,result.stdout.strip())
            except(OSError,subprocess.TimeoutExpired)as error:add(unit,label,False,type(error).__name__)
        try:
            result=subprocess.run(['systemctl','show','tendercrm-backup.service','--property=Result','--value'],capture_output=True,text=True,timeout=10)
            add('backup_job','Последний запуск резервирования',result.returncode==0 and result.stdout.strip()=='success',result.stdout.strip())
        except(OSError,subprocess.TimeoutExpired)as error:add('backup_job','Последний запуск резервирования',False,type(error).__name__)
    storage=pathlib.Path(config['storage_dir']);backups=pathlib.Path(config['backup_dir'])
    try:
        usage=shutil.disk_usage(storage);minimum=max(int(config.get('min_free_bytes',1073741824)),int(usage.total*0.05))
        add('disk','Свободное место',usage.free>=minimum,str(round(usage.free/1024**3,1))+' ГБ')
    except OSError as error:add('disk','Свободное место',False,type(error).__name__)
    try:
        archives=[p for p in backups.glob('tendercrm-*.tar.gz')if p.is_file()and not p.is_symlink()]
        newest=max(archives,key=lambda p:p.stat().st_mtime)if archives else None
        age=(now.timestamp()-newest.stat().st_mtime)/3600 if newest else float('inf')
        add('backup_age','Свежесть полной копии',age<=int(config.get('max_backup_age_hours',36)),('Нет полной копии'if not newest else str(round(age,1))+' ч.'))
    except OSError as error:add('backup_age','Свежесть полной копии',False,type(error).__name__)
    access=config.get('access_log');cursor_path=pathlib.Path(config['status_path']).with_name('access-cursor.json')
    if access:
        try:
            p=pathlib.Path(access);stat=p.stat();old=json.loads(cursor_path.read_text())if cursor_path.exists()else{}
            start=int(old.get('offset',stat.st_size))if old.get('inode',stat.st_ino)==stat.st_ino else 0
            if start>stat.st_size:start=0
            with p.open('rb')as stream:stream.seek(start);raw=stream.read(2*1024*1024);position=stream.tell()
            errors=sum(1 for status in re.findall(rb'"\s+(5\d\d)\s+',raw))
            add('http_errors','Новые серверные ошибки',errors==0,str(errors))
            atomic_json(cursor_path,{'inode':stat.st_ino,'offset':position},0o600)
        except(OSError,ValueError,TypeError)as error:add('http_errors','Новые серверные ошибки',False,type(error).__name__)
    return{'ok':all(c['ok']for c in checks),'checked_at':now.isoformat(),'checks':checks,'external_copy_enabled':False,'external_delivery_enabled':False}

def main():
    parser=argparse.ArgumentParser();parser.add_argument('--config',required=True);args=parser.parse_args();path=pathlib.Path(args.config)
    if path.is_symlink():raise RuntimeError('Symlink config refused')
    if hasattr(os,'geteuid')and os.geteuid()==0:
        info=path.stat()
        if info.st_uid!=0 or info.st_mode&0o077:raise RuntimeError('Monitor config must be root-owned and private')
    config=json.loads(path.read_text(encoding='utf-8-sig'));state=pathlib.Path(config['status_path'])
    try:
        previous=json.loads(state.read_text())if state.exists()else{}
        if not isinstance(previous,dict):previous={}
    except(OSError,ValueError):previous={}
    try:report=check_server(config)
    except Exception as error:report={'ok':False,'checked_at':datetime.datetime.now(datetime.timezone.utc).isoformat(),'checks':[{'key':'monitor','label':'Проверка сервера','ok':False,'detail':type(error).__name__}],'external_copy_enabled':False,'external_delivery_enabled':False}
    atomic_json(state,report)
    failed=[c['label']for c in report['checks']if not c['ok']]
    if report['ok']!=previous.get('ok')or failed!=[c['label']for c in previous.get('checks',[])if not c['ok']]:
        try:
            import syslog
            syslog.openlog('tendercrm-monitor');syslog.syslog(syslog.LOG_INFO if report['ok']else syslog.LOG_ERR,'Проверка пройдена'if report['ok']else'Требуют внимания: '+', '.join(failed))
        except ImportError:pass
    print(json.dumps({'ok':report['ok'],'failed_checks':len(failed)}));return 0 if report['ok']else 1

if __name__=='__main__':raise SystemExit(main())
