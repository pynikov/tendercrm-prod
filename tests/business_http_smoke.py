"""Read-only business route and rendered JavaScript regressions on a local QA server."""
import http.cookiejar
import json
import os
import pathlib
import re
import subprocess
import tempfile
import urllib.error
import urllib.parse
import urllib.request
from html.parser import HTMLParser

ROOT = pathlib.Path(__file__).resolve().parents[1]
BASE = os.environ.get('TENDERCRM_QA_URL', 'http://127.0.0.1:8107')
if urllib.parse.urlparse(BASE).hostname not in ('127.0.0.1','localhost'):
    raise RuntimeError('Run this regression suite only on a local QA server.')
account = json.loads((ROOT/'tests/.qa-users.json').read_text(encoding='utf-8'))['qa_admin']
client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
results=[]

def req(path,data=None):
    payload=urllib.parse.urlencode(data).encode() if data is not None else None
    try:
        with client.open(BASE+path,data=payload,timeout=25) as response:
            return response.status,response.headers,response.read().decode('utf-8','replace')
    except urllib.error.HTTPError as response:
        return response.code,response.headers,response.read().decode('utf-8','replace')

def verify(name,actual,expected):
    results.append({'check':name,'passed':actual==expected,'expected':expected,'actual':actual})

status,headers,html=req('/login.php')
token=re.search(r'name="csrf_token" value="([^"]+)"',html).group(1)
status,headers,html=req('/login.php',dict(login=account['username'],password=account['password'],csrf_token=token))
verify('admin login',status,200)

class Scripts(HTMLParser):
    def __init__(self):super().__init__();self.scripts=[];self.active=False;self.data=''
    def handle_starttag(self,tag,attrs):
        if tag=='script':
            a=dict(attrs);self.active='src' not in a and a.get('type','') not in ('application/json','application/ld+json');self.data=''
    def handle_data(self,data):
        if self.active:self.data+=data
    def handle_endtag(self,tag):
        if tag=='script' and self.active:self.scripts.append(self.data);self.active=False

for section in ['tenders','customers','executors','responsible_persons','contracts','bank_guarantees','commercial_offers']:
    status,headers,html=req('/'+section+'/create.php')
    verify(section+' create GET',status,200)
    verify(section+' create CSRF present','name="csrf_token"' in html,True)
    parser=Scripts();parser.feed(html)
    for index,script in enumerate(parser.scripts):
        with tempfile.NamedTemporaryFile('w',encoding='utf-8',suffix='.js',delete=False) as file:
            file.write(script);name=file.name
        try:
            parsed=subprocess.run(['node','--check',name],capture_output=True,text=True)
            verify(section+' rendered script '+str(index),parsed.returncode,0)
            if parsed.returncode:results[-1]['syntax_error']=parsed.stderr.splitlines()[0:6]
        finally:pathlib.Path(name).unlink(missing_ok=True)
    status,headers,html=req('/'+section+'/edit.php?id=999999999')
    verify(section+' unknown edit ID',status,404)
    status,headers,html=req('/'+section+'/edit.php?id[]=1')
    verify(section+' array edit ID',status,400)
    if section!='responsible_persons':
        status,headers,html=req('/'+section+'/index.php?page=999999999')
        verify(section+' excessive page clamped',status,200)
        verify(section+' list single HTML shell',len(re.findall(r'<!doctype html',html,re.I)),1)

for path,expected in [('/customers/index.php?filter_name[]=x',400),('/tenders/index.php?filter_period=2026-99',400),('/contracts/index.php?filter_date_start_from=2026-02-31',400),('/contracts/customer_search.php?query[]=x',400),('/commercial_offers/customer_search.php?query=Q',200),('/bank_guarantees/customer_search.php?type=tender&query=QA',200),('/tenders/search_customers.php?q=QA',200),('/tenders/search_platforms.php?q=QA',200)]:
    status,headers,html=req(path)
    verify(path,status,expected)
    if 'search' in path and expected==200:
        verify(path+' valid JSON array',isinstance(json.loads(html),list),True)

failed=[r for r in results if not r['passed']]
report={'passed':len(results)-len(failed),'failed':len(failed),'failures':failed,'checks':results}
(ROOT/'tests/.business-http-result.json').write_text(json.dumps(report,ensure_ascii=False,indent=2),encoding='utf-8')
print(json.dumps({k:v for k,v in report.items() if k!='checks'},ensure_ascii=False))
raise SystemExit(bool(failed))
