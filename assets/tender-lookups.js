document.addEventListener('DOMContentLoaded', () => {
  function bindLookup(buttonId, inputId, resultId, hiddenId, endpoint, label) {
    const button=document.getElementById(buttonId), input=document.getElementById(inputId), result=document.getElementById(resultId), hidden=document.getElementById(hiddenId);
    if (!button || !input || !result || !hidden) return;
    button.type='button'; let controller;
    input.addEventListener('input',()=>{hidden.value='';result.replaceChildren();controller?.abort();});
    const show = text => { const message=document.createElement('p');message.textContent=text;result.replaceChildren(message); };
    const choose = item => { hidden.value=item.id;input.value=label(item);show('Выбрано: '+label(item)); };
    button.addEventListener('click',async()=>{
      const query=input.value.trim(); hidden.value='';
      if(query.length<2){show('Введите не менее двух символов.');return;}
      controller?.abort();controller=new AbortController();button.disabled=true;show('Поиск…');
      try{
        const response=await fetch(endpoint+'?q='+encodeURIComponent(query),{credentials:'same-origin',signal:controller.signal});
        if(!response.ok)throw new Error('Search failed');
        const data=await response.json();if(input.value.trim()!==query)return;
        if(!Array.isArray(data)||!data.length){show('Ничего не найдено.');return;}
        if(data.length===1){choose(data[0]);return;}
        const list=document.createElement('ul');list.className='lookup-results';
        for(const item of data){const li=document.createElement('li'),option=document.createElement('button');option.type='button';option.textContent=label(item);option.addEventListener('click',()=>choose(item));li.append(option);list.append(li);}
        result.replaceChildren(list);
      }catch(error){if(error.name!=='AbortError')show('Не удалось выполнить поиск. Повторите попытку.');}
      finally{button.disabled=false;}
    });
    input.addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();button.click();}});
  }
  bindLookup('btnSearchCustomer','customer_query','search_result','customers_id','search_customers.php',item=>item.inn+' — '+item.name);
  bindLookup('btnSearchPlatform','platform_query','platform_result','torgovaya_ploshchadka_id','search_platforms.php',item=>item.name);
});
