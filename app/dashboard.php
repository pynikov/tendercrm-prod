<?php
declare(strict_types=1);
require_once __DIR__.'/business_helpers.php';
function dashboard_deadlines(PDO $pdo): array {
    $today=(new DateTimeImmutable('today'))->format('Y-m-d');$end=(new DateTimeImmutable('today +7 days'))->format('Y-m-d');
    $definitions=[
        'tenders'=>['Подачи заявок','data_okonchaniya_podachi_zayavok','obekt_zakupki',business_open_tender_predicate('t')],
        'contracts'=>['Сроки договоров','data_okonchaniya','predmet_dogovora',"t.archived_at IS NULL AND t.record_state='active'"],
        'bank_guarantees'=>['Сроки гарантий','srok_okonchaniya','bank_garant',"t.archived_at IS NULL AND t.record_state='active'"],
    ];$groups=[];
    foreach($definitions as $section=>[$title,$field,$identity,$condition]){
        if(!hasAction($section,'read'))continue;
        $cutoff=$section==='tenders'?'CURRENT_TIMESTAMP':'CURRENT_DATE';
        $q=$pdo->prepare("SELECT SUM(t.`$field`>=$cutoff AND t.`$field`<DATE_ADD(?,INTERVAL 1 DAY)) upcoming,SUM(t.`$field`<$cutoff) elapsed FROM `$section` t WHERE $condition");$q->execute([$end]);$counts=$q->fetch(PDO::FETCH_ASSOC);
        $q=$pdo->prepare("SELECT id,`$identity` AS title,`$field` AS due FROM `$section` t WHERE $condition AND t.`$field`>=$cutoff AND t.`$field`<DATE_ADD(?,INTERVAL 1 DAY) ORDER BY t.`$field`,t.id LIMIT 3");$q->execute([$end]);
        $query=['date_field'=>$field,'date_from'=>$today,'date_to'=>$end,'state'=>'active'];if($section==='tenders')$query['open_only']='1';
        $elapsed=['date_field'=>$field,'date_to'=>(new DateTimeImmutable('yesterday'))->format('Y-m-d'),'state'=>'active'];if($section==='tenders'){$elapsed['open_only']='1';$elapsed['date_to']=$today;$elapsed['deadline_bucket']='elapsed';$query['deadline_bucket']='upcoming';}
        $groups[$section]=['title'=>$title,'upcoming'=>(int)($counts['upcoming']??0),'elapsed'=>(int)($counts['elapsed']??0),'items'=>$q->fetchAll(PDO::FETCH_ASSOC),'query'=>$query,'elapsed_query'=>$elapsed];
    }
    return $groups;
}
function dashboard_recent_events(PDO $pdo): array {
    $allowed=[];foreach(audit_sections() as $section)if(hasAction($section,'read'))$allowed[]=$section;
    if(!$allowed)return[];$q=$pdo->prepare('SELECT id,actor_name,section,record_id,action,created_at FROM audit_events WHERE section IN ('.implode(',',array_fill(0,count($allowed),'?')).') ORDER BY id DESC LIMIT 5');$q->execute($allowed);return$q->fetchAll(PDO::FETCH_ASSOC);
}
function dashboard_monitor_status(): ?array {
    $path=(string)(getenv('TENDERCRM_MONITOR_STATUS')?:'/var/lib/tendercrm-monitor/status.json');
    if(!is_file($path)||!is_readable($path))return null;$raw=file_get_contents($path);if($raw===false||strlen($raw)>65536)return null;
    $data=json_decode($raw,true);return is_array($data)&&is_bool($data['ok']??null)&&is_string($data['checked_at']??null)&&strtotime($data['checked_at'])!==false&&is_array($data['checks']??null)?$data:null;
}
function dashboard_monitor_is_stale(array $status):bool {
    $checked=strtotime((string)($status['checked_at']??''));return $checked===false||$checked<time()-1800||$checked>time()+300;
}
function render_dashboard_workday(PDO $pdo):void {
    global $baseUrl;
    $groups=dashboard_deadlines($pdo);$events=dashboard_recent_events($pdo);
    $h=static fn($s)=>htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    ?>
    <section class="workday-panel" aria-labelledby="workday-heading">
      <div class="dashboard-section-heading"><div><h2 id="workday-heading">Ближайшие сроки</h2><p class="form-note">Сегодня и следующие 7 дней. Архив и черновики не включены.</p></div></div>
      <?php if(!$groups): ?><p class="empty-state">Сроки появятся после назначения доступа к рабочим разделам.</p><?php else: ?><div class="deadline-grid">
      <?php foreach($groups as $section=>$group): ?>
        <article class="deadline-card">
          <header class="deadline-card-head">
            <h3><?= ui_icon('section-'.$section) ?><?= $h($group['title']) ?></h3>
            <p class="deadline-count"><a href="<?= $h($baseUrl.'/'.$section.'/index.php?'.http_build_query($group['query'])) ?>"><strong><?= $group['upcoming'] ?></strong><span class="deadline-caption">в ближайшие<br>7 дней</span><span class="deadline-arrow" aria-hidden="true"><?= ui_icon('forward') ?></span></a></p>
          </header>
          <div class="deadline-body">
          <?php if($group['items']): ?><ul class="deadline-items"><?php foreach($group['items'] as $item): ?><li><a class="deadline-item-link" href="<?= $h($baseUrl.'/'.$section.'/card.php?id='.$item['id']) ?>"><time datetime="<?= $h($item['due']) ?>"><?= (new DateTimeImmutable($item['due']))->format($section==='tenders'?'d.m H:i':'d.m.Y') ?></time><span><?= $h($item['title']) ?></span></a></li><?php endforeach; ?></ul><?php else: ?><p class="deadline-empty">На ближайшую неделю<br>сроков нет</p><?php endif; ?>
          </div>
          <footer class="deadline-card-foot">
            <a class="deadline-elapsed<?= $group['elapsed']?' has-elapsed':'' ?>" href="<?= $h($baseUrl.'/'.$section.'/index.php?'.http_build_query($group['elapsed_query'])) ?>"><span><?= $section==='tenders'?'Подача уже завершилась':'Дата окончания уже прошла' ?></span><strong><?= $group['elapsed'] ?></strong></a>
            <?php if($section==='contracts'): ?><p class="deadline-note">Для договоров с автопродлением проверьте новую дату окончания.</p><?php endif; ?>
          </footer>
        </article>
      <?php endforeach; ?></div><?php endif; ?>
    </section>
    <?php if($events):
      $names=['tenders'=>'Тендер','customers'=>'Заказчик','executors'=>'Сотрудник','responsible_persons'=>'Ответственный','contracts'=>'Договор','bank_guarantees'=>'Гарантия','commercial_offers'=>'Предложение','users'=>'Пользователь','settings'=>'Настройки'];
      $actions=['create'=>'Создана запись','update'=>'Изменена запись','archive'=>'Запись в архиве','restore'=>'Возврат из архива','restore_version'=>'Восстановлена версия','delete'=>'Удалён доступ','activate'=>'Доступ включён','deactivate'=>'Доступ отключён','password_change'=>'Изменён пароль','transfer'=>'Перенесён ответственный','grant_access'=>'Выдан доступ','create_snapshot'=>'Создан контрольный снимок','verify_snapshot'=>'Проверен контрольный снимок','create_backup'=>'Создана резервная копия','change_theme'=>'Изменено оформление'];
    ?>
    <section class="workday-panel" aria-labelledby="recent-heading"><h2 id="recent-heading">Последние изменения</h2>
      <ul class="recent-events"><?php foreach($events as $event):$time=(new DateTimeImmutable($event['created_at'],new DateTimeZone('UTC')))->setTimezone(new DateTimeZone(date_default_timezone_get())); ?>
        <li><time datetime="<?= $h($time->format(DATE_ATOM)) ?>"><?= $time->format('d.m H:i') ?></time><span class="recent-actor"><?= ui_icon('section-executors') ?><span><?= $h($event['actor_name']) ?></span></span><a href="<?= $h($baseUrl.'/history.php?'.http_build_query(['section'=>$event['section'],'id'=>$event['record_id']])) ?>"><span class="recent-event-copy"><strong><?= $h($actions[$event['action']]??'Обновлены данные') ?></strong><small><?= $h($names[$event['section']]??'Запись') ?> № <?= (int)$event['record_id'] ?></small></span><?= ui_icon('forward') ?></a></li>
      <?php endforeach; ?></ul>
    </section><?php endif; ?>
    <?php
}
