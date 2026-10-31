const {defineConfig}=require('@playwright/test');
const run=process.env.TENDERCRM_TEST_RUN_NAME||'complete';
const baseURL=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
const isolatedURL=new URL(baseURL);
if(isolatedURL.protocol!=='http:'||!['localhost','127.0.0.1','[::1]'].includes(isolatedURL.hostname))throw Error('Playwright mutation suites require an isolated loopback HTTP server');
module.exports=defineConfig({
  testDir:'./tests/e2e', fullyParallel:false, workers:1,
  timeout:120000, expect:{timeout:10000}, retries:0,
  reporter:[['list'],['html',{outputFolder:`test-results/${run}-report`,open:'never'}],['json',{outputFile:`test-results/${run}-results.json`}]],
  use:{baseURL,channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true,trace:'retain-on-failure',screenshot:'only-on-failure'},
  outputDir:`test-results/${run}-artifacts`
});
