// Narrow local QA for the dashboard statistic widget and its interaction states.
const {chromium}=require('@playwright/test');
const fs=require('node:fs');
const path=require('node:path');
const crypto=require('node:crypto');
const root=path.resolve(__dirname,'..');
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['localhost','127.0.0.1'].includes(new URL(base).hostname))throw Error('Local synthetic QA only');
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const output=path.resolve(process.env.UX_OUTPUT_DIR||path.join(root,'test-results','dashboard-stat-states'));
fs.mkdirSync(output,{recursive:true});
const hashCSS=()=>crypto.createHash('sha256').update(fs.readFileSync(path.join(root,'assets/app.css'))).digest('hex');
const report={started:new Date().toISOString(),browser:'Microsoft Edge',initialCssHash:hashCSS(),records:[],errors:[]};
const save=()=>fs.writeFileSync(path.join(output,'report.json'),JSON.stringify(report,null,2));
function inspect(){
 const contrastOf=element=>{
  const values=color=>(color.match(/[\d.]+/g)||[]).map(Number);
  const luminance=rgb=>rgb.slice(0,3).map(v=>{const c=v/255;return c<=.04045?c/12.92:((c+.055)/1.055)**2.4;}).reduce((a,v,i)=>a+v*[.2126,.7152,.0722][i],0);
  const fg=values(getComputedStyle(element).color);let background=element,bg;
  while(background){bg=values(getComputedStyle(background).backgroundColor);if(bg.length===3||bg[3]>0.99)break;background=background.parentElement;}
  if(!background)bg=[255,255,255];const a=luminance(fg),b=luminance(bg);return {component:element.className,ratio:(Math.max(a,b)+.05)/(Math.min(a,b)+.05),minimum:element.matches('.stat-icon,.stat-arrow')?3:4.5};
 };
 const cards=[...document.querySelectorAll('.dashboard-stat')];
 const rect=e=>{const r=e.getBoundingClientRect();return {x:r.x+scrollX,y:r.y+scrollY,width:r.width,height:r.height};};
 return {cards:cards.map(card=>({rect:rect(card),cursor:getComputedStyle(card).cursor,focusVisible:card.matches(':focus-visible'),outlineWidth:getComputedStyle(card).outlineWidth,underline:[card,...card.querySelectorAll('*')].filter(e=>getComputedStyle(e).textDecorationLine.includes('underline')).map(e=>e.className||e.tagName),contrast:[...card.querySelectorAll('.stat-label,.stat-value,.stat-caption,.stat-icon,.stat-arrow')].map(contrastOf),expectedInk:getComputedStyle(card).getPropertyValue('--stat-ink').trim(),surface:getComputedStyle(card).backgroundColor,values:[...card.querySelectorAll('strong,.stat-value,.dashboard-stat-value,[data-stat-value]')].map(e=>({color:getComputedStyle(e).color,text:e.textContent.trim()}))})),scrollY,documentWidth:document.documentElement.scrollWidth,viewport:innerWidth,active:document.activeElement?.className};
}
function validate(record,state,baseline){
 const current=record.states[state],fails=record.failures;
 if(!current.cards.length){fails.push({state,rule:'missing-stat-cards'});return;}
 const heights=current.cards.map(c=>c.rect.height);
 if(Math.max(...heights)-Math.min(...heights)>1)fails.push({state,rule:'unequal-card-heights',heights});
 if(current.documentWidth>current.viewport+1)fails.push({state,rule:'horizontal-overflow'});
 if(state==='focus'&&(!current.cards[0].focusVisible||parseFloat(current.cards[0].outlineWidth)<1))fails.push({state,rule:'missing-keyboard-focus-indicator'});
 current.cards.forEach((card,index)=>{
  if(card.underline.length)fails.push({state,rule:'underlined-stat-text',index,nodes:card.underline});
  for(const c of card.contrast)if(c.ratio+.01<c.minimum)fails.push({state,rule:'stat-component-contrast',index,...c});
  for(const value of card.values){const rgb=value.color.match(/[\d.]+/g)?.slice(0,3).map(Number)||[];const hex=card.expectedInk.replace('#','');const expected=/^[a-f0-9]{6}$/i.test(hex)?[0,2,4].map(n=>parseInt(hex.slice(n,n+2),16)):[];if(!expected.length||rgb.some((v,n)=>v!==expected[n]))fails.push({state,rule:'stat-value-must-match-theme-ink',index,color:value.color,expected:card.expectedInk});}
  if(card.cursor!=='pointer')fails.push({state,rule:'stat-cursor-not-pointer',index,cursor:card.cursor});
  if(baseline?.cards[index]){const delta=Math.max(...['x','y','width','height'].map(k=>Math.abs(card.rect[k]-baseline.cards[index].rect[k])));if(delta>1.05)fails.push({state,rule:'stat-layout-jump',index,delta});}
 });
}
let browser;
(async()=>{
 browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
 const page=await browser.newPage();
 page.on('pageerror',error=>report.errors.push(error.message));
 const account=users.qa_admin;
 await page.goto(base+'/login.php');await page.locator('#login').fill(account.username);await page.locator('#password').fill(account.password);
 await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
 let clicked=false;
 for(const theme of ['default','minimal']){
  await page.goto(base+'/settings.php?tab=templates');
  const form=page.locator('form').filter({has:page.locator(`input[name=theme_name][value=${theme}]`)});
  if(await form.getByRole('button').isEnabled()){await form.getByRole('button').click();await page.waitForLoadState('domcontentloaded');}
  for(const width of [320,390,768,1440,1920]){
   await page.setViewportSize({width,height:1100});await page.goto(base+'/index.php');await page.evaluate(()=>document.fonts.ready);
   const widget=page.locator('.dashboard-stats'),target=page.locator('.dashboard-stat').first();
   await page.mouse.move(1,1);await page.waitForTimeout(120);
   const record={theme,width,states:{normal:await page.evaluate(inspect)},failures:[]};
   validate(record,'normal');
   await widget.screenshot({path:path.join(output,`${theme}-${width}-normal.png`)});
   await target.hover();await page.waitForTimeout(180);record.states.hover=await page.evaluate(inspect);validate(record,'hover',record.states.normal);
   await widget.screenshot({path:path.join(output,`${theme}-${width}-hover.png`)});
   // Hold :active for a genuine pressed-state capture. Cancel only this click.
   await page.evaluate(()=>document.addEventListener('click',event=>event.preventDefault(),{capture:true,once:true}));
   await page.mouse.down();await page.waitForTimeout(180);record.states.pressed=await page.evaluate(inspect);validate(record,'pressed',record.states.normal);
   await widget.screenshot({path:path.join(output,`${theme}-${width}-pressed.png`)});await page.mouse.up();
   await page.mouse.move(1,1);await target.focus();await page.keyboard.press('Tab');await page.keyboard.press('Shift+Tab');await page.waitForTimeout(180);record.states.focus=await page.evaluate(inspect);validate(record,'focus',record.states.normal);
   await widget.screenshot({path:path.join(output,`${theme}-${width}-focus.png`)});
   if([390,1920].includes(width)){await page.evaluate(()=>{document.activeElement?.blur();scrollTo(0,0)});await page.screenshot({path:path.join(output,`${theme}-${width}-full.png`),fullPage:true});}
   if(!clicked){const href=await target.getAttribute('href');const expected=new URL(href,page.url());await target.click();await page.waitForLoadState('domcontentloaded');record.realClick={expected:expected.pathname,actual:new URL(page.url()).pathname};if(record.realClick.expected!==record.realClick.actual)record.failures.push({rule:'stat-real-navigation',...record.realClick});clicked=true;}
   report.records.push(record);save();
  }
 }
 await page.goto(base+'/settings.php?tab=templates');const restore=page.locator('form').filter({has:page.locator('input[name=theme_name][value=default]')});if(await restore.getByRole('button').isEnabled())await restore.getByRole('button').click();
 report.finished=new Date().toISOString();report.finalCssHash=hashCSS();if(report.initialCssHash!==report.finalCssHash)report.errors.push('Application CSS changed during acceptance');save();
 const summary={views:report.records.length,states:report.records.length*4,failures:report.records.filter(r=>r.failures.length).map(({theme,width,failures})=>({theme,width,failures})),errors:report.errors,output};console.log(JSON.stringify(summary,null,2));if(summary.failures.length||summary.errors.length)process.exitCode=1;
})().catch(error=>{report.errors.push(error.message);save();console.error(error.message);process.exitCode=1;}).finally(async()=>{if(browser)await browser.close();});
