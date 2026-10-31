const {test,expect}=require('@playwright/test');
const {loginPage}=require('./helpers');
const fields={tenders:'filter_nomer',customers:'filter_name',executors:'fio',responsible_persons:'search',contracts:'filter_number',bank_guarantees:'reestr',commercial_offers:'tema'};

for(const [section,field]of Object.entries(fields))test(`${section}: native GET filter keeps its action and applied context`,async({page})=>{
 const writes=[];await page.route('**/*',async route=>{const r=route.request(),u=new URL(r.url());if(!['GET','HEAD'].includes(r.method())&&!(r.method()==='POST'&&u.pathname==='/')){writes.push(u.pathname);return route.abort();}return route.continue();});
 await loginPage(page);
 const context={per_page:'10',state:'draft',archived:'1',date_field:'created_at',date_from:'2020-01-01',date_to:'2099-12-31',...(section==='tenders'?{show_all_months:'1'}:{})};
 await page.goto(`/${section}/index.php?${new URLSearchParams(context)}`);
 const input=page.locator(`input:not([type="hidden"])[name="${field}"]`),form=page.locator('form').filter({has:input});
 await expect(input).toHaveCount(1);await expect(form).toHaveCount(1);
 expect(await form.getAttribute('method')).toMatch(/^get$/i);
 const dom=await input.evaluate(el=>({action:new URL(el.form.action).pathname,owned:[...el.form.elements].filter(x=>x.name).map(x=>x.name)}));
 expect(dom.action).toBe(`/${section}/index.php`);
 for(const key of Object.keys(context))expect(dom.owned).toContain(key);
 const marker='QA-NATIVE-FILTER-NOT-A-REAL-RECORD-'+section;const toggle=page.locator('.filter-toggle');if(await toggle.count()&&await toggle.getAttribute('aria-expanded')!=='true')await toggle.click();
 await input.fill(marker);
 const navigation=page.waitForNavigation({waitUntil:'domcontentloaded'});await form.locator('button[type="submit"]').first().click();const response=await navigation;
 expect(response.status()).toBe(200);const result=new URL(page.url());expect(result.pathname).toBe(`/${section}/index.php`);expect(result.searchParams.get(field)).toBe(marker);
 for(const [key,value]of Object.entries(context))expect(result.searchParams.get(key),key).toBe(value);
 await expect(page.locator(`input:not([type="hidden"])[name="${field}"]`)).toHaveValue(marker);await expect(page.locator('.pagination-info').first()).toContainText(/из\s+0/);
 expect(writes).toEqual([]);
});
