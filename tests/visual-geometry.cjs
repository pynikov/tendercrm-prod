/** Browser-side semantic layout assertions. No application mutations or copied CSS. */
function geometryAudit(){
 const failures=[];const tableLayouts=[];const counts={tables:0,atomicValues:0,badges:0,actionGroups:0,controls:0,formRows:0,textNodes:0};
 const visible=el=>el.getClientRects().length&&getComputedStyle(el).visibility!=='hidden'&&!el.closest('[hidden],.sr-only');
 const rect=el=>{const r=el.getBoundingClientRect();return {x:r.x,y:r.y,width:r.width,height:r.height,right:r.right,bottom:r.bottom};};
 const selector=el=>{
  if(el.id)return '#'+CSS.escape(el.id);
  const parts=[];for(let p=el;p&&p!==document.body&&parts.length<5;p=p.parentElement){let v=p.tagName.toLowerCase();
   if(p.classList.length)v+='.'+[...p.classList].slice(0,3).map(x=>CSS.escape(x)).join('.');
   if(p.parentElement)v+=`:nth-child(${[...p.parentElement.children].indexOf(p)+1})`;parts.unshift(v);
  }return parts.join(' > ');
 };
 const fail=(rule,el,detail={})=>{if(failures.length<150)failures.push({rule,selector:selector(el),rect:rect(el),...detail});};
 const lineCount=el=>{
  const walker=document.createTreeWalker(el,NodeFilter.SHOW_TEXT);const tops=[];let node;
  while(node=walker.nextNode())if(node.textContent.trim()&&visible(node.parentElement)){
   const range=document.createRange();range.selectNodeContents(node);
   for(const r of range.getClientRects())if(r.width>.3&&r.height>2&&!tops.some(t=>Math.abs(t-r.y)<6))tops.push(r.y);
  }return tops.length;
 };
 const ids=new Map();for(const el of document.querySelectorAll('[id]'))if(el.id){if(ids.has(el.id))fail('duplicate-html-id',el,{id:el.id});else ids.set(el.id,el);}
 const header=document.querySelector('.main-header');
 if(header&&visible(header)){
  const toggle=header.querySelector('.nav-toggle');const expanded=toggle&&visible(toggle)&&toggle.getAttribute('aria-expanded')==='true';
  const links=[...header.querySelectorAll('nav a,nav .nav-logout')].filter(visible);const centers=[];
  for(const link of links){const b=rect(link),center=b.y+b.height/2;if(!centers.some(y=>Math.abs(y-center)<8))centers.push(center);}
  counts.navigationRows=centers.length;
  if(!expanded&&links.length>=6&&centers.length>3)fail('navigation-unexpected-vertical-stack',header,{visibleLinks:links.length,rows:centers.length,height:rect(header).height});
  if(!expanded&&rect(header).height>240)fail('persistent-header-too-tall',header,{height:rect(header).height});
 }
 if(document.documentElement.scrollWidth>innerWidth+1){
  const offenders=[...document.querySelectorAll('body *')].filter(el=>visible(el)&&!['SCRIPT','STYLE'].includes(el.tagName)).map(el=>({el,box:rect(el)})).filter(({box})=>box.right>innerWidth+1||box.x<-1).sort((a,b)=>a.box.width-b.box.width).slice(0,12).map(({el,box})=>({selector:selector(el),...box}));
  fail('document-horizontal-overflow',document.documentElement,{scrollWidth:document.documentElement.scrollWidth,viewport:innerWidth,offenders});
 }
 const tables=[...document.querySelectorAll('main table,.content table,.print-table-scroll table')].filter(t=>visible(t)&&!t.closest('.dashboard-chart'));
 const auditedTableAncestors=new Set();
 for(const table of tables){
  counts.tables++;
  const wrapper=table.closest('.table-region,.table-scroll,.table-responsive,.print-table-scroll,.crm-table-shell,[role=region]');
  const r=rect(table);
  if(r.right>innerWidth+1||r.x<-1)fail('table-outside-viewport',table);
  if(table.scrollWidth>table.clientWidth+2)fail('nested-table-horizontal-overflow',table,{scrollWidth:table.scrollWidth,clientWidth:table.clientWidth});
  if(wrapper){
   const w=rect(wrapper);
   if(w.x<-1||w.right>innerWidth+1)fail('scroll-region-outside-viewport',wrapper);
   if(wrapper.scrollWidth>wrapper.clientWidth+2)fail('nested-table-horizontal-overflow',wrapper,{scrollWidth:wrapper.scrollWidth,clientWidth:wrapper.clientWidth});
   if(wrapper.scrollHeight>wrapper.clientHeight+2)fail('nested-table-vertical-overflow',wrapper,{scrollHeight:wrapper.scrollHeight,clientHeight:wrapper.clientHeight});
  }
  // A section can clip a table or its sibling instructions while the table's
  // own wrapper and the document width still look healthy. Audit shared
  // ancestors once; normal page/main vertical scrolling is not a table defect.
  for(let ancestor=wrapper?.parentElement||table.parentElement;ancestor&&ancestor!==document.body;ancestor=ancestor.parentElement){
   if(!auditedTableAncestors.has(ancestor)){
    auditedTableAncestors.add(ancestor);const style=getComputedStyle(ancestor);
    if(['hidden','auto','scroll'].includes(style.overflowX)&&ancestor.scrollWidth>ancestor.clientWidth+2)fail('table-section-horizontal-overflow',ancestor,{scrollWidth:ancestor.scrollWidth,clientWidth:ancestor.clientWidth});
    if(ancestor.tagName!=='MAIN'&&['auto','scroll'].includes(style.overflowY)&&ancestor.scrollHeight>ancestor.clientHeight+2)fail('table-section-vertical-overflow',ancestor,{scrollHeight:ancestor.scrollHeight,clientHeight:ancestor.clientHeight});
   }
   if(ancestor.tagName==='MAIN')break;
  }
  const headings=[...table.querySelectorAll('thead tr:first-child th')];
  const firstDataRow=[...table.querySelectorAll('tbody tr')].find(row=>[...row.cells].some(cell=>cell.colSpan===1));
  if(firstDataRow)tableLayouts.push({module:table.dataset.module||null,native:getComputedStyle(firstDataRow).display==='table-row',width:r.width,columns:[...firstDataRow.cells].map((cell,index)=>({heading:headings[index]?.textContent.trim()||cell.dataset.label||'',width:rect(cell).width,contentWidth:rect(cell).width-parseFloat(getComputedStyle(cell).paddingLeft||0)-parseFloat(getComputedStyle(cell).paddingRight||0)}))});
  for(const heading of headings)if(visible(heading)){
   if(heading.classList.contains('col-index')&&lineCount(heading)>1)fail('index-heading-wrapped',heading);
   const walker=document.createTreeWalker(heading,NodeFilter.SHOW_TEXT);let node;
   while(node=walker.nextNode())for(const match of node.textContent.matchAll(/[А-Яа-яЁёA-Za-z]{3,24}/g)){
    const word=document.createRange();word.setStart(node,match.index);word.setEnd(node,match.index+match[0].length);const tops=[];
    for(const b of word.getClientRects())if(b.width>1&&!tops.some(y=>Math.abs(y-b.y)<6))tops.push(b.y);
    if(tops.length>1){fail('table-heading-word-split',heading,{wordLength:match[0].length,lines:tops.length});break;}
   }
  }
  for(const row of table.querySelectorAll('tbody tr')){
   const cells=[...row.children].filter(c=>['TD','TH'].includes(c.tagName));
   for(let index=0;index<cells.length;index++){
    const cell=cells[index];
    if(!visible(cell)){fail('table-field-hidden',cell,{column:index+1});continue;}
    if(cell.colSpan>1)continue;
    if(table.classList.contains('crm-table')&&['block','grid','flex'].includes(getComputedStyle(cell).display)&&!cell.matches('.col-actions,.actions-cell,.dict-actions-cell')){
     const label=cell.getAttribute('data-label');
     const pseudo=getComputedStyle(cell,'::before');
     if(!label?.trim()||pseudo.display==='none'||['none','normal','""'].includes(pseudo.content))fail('adaptive-card-field-without-visible-label',cell,{column:index+1});
    }
    const header=headings[index]?.textContent.trim()||'';
    const text=cell.textContent.trim();const c=rect(cell);
    const isAtomic=cell.matches('.col-date,.col-money,.col-id,.col-index')||/^(?:\d{1,20}|\d{2}\.\d{2}\.\d{4}(?:\s+\d{2}:\d{2})?|[\d\s\u00a0]+[,.]\d{2}\s*₽)$/.test(text)||/^(?:ИНН|ОГРН|Реестровый номер|Номер процедуры|№ процедуры)$/.test(header);
    if(isAtomic&&text&&text!=='—'&&text!=='-'){
     counts.atomicValues++;const lines=lineCount(cell);
     if(lines>1)fail('atomic-date-money-id-wrapped',cell,{column:index+1,header,lines});
    }
    const actionCell=cell.matches('.actions-cell,.col-actions,.dict-actions-cell')||/Действия/.test(header);
    if(actionCell){
     const controls=[...cell.querySelectorAll('a,button,input[type=submit]')].filter(visible);
     if(controls.length){
      counts.actionGroups++;const boxes=controls.map(rect);const centers=boxes.map(b=>b.y+b.height/2);
      const nativeDesktop=innerWidth>1100&&getComputedStyle(row).display==='table-row';
      const compactSettings=innerWidth>1100&&cell.tagName==='TD'&&getComputedStyle(cell).display==='table-cell'&&Boolean(cell.closest('.settings-workspace'));
      if(nativeDesktop){
       // Desktop tables use a compact horizontal 32px action row.
       if(c.width>132.5)fail('table-actions-column-too-wide',cell,{width:c.width,maximum:132});
       if(Math.max(...centers)-Math.min(...centers)>2)fail('table-actions-row-misaligned',cell,{centers});
       if(boxes.some((b,n)=>n>0&&b.x<=boxes[n-1].x+1))fail('table-actions-not-horizontal',cell);
       const gaps=boxes.slice(1).map((b,n)=>b.x-boxes[n].right);
       if(gaps.some(gap=>gap<4-0.5||gap>12+0.5))fail('table-actions-gap-size',cell,{gaps,minimum:4,maximum:12});
       if(gaps.length>1&&Math.max(...gaps)-Math.min(...gaps)>2)fail('table-actions-unequal-gaps',cell,{gaps});
      }else if(Math.max(...centers)-Math.min(...centers)>3){
       // Labelled record cards retain a usable horizontal action group.
       fail('card-actions-not-one-line',cell,{heights:boxes.map(b=>b.height),centers});
      }
      if(Math.max(...boxes.map(b=>b.height))-Math.min(...boxes.map(b=>b.height))>2)fail('row-actions-unequal-heights',cell,{heights:boxes.map(b=>b.height)});
      for(let n=0;n<controls.length;n++){
       const button=controls[n];const b=boxes[n];
       if(b.x<c.x-1.5||b.right>c.right+1.5||b.y<c.y-1.5||b.bottom>c.bottom+1.5)fail('row-action-outside-own-cell',button);
       const iconOnly=button.matches('.ui-btn--icon,.btn-icon-dict')||!button.textContent.trim();
       const expected=iconOnly?(innerWidth<=700?44:(nativeDesktop?32:40)):44;
       if(Math.abs(b.height-expected)>1.5||(iconOnly&&Math.abs(b.width-expected)>1.5))fail('row-action-size',button,{expected,width:b.width,height:b.height});
       if(!button.getAttribute('aria-label')&&!button.textContent.trim())fail('icon-action-without-name',button);
       for(let m=n+1;m<boxes.length;m++)if(b.right>boxes[m].x+1&&b.x<boxes[m].right-1&&b.bottom>boxes[m].y+1&&b.y<boxes[m].bottom-1)fail('row-actions-overlap',cell);
      }
     }
    }
    // Every value must be readable without a nested table scrollbar or clip.
    const walker=document.createTreeWalker(cell,NodeFilter.SHOW_TEXT);let node;
    while(node=walker.nextNode()){
     const parent=node.parentElement;if(!node.textContent.trim()||!visible(parent))continue;counts.textNodes++;
     if(table.classList.contains('crm-table')&&cell.matches('.col-phone,.col-email')){
      const fontSize=parseFloat(getComputedStyle(parent).fontSize);
      if(fontSize<12)fail('table-contact-text-too-small',parent,{column:index+1,header,fontSize,minimum:12});
     }
     const range=document.createRange();range.selectNodeContents(node);
     const ranges=[...range.getClientRects()].filter(b=>b.width>.3&&b.height>2);
     if(ranges.some(b=>b.x<c.x-1.5||b.right>c.right+1.5||b.y<c.y-1.5||b.bottom>c.bottom+1.5))fail('table-text-outside-own-cell',parent,{column:index+1,header});
     for(let ancestor=parent;ancestor&&ancestor!==cell;ancestor=ancestor.parentElement){
      const style=getComputedStyle(ancestor);
      if(['hidden','clip'].includes(style.overflowX)||['hidden','clip'].includes(style.overflowY)){
       const a=rect(ancestor);
       if(ranges.some(b=>b.x<a.x-1||b.right>a.right+1||b.y<a.y-1||b.bottom>a.bottom+1))fail('table-text-clipped',ancestor,{column:index+1,header});
      }
     }
     // Natural prose should wrap between words; a deliberate long unbroken
     // fixture token may break for confinement and is handled by the cell gate.
     if(!isAtomic&&!actionCell&&!parent.closest('.col-documents,.documents-col,.col-email,.email-link')&&!/\S+@\S+|https?:\/\//.test(node.textContent)){
      for(const match of node.textContent.matchAll(/[А-Яа-яЁёA-Za-z]{6,22}/g)){
       const before=node.textContent[match.index-1],after=node.textContent[match.index+match[0].length];
       if((before&&/[А-Яа-яЁёA-Za-z_@/]/.test(before))||(after&&/[А-Яа-яЁёA-Za-z_@/]/.test(after)))continue;
       const word=document.createRange();word.setStart(node,match.index);word.setEnd(node,match.index+match[0].length);
       const tops=[];for(const b of word.getClientRects())if(b.width>1&&!tops.some(y=>Math.abs(y-b.y)<6))tops.push(b.y);
       if(tops.length>1){fail('ordinary-prose-word-split',parent,{column:index+1,header,wordLength:match[0].length,lines:tops.length});break;}
      }
     }
    }
   }
  }
  for(const link of table.querySelectorAll('.col-url a'))if(visible(link)&&/^(?:🔗\uFE0F?\s*)?Открыть$/u.test(link.textContent.trim().replace(/\s+/g,' '))){
   const lines=lineCount(link);if(lines>1)fail('short-table-link-wrapped',link,{lines});
  }
  for(const badge of table.querySelectorAll('.status-badge,.price-badge,.date-badge,.type-badge,.user-status,.result-badge,.result-badge-win,.result-badge-lose,.result-badge-cancelled,.col-status>span'))if(visible(badge)){
   // Commercial-offer type/result are free-text fields, despite their legacy
   // badge classes. Natural multiline prose is valid; the cell/range clipping
   // and ordinary-word fragmentation assertions above still apply to them.
   if(table.dataset.module==='commercial_offers'&&badge.matches('.tip-badge,.rezultat-badge'))continue;
   // Tender classification may wrap at word boundaries; IDs/statuses remain atomic.
   if(table.dataset.module==='tenders'&&badge.matches('.col-title:nth-child(5) > .type-badge'))continue;
   counts.badges++;const lines=lineCount(badge);if(lines>1)fail('semantic-badge-wrapped',badge,{lines});
  }
 }
 const fields=[...document.querySelectorAll('main input:not([type=hidden]):not([type=checkbox]):not([type=radio]):not([type=file]),main select,.content input:not([type=hidden]):not([type=checkbox]):not([type=radio]):not([type=file]),.content select')].filter(visible);
 for(const field of new Set(fields)){
  counts.controls++;const b=rect(field),style=getComputedStyle(field);
  if(field.tagName==='INPUT'&&['submit','button'].includes(field.type))continue;
  if(field.tagName==='SELECT'&&field.multiple)continue;
  if(Math.abs(b.height-44)>1.5)fail('single-line-control-height',field,{height:b.height,expected:44,name:field.name});
  if(/Times|Georgia|(^|,)\s*serif/.test(style.fontFamily))fail('legacy-serif-control-font',field,{fontFamily:style.fontFamily});
  const row=field.closest('.form-row,.form-group,.filter-group');const label=field.labels?.[0];
  if(row&&label&&visible(label)&&!label.contains(field)){
   counts.formRows++;const l=rect(label),f=rect(field);
   if(l.x<f.right-1&&l.right>f.x+1&&l.y<f.bottom-1&&l.bottom>f.y+1)fail('form-label-control-overlap',field,{label:selector(label)});
   const sideBySide=l.right<=f.x+3&&l.y<f.bottom&&l.bottom>f.y;
   if(sideBySide&&Math.abs(l.y+l.height/2-f.y-f.height/2)>3)fail('form-row-not-center-aligned',field,{label:selector(label),labelCenter:l.y+l.height/2,controlCenter:f.y+f.height/2});
   if(!sideBySide&&l.y<f.y&&l.bottom>f.y+2)fail('stacked-label-over-control',field,{label:selector(label)});
  }
 }
 for(const label of document.querySelectorAll('main label,.content label'))if(visible(label)&&/Times|Georgia|(^|,)\s*serif/.test(getComputedStyle(label).fontFamily))fail('legacy-serif-label-font',label,{fontFamily:getComputedStyle(label).fontFamily});
 const formActions=[...document.querySelectorAll('.form-actions')].filter(visible);
 for(const group of formActions){const controls=[...group.querySelectorAll('button,a,input[type=submit]')].filter(visible);for(const c of controls)if(Math.abs(rect(c).height-44)>1.5)fail('form-action-height',c,{expected:44,height:rect(c).height});}
 // The old checks accepted a 200px input stranded inside a 760px field.
 // Measure the actual allocated column, including legitimate inline siblings.
 for(const field of document.querySelectorAll('.form-container input:not([type=hidden]):not([type=checkbox]):not([type=radio]),.form-container select,.form-container textarea,.user-form-container input:not([type=hidden]):not([type=checkbox]):not([type=radio]),.user-form-container select,.user-form-container textarea')){
  if(!visible(field)||['submit','button'].includes(field.type))continue;
  const container=field.closest('.form-field,.form-group');if(!container)continue;
  const parent=field.parentElement;if(!parent||parent===container.closest('form'))continue;
  const p=rect(parent),f=rect(field),s=getComputedStyle(parent);
  let expected=p.width-parseFloat(s.paddingLeft||0)-parseFloat(s.paddingRight||0)-parseFloat(s.borderLeftWidth||0)-parseFloat(s.borderRightWidth||0);
  const siblings=[...parent.children].filter(el=>el!==field&&visible(el)&&!['absolute','fixed'].includes(getComputedStyle(el).position)&&el.tagName!=='LABEL'&&rect(el).y<f.bottom-1&&rect(el).bottom>f.y+1);
  const rowSiblings=[...parent.children].filter(el=>el!==field&&visible(el)&&!['absolute','fixed'].includes(getComputedStyle(el).position)&&el.tagName==='LABEL'&&['flex','inline-flex'].includes(s.display)&&rect(el).y<f.bottom-1&&rect(el).bottom>f.y+1);
  const reserved=[...new Set([...siblings,...rowSiblings])];
  if(['flex','inline-flex'].includes(s.display)&&reserved.length)expected-=reserved.reduce((n,el)=>n+rect(el).width,0)+reserved.length*(parseFloat(s.columnGap)||0);
  if(expected>120&&Math.abs(f.width-expected)>3)fail('form-control-does-not-fill-column',field,{expectedWidth:expected,actualWidth:f.width,name:field.name,parent:selector(parent)});
 }
 // CSS must not reveal dictionary controls or names marked hidden by the editor.
 for(const hidden of document.querySelectorAll('.dict-table [hidden]'))if(hidden.getClientRects().length&&getComputedStyle(hidden).display!=='none')fail('dictionary-hidden-content-visible',hidden);
 const luminance=rgb=>{const values=rgb.slice(0,3).map(v=>{v/=255;return v<=.04045?v/12.92:((v+.055)/1.055)**2.4;});return values[0]*.2126+values[1]*.7152+values[2]*.0722;};
 for(const badge of document.querySelectorAll('.storage-table .size-badge'))if(visible(badge)){
  const style=getComputedStyle(badge),fg=style.color.match(/[\d.]+/g)?.map(Number),bg=style.backgroundColor.match(/[\d.]+/g)?.map(Number);
  if(fg?.length>=3&&bg?.length>=3&&(bg.length===3||bg[3]===1)){const a=luminance(fg),b=luminance(bg),contrast=(Math.max(a,b)+.05)/(Math.min(a,b)+.05);if(contrast<4.5)fail('storage-size-badge-contrast',badge,{contrast});}
 }
 // A clipped note can leave the document width unchanged: inspect its own text.
 for(const note of document.querySelectorAll('.premium-note-box,.responsible-person-note'))if(visible(note)){
  if(note.scrollWidth>note.clientWidth+1)fail('note-horizontal-overflow',note,{scrollWidth:note.scrollWidth,clientWidth:note.clientWidth});
  const bounds=rect(note),walker=document.createTreeWalker(note,NodeFilter.SHOW_TEXT);let node;
  while(node=walker.nextNode())if(node.textContent.trim()){
   const range=document.createRange();range.selectNodeContents(node);
   if([...range.getClientRects()].some(r=>r.left<bounds.x-1||r.right>bounds.right+1))fail('note-text-clipped',note);
  }
 }
 return {theme:document.body.classList.contains('theme-minimal')?'minimal':'default',viewport:innerWidth,documentWidth:document.documentElement.scrollWidth,counts,tableLayouts,failures};
}
module.exports={geometryAudit};
