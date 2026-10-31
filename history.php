<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/app/business_helpers.php';
require_once __DIR__.'/pagination.php';
$section=$_POST['section']??$_GET['section']??'';
$id=filter_var($_POST['id']??$_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if(!is_string($section)||!in_array($section,audit_sections(),true)||!$id)app_error_page(400,'Некорректная ссылка на историю.');
requireAction($section,'read');
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
    requireAction($section,'write');
    if(!business_fields($section))app_error_page(403,'История учетных записей и настроек доступна только для просмотра. Изменяйте их в соответствующем разделе настроек.');
    $event=filter_var($_POST['event_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);$side=$_POST['side']??'after';
    if(($_POST['action']??'')!=='restore_version'||!$event||!is_string($side))app_error_page(422,'Некорректная операция восстановления версии.');
    try{
        business_restore_version($pdo,$section,(int)$id,(int)$event,$side,$_POST);
        $_SESSION['success']='Версия восстановлена. В истории создано новое событие; предыдущие версии сохранены.';
        header('Location: '.rtrim($baseUrl,'/').'/history.php?'.http_build_query(['section'=>$section,'id'=>$id,'return_to'=>business_return_url($section)]),true,303);exit;
    }catch(BusinessConflictException $e){app_error_page(409,implode(' ',array_values($e->fields)));}
    catch(BusinessValidationException $e){app_error_page(422,implode(' ',array_values($e->fields)));}
    catch(InvalidArgumentException $e){app_error_page(422,'Документы выбранной версии недоступны.');}
    catch(Throwable $e){error_log('TenderCRM history restoration failed.');app_error_page(409,'Не удалось восстановить версию. Текущие данные не изменены. Проверьте связи и повторите запрос.');}
}
$table=$section==='settings'?'app_settings':$section;
$q=$pdo->prepare("SELECT * FROM `$table` WHERE id=?");$q->execute([$id]);$current=$q->fetch(PDO::FETCH_ASSOC);
$q=$pdo->prepare('SELECT COUNT(*) FROM audit_events WHERE section=? AND record_id=?');$q->execute([$section,$id]);$total=(int)$q->fetchColumn();
if(!$current&&!$total)app_error_page(404,'Запись и история не найдены.');
$perPage=paginationPerPage($_GET['per_page']??null);$pages=max(1,(int)ceil($total/$perPage));$page=min(paginationPage($_GET['page']??null),$pages);
$q=$pdo->prepare('SELECT * FROM audit_events WHERE section=? AND record_id=? ORDER BY id DESC LIMIT ? OFFSET ?');$q->bindValue(1,$section);$q->bindValue(2,$id,PDO::PARAM_INT);$q->bindValue(3,$perPage,PDO::PARAM_INT);$q->bindValue(4,($page-1)*$perPage,PDO::PARAM_INT);$q->execute();$events=$q->fetchAll(PDO::FETCH_ASSOC);
$pageKey='history';$pageHeading='История изменений';$pageTitle='История изменений — TenderCRM';
$h=static fn($value)=>htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$actionNames=['create'=>'Создание','update'=>'Изменение','archive'=>'Перемещение в архив','restore'=>'Возврат из архива','restore_version'=>'Восстановление версии','transfer'=>'Перенос к другому заказчику','password_change'=>'Изменение пароля','employee_archive'=>'Отключение доступа при архивировании сотрудника','grant_access'=>'Предоставление доступа','permissions'=>'Изменение прав'];
$fieldLabel=static fn(string $field):string=>audit_field_label($field);
$showValue=static function($value)use($h):string {if($value===null||$value==='')return 'Не указано';if(is_array($value))return $h(json_encode($value,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));return $h($value);};
require __DIR__.'/header.php';
?>
<section class="history-page" aria-labelledby="history-heading">
<h1 id="history-heading">История изменений</h1>
<p>Запись №<?= (int)$id ?>. Время событий указано в UTC. История доступна сотрудникам с правом просмотра этого раздела.</p>
<p><a class="ui-btn" href="<?= $h(business_return_url($section)) ?>">Вернуться к списку</a></p>
<?php if(!empty($current['archived_at'])): ?><p role="status">Запись находится в архиве. Сначала верните её из архива, чтобы восстановить отдельную версию.</p><?php endif; ?>
<?php if(!$events): ?><p class="empty-state">История появится после первого изменения в этой версии системы.</p><?php endif; ?>
<ol class="history-events">
<?php foreach($events as $event): $changes=json_decode((string)$event['changes'],true);if(!is_array($changes))$changes=[]; ?>
<li><article class="history-event" aria-labelledby="event-<?= (int)$event['id'] ?>">
<h2 id="event-<?= (int)$event['id'] ?>"><?= $h($actionNames[$event['action']]??'Изменение записи') ?> · версия <?= (int)$event['revision'] ?></h2>
<p><?= $h($event['created_at']) ?> UTC · <?= $h($event['actor_name']) ?></p>
<details><summary>Изменённые поля (<?= count($changes) ?>)</summary><dl>
<?php foreach($changes as $field=>$change): if(!is_array($change))continue; ?><dt><?= $h($fieldLabel((string)$field)) ?></dt><dd><span>Было: <?= $showValue($change['before']??null) ?></span><br><span>Стало: <?= $showValue($change['after']??null) ?></span></dd><?php endforeach; ?>
</dl></details>
<?php foreach(['before'=>'До изменения','after'=>'После изменения'] as $side=>$label):$snapshot=json_decode((string)($event[$side.'_data']??''),true);if(!is_array($snapshot)||!$snapshot)continue;$paths=audit_snapshot_paths($section,$snapshot); ?>
<details><summary><?= $h($label) ?> · версия <?= (int)($snapshot['revision']??0) ?></summary>
<?php if($paths): ?><ul><?php foreach(array_keys($paths) as $path): ?><li><a href="<?= $h(historical_document_url($section,(int)$id,(int)$event['id'],$path)) ?>"><?= $h(business_document_name($path)) ?></a></li><?php endforeach; ?></ul><?php endif; ?>
<?php if($current&&empty($current['archived_at'])&&business_fields($section)&&hasAction($section,'write')): ?>
<form method="post" action="<?= $h($baseUrl) ?>/history.php" data-confirm="Восстановить выбранную версию? Текущая версия останется в истории.">
<?= csrf_field() ?><input type="hidden" name="action" value="restore_version"><input type="hidden" name="section" value="<?= $h($section) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>"><input type="hidden" name="side" value="<?= $side ?>"><input type="hidden" name="_revision" value="<?= (int)$current['revision'] ?>"><input type="hidden" name="return_to" value="<?= $h(business_return_url($section)) ?>">
<button type="submit" class="ui-btn">Восстановить эту версию</button></form>
<?php endif; ?></details><?php endforeach; ?>
</article></li><?php endforeach; ?></ol>
<?php renderPagination($page,$pages,$total,$perPage); ?>
</section>
<?php require __DIR__.'/footer.php'; ?>
