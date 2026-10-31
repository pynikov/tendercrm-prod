const fs=require('fs');
const path=require('path');
const {execFileSync}=require('child_process');
const {expect}=require('@playwright/test');
const users=()=>JSON.parse(fs.readFileSync(path.join(__dirname,'../.qa-users.json'),'utf8'));
function db(sql,params=[]){return JSON.parse(execFileSync('php',[path.join(__dirname,'../db.php')],{input:JSON.stringify({sql,params}),encoding:'utf8',cwd:path.join(__dirname,'../..')}));}
function token(html){const m=html.match(/name=["']csrf_token["'][^>]*value=["']([^"']+)/);if(!m)throw Error('CSRF field missing');return m[1];}
async function session(playwright,name='qa_admin'){
 const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107'});
 const r=await api.get('/');const csrf=token(await r.text());const account=users()[name];
 const login=await api.post('/',{form:{login:account.username,password:account.password,csrf_token:csrf},maxRedirects:0});
 expect(login.status()).toBe(303);const home=await api.get('/index.php');expect(home.status()).toBe(200);
 return {api,csrf:token(await home.text())};
}
async function loginPage(page,name='qa_admin'){
 const a=users()[name];await page.goto('/');await expect(page).toHaveURL(url=>url.pathname==='/'&&url.search===''&&url.hash==='');const field=page.locator('input[name=login]');expect(await field.evaluate(input=>new URL(input.form.action).pathname)).toBe('/');await field.fill(a.username);await page.locator('input[name=password]').fill(a.password);await page.getByRole('button',{name:'Войти в систему'}).click();await expect(page).toHaveURL(/index\.php/);
}
module.exports={db,token,session,users,loginPage};
