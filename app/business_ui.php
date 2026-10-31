<?php
/** Shared business presentation. Mutations, permissions and validation stay in core. */
require_once __DIR__.'/business_helpers.php';

function business_ui_escape($value): string { return htmlspecialchars((string)($value??''), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function business_ui_scope(string $section,string $alias): array {
    $where=[$alias.'.archived_at IS '.((($_GET['archived']??'')==='1')?'NOT ':'').'NULL'];$params=[];
    if($section==='tenders'&&($_GET['open_only']??'')==='1')$where[]=business_open_tender_predicate($alias);
    if(in_array($_GET['state']??'', ['draft','active'],true)){$where[]=$alias.'.record_state = :ui_state';$params[':ui_state']=$_GET['state'];}
    $allowed=['tenders'=>['data_okonchaniya_podachi_zayavok','data_provedeniya_procedury_predlozheniy','data_podvedeniya_itogov','actual_result_date'],'customers'=>['created_at'],'executors'=>['created_at'],'responsible_persons'=>['created_at'],'contracts'=>['data_nachala','data_okonchaniya'],'bank_guarantees'=>['data_vidachi','srok_okonchaniya'],'commercial_offers'=>['data_otpravki','data_otveta']];
    $field=$_GET['date_field']??'';
    if($field!==''&&!in_array($field,array_merge($allowed[$section]??[],['created_at']),true))app_error_page(400,'Некорректное поле периода.','/'.$section.'/index.php');
    if($field!=='')foreach(['date_from'=>'>=','date_to'=>'<'] as $key=>$operator){$value=$_GET[$key]??'';if($value==='')continue;$date=DateTimeImmutable::createFromFormat('!Y-m-d',$value);if(!$date||$date->format('Y-m-d')!==$value)app_error_page(400,'Некорректная дата периода.','/'.$section.'/index.php');if($key==='date_to')$date=$date->modify('+1 day');$where[]=$alias.'.'.$field.' '.$operator.' :ui_'.$key;$params[':ui_'.$key]=$date->format('Y-m-d');}
    foreach(['contracts'=>['tender_id','commercial_offer_id'],'commercial_offers'=>['tender_id'],'bank_guarantees'=>['tender_id','contract_id']][$section]??[] as $relation){if(!isset($_GET[$relation])||$_GET[$relation]==='')continue;$id=filter_var($_GET[$relation],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$id)app_error_page(400,'Некорректный номер связанной записи.','/'.$section.'/index.php');$where[]=$alias.'.'.$relation.' = :ui_'.$relation;$params[':ui_'.$relation]=$id;}
    return [$where,$params];
}
function business_ui_prefill(PDO $pdo,string $section): array {
    try{return business_workflow_prefill($pdo,$section,$_GET);}catch(BusinessValidationException $e){http_response_code(422);return ['_prefill_errors'=>$e->fields];}
}
function business_ui_return(string $section): string {
    $candidate=$_POST['return_to']??$_GET['return_to']??null;
    if ($candidate===null && basename((string)($_SERVER['SCRIPT_NAME']??''))==='index.php') $candidate=(string)($_SERVER['REQUEST_URI']??'');
    return business_return_url($section,$candidate);
}
function business_ui_url(string $section,string $page='card',?int $id=null,?string $returnTo=null,array $extra=[]): string {
    $query=$extra;
    if($id!==null)$query['id']=$id;
    $query['return_to']=$returnTo??business_ui_return($section);
    return '/'.$section.'/'.$page.'.php?'.http_build_query($query);
}
function business_ui_form(string $section,array $record=[]): void {
    $return=business_ui_return($section);
    echo '<input type="hidden" name="return_to" value="'.business_ui_escape($return).'">';
    if(isset($record['id']))echo '<input type="hidden" name="_revision" value="'.(int)($record['revision']??1).'">';
    echo '<input type="hidden" name="_business_section" value="'.business_ui_escape($section).'">';
    $metadata=business_form_metadata($section,$record);
    echo '<input type="hidden" data-business-identity value="'.business_ui_escape($metadata['identity_field']).'">';
    echo '<p class="business-unsaved" data-business-unsaved hidden role="status">Есть несохранённые изменения.</p>';
    if(isset($record['_prefill_errors']))business_form_feedback($record['_prefill_errors']);
    if(($_SERVER['REQUEST_METHOD']??'GET')==='GET'&&$record){
        global $pdo;
        $values=$record;
        $customerId=$record['customer_id']??$record['customers_id']??null;
        if($customerId){$q=$pdo->prepare('SELECT inn,polnoe_naimenovanie FROM customers WHERE id=?');$q->execute([(int)$customerId]);if($customer=$q->fetch(PDO::FETCH_ASSOC))foreach(['customer_search','customer-input','customer_query'] as $input)$values['@'.$input]=trim((string)$customer['inn'].' · '.$customer['polnoe_naimenovanie'],' ·');}
        if(!empty($record['tender_id'])){$q=$pdo->prepare('SELECT nomer_procedury FROM tenders WHERE id=?');$q->execute([(int)$record['tender_id']]);$values['@tender-input']=$q->fetchColumn()?:'';}
        echo '<script>document.addEventListener("DOMContentLoaded",()=>{const values='.json_encode($values,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE).';const form=document.querySelector("form [name=_business_section]")?.form;if(!form)return;for(const [name,value]of Object.entries(values)){const field=name.startsWith("@")?document.getElementById(name.slice(1)):form.elements.namedItem(name);if(field&&!["file","password"].includes(field.type)){if(field.type==="checkbox")field.checked=Boolean(value);else field.value=value??"";}}});</script>';
    }
}
function business_ui_draft_button(): void { echo '<button class="ui-btn ui-btn--secondary" type="submit" name="_save_draft" value="1" formnovalidate>Сохранить черновик</button>'; }
function business_ui_record_badges(array $record): void {
    if(($record['record_state']??'active')==='draft')echo '<span class="status-badge draft-badge">Черновик</span>';
    if(!empty($record['archived_at']))echo '<span class="status-badge archive-badge">В архиве</span>';
}
function business_ui_actions(string $section,array $record,bool $includeView=true): void {
    $id=(int)$record['id'];$back=business_ui_return($section);
    echo '<div class="row-actions">';
    if($includeView)echo '<a class="ui-btn ui-btn--icon" href="'.business_ui_escape(business_ui_url($section,'card',$id,$back)).'" aria-label="Открыть карточку" title="Открыть карточку">'.ui_icon('view').'</a>';
    if(empty($record['archived_at'])&&hasFormAccess($section))echo '<a class="ui-btn ui-btn--icon" href="'.business_ui_escape(business_ui_url($section,'edit',$id,$back)).'" aria-label="Редактировать" title="Редактировать">'.ui_icon('edit').'</a>';
    if(hasAction($section,'delete')){
        $archived=!empty($record['archived_at']);
        echo '<form class="inline-form" method="post" action="'.($archived?'/archive.php':'/'.$section.'/delete.php').'" onsubmit="return confirm(this.dataset.businessConfirm)" data-business-confirm="'.($archived?'Вернуть запись из архива?':'Перенести запись в архив? Данные и документы сохранятся.').'">'.csrf_field();
        foreach(['section'=>$section,'id'=>$id,'_revision'=>(int)($record['revision']??1),'return_to'=>$back]+($archived?['action'=>'restore']:[]) as $name=>$value)echo '<input type="hidden" name="'.business_ui_escape($name).'" value="'.business_ui_escape($value).'">';
        echo '<button type="submit" class="ui-btn ui-btn--icon" aria-label="'.($archived?'Восстановить из архива':'Перенести в архив').'" title="'.($archived?'Восстановить из архива':'Перенести в архив').'">'.ui_icon($archived?'restore':'archive').'</button></form>';
    }
    echo '</div>';
}
function business_ui_list_heading(string $section): void {
    $archived=($_GET['archived']??'')==='1';$query=paginationQuery(['archived'=>$archived?'0':'1','page'=>1]);
    echo '<div class="registry-view-switch"><a class="ui-btn" href="?'.business_ui_escape(http_build_query($query)).'">'.($archived?'Действующие записи':'Архив записей').'</a>';
    if($archived)echo '<p role="status">Показан архив. Записи и документы сохранены; восстановление доступно при наличии права.</p>';
    echo '<form method="get" class="registry-state-filter">';
    foreach($_GET as $name=>$value)if(is_string($value)&&!in_array($name,['state','page','return_to'],true))echo '<input type="hidden" name="'.business_ui_escape($name).'" value="'.business_ui_escape($value).'">';
    echo '<label for="registry-state">Состояние</label><select name="state" id="registry-state"><option value="">Все состояния</option><option value="active"'.(($_GET['state']??'')==='active'?' selected':'').'>Рабочие записи</option><option value="draft"'.(($_GET['state']??'')==='draft'?' selected':'').'>Черновики</option></select><button class="ui-btn" type="submit">Показать</button></form></div>';
    $applied=[];foreach($_GET as $name=>$value)if(is_string($value)&&$value!==''&&!in_array($name,['page','per_page','archived','show_all_months','state','return_to'],true)&&!str_starts_with($name,'sort'))$applied[]=$value;
    if($applied)echo '<p class="registry-applied" role="status">Применены условия: '.business_ui_escape(implode(' · ',$applied)).'. <a href="/'.$section.'/index.php'.($archived?'?archived=1':'').'">Сбросить фильтры</a></p>';
}
function business_ui_filter_context(): void {
    foreach(['date_field','date_from','date_to','deadline_bucket','state','open_only','tender_id','commercial_offer_id','contract_id'] as $name)if(isset($_GET[$name])&&is_string($_GET[$name]))echo '<input type="hidden" name="'.$name.'" value="'.business_ui_escape($_GET[$name]).'">';
}
function business_ui_empty(string $section,int $total): void {
    if($total>0)return;
    $filters=array_filter($_GET,static fn($v,$k)=>is_string($v)&&$v!==''&&!in_array($k,['page','per_page','archived','show_all_months','return_to'],true)&&!str_starts_with($k,'sort'),ARRAY_FILTER_USE_BOTH);
    echo '<section class="empty-state" role="status"><h2>'.($filters?'По выбранным условиям ничего не найдено':'В этом списке пока нет записей').'</h2><p>'.($filters?'Измените условия или сбросьте фильтры.':'Добавьте запись, когда появятся необходимые сведения.').'</p>';
    if($filters)echo '<a class="ui-btn" href="/'.$section.'/index.php'.((($_GET['archived']??'')==='1')?'?archived=1':'').'">Сбросить фильтры</a>';
    elseif(hasFormAccess($section)&&($_GET['archived']??'')!=='1')echo '<a class="ui-btn ui-btn--primary" href="'.business_ui_escape(business_ui_url($section,'create')).'">Добавить запись</a>';
    echo '</section>';
}
function business_ui_labels(): array { return [
 'polnoe_naimenovanie'=>'Полное наименование','inn'=>'ИНН','ogrn'=>'ОГРН','yuridicheskiy_adres'=>'Юридический адрес','fio_rukovoditelya'=>'ФИО руководителя','dolzhnost'=>'Должность','telefon'=>'Телефон','email'=>'Email','primechanie'=>'Примечание',
 'fio_ispolnitelya'=>'ФИО сотрудника','dolzhnost_ispolnitelya'=>'Должность','status'=>'Статус сотрудника','fio_otvetstvennogo'=>'ФИО ответственного','customer_id'=>'Заказчик','customers_id'=>'Заказчик','executors_id'=>'Сотрудник',
 'predmet_dogovora'=>'Предмет договора','nomer_dogovora'=>'Номер договора','data_nachala'=>'Плановая дата начала','data_okonchaniya'=>'Плановая дата окончания','avtoprodlenie_dogovora'=>'Автопродление','stoimost_dogovora'=>'Стоимость договора',
 'reestr_nomer'=>'Реестровый номер','bank_garant'=>'Банк-гарант','razmer_garantii'=>'Размер гарантии','stoimost_garantii'=>'Стоимость гарантии','data_vidachi'=>'Дата выдачи','srok_okonchaniya'=>'Срок окончания','tender_id'=>'Тендер','contract_id'=>'Договор',
 'tema_predlozheniya'=>'Тема предложения','tip_predlozheniya'=>'Тип предложения','data_otpravki'=>'Дата отправки','data_otveta'=>'Плановая дата ответа','rezultat'=>'Результат','nomer_procedury'=>'Номер процедуры','obekt_zakupki'=>'Объект закупки','nachalnaya_cena_kontrakta'=>'Начальная цена без НДС','tip_zakupki'=>'Тип закупки','status_zayavki'=>'Статус заявки','sposob_opredeleniya_pobeditelya'=>'Способ определения победителя','data_okonchaniya_podachi_zayavok'=>'Окончание подачи заявок','data_provedeniya_procedury_predlozheniy'=>'Плановая дата процедуры','data_podvedeniya_itogov'=>'Плановая дата итогов','razmer_obespecheniya_zayavki'=>'Обеспечение заявки','razmer_obespecheniya_kontrakta'=>'Обеспечение контракта','torgovaya_ploshchadka_id'=>'Торговая площадка','ssylka_na_istochnik'=>'Источник',
 'award_price'=>'Итоговая цена','winner_name'=>'Победитель','actual_result_date'=>'Фактическая дата итогов','commercial_offer_id'=>'Предложение','guarantee_type'=>'Вид обеспечения','identifier_mode'=>'Режим реквизитов','country_code'=>'Страна','foreign_registration_number'=>'Иностранный регистрационный номер',
 'created_at'=>'Добавлено','updated_at'=>'Обновлено','revision'=>'Версия записи']; }
function business_ui_value(PDO $pdo,string $field,$value): string {
    if($value===null||$value==='')return '<span class="unknown-value">Не указано</span>';
    $relations=['customer_id'=>['customers','polnoe_naimenovanie'],'customers_id'=>['customers','polnoe_naimenovanie'],'executors_id'=>['executors','fio_ispolnitelya'],'tender_id'=>['tenders','nomer_procedury'],'contract_id'=>['contracts','nomer_dogovora'],'commercial_offer_id'=>['commercial_offers','tema_predlozheniya']];
    if(isset($relations[$field])){[$table,$label]=$relations[$field];$q=$pdo->prepare("SELECT id,`$label` AS label FROM `$table` WHERE id=?");$q->execute([(int)$value]);$r=$q->fetch(PDO::FETCH_ASSOC);$text=$r?((string)$r['label']?:'Запись №'.$r['id']):'Запись №'.(int)$value;return hasAction($table,'read')?'<a href="'.business_ui_escape(business_ui_url($table,'card',(int)$value)).'">'.business_ui_escape($text).'</a>':business_ui_escape($text);}
    if($field==='torgovaya_ploshchadka_id'){$q=$pdo->prepare('SELECT name FROM trade_platforms WHERE id=?');$q->execute([(int)$value]);return business_ui_escape($q->fetchColumn()?:'Не указано');}
    if(in_array($field,['stoimost_dogovora','razmer_garantii','stoimost_garantii','nachalnaya_cena_kontrakta','razmer_obespecheniya_zayavki','razmer_obespecheniya_kontrakta','award_price'],true)){
        $parts=explode('.',str_replace(',','.',(string)$value),2);$whole=preg_replace('/\B(?=(\d{3})+(?!\d))/',' ',$parts[0]);return business_ui_escape($whole.','.str_pad(substr($parts[1]??'',0,2),2,'0').' ₽');
    }
    if(preg_match('/^(?:data_|srok_okonchaniya$|actual_result_date$|created_at$|updated_at$)/',$field)){try{$date=new DateTimeImmutable((string)$value);return business_ui_escape($date->format(str_contains((string)$value,':')?'d.m.Y H:i':'d.m.Y'));}catch(Throwable $e){return business_ui_escape($value);}}
    if($field==='ssylka_na_istochnik'&&filter_var($value,FILTER_VALIDATE_URL)&&in_array(strtolower((string)parse_url($value,PHP_URL_SCHEME)),['http','https'],true))return '<a href="'.business_ui_escape($value).'" target="_blank" rel="noopener noreferrer">'.business_ui_escape($value).'</a>';
    if($field==='email'&&filter_var($value,FILTER_VALIDATE_EMAIL))return '<a href="mailto:'.business_ui_escape($value).'">'.business_ui_escape($value).'</a>';
    if($field==='telefon')return '<a href="tel:'.business_ui_escape(preg_replace('/[^+0-9]/','',(string)$value)).'">'.business_ui_escape($value).'</a>';
    $codes=['application'=>'Обеспечение заявки','performance'=>'Исполнение договора','warranty'=>'Гарантийные обязательства','other'=>'Другое','ru'=>'Российские реквизиты','unknown'=>'Реквизиты неизвестны','foreign'=>'Иностранная организация'];
    return nl2br(business_ui_escape($codes[(string)$value]??$value));
}
function business_ui_render_card(PDO $pdo,string $section,bool $print=false): void {
    global $baseUrl;
    $names=['tenders'=>'Тендер','customers'=>'Заказчик','executors'=>'Сотрудник','responsible_persons'=>'Ответственное лицо','contracts'=>'Договор','bank_guarantees'=>'Банковская гарантия','commercial_offers'=>'Коммерческое предложение'];
    $id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if(!$id)app_error_page(400,'Не указан корректный номер записи.','/'.$section.'/index.php');
    $q=$pdo->prepare("SELECT * FROM `$section` WHERE id=?");$q->execute([$id]);$record=$q->fetch(PDO::FETCH_ASSOC);
    if(!$record)app_error_page(404,'Запись не найдена. Возможно, ссылка устарела.','/'.$section.'/index.php');
    $pageHeading=$names[$section].' №'.$id;$pageTitle=$pageHeading.' — TenderCRM';$pageKey=$section.'_card';
    // Keep the shared header's menu-loop variables out of record rendering scope.
    $customHeading=(static function()use($pdo,$pageKey,$pageTitle){global $baseUrl;require dirname(__DIR__).'/header.php';return !empty($seoData['h1_heading'])?(string)$seoData['h1_heading']:null;})();
    if($customHeading!==null)$pageHeading=$customHeading;
    if($print)echo '<link rel="stylesheet" media="print" href="/assets/print.css?v='.business_ui_escape(ui_asset_version(dirname(__DIR__).'/assets/print.css')).'">';
    echo '<article class="business-card'.($print?' business-card--print':'').'"><header class="business-card-header"><div><h1>'.business_ui_escape($pageHeading).'</h1>';business_ui_record_badges($record);echo '</div><div class="business-card-actions"><a class="ui-btn" href="'.business_ui_escape(business_ui_return($section)).'">Вернуться к списку</a>';
    if($print)echo '<button class="ui-btn" type="button" onclick="window.print()">Печать</button>';
    else{echo '<a class="ui-btn" href="'.business_ui_escape(business_ui_url($section,'card_print',$id)).'" target="_blank">Печатная версия</a>';business_ui_actions($section,$record,false);}
    echo '<a class="ui-btn" href="/history.php?'.business_ui_escape(http_build_query(['section'=>$section,'id'=>$id,'return_to'=>business_ui_return($section)])).'">История изменений</a></div></header>';
    $labels=business_ui_labels();$workflowNames=array_column(business_form_metadata($section,$record)['fields'],'name');$fields=array_values(array_unique(array_merge(array_diff(business_fields($section),$workflowNames),['created_at','updated_at','revision'])));
    echo '<section class="business-card-section"><h2>Сведения о записи</h2><dl class="business-key-values">';
    foreach($fields as $field){if(preg_match('/password|parol|token|login_ispolnitelya/i',$field)||$field==='record_state'||!array_key_exists($field,$labels))continue;$labelId='business-label-'.$field;echo '<div data-field="'.business_ui_escape($field).'"><dt id="'.$labelId.'">'.business_ui_escape($labels[$field]).'</dt><dd aria-labelledby="'.$labelId.'"><div class="business-field-value">'.business_ui_value($pdo,$field,$record[$field]??null).'</div></dd></div>';}
    echo '</dl></section>';
    echo '<section class="business-card-section">';render_business_workflow_summary($section,$record);echo '</section>';
    $fileFields=$section==='tenders'?['tekhnicheskaya_dokumentatsiya'=>'Техническая документация','dokumenty_podachi'=>'Документы подачи','protokoly_podvedeniya_itogov'=>'Протоколы']:['dokumenty'=>'Документы'];
    if(in_array($section,['tenders','contracts','bank_guarantees','commercial_offers'],true)){echo '<section class="business-card-section"><h2>Документы</h2>';foreach($fileFields as $field=>$label){echo '<h3>'.business_ui_escape($label).'</h3>';$files=business_document_paths($record[$field]??'');if(!$files)echo '<p class="unknown-value">Документы не добавлены.</p>';else{echo '<ul class="business-document-list">';foreach($files as $file)echo '<li><a href="'.business_ui_escape(documentUrl($file)).'" target="_blank" rel="noopener">'.business_ui_escape(business_document_name($file)).'</a></li>';echo '</ul>';}}echo '</section>';}
    if($section==='customers'){echo '<section class="business-card-section"><h2>Ответственные лица</h2><a class="ui-btn" href="/responsible_persons/index.php?customer_id='.$id.'">Открыть ответственных этой компании</a></section>';}
    echo '</article>';$attributionContext=$print?'print':'footer';require dirname(__DIR__).'/footer.php';
}
