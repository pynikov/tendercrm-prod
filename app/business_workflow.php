<?php
/** Domain validation and workflow presentation. No transaction is committed here. */
class BusinessValidationException extends InvalidArgumentException {
    public array $fields;
    public function __construct(array $fields){$this->fields=$fields;parent::__construct('Проверьте заполнение формы.');}
}
function business_identity_field(string $section): string {
    return ['customers'=>'polnoe_naimenovanie','executors'=>'fio_ispolnitelya','responsible_persons'=>'fio_otvetstvennogo','tenders'=>'obekt_zakupki','contracts'=>'predmet_dogovora','bank_guarantees'=>'bank_garant','commercial_offers'=>'tema_predlozheniya'][$section]??'';
}
function business_fields(string $section): array {
    $fields=[
      'customers'=>['polnoe_naimenovanie','inn','ogrn','yuridicheskiy_adres','fio_rukovoditelya','dolzhnost','telefon','email','primechanie','identifier_mode','country_code','foreign_registration_number'],
      'executors'=>['fio_ispolnitelya','dolzhnost_ispolnitelya','telefon','email','status','primechanie'],
      'responsible_persons'=>['fio_otvetstvennogo','dolzhnost','telefon','email','primechanie','customer_id'],
      'contracts'=>['predmet_dogovora','nomer_dogovora','data_nachala','data_okonchaniya','avtoprodlenie_dogovora','stoimost_dogovora','primechanie','customer_id','tender_id','commercial_offer_id'],
      'bank_guarantees'=>['reestr_nomer','bank_garant','razmer_garantii','stoimost_garantii','data_vidachi','srok_okonchaniya','customer_id','tender_id','primechanie','contract_id','guarantee_type'],
      'commercial_offers'=>['tema_predlozheniya','tip_predlozheniya','data_otpravki','data_otveta','rezultat','primechanie','customer_id','tender_id'],
      'tenders'=>['executors_id','nomer_procedury','obekt_zakupki','nachalnaya_cena_kontrakta','tip_zakupki','status_zayavki','rezultat','sposob_opredeleniya_pobeditelya','data_okonchaniya_podachi_zayavok','data_provedeniya_procedury_predlozheniy','data_podvedeniya_itogov','razmer_obespecheniya_zayavki','razmer_obespecheniya_kontrakta','torgovaya_ploshchadka_id','ssylka_na_istochnik','customers_id','primechanie','award_price','winner_name','actual_result_date']
    ][$section]??[];
    return $fields?array_merge($fields,['record_state']):[];
}
function business_identifier_checksum(string $value,string $kind): bool {
    if(!ctype_digit($value)||preg_match('/^0+$/D',$value))return false;$digits=array_map('intval',str_split($value));
    $weighted=static function(array $weights)use($digits):int{$sum=0;foreach($weights as $i=>$w)$sum+=$digits[$i]*$w;return $sum%11%10;};
    if($kind==='inn'&&strlen($value)===10)return $digits[9]===$weighted([2,4,10,3,5,9,4,6,8]);
    if($kind==='inn'&&strlen($value)===12)return $digits[10]===$weighted([7,2,4,10,3,5,9,4,6,8])&&$digits[11]===$weighted([3,7,2,4,10,3,5,9,4,6,8]);
    if($kind==='ogrn'&&in_array(strlen($value),[13,15],true)){$mod=strlen($value)===13?11:13;$remainder=0;foreach(str_split(substr($value,0,-1)) as $digit)$remainder=($remainder*10+(int)$digit)%$mod;return (int)substr($value,-1)===$remainder%10;}
    return false;
}
function business_reference(PDO $pdo,string $table,$id): ?array {
    if(!in_array($table,['customers','executors','tenders','commercial_offers','contracts','trade_platforms'],true)||!is_scalar($id)||!ctype_digit((string)$id)||(int)$id<1)return null;
    $q=$pdo->prepare("SELECT * FROM `$table` WHERE id=?".($pdo->inTransaction()?' LOCK IN SHARE MODE':''));$q->execute([(int)$id]);$row=$q->fetch(PDO::FETCH_ASSOC);return $row?:null;
}
function business_validate(PDO $pdo,string $section,#[\SensitiveParameter] array $input,?int $id=null,array $existing=[]): array {
    if(!business_fields($section))throw new BusinessValidationException(['section'=>'Неизвестный раздел.']);
    if($id&&!$existing){$q=$pdo->prepare("SELECT * FROM `$section` WHERE id=?");$q->execute([$id]);$existing=$q->fetch(PDO::FETCH_ASSOC)?:[];}
    $errors=[];$data=[];
    foreach(business_fields($section) as $field){$value=$input[$field]??null;if($value!==null&&!is_scalar($value)){$errors[$field]='Некорректное значение поля.';$value=null;}$data[$field]=$value===null?null:trim((string)$value);if($data[$field]==='')$data[$field]=null;}
    $state=$input['record_state']??($existing['record_state']??'active');
    if(($input['_save_draft']??null)==='1')$state='draft';
    if(!is_string($state)||!in_array($state,['draft','active'],true)){$errors['record_state']='Выберите черновик или рабочую запись.';$state='active';}$data['record_state']=$state;$draft=$state==='draft';
    $limits=['fio_ispolnitelya'=>100,'dolzhnost_ispolnitelya'=>100,'telefon'=>20,'email'=>100,'inn'=>12,'ogrn'=>15,'nomer_dogovora'=>100,'tip_predlozheniya'=>50,'country_code'=>2,'foreign_registration_number'=>100,'winner_name'=>255];
    foreach($data as $field=>$value){$max=$limits[$field]??(in_array($field,['primechanie','obekt_zakupki','predmet_dogovora','ssylka_na_istochnik','rezultat'],true)?16000:255);if($value!==null&&mb_strlen($value)>$max)$errors[$field]='Максимальная длина: '.$max.' символов.';}
    if(($data['email']??null)!==null&&!filter_var($data['email'],FILTER_VALIDATE_EMAIL))$errors['email']='Укажите корректный email.';
    if(($data['telefon']??null)!==null&&!preg_match('/^[+0-9()\s.\-]{5,20}$/u',$data['telefon']))$errors['telefon']='Укажите корректный телефон (5–20 символов).';
    if($section==='customers'){
        $mode=$input['identifier_mode']??($existing['identifier_mode']??'ru');if(!is_string($mode)||!in_array($mode,['ru','unknown','foreign'],true)){$errors['identifier_mode']='Выберите режим реквизитов.';$mode='ru';}$data['identifier_mode']=$mode;
        if($data['country_code']!==null){$data['country_code']=strtoupper($data['country_code']);if(!preg_match('/^[A-Z]{2}$/D',$data['country_code']))$errors['country_code']='Код страны: две латинские буквы.';}
        foreach(['inn','ogrn'] as $f){$v=$data[$f];$unchanged=$id&&($existing['identifier_mode']??'ru')==='ru'&&$mode==='ru'&&(string)($existing[$f]??'')===(string)$v;
            if($mode==='ru'&&!$unchanged&&$v!==null&&!business_identifier_checksum($v,$f))$errors[$f]='Проверьте длину и контрольные цифры '.($f==='inn'?'ИНН.':'ОГРН/ОГРНИП.');
            if($mode!=='ru'&&$v!==null&&!preg_match($f==='inn'?'/^(?:\d{10}|\d{12})$/D':'/^(?:\d{13}|\d{15})$/D',$v))$errors[$f]='Российские реквизиты должны иметь корректный формат; иностранный номер укажите отдельно.';
        }
        $sameLegacyPair=$id&&($existing['identifier_mode']??'ru')==='ru'&&(string)($existing['inn']??'')===(string)$data['inn']&&(string)($existing['ogrn']??'')===(string)$data['ogrn'];
        if($mode==='ru'&&!$sameLegacyPair&&$data['inn']!==null&&$data['ogrn']!==null&&!isset($errors['inn'])&&!isset($errors['ogrn'])&&((strlen($data['inn'])===10&&strlen($data['ogrn'])!==13)||(strlen($data['inn'])===12&&strlen($data['ogrn'])!==15)))$errors['ogrn']='ИНН организации соответствует ОГРН; ИНН физического лица — ОГРНИП.';
    }
    if($section==='executors'&&$data['status']!==null&&!in_array($data['status'],['Работает','Не работает'],true))$errors['status']='Выберите статус сотрудника.';
    if($section==='contracts'){if($data['avtoprodlenie_dogovora']!==null&&!in_array($data['avtoprodlenie_dogovora'],['ДА','НЕТ'],true))$errors['avtoprodlenie_dogovora']='Выберите вариант автопродления.';}
    if($section==='bank_guarantees'){$data['guarantee_type']=$input['guarantee_type']??($existing['guarantee_type']??'other');if(!is_string($data['guarantee_type'])||!in_array($data['guarantee_type'],['application','performance','warranty','other'],true))$errors['guarantee_type']='Выберите вид гарантии.';}
    foreach(['nachalnaya_cena_kontrakta'=>10,'razmer_obespecheniya_zayavki'=>10,'razmer_obespecheniya_kontrakta'=>10,'stoimost_dogovora'=>18,'razmer_garantii'=>18,'stoimost_garantii'=>8,'award_price'=>18] as $f=>$digits)if(array_key_exists($f,$data)&&$data[$f]!==null){$v=str_replace(',','.',$data[$f]);if(!preg_match('/^\d{1,'.$digits.'}(?:\.\d{1,2})?$/D',$v))$errors[$f]='Введите неотрицательную сумму, не более двух знаков после запятой.';else $data[$f]=$v;}
    foreach($data as $f=>$v)if((str_starts_with($f,'data_')||in_array($f,['srok_okonchaniya','actual_result_date'],true))&&$v!==null){$dt=in_array($f,['data_okonchaniya_podachi_zayavok','data_provedeniya_procedury_predlozheniy'],true);$v=str_replace('T',' ',$v);if(str_contains($v,"\0")){$errors[$f]='Некорректная дата.';continue;}$parsed=null;foreach($dt?['Y-m-d H:i','Y-m-d H:i:s']:['Y-m-d'] as $fmt){$d=DateTimeImmutable::createFromFormat('!'.$fmt,$v);if($d&&$d->format($fmt)===$v){$parsed=$d;break;}}if(!$parsed)$errors[$f]='Укажите существующую дату в правильном формате.';else $data[$f]=$parsed->format($dt?'Y-m-d H:i:s':'Y-m-d');}
    foreach([['data_nachala','data_okonchaniya'],['data_vidachi','srok_okonchaniya'],['data_otpravki','data_otveta'],['data_okonchaniya_podachi_zayavok','data_provedeniya_procedury_predlozheniy'],['data_okonchaniya_podachi_zayavok','data_podvedeniya_itogov'],['data_provedeniya_procedury_predlozheniy','data_podvedeniya_itogov']] as [$start,$end])if(!empty($data[$start])&&!empty($data[$end])&&!isset($errors[$start])&&!isset($errors[$end])){$v=$end==='data_podvedeniya_itogov'?substr($data[$start],0,10):$data[$start];if($data[$end]<$v)$errors[$end]='Конечная дата не может быть раньше начальной.';}
    if($section==='tenders'){
        foreach(['tip_zakupki'=>'dict_tip_zakupki','status_zayavki'=>'dict_status_zayavki','rezultat'=>'dict_rezultat','sposob_opredeleniya_pobeditelya'=>'dict_sposob_opredeleniya'] as $f=>$table)if($data[$f]!==null){$q=$pdo->prepare("SELECT id,is_active FROM `$table` WHERE name=?".($pdo->inTransaction()?' LOCK IN SHARE MODE':''));$q->execute([$data[$f]]);$row=$q->fetch(PDO::FETCH_ASSOC);if(!$row||(!(int)$row['is_active']&&(!$id||($existing[$f]??null)!==$data[$f])))$errors[$f]='Выберите действующее значение из справочника.';}
        if($data['ssylka_na_istochnik']!==null&&(!filter_var($data['ssylka_na_istochnik'],FILTER_VALIDATE_URL)||!in_array(strtolower((string)parse_url($data['ssylka_na_istochnik'],PHP_URL_SCHEME)),['http','https'],true)))$errors['ssylka_na_istochnik']='Укажите ссылку http:// или https://.';
    }
    $relations=[];$fk=['customer_id'=>'customers','customers_id'=>'customers','executors_id'=>'executors','tender_id'=>'tenders','commercial_offer_id'=>'commercial_offers','contract_id'=>'contracts','torgovaya_ploshchadka_id'=>'trade_platforms'];
    $load=static function(string $field)use(&$data,&$relations,&$errors,$fk,$pdo,$existing,$id):?array{
        if($data[$field]===null)return null;if(isset($relations[$field]))return $relations[$field];$value=$data[$field];$row=business_reference($pdo,$fk[$field],$value);
        if(!$row){$errors[$field]='Связанная запись не найдена.';return null;}
        $historical=$id&&(int)($existing[$field]??0)===(int)$value;
        if(!empty($row['archived_at'])&&!$historical){$errors[$field]='Нельзя создавать связь с архивной записью.';return null;}
        if($field==='torgovaya_ploshchadka_id'&&!(int)($row['is_active']??0)&&!$historical){$errors[$field]='Выберите действующую торговую площадку.';return null;}
        $data[$field]=(int)$value;return $relations[$field]=$row;
    };
    foreach($fk as $f=>$table)if(array_key_exists($f,$data)&&$data[$f]!==null)$load($f);
    if(in_array($section,['commercial_offers','contracts','bank_guarantees'],true)){
        $parents=[];foreach(['tender_id','commercial_offer_id','contract_id'] as $f)if(isset($data[$f])&&$data[$f]!==null&&($row=$load($f)))$parents[$f]=$row;
        foreach($parents as $f=>$parent){$parentCustomer=$f==='tender_id'?($parent['customers_id']??null):($parent['customer_id']??null);if($parentCustomer!==null){if($data['customer_id']===null)$data['customer_id']=(int)$parentCustomer;elseif((int)$data['customer_id']!==(int)$parentCustomer)$errors[$f]='Связанная запись должна принадлежать выбранному заказчику.';}
            if($f!=='tender_id'&&!empty($parent['tender_id'])){if($data['tender_id']===null)$data['tender_id']=(int)$parent['tender_id'];elseif((int)$data['tender_id']!==(int)$parent['tender_id'])$errors[$f]='Тендер связанных записей должен совпадать.';}}
        foreach($parents as $f=>$parent){$parentCustomer=$f==='tender_id'?($parent['customers_id']??null):($parent['customer_id']??null);if($data['customer_id']!==null&&$parentCustomer===null)$errors[$f]='Сначала укажите заказчика в связанной записи.';}
        foreach(['customer_id','tender_id'] as $f)if(!empty($data[$f]))$load($f);
        if($section==='bank_guarantees'&&!empty($data['tender_id'])&&($t=$load('tender_id'))&&((int)($t['customers_id']??0)!==(int)($data['customer_id']??0)))$errors['tender_id']='Тендер должен принадлежать выбранному заказчику.';
    }
    $optional=['primechanie','executors_id','customers_id','torgovaya_ploshchadka_id','data_provedeniya_procedury_predlozheniy','tender_id','commercial_offer_id','contract_id','award_price','winner_name','actual_result_date','country_code','foreign_registration_number'];
    if($section==='commercial_offers')$optional=array_merge($optional,['data_otpravki','data_otveta','rezultat']);
    if($section==='responsible_persons')$optional=array_merge($optional,['telefon','email']);
    if($section==='customers'&&$data['identifier_mode']!=='ru')$optional=array_merge($optional,['inn','ogrn']);
    if($section==='bank_guarantees'&&!$draft){if($data['guarantee_type']==='application'&&$data['tender_id']===null)$errors['tender_id']='Гарантия заявки должна быть связана с тендером.';elseif($data['tender_id']===null&&$data['contract_id']===null)$errors['contract_id']='Укажите тендер или договор для рабочей гарантии.';}
    foreach($data as $f=>$v)if($v===null&&($f===business_identity_field($section)||(!$draft&&!in_array($f,$optional,true))))$errors[$f]='Заполните обязательное поле.';
    foreach(['customers'=>['inn','ogrn'],'executors'=>['email'],'tenders'=>['nomer_procedury'],'bank_guarantees'=>['reestr_nomer']][$section]??[] as $f)if($data[$f]!==null){$q=$pdo->prepare("SELECT id FROM `$section` WHERE `$f`=? AND id<>? LIMIT 1");$q->execute([$data[$f],$id??0]);if($q->fetchColumn())$errors[$f]='Запись с таким значением уже существует.';}
    if($errors)throw new BusinessValidationException($errors);return $data;
}
function business_validate_dependents(PDO $pdo,string $section,int $id,array $data):void {
    $map=['tenders'=>[['commercial_offers','tender_id'],['contracts','tender_id'],['bank_guarantees','tender_id']], 'commercial_offers'=>[['contracts','commercial_offer_id']], 'contracts'=>[['bank_guarantees','contract_id']]];
    if(!isset($map[$section]))return;$customerField=$section==='tenders'?'customers_id':'customer_id';$customer=$data[$customerField]??null;
    foreach($map[$section] as [$table,$column]){
        $q=$pdo->prepare("SELECT id FROM `$table` WHERE `$column`=? AND customer_id IS NOT NULL AND NOT (customer_id <=> ?) LIMIT 1".($pdo->inTransaction()?' LOCK IN SHARE MODE':''));$q->execute([$id,$customer]);
        if($q->fetchColumn())throw new BusinessValidationException([$customerField=>'Нельзя изменить заказчика: связанные записи сохраняют другого заказчика. Сначала согласуйте их связи.']);
        if($section!=='tenders'&&!empty($data['tender_id'])){$q=$pdo->prepare("SELECT id FROM `$table` WHERE `$column`=? AND tender_id IS NOT NULL AND tender_id<>? LIMIT 1".($pdo->inTransaction()?' LOCK IN SHARE MODE':''));$q->execute([$id,$data['tender_id']]);if($q->fetchColumn())throw new BusinessValidationException(['tender_id'=>'Нельзя изменить тендер: связанные записи относятся к другой процедуре.']);}
    }
}
function business_validate_tender_customer_change(PDO $pdo,int $id,$previous,$next):void {
    if((int)$previous===(int)$next)return;business_validate_dependents($pdo,'tenders',$id,['customers_id'=>$next]);
}
function business_before_save(PDO $pdo,string $section,?int $id,array $old,array $data,#[\SensitiveParameter] array $input=[]):array {
    if($id&&in_array($section,['commercial_offers','contracts'],true)&&((int)($old['customer_id']??0)!==(int)($data['customer_id']??0)||(int)($old['tender_id']??0)!==(int)($data['tender_id']??0)))business_validate_dependents($pdo,$section,$id,$data);
    if($section!=='executors')return $data;
    $protected=[];
    if(isset($input['parol_ispolnitelya'])&&$input['parol_ispolnitelya']!=='')$protected['parol_ispolnitelya']='Старое поле пароля доступно только для чтения. Используйте управление учётной записью.';
    if(isset($input['login_ispolnitelya'])&&(!is_scalar($input['login_ispolnitelya'])||(string)$input['login_ispolnitelya']!==(string)($old['login_ispolnitelya']??'')))$protected['login_ispolnitelya']='Старое поле логина доступно только для чтения. Используйте явную выдачу доступа или управление пользователями.';
    if($id&&($_SESSION['user']['role']??'')!=='Администратор'){
        $q=$pdo->prepare('SELECT id FROM users WHERE executor_id=? LIMIT 1');$q->execute([$id]);if($q->fetchColumn()){
            if(array_key_exists('status',$old)&&($data['status']??null)!==$old['status'])$protected['status']='Статус сотрудника со связанной учётной записью меняет только администратор.';
            if(array_key_exists('record_state',$old)&&($data['record_state']??'active')!==$old['record_state'])$protected['record_state']='Состояние профиля со связанной учётной записью меняет только администратор.';
        }
    }
    if($protected)throw new BusinessValidationException($protected);
    if(isset($input['grant_access'])&&!in_array($input['grant_access'],['0','1'],true))throw new BusinessValidationException(['grant_access'=>'Некорректный запрос выдачи доступа.']);
    if(($input['grant_access']??'')!=='1')return $data;
    if(($_SESSION['user']['role']??'')!=='Администратор'||!empty($_SESSION['user']['is_read_only']))throw new BusinessValidationException(['grant_access'=>'Выдавать доступ может только администратор.']);
    $errors=[];$username=$input['account_username']??null;$password=$input['account_password']??null;$confirm=$input['account_password_confirm']??null;
    if(!is_string($username)||!preg_match('/^[A-Za-z0-9_.@-]{3,50}$/D',$username))$errors['account_username']='Логин: 3–50 латинских букв, цифр или _.@-.';
    if(!is_string($password)||strlen($password)<12||strlen($password)>72||str_contains($password,"\0"))$errors['account_password']='Пароль: 12–72 байта, без нулевых байтов.';
    if(!is_string($confirm)||$confirm!==$password)$errors['account_password_confirm']='Пароли не совпадают.';
    if($id){$q=$pdo->prepare('SELECT id FROM users WHERE executor_id=? LIMIT 1');$q->execute([$id]);if($q->fetchColumn())$errors['grant_access']='У сотрудника уже есть учётная запись; используйте управление пользователями.';}
    if(is_string($username)){$q=$pdo->prepare('SELECT id FROM users WHERE username=? LIMIT 1');$q->execute([$username]);if($q->fetchColumn())$errors['account_username']='Логин уже используется.';}
    if(($data['record_state']??'active')==='draft'||($data['status']??null)!=='Работает')$errors['grant_access']='Доступ можно выдать только работающему сотруднику с полной карточкой.';
    if($errors)throw new BusinessValidationException($errors);return $data;
}
function business_after_save(PDO $pdo,string $section,int $id,array $old,array $data,#[\SensitiveParameter] array $input=[]):void {
    if($section!=='executors')return;
    if(!$pdo->inTransaction())throw new LogicException('Employee hooks require caller transaction');
    if(($input['grant_access']??'')==='1'){
        // Revalidate independently so callers cannot bypass the before hook.
        business_before_save($pdo,$section,$old? $id:null,$old,$data,$input);
        if(!function_exists('audit_log'))throw new LogicException('Audit layer unavailable');
        $hash=app_password_hash($input['account_password']);$pdo->prepare("INSERT INTO users (username,password,role,executor_id,is_active) VALUES (?,?,'Пользователь',?,1)")->execute([$input['account_username'],$hash,$id]);
        audit_log($pdo,'users',(int)$pdo->lastInsertId(),'grant_access',[],['username'=>$input['account_username'],'executor_id'=>$id,'role'=>'Пользователь','is_active'=>1,'revision'=>1]);
    }
    if(($data['status']??null)!=='Работает'||($data['record_state']??'active')!=='active'){$q=$pdo->prepare('SELECT id,username,is_active,revision FROM users WHERE executor_id=? LIMIT 1');$q->execute([$id]);$account=$q->fetch(PDO::FETCH_ASSOC);if($account&&(int)$account['is_active']===1){protect_last_administrator($pdo,(int)$account['id'],false);$pdo->prepare('UPDATE users SET is_active=0,revision=revision+1 WHERE id=?')->execute([$account['id']]);if(!function_exists('audit_log'))throw new LogicException('Audit layer unavailable');audit_log($pdo,'users',(int)$account['id'],'employee_unavailable',['id'=>$account['id'],'username'=>$account['username'],'is_active'=>1,'revision'=>(int)$account['revision']],['id'=>$account['id'],'username'=>$account['username'],'is_active'=>0,'revision'=>(int)$account['revision']+1]);}}
}
function business_workflow_warnings(string $section,array $record):array {
    $warnings=[];if($section==='commercial_offers'&&!empty($record['data_otveta'])&&empty($record['data_otpravki']))$warnings[]='Указан ответ без даты отправки: уточните, это план или факт.';
    if($section==='tenders'){if(!empty($record['actual_result_date'])&&$record['actual_result_date']>date('Y-m-d'))$warnings[]='Фактическая дата итогов находится в будущем; проверьте плановую и фактическую даты.';if(isset($record['award_price'])&&$record['award_price']!==''&&empty($record['winner_name']))$warnings[]='Указана итоговая цена без победителя.';}
    return $warnings;
}
function business_workflow_prefill(PDO $pdo,string $section,array $query):array {
    $out=[];$bad=static function():void{throw new BusinessValidationException(['relation'=>'Некорректная или недоступная исходная запись.']);};
    $allowed=['from_tender'=>['table'=>'tenders','field'=>'tender_id','sections'=>['commercial_offers','contracts','bank_guarantees']], 'from_offer'=>['table'=>'commercial_offers','field'=>'commercial_offer_id','sections'=>['contracts']], 'from_contract'=>['table'=>'contracts','field'=>'contract_id','sections'=>['bank_guarantees']]];
    foreach($allowed as $key=>$info)if(array_key_exists($key,$query)){
        if(!in_array($section,$info['sections'],true)||!is_string($query[$key])||!ctype_digit($query[$key])||(int)$query[$key]<1)$bad();
        if((PHP_SAPI!=='cli'||isset($_SESSION['user']))&&(!function_exists('hasAction')||!hasAction($info['table'],'read')))$bad();
        $row=business_reference($pdo,$info['table'],$query[$key]);if(!$row||!empty($row['archived_at']))$bad();$out[$info['field']]=(int)$row['id'];
        $customer=$info['table']==='tenders'?($row['customers_id']??null):($row['customer_id']??null);if($customer!==null){if(isset($out['customer_id'])&&$out['customer_id']!==(int)$customer)$bad();$out['customer_id']=(int)$customer;}
        if(!empty($row['tender_id']))$out['tender_id']=(int)$row['tender_id'];
        if($section==='contracts')$out['predmet_dogovora']=$info['table']==='tenders'?($row['obekt_zakupki']??''):($row['tema_predlozheniya']??'');
    }
    foreach(['customer_id','customers_id'] as $key)if(array_key_exists($key,$query)){$row=business_reference($pdo,'customers',$query[$key]);if(!$row||!empty($row['archived_at']))$bad();$field=$section==='tenders'?'customers_id':'customer_id';if(isset($out[$field])&&$out[$field]!== (int)$row['id'])$bad();$out[$field]=(int)$row['id'];}
    return array_intersect_key($out,array_flip(business_fields($section)));
}
function business_lookup_options(PDO $pdo,string $kind,?int $existingId=null):array {
    $allowed=['trade_platforms'=>'name','customers'=>'polnoe_naimenovanie','executors'=>'fio_ispolnitelya','tenders'=>'nomer_procedury','commercial_offers'=>'tema_predlozheniya','contracts'=>'nomer_dogovora'];
    if(!isset($allowed[$kind]))throw new InvalidArgumentException('Unknown lookup');
    $predicate=$kind==='trade_platforms'?'is_active=1':'archived_at IS NULL';
    $q=$pdo->prepare("SELECT * FROM `$kind` WHERE ($predicate) OR id=? ORDER BY id");$q->execute([$existingId??0]);$rows=$q->fetchAll(PDO::FETCH_ASSOC);$items=[];$customerIds=[];$tenderIds=[];
    foreach($rows as $r){$c=$kind==='customers'?$r['id']:($kind==='tenders'?($r['customers_id']??null):($r['customer_id']??null));if($c)$customerIds[(int)$c]=(int)$c;$t=$kind==='tenders'?$r['id']:($r['tender_id']??null);if($t)$tenderIds[(int)$t]=(int)$t;}
    $customers=[];$tenders=[];
    if($customerIds){$q=$pdo->prepare('SELECT id,inn,polnoe_naimenovanie FROM customers WHERE id IN ('.implode(',',array_fill(0,count($customerIds),'?')).')');$q->execute(array_values($customerIds));foreach($q->fetchAll(PDO::FETCH_ASSOC) as $r)$customers[(int)$r['id']]=$r;}
    if($tenderIds){$q=$pdo->prepare('SELECT id,nomer_procedury,obekt_zakupki FROM tenders WHERE id IN ('.implode(',',array_fill(0,count($tenderIds),'?')).')');$q->execute(array_values($tenderIds));foreach($q->fetchAll(PDO::FETCH_ASSOC) as $r)$tenders[(int)$r['id']]=$r;}
    foreach($rows as $r){$label=(string)($r[$allowed[$kind]]??'');if($label==='')$label=(string)($r['obekt_zakupki']??$r['predmet_dogovora']??'Запись');$c=$kind==='customers'?$r['id']:($kind==='tenders'?($r['customers_id']??null):($r['customer_id']??null));$t=$kind==='tenders'?$r['id']:($r['tender_id']??null);$customer=$customers[(int)$c]??null;$tender=$tenders[(int)$t]??null;
        $items[]=['id'=>(int)$r['id'],'label'=>'#'.$r['id'].' · '.$label.(!empty($r['archived_at'])?' (архив)':($kind==='trade_platforms'&&!(int)$r['is_active']?' (отключена)':'')), 'customer_id'=>$c?(int)$c:null,'customer_label'=>$customer?trim((string)$customer['inn'].' · '.$customer['polnoe_naimenovanie'],' ·'):'','tender_id'=>$t?(int)$t:null,'tender_label'=>$tender?(string)($tender['nomer_procedury']?:('#'.$tender['id'].' · '.$tender['obekt_zakupki'])):''];
    }
    return $items;
}
function business_filter_dictionary_options(PDO $pdo,string $table,string $column):array {
    $map=['dict_tip_zakupki'=>'tip_zakupki','dict_status_zayavki'=>'status_zayavki','dict_rezultat'=>'rezultat','dict_sposob_opredeleniya'=>'sposob_opredeleniya_pobeditelya'];
    if(($map[$table]??null)!==$column)throw new InvalidArgumentException('Unknown dictionary filter');
    $q=$pdo->query("SELECT name,MAX(is_active) is_active FROM (SELECT name,is_active FROM `$table` WHERE is_active=1 UNION ALL SELECT `$column` name,0 is_active FROM tenders WHERE `$column` IS NOT NULL AND `$column`<>'') options GROUP BY name ORDER BY name");return $q->fetchAll(PDO::FETCH_ASSOC);
}
function business_form_metadata(string $section,array $record=[]):array {
    global $pdo;
    $labels=['record_state'=>'Состояние записи','tender_id'=>'Тендер','commercial_offer_id'=>'Коммерческое предложение','contract_id'=>'Договор','guarantee_type'=>'Вид гарантии','award_price'=>'Итоговая цена, руб.','winner_name'=>'Победитель','actual_result_date'=>'Фактическая дата итогов','identifier_mode'=>'Режим реквизитов','country_code'=>'Код страны','foreign_registration_number'=>'Иностранный регистрационный номер'];
    $extras=['customers'=>['identifier_mode','country_code','foreign_registration_number'],'tenders'=>['award_price','winner_name','actual_result_date'],'commercial_offers'=>['tender_id'],'contracts'=>['tender_id','commercial_offer_id'],'bank_guarantees'=>['contract_id','guarantee_type']][$section]??[];
    $values=$record;if(($_SERVER['REQUEST_METHOD']??'GET')==='POST')foreach(business_fields($section) as $f)if(isset($_POST[$f])&&is_scalar($_POST[$f]))$values[$f]=(string)$_POST[$f];
    if(($_POST['_save_draft']??'')==='1')$values['record_state']='draft';
    $defs=['record_state'=>['type'=>'select','options'=>['active'=>'Рабочая запись','draft'=>'Черновик']],'identifier_mode'=>['type'=>'select','options'=>['ru'=>'Российские реквизиты','unknown'=>'Реквизиты пока неизвестны','foreign'=>'Иностранная организация']],'guarantee_type'=>['type'=>'select','options'=>['other'=>'Иная гарантия','application'=>'Обеспечение заявки','performance'=>'Исполнение договора','warranty'=>'Гарантийные обязательства']],'award_price'=>['type'=>'number','step'=>'0.01','min'=>'0'],'actual_result_date'=>['type'=>'date'],'country_code'=>['type'=>'text','maxlength'=>2],'foreign_registration_number'=>['type'=>'text','maxlength'=>100],'winner_name'=>['type'=>'text','maxlength'=>255]];
    $fields=[];foreach(array_merge(['record_state'],$extras) as $f){$d=$defs[$f]??['type'=>'select'];$d+=['name'=>$f,'label'=>$labels[$f],'required_active'=>false,'value'=>$values[$f]??(['record_state'=>'active','identifier_mode'=>'ru','guarantee_type'=>'other'][$f]??'')];
        $kind=['tender_id'=>'tenders','commercial_offer_id'=>'commercial_offers','contract_id'=>'contracts'][$f]??null;if($kind&&$pdo instanceof PDO){$d['options']=[''=>'Не связано'];foreach(business_lookup_options($pdo,$kind,isset($values[$f])?(int)$values[$f]:null) as $item){$d['options'][(string)$item['id']]=$item['label'];$d['option_metadata'][(string)$item['id']]=$item;}}$fields[]=$d;}
    $linked=null;if($section==='executors'&&!empty($record['id'])&&$pdo instanceof PDO){$q=$pdo->prepare('SELECT id,username FROM users WHERE executor_id=? LIMIT 1');$q->execute([(int)$record['id']]);$linked=$q->fetch(PDO::FETCH_ASSOC)?:null;}
    return ['identity_field'=>business_identity_field($section),'state_field'=>'record_state','fields'=>$fields,'record'=>$values,'warnings'=>business_workflow_warnings($section,$values),'relations'=>array_values(array_filter($fields,fn($d)=>in_array($d['name'],['tender_id','commercial_offer_id','contract_id'],true))),'linked_account'=>$linked];
}
function render_business_workflow_fields(string $section,array $record=[]):void {
    $meta=business_form_metadata($section,$record);$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
    echo '<div class="business-workflow-fields form-grid" data-identity-field="'.$e($meta['identity_field']).'">';
    foreach($meta['fields'] as $f){$name=$f['name'];$id='workflow-'.$section.'-'.$name;echo '<div class="form-group"><label class="form-label" for="'.$e($id).'">'.$e($f['label']).'</label>';
        if($f['type']==='select'){echo '<select id="'.$e($id).'" name="'.$e($name).'"'.($name==='record_state'?' data-business-state':'').'>';foreach($f['options']??[] as $value=>$label){echo '<option value="'.$e($value).'"'.((string)$value===(string)$f['value']?' selected':'');foreach(['customer_id','customer_label','tender_id','tender_label'] as $attribute)if(isset($f['option_metadata'][(string)$value][$attribute]))echo ' data-'.str_replace('_','-',$attribute).'="'.$e($f['option_metadata'][(string)$value][$attribute]).'"';echo '>'.$e($label).'</option>';}echo '</select>';}
        else{echo '<input id="'.$e($id).'" name="'.$e($name).'" type="'.$e($f['type']).'" value="'.$e($f['value']).'"';foreach(['step','min','maxlength'] as $attr)if(isset($f[$attr]))echo ' '.$attr.'="'.$e($f[$attr]).'"';echo '>';}
        echo '</div>';
    }
    echo '<p class="form-note">Черновик допускает неполные сведения. Даты процедуры и договора — плановые; фактические итоги указываются отдельно.</p>';
    if($section==='executors'){
        if($meta['linked_account'])echo '<p class="form-note">Доступ: '.$e($meta['linked_account']['username']).'. Управление учётной записью — в настройках пользователей. Изменение профиля не меняет пароль.</p>';
        elseif(($_SESSION['user']['role']??'')==='Администратор'&&empty($_SESSION['user']['is_read_only'])){
            echo '<fieldset class="business-account-grant"><legend>Доступ к CRM</legend><label><input type="checkbox" name="grant_access" value="1" data-account-grant> Создать учётную запись сотруднику</label><p class="form-note">Без этой отметки создаётся только профиль. Новая учётная запись не получает права на реестры; назначьте их отдельно. Пароль: 12–72 байта.</p>';
            foreach(['account_username'=>'Логин','account_password'=>'Пароль','account_password_confirm'=>'Повторите пароль'] as $n=>$label){$password=$n!=='account_username';echo '<div class="form-group"><label for="workflow-'.$e($n).'">'.$e($label).'</label><input id="workflow-'.$e($n).'" name="'.$e($n).'" type="'.($password?'password':'text').'" autocomplete="'.($password?'new-password':'off').'" data-account-grant-required maxlength="'.($password?'72':'50').'"'.' value=""></div>';}
            echo '</fieldset>';
        }
    }
    foreach($meta['warnings'] as $warning)echo '<p class="form-note" role="status">'.$e($warning).'</p>';echo '</div>';
}
function render_business_workflow_summary(string $section,array $record=[]):void {
    global $pdo,$baseUrl;$meta=business_form_metadata($section,$record);$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
    echo '<section class="business-workflow-summary"><h2>Рабочий процесс</h2><dl class="business-key-values">';
    foreach($meta['fields'] as $f){$v=$record[$f['name']]??null;$display=$v===null||$v===''?'Не указано':(string)($f['options'][(string)$v]??$v);$html=$e($display);$module=['tender_id'=>'tenders','commercial_offer_id'=>'commercial_offers','contract_id'=>'contracts'][$f['name']]??null;if($module&&$v&&function_exists('hasAccess')&&hasAccess($module))$html='<a href="'.$e(business_workflow_url($module,'card',['id'=>(int)$v],$section)).'">'.$html.'</a>';echo '<div><dt id="workflow-summary-'.$e($section.'-'.$f['name']).'">'.$e($f['label']).'</dt><dd aria-labelledby="workflow-summary-'.$e($section.'-'.$f['name']).'"><div class="business-field-value">'.$html.'</div></dd></div>';}
    echo '</dl>';
    $children=['tenders'=>[['commercial_offers','tender_id','Предложения','tema_predlozheniya'],['contracts','tender_id','Договоры','nomer_dogovora'],['bank_guarantees','tender_id','Гарантии','reestr_nomer']], 'commercial_offers'=>[['contracts','commercial_offer_id','Договоры','nomer_dogovora']], 'contracts'=>[['bank_guarantees','contract_id','Гарантии','reestr_nomer']]][$section]??[];
    if(!empty($record['id'])&&$pdo instanceof PDO)foreach($children as [$module,$key,$label,$field]){
        if(!function_exists('hasAccess')||!hasAccess($module))continue;
        $q=$pdo->prepare("SELECT COUNT(*) FROM `$module` WHERE `$key`=? AND archived_at IS NULL");$q->execute([(int)$record['id']]);$total=(int)$q->fetchColumn();
        echo '<h3>'.$e($label).' ('.$total.')</h3>';
        if(!$total){echo '<p class="form-note">Связанных записей пока нет.</p>';continue;}
        $q=$pdo->prepare("SELECT id,`$field` label,record_state FROM `$module` WHERE `$key`=? AND archived_at IS NULL ORDER BY id LIMIT 25");$q->execute([(int)$record['id']]);echo '<ul class="business-workflow-related">';foreach($q->fetchAll(PDO::FETCH_ASSOC) as $r)echo '<li><a href="'.$e(business_workflow_url($module,'card',['id'=>(int)$r['id']],$section)).'">#'.(int)$r['id'].' · '.$e($r['label']?:'Не указано').'</a>'.($r['record_state']==='draft'?' · Черновик':'').'</li>';echo '</ul><a href="'.$e(business_workflow_url($module,'index',[$key=>(int)$record['id']],$section)).'">Открыть полный связанный список</a>';
    }
    if(!empty($record['id'])&&empty($record['archived_at'])){
        $targets=['tenders'=>[['commercial_offers','from_tender','Создать предложение'],['contracts','from_tender','Создать договор']],'commercial_offers'=>[['contracts','from_offer','Создать договор']],'contracts'=>[['bank_guarantees','from_contract','Создать гарантию']]][$section]??[];
        echo '<div class="form-actions">';foreach($targets as [$module,$key,$label])if(function_exists('hasAction')&&hasAction($module,'write'))echo '<a class="ui-btn" href="'.$e(business_workflow_url($module,'create',[$key=>(int)$record['id']],$section)).'">'.$e($label).'</a>';echo '</div>';
    }
    foreach($meta['warnings'] as $w)echo '<p class="form-note" role="status">'.$e($w).'</p>';echo '</section>';
}
function business_change_own_password(PDO $pdo,int $actorId,#[\SensitiveParameter] string $current,#[\SensitiveParameter] string $password,#[\SensitiveParameter] string $confirm):void {
    if(!$pdo->inTransaction())throw new LogicException('Password change requires caller transaction');
    if($actorId!==(int)($_SESSION['user']['id']??0)||getenv('TENDERCRM_READ_ONLY_DEMO')==='1')throw new BusinessValidationException(['password'=>'Изменение пароля недоступно.']);
    $errors=[];if(strlen($password)<12||strlen($password)>72||str_contains($password,"\0"))$errors['password']='Новый пароль: 12–72 байта, без нулевых байтов.';if(str_contains($current,"\0"))$errors['current_password']='Текущий пароль неверен.';if($password!==$confirm)$errors['password_confirm']='Пароли не совпадают.';
    $q=$pdo->prepare('SELECT id,username,password,revision FROM users WHERE id=? FOR UPDATE');$q->execute([$actorId]);$user=$q->fetch(PDO::FETCH_ASSOC);if(!$user||isset($errors['current_password'])||!password_verify($current,(string)$user['password']))$errors['current_password']='Текущий пароль неверен.';if($errors)throw new BusinessValidationException($errors);
    $hash=app_password_hash($password);$pdo->prepare('UPDATE users SET password=?,revision=revision+1 WHERE id=?')->execute([$hash,$actorId]);
    if(!function_exists('audit_log'))throw new LogicException('Audit layer unavailable');audit_log($pdo,'users',$actorId,'password_change',['id'=>$actorId,'username'=>$user['username'],'revision'=>(int)$user['revision']],['id'=>$actorId,'username'=>$user['username'],'revision'=>(int)$user['revision']+1]);
}
/** Completed-state semantics come only from immutable dictionary metadata, never labels. */
function business_open_tender_predicate(string $alias='t'):string {
    if(!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/D',$alias))throw new InvalidArgumentException('Invalid SQL alias');
    return "$alias.archived_at IS NULL AND $alias.record_state='active' AND ($alias.actual_result_date IS NULL OR $alias.actual_result_date>CURRENT_DATE()) AND NOT EXISTS (SELECT 1 FROM dict_status_zayavki workflow_status WHERE workflow_status.name=$alias.status_zayavki AND workflow_status.is_terminal=1) AND NOT EXISTS (SELECT 1 FROM dict_rezultat workflow_result WHERE workflow_result.name=$alias.rezultat AND workflow_result.is_terminal=1)";
}
function business_field_label(string $field):string {
    return ['record_state'=>'Состояние записи','revision'=>'Версия','archived_at'=>'Дата архивирования','archived_by'=>'Архивировал','created_by'=>'Создал','updated_by'=>'Изменил','created_at'=>'Создана','updated_at'=>'Изменена','polnoe_naimenovanie'=>'Наименование заказчика','inn'=>'ИНН','ogrn'=>'ОГРН / ОГРНИП','yuridicheskiy_adres'=>'Юридический адрес','fio_rukovoditelya'=>'Руководитель','dolzhnost'=>'Должность','telefon'=>'Телефон','email'=>'Email','primechanie'=>'Примечание','fio_ispolnitelya'=>'Сотрудник','dolzhnost_ispolnitelya'=>'Должность сотрудника','status'=>'Статус сотрудника','fio_otvetstvennogo'=>'Контактное лицо','customer_id'=>'Заказчик','customers_id'=>'Заказчик','executors_id'=>'Исполнитель','predmet_dogovora'=>'Предмет договора','nomer_dogovora'=>'Номер договора','data_nachala'=>'Плановая дата начала','data_okonchaniya'=>'Плановая дата окончания','avtoprodlenie_dogovora'=>'Автопродление','stoimost_dogovora'=>'Стоимость договора','reestr_nomer'=>'Номер гарантии','bank_garant'=>'Банк-гарант','razmer_garantii'=>'Размер гарантии','stoimost_garantii'=>'Стоимость гарантии','data_vidachi'=>'Плановая дата выдачи','srok_okonchaniya'=>'Срок окончания','tema_predlozheniya'=>'Тема предложения','tip_predlozheniya'=>'Тип предложения','data_otpravki'=>'Плановая дата отправки','data_otveta'=>'Плановая дата ответа','rezultat'=>'Результат','nomer_procedury'=>'Номер процедуры','obekt_zakupki'=>'Объект закупки','nachalnaya_cena_kontrakta'=>'Начальная цена','tip_zakupki'=>'Тип закупки','status_zayavki'=>'Статус заявки','sposob_opredeleniya_pobeditelya'=>'Способ определения победителя','data_okonchaniya_podachi_zayavok'=>'Плановое окончание подачи','data_provedeniya_procedury_predlozheniy'=>'Плановая дата процедуры','data_podvedeniya_itogov'=>'Плановая дата итогов','razmer_obespecheniya_zayavki'=>'Обеспечение заявки','razmer_obespecheniya_kontrakta'=>'Обеспечение договора','torgovaya_ploshchadka_id'=>'Торговая площадка','ssylka_na_istochnik'=>'Источник','tender_id'=>'Тендер','commercial_offer_id'=>'Предложение','contract_id'=>'Договор','guarantee_type'=>'Вид гарантии','award_price'=>'Итоговая цена','winner_name'=>'Победитель','actual_result_date'=>'Фактическая дата итогов','identifier_mode'=>'Режим реквизитов','country_code'=>'Код страны','foreign_registration_number'=>'Иностранный регистрационный номер','dokumenty'=>'Документы','tekhnicheskaya_dokumentatsiya'=>'Технические документы','dokumenty_podachi'=>'Документы заявки','protokoly_podvedeniya_itogov'=>'Протоколы'][$field]??$field;
}
function business_workflow_url(string $module,string $page,array $query,string $originSection):string {
    if(!business_fields($module)||!in_array($page,['index','card','create'],true))throw new InvalidArgumentException('Unknown workflow route');
    $return=function_exists('business_ui_return')?business_ui_return($originSection):(function_exists('business_return_url')?business_return_url($originSection):'/'.$originSection.'/index.php');
    $query['return_to']=$return;
    return rtrim((string)($GLOBALS['baseUrl']??''),'/').'/'.$module.'/'.$page.'.php?'.http_build_query($query,'','&',PHP_QUERY_RFC3986);
}
