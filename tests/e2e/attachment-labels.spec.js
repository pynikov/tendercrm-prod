const {test,expect}=require('@playwright/test');
const {session,loginPage,db}=require('./helpers');
const {create,payload,keys,archiveRecord,purgeFixtures}=require('./fixtures');

test('two attachments keep unique IDs, a neutral group heading and independent deletion controls in all three editors',async({page,playwright})=>{
 test.setTimeout(180000);
 page.on('dialog',d=>d.accept());const admin=await session(playwright),records=[];const errors=[];page.on('pageerror',error=>errors.push(error.message));
 const pdf=Buffer.from('%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 100 100]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF\n');
 try{
  const customer=await create(admin.api,admin.csrf,'customers',payload('customers'));records.push(['customers',customer.id]);
  const refs={customer:customer.id};const tender=await create(admin.api,admin.csrf,'tenders',payload('tenders',refs));records.push(['tenders',tender.id]);refs.tender=tender.id;
  await loginPage(page);
  for(const section of ['contracts','bank_guarantees','commercial_offers']){
   const data=payload(section,refs),form=new FormData();
   for(const [key,value]of Object.entries({...data,csrf_token:admin.csrf}))form.append(key,value);
   for(let index=1;index<=2;index++)form.append('files[]',new Blob([pdf],{type:'application/pdf'}),`LongUnbrokenDocumentNameForAccessibleWrappingAndSeparateDeletionControl_${index}.pdf`);
   const response=await admin.api.post(`/${section}/create.php`,{multipart:form,maxRedirects:0});expect(response.status()).toBe(303);
   const stored=db(`SELECT id,dokumenty FROM ${section} WHERE ${keys[section]}=?`,[data[keys[section]]]).rows[0];records.push([section,stored.id]);expect(JSON.parse(stored.dokumenty)).toHaveLength(2);
   for(const width of [320,1280]){
    await page.setViewportSize({width,height:900});await page.goto(`/${section}/edit.php?id=${stored.id}`);
    const duplicateIds=await page.locator('[id]').evaluateAll(nodes=>{const seen=new Set(),duplicates=[];for(const node of nodes){if(seen.has(node.id))duplicates.push(node.id);seen.add(node.id);}return duplicates;});expect(duplicateIds,section).toEqual([]);
    const heading=page.locator('#existing-files-heading'),list=page.locator('.attached-files-list'),rows=list.locator('.file-item'),checks=rows.locator('input[type=checkbox]');
    await expect(rows).toHaveCount(2);expect(await heading.evaluate(node=>node.tagName)).toBe('DIV');await expect(heading).not.toHaveAttribute('for',/.+/);await expect(list).toHaveAttribute('aria-labelledby','existing-files-heading');
    await heading.click();await expect(checks.nth(0)).not.toBeChecked();await expect(checks.nth(1)).not.toBeChecked();
    await rows.nth(1).locator('.custom-checkbox').click();await expect(checks.nth(1)).toBeChecked();await expect(checks.nth(0)).not.toBeChecked();await expect(rows.nth(1)).toHaveClass(/marked-for-deletion/);await expect(rows.nth(0)).not.toHaveClass(/marked-for-deletion/);
    await rows.nth(0).locator('.custom-checkbox').click();await expect(checks.nth(0)).toBeChecked();await expect(checks.nth(1)).toBeChecked();
    await rows.nth(1).locator('.custom-checkbox').click();await expect(checks.nth(1)).not.toBeChecked();await expect(checks.nth(0)).toBeChecked();
    expect(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),`${section}/${width}: long filenames`).toBe(true);
   }
   expect(db(`SELECT dokumenty FROM ${section} WHERE id=?`,[stored.id]).rows[0].dokumenty).toBe(stored.dokumenty);
  }
  expect(errors).toEqual([]);
 }finally{
  for(const [section,id]of [...records].reverse())expect((await archiveRecord(admin.api,admin.csrf,section,id)).status(),`archive ${section}`).toBe(303);purgeFixtures(records);
  await admin.api.dispose();
 }
});
