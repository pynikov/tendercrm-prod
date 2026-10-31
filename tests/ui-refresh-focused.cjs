// Local synthetic QA for themed tiles, restrained row hover, navigation and filters.
const {chromium}=require('@playwright/test');
const {default:AxeBuilder}=require('@axe-core/playwright');
const fs=require('node:fs');const path=require('node:path');const crypto=require('node:crypto');
const root=path.resolve(__dirname,'..');const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['localhost','127.0.0.1'].includes(new URL(base).hostname))throw Error('Isolated local QA only');
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const fixture=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-visual-records.json'),'utf8'));
if(!fixture.synthetic||!fixture.completed)throw Error('Long synthetic fixtures required');
const output=path.resolve(process.env.UX_OUTPUT_DIR||path.join(root,'test-results','ui-refresh-focused'));
fs.mkdirSync(output,{recursive:true});
const hashes=()=>Object.fromEntries(['assets/app.css','assets/filters.js','assets/app.js','header.php','footer.php',...['customers','executors','tenders','contracts','bank_guarantees','commercial_offers','responsible_persons'].map(x=>x+'/index.php'),...fs.readdirSync(path.join(root,'themes/minimal')).filter(x=>x.endsWith('.css')).map(x=>'themes/minimal/'+x),'themes/default/settings.css'].map(f=>[f,crypto.createHash('sha256').update(fs.readFileSync(path.join(root,f))).digest('hex')]));
const report={phase:process.env.UX_PHASE||'acceptance',started:new Date().toISOString(),initialHashes:hashes(),records:[],errors:[]};
const save=()=>fs.writeFileSync(path.join(output,'report.json'),JSON.stringify(report,null,2));
const hoverOnly=process.env.UX_HOVER_ONLY==='1';const hoverWidth=Number(process.env.UX_HOVER_WIDTH||1440);
const routes=[['customers','filter_name','СИНТЕТИЧЕСКОЕ'],['executors','fio','СИНТЕТИЧЕСКИЙ'],['tenders','filter_obekt','СИНТЕТИЧЕСКАЯ'],['contracts','filter_predmet','СИНТЕТИЧЕСКИЙ'],['bank_guarantees','bank','СИНТЕТИЧЕСКИЙ'],['commercial_offers','tema','СИНТЕТИЧЕСКОЕ']];
function rowMetrics(row){
 const r=row.getBoundingClientRect();return {rect:{x:r.x+scrollX,y:r.y+scrollY,width:r.width,height:r.height},cells:[...row.cells].map(c=>{const s=getComputedStyle(c);return{width:c.offsetWidth,borders:['Top','Right','Bottom','Left'].map(side=>({side,width:parseFloat(s['border'+side+'Width']),color:s['border'+side+'Color']})),shadow:s.boxShadow};})};
}
function navMetrics(){
 const active=document.querySelector('.main-nav a[aria-current=page]');if(!active)return{lines:0};
 const s=getComputedStyle(active),pseudo=['::before','::after'].map(p=>{const c=getComputedStyle(active,p);return{content:c.content,height:parseFloat(c.height),width:parseFloat(c.width),background:c.backgroundColor,border:parseFloat(c.borderBottomWidth)}});
 const opaque=color=>color!=='transparent'&&!color.endsWith(', 0)');
 const lines=Number(s.textDecorationLine.includes('underline'))+Number(parseFloat(s.borderBottomWidth)>0&&s.borderBottomStyle!=='none'&&opaque(s.borderBottomColor))+pseudo.filter(p=>!['none','normal'].includes(p.content)&&p.height>0&&p.height<=5&&p.width>10&&(opaque(p.background)||p.border>0)).length;
 return{lines,decoration:s.textDecorationLine,border:s.borderBottomWidth,pseudo};
}
const ensure=(record,valid,rule,detail={})=>{if(!valid)record.failures.push({rule,...detail});};
let browser,page,original;
(async()=>{
 browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});const context=await browser.newContext();page=await context.newPage();
 page.on('pageerror',error=>report.errors.push(error.message));
 await page.goto(base+'/login.php');await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
 await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
 original=await page.locator('body').evaluate(e=>e.classList.contains('theme-minimal')?'minimal':'default');
 const setTheme=async theme=>{await page.goto(base+'/settings.php?tab=templates');const csrf=await page.locator('meta[name=csrf-token]').getAttribute('content');const r=await page.request.post(base+'/settings.php',{form:{action:'change_theme',theme_name:theme,csrf_token:csrf},maxRedirects:0});if(r.status()!==303)throw Error('QA theme change failed');};
 for(const theme of ['default','minimal']){
  await setTheme(theme);
  // Row hover across every registry plus both settings tables.
  const hoverRoutes=[...routes.map(([section])=>[section,'/'+section+'/index.php'+(section==='tenders'?'?show_all_months=1':'')]),['responsible_persons','/responsible_persons/index.php?customer_id='+fixture.refs.customer],['settings-users','/settings.php?tab=users'],['settings-dictionaries','/settings.php?tab=dictionaries']];
  await page.setViewportSize({width:hoverWidth,height:1000});
  for(const [key,url] of hoverRoutes){
   if(hoverOnly&&key.startsWith('settings-'))continue;
   await page.goto(base+url);await page.waitForTimeout(80);await page.mouse.move(1,1);
   const record={kind:'hover',theme,key,width:hoverWidth,failures:[]};const row=page.locator('table.crm-table:visible tbody tr').filter({has:page.locator('td,th')}).first();
   ensure(record,await row.count()>0,'no-table-row');
   if(await row.count()){
    record.tableMode=await row.locator('xpath=ancestor::table').evaluate(e=>getComputedStyle(e).display==='table'&&!e.classList.contains('is-card-layout'));
    if(hoverOnly&&['customers','tenders','bank_guarantees'].includes(key))ensure(record,record.tableMode,'actual-desktop-table-required');
    const before=await row.evaluate(rowMetrics);await row.hover();await page.waitForTimeout(150);const after=await row.evaluate(rowMetrics);record.before=before;record.after=after;
    ensure(record,Object.keys(before.rect).every(k=>Math.abs(before.rect[k]-after.rect[k])<=1),'hover-row-movement');
    after.cells.forEach((c,i)=>c.borders.forEach((b,n)=>{ensure(record,Math.abs(b.width-before.cells[i].borders[n].width)<.15,'hover-border-thickness',{cell:i,side:b.side});const rgb=b.color.match(/[\d.]+/g)?.map(Number)||[];ensure(record,b.width===0||rgb[3]===0||!rgb.slice(0,3).every(v=>v<70),'black-hover-border',{cell:i,side:b.side,color:b.color});if(hoverOnly&&record.tableMode){ensure(record,Math.abs(b.width-1)<.1,'native-table-border-one-pixel',{cell:i,side:b.side,width:b.width});ensure(record,b.color===before.cells[i].borders[n].color,'native-table-border-color-stable',{cell:i,side:b.side});ensure(record,Math.max(...rgb.slice(0,3))-Math.min(...rgb.slice(0,3))<60,'native-table-border-neutral',{cell:i,side:b.side,color:b.color});}}));
    const table=page.locator('table.crm-table:visible').first(),box=await table.boundingBox();
    if((hoverOnly||['tenders','settings-users','settings-dictionaries'].includes(key))&&box){const y=box.y+await page.evaluate(()=>scrollY);await page.screenshot({path:path.join(output,`${theme}-${hoverWidth}-${key}-hover.png`),clip:{x:Math.max(0,box.x),y:Math.max(0,y),width:Math.min(box.width,hoverWidth-Math.max(0,box.x)),height:Math.min(box.height,340)}});}
   }
   if(hoverOnly&&key==='tenders'){await page.locator('.main-nav a[aria-current=page]').hover();record.navHover=await page.evaluate(navMetrics);ensure(record,record.navHover.lines<=1,'double-navigation-underline-on-hover');await page.locator('.main-header').screenshot({path:path.join(output,`${theme}-menu-hover.png`)});}
   record.nav=await page.evaluate(navMetrics);ensure(record,record.nav.lines<=1,'double-navigation-underline',{nav:record.nav});report.records.push(record);save();
  }
  if(hoverOnly)continue;
  // Every existing GET filter panel at desktop/mobile widths, with keyboard use.
  for(const width of [390,1440]){await page.setViewportSize({width,height:1000});
   for(const [section,name,value] of routes){
    await page.goto(base+'/'+section+'/index.php?per_page=100'+(section==='tenders'?'&show_all_months=1':''));
    const record={kind:'filters',theme,key:section,width,failures:[]};const toggle=page.locator('.filter-toggle');
    ensure(record,await toggle.count()===1,'one-filter-toggle-required');if(!await toggle.count()){report.records.push(record);save();continue;}
    const panel=page.locator('#'+await toggle.getAttribute('aria-controls'));
    ensure(record,!(await panel.isVisible())&&await toggle.getAttribute('aria-expanded')==='false','filters-initially-collapsed');
    ensure(record,await panel.evaluate(e=>e.hidden&&e.inert),'hidden-filter-panel-inert');
    await toggle.focus();await page.keyboard.press('Tab');ensure(record,!(await panel.evaluate(e=>e.contains(document.activeElement))),'collapsed-fields-skip-keyboard');
    if(['tenders','customers'].includes(section))await page.screenshot({path:path.join(output,`${theme}-${width}-${section}-collapsed.png`)});
    await toggle.focus();await page.keyboard.press('Enter');ensure(record,await panel.isVisible()&&await toggle.getAttribute('aria-expanded')==='true','enter-opens-filters');
    const field=panel.locator(`[name="${name}"]`);await field.fill(value);await field.press('Escape');
    ensure(record,!(await panel.isVisible())&&await toggle.evaluate(e=>e===document.activeElement),'escape-closes-restores-focus');
    await page.keyboard.press('Space');ensure(record,await panel.isVisible()&&await field.inputValue()===value,'space-opens-preserves-draft');
    await toggle.press('Space');ensure(record,!(await panel.isVisible()),'space-closes-filters');await toggle.press('Enter');
    await panel.locator('button[type=submit]').first().click();await page.waitForLoadState('domcontentloaded');
    ensure(record,new URL(page.url()).searchParams.get(name)===value,'filter-applies-existing-get-query');
    ensure(record,new URL(page.url()).searchParams.get('per_page')==='100','filter-preserves-per-page');
    const nextToggle=page.locator('.filter-toggle');const nextPanel=page.locator('#'+await nextToggle.getAttribute('aria-controls'));
    ensure(record,!(await nextPanel.isVisible()),'applied-filter-remains-collapsible');ensure(record,/Фильтры\s*·\s*[1-9]\d*/.test(await nextToggle.innerText()),'applied-filter-count');
    await nextToggle.click();ensure(record,await nextPanel.locator(`[name="${name}"]`).inputValue()===value,'applied-filter-value-restored');
    record.matches=await page.locator('table.crm-table:visible tbody').innerText();ensure(record,record.matches.includes('СИНТЕТИЧЕСК'),'filter-matches-long-synthetic-data');delete record.matches;
    ensure(record,await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'expanded-filter-horizontal-overflow');
    record.pagination=await page.locator('.pagination-container').evaluateAll(containers=>containers.map(container=>({controls:[...container.querySelectorAll('.page-btn,select')].map(e=>({class:e.className,height:e.getBoundingClientRect().height})),text:container.querySelector('.pagination-info')?.textContent.trim()})));
    ensure(record,record.pagination.length===1,'pagination-visible-on-registry');
    ensure(record,record.pagination.every(p=>p.controls.every(c=>Math.abs(c.height-44)<=1)),'pagination-control-height');
    if(['tenders','customers'].includes(section))await nextPanel.screenshot({path:path.join(output,`${theme}-${width}-${section}-expanded.png`)});
    report.records.push(record);save();
   }
  }
  // The two page types absent from the 42-state visual matrix.
  const anonymous=await browser.newContext();const publicPage=await anonymous.newPage();
  for(const width of [390,1440])for(const [key,url,target] of [['instruction','/instruction.php',page],['login','/login.php',publicPage]]){
   await target.setViewportSize({width,height:1000});const response=await target.goto(base+url);const record={kind:'complement',theme,key,width,status:response.status(),failures:[]};
   ensure(record,response.status()===200,'complement-http-200');ensure(record,await target.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'complement-no-overflow');
   const axe=await new AxeBuilder({page:target}).withTags(['wcag2a','wcag2aa','wcag21aa']).analyze();record.axe=axe.violations.map(v=>({id:v.id,impact:v.impact,targets:v.nodes.map(n=>n.target)}));ensure(record,!record.axe.length,'complement-accessibility',{violations:record.axe});
   await target.screenshot({path:path.join(output,`${theme}-${width}-${key}.png`),fullPage:true});report.records.push(record);save();
  }
  await anonymous.close();
 }
 await setTheme(original);report.finalHashes=hashes();report.changedSources=Object.keys(report.initialHashes).filter(k=>report.initialHashes[k]!==report.finalHashes[k]);report.finished=new Date().toISOString();save();
 const summary={records:report.records.length,failures:report.records.filter(r=>r.failures.length).map(({kind,theme,key,width,failures})=>({kind,theme,key,width,failures})),errors:report.errors,changedSources:report.changedSources,output};console.log(JSON.stringify(summary,null,2));if(summary.failures.length||summary.errors.length||summary.changedSources.length)process.exitCode=1;
})().catch(error=>{report.errors.push(error.message);save();console.error(error.message);process.exitCode=1;}).finally(async()=>{if(browser)await browser.close();});
