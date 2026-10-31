<?php
declare(strict_types=1);
require_once __DIR__.'/../app/settings_services.php';
require_once __DIR__.'/../app/audit.php';
if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST')return;
requireAccess('settings');$action=$_POST['action']??'';
if(!is_string($action))app_abort(422,'Некорректное действие');
$tabs=['update_seo'=>'seo','update_platform'=>'platform','change_theme'=>'templates','create_snapshot'=>'backup','verify_snapshot'=>'backup','delete_snapshot'=>'backup','create_backup'=>'backup','delete_backup'=>'backup'];
if(!isset($tabs[$action]))app_abort(422,'Неизвестное действие настроек.');
$tab=$tabs[$action];
$auditDone=false;
try{
 foreach(['page_key','page_title','h1_heading','meta_description','meta_keywords','company_name','theme_name','filename'] as $field)if(isset($_POST[$field])&&!is_string($_POST[$field]))throw new InvalidArgumentException('Некорректный формат поля.');
 if($action==='change_theme'){
  $theme=$_POST['theme_name']??'';if(!is_string($theme)||!array_key_exists($theme,getAvailableThemes()))throw new InvalidArgumentException('Выберите доступную тему оформления.');$pdo->beginTransaction();$oldTheme=$pdo->query("SELECT value FROM app_settings WHERE `key`='active_theme' FOR UPDATE")->fetchColumn();if(!setActiveTheme($theme))throw new RuntimeException('Не удалось изменить оформление.');audit_log($pdo,'settings',1,'change_theme',['Оформление'=>$oldTheme],['Оформление'=>$theme]);$pdo->commit();$auditDone=true;$_SESSION['success']='Тема оформления изменена.';
 }elseif($action==='update_seo'){
  $keys=['login','home','index','tenders','customers','executors','responsible_persons','contracts','bank_guarantees','commercial_offers','settings','instruction'];
  $key=$_POST['page_key']??'';$title=trim((string)($_POST['page_title']??''));$h1=trim((string)($_POST['h1_heading']??''));$desc=trim((string)($_POST['meta_description']??''));$keywords=trim((string)($_POST['meta_keywords']??''));
  if(!is_string($key)||!preg_match('/^[a-z][a-z0-9_]{0,99}$/D',$key))throw new InvalidArgumentException('Некорректный идентификатор страницы.');
  $known=$pdo->prepare('SELECT COUNT(*) FROM seo_settings WHERE page_key=?');$known->execute([$key]);
  if((!in_array($key,$keys,true)&&!$known->fetchColumn())||$title===''||$h1===''||mb_strlen($title)>255||mb_strlen($h1)>255||mb_strlen($desc)>5000||mb_strlen($keywords)>5000)throw new InvalidArgumentException('Заполните заголовок и название страницы; проверьте длину полей.');
  $pdo->beginTransaction();$oldPage=$pdo->prepare('SELECT page_title,meta_description,meta_keywords,h1_heading FROM seo_settings WHERE page_key=? FOR UPDATE');$oldPage->execute([$key]);$oldPage=$oldPage->fetch(PDO::FETCH_ASSOC)?:[];
  $pdo->prepare('INSERT INTO seo_settings (page_key,page_title,meta_description,meta_keywords,h1_heading) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE page_title=VALUES(page_title),meta_description=VALUES(meta_description),meta_keywords=VALUES(meta_keywords),h1_heading=VALUES(h1_heading)')->execute([$key,$title,$desc,$keywords,$h1]);audit_log($pdo,'settings',1,'update_seo',$oldPage,['page_title'=>$title,'meta_description'=>$desc,'meta_keywords'=>$keywords,'h1_heading'=>$h1]);$pdo->commit();$auditDone=true;$_SESSION['success']='Настройки страницы сохранены.';
 }elseif($action==='update_platform'){
  $name=trim((string)($_POST['company_name']??''));if($name===''||mb_strlen($name)>150)throw new InvalidArgumentException('Название компании должно содержать от 1 до 150 символов.');
  $new=null;$old=null;
  try{
   if(isset($_FILES['favicon']))$new=settings_favicon_upload($_FILES['favicon']);$pdo->beginTransaction();$oldCompany=$pdo->query("SELECT value FROM app_settings WHERE `key`='company_name' FOR UPDATE")->fetchColumn();
   $pdo->prepare("INSERT INTO app_settings (`key`,value) VALUES ('company_name',?) ON DUPLICATE KEY UPDATE value=VALUES(value)")->execute([$name]);
   if($new){$old=$pdo->query("SELECT value FROM app_settings WHERE `key`='favicon_file'")->fetchColumn();$q=$pdo->prepare('INSERT INTO app_settings (`key`,value) VALUES (?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)');$q->execute(['favicon_file',$new]);$q->execute(['favicon_path','favicon.php']);}
   audit_log($pdo,'settings',1,'update_platform',['Организация'=>$oldCompany],['Организация'=>$name,'Значок обновлён'=>(bool)$new]);$pdo->commit();$auditDone=true;if(is_string($old)&&preg_match('~^branding/favicon_[a-f0-9]+\.(png|jpg|gif)$~',$old)&&is_file(storage_path($old)))@unlink(storage_path($old));
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($new)@unlink(storage_path($new));throw $e;}
  $_SESSION['success']='Настройки платформы сохранены.';
 }elseif($action==='create_snapshot'){
  settings_private_dir('security');$hashes=settings_source_hashes();settings_atomic_json(storage_path('security/file_hashes.json'),['created_at'=>date('Y-m-d H:i:s'),'created_by'=>$_SESSION['user']['username'],'total_files'=>count($hashes),'files'=>$hashes]);$_SESSION['success']='Снимок создан. Проверено файлов: '.count($hashes);
 }elseif($action==='verify_snapshot'){
  $file=storage_path('security/file_hashes.json');if(!is_file($file))throw new InvalidArgumentException('Сначала создайте снимок.');
  $stored=json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR)['files']??[];$current=settings_source_hashes();$changes=['modified'=>[],'deleted'=>array_keys(array_diff_key($stored,$current)),'new'=>array_keys(array_diff_key($current,$stored))];
  foreach(array_intersect_key($current,$stored) as $name=>$data)if(!hash_equals((string)$stored[$name]['hash'],$data['hash']))$changes['modified'][]=$name;
  $_SESSION['security_check']=$changes;$count=array_sum(array_map('count',$changes));$_SESSION[$count?'warning':'success']=$count?'Обнаружено изменений: '.$count:'Проверка завершена. Все файлы соответствуют снимку.';
 }elseif($action==='delete_snapshot'){
  $file=storage_path('security/file_hashes.json');if(!is_file($file))throw new InvalidArgumentException('Снимок не найден.');chmod($file,0600);if(!unlink($file))throw new RuntimeException('Не удалось удалить снимок.');unset($_SESSION['security_check']);$_SESSION['success']='Снимок удалён.';
 }elseif($action==='create_backup'){
  $name=settings_create_backup($pdo);$_SESSION['success']='Резервная копия базы создана: '.$name;
 }elseif($action==='delete_backup'){
  $name=$_POST['filename']??'';if(!is_string($name)||!preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.sql$/',$name))throw new InvalidArgumentException('Недопустимое имя резервной копии.');
  $path=settings_private_dir('backups').'/'.$name;if(!is_file($path)||is_link($path))throw new InvalidArgumentException('Резервная копия не найдена.');chmod($path,0600);if(!unlink($path))throw new RuntimeException('Не удалось удалить резервную копию.');$_SESSION['success']='Резервная копия удалена.';
 }
 if(!$auditDone){$pdo->beginTransaction();audit_log($pdo,'settings',1,$action,[],['Результат'=>$_SESSION['success']??'Операция выполнена']);$pdo->commit();}
}catch(InvalidArgumentException $e){if($pdo->inTransaction())$pdo->rollBack();$_SESSION['error']=$e->getMessage();}
catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('TenderCRM settings action failed: '.$action);$_SESSION['error']='Не удалось выполнить операцию. Проверьте журнал сервера.';}
header('Location: '.$baseUrl.'/settings.php?tab='.$tab,true,303);exit;
