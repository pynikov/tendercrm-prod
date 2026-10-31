// Reproducible sequential quality gates. Seeding and starting HTTP are explicit setup.
const fs=require('node:fs'),path=require('node:path'),{spawnSync}=require('node:child_process');
const root=path.resolve(__dirname,'..'),mode=process.argv[2]||'--all';
if(!['--pure','--db','--http','--all','--plan'].includes(mode))throw Error('Use --pure, --db, --http, --all or --plan');
const php=process.env.TENDERCRM_PHP_BINARY||'php',python=process.env.TENDERCRM_PYTHON_BINARY||'python';
const phpArgs=JSON.parse(process.env.TENDERCRM_PHP_ARGS||'[]');if(!Array.isArray(phpArgs)||phpArgs.some(x=>typeof x!=='string'))throw Error('TENDERCRM_PHP_ARGS must be a JSON string array');
const phpStep=file=>[php,[...phpArgs,file]],nodeStep=file=>[process.execPath,[file]];
const groups={
 pure:[phpStep('tests/qa-environment.php'),phpStep('tests/security_helpers.php'),phpStep('tests/foundation_security.php'),phpStep('tests/public-demo.php'),phpStep('tests/ui_assets.php'),phpStep('tests/dashboard_state.php'),phpStep('tests/pagination.php'),phpStep('tests/installer.php'),[python,['tests/release-build.py']],[python,['tests/deploy_routes.py']],[python,['tests/monitor.py']],nodeStep('tests/filters-dom.cjs'),nodeStep('tests/pagination-browser.cjs'),nodeStep('tests/visual-geometry-selftest.cjs'),nodeStep('tests/attribution-browser.cjs')],
 db:[phpStep('tests/business_validation.php'),phpStep('tests/business_workflow.php'),phpStep('tests/foundation_transactions.php')],
 http:[nodeStep('tests/create_baseline.js'),[python,['tests/business_http_smoke.py']],[process.execPath,[path.join(root,'node_modules/@playwright/test/cli.js'),'test']]],
};
const selected=mode==='--pure'?['pure']:mode==='--db'?['db']:mode==='--http'?['http']:['pure','db','http'];
if(mode==='--plan'){console.log(JSON.stringify({groups,seed_executed:false,server_started:false},null,2));process.exit(0);}
const env={...process.env};let configuredBase;
if(selected.includes('db')||selected.includes('http')){
 const guard=spawnSync(php,[...phpArgs,'-r',"require 'config.php';require 'tests/qa_guard.php';try{require_test_qa_environment((string)$dbName,(string)$dbHost);}catch(Throwable $error){exit(2);}echo json_encode(['base'=>$baseUrl]);"],{cwd:root,env,encoding:'utf8'});
 if(guard.status!==0)throw Error('Quality suite requires TENDERCRM_ENV=testing and an isolated _qa_ database');
 configuredBase=JSON.parse(guard.stdout).base;
}
if(selected.includes('http')){const u=new URL(env.TENDERCRM_TEST_URL||configuredBase);if(!['127.0.0.1','localhost','[::1]'].includes(u.hostname)||u.protocol!=='http:')throw Error('HTTP quality suite only supports a loopback QA server');if(env.TENDERCRM_QA_URL&&new URL(env.TENDERCRM_QA_URL).href!==u.href)throw Error('TENDERCRM_QA_URL and TENDERCRM_TEST_URL must name the same isolated server');env.TENDERCRM_TEST_URL=u.href.replace(/\/$/,'');env.TENDERCRM_QA_URL=env.TENDERCRM_TEST_URL;}
const run=process.env.TENDERCRM_TEST_RUN_NAME||'quality',output=path.join(root,'test-results');fs.mkdirSync(output,{recursive:true});
const report={status:'running',mode,started:new Date().toISOString(),browser_channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',seed_executed:false,server_started:false,steps:[]};
const save=()=>fs.writeFileSync(path.join(output,run+'-quality.json'),JSON.stringify(report,null,2));save();
for(const group of selected)for(const [command,args]of groups[group]){
 const start=Date.now();const result=spawnSync(command,args,{cwd:root,env,stdio:'inherit',windowsHide:true});
 report.steps.push({group,script:args.at(-1),status:result.status===0?'passed':'failed',exit_code:result.status,elapsed_ms:Date.now()-start});save();
 if(result.error||result.status!==0){report.status='failed';report.finished=new Date().toISOString();save();process.exit(result.status||1);}
}
report.status='passed';report.finished=new Date().toISOString();save();console.log(JSON.stringify({status:report.status,steps:report.steps.length,report:path.join(output,run+'-quality.json')}));
