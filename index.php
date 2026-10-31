<?php
if (PHP_VERSION_ID < 80300) { require __DIR__ . '/install.php'; return; }
$pageTitle = 'Обзор — TenderCRM';
require_once __DIR__ . '/config.php';
if (empty($_SESSION['user'])) {
    require __DIR__ . '/login.php';
    return;
}
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/app/dashboard.php';
$year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);
$currentYear = (int)date('Y');
$latestYear = $currentYear + 1;
$year = max(2020, min($latestYear, $year ?: $currentYear));
$modules = [
    'tenders' => ['Тендеры', 'data_okonchaniya_podachi_zayavok'],
    'customers' => ['Заказчики', 'created_at'],
    'executors' => ['Сотрудники', 'created_at'],
    'contracts' => ['Договоры', 'data_nachala'],
    'commercial_offers' => ['Предложения', 'data_otpravki'],
    'bank_guarantees' => ['Гарантии', 'data_vidachi'],
];
$monthNames = ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
$monthShort = ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт', 'Ноя', 'Дек'];
$stats = [];
$loadError = false;
$companyName = '';
try { $companyName = (string)$pdo->query("SELECT value FROM app_settings WHERE `key` = 'company_name' LIMIT 1")->fetchColumn(); }
catch (PDOException $e) { error_log('Dashboard company settings unavailable'); }
foreach ($modules as $module => [$label, $dateColumn]) {
    if (!hasAccess($module)) continue;
    try {
        $count = (int)$pdo->query('SELECT COUNT(*) FROM `' . $module . '` WHERE archived_at IS NULL')->fetchColumn();
        $monthly = array_fill(1, 12, 0);
        if ($dateColumn !== null) {
            $query = $pdo->prepare('SELECT MONTH(`' . $dateColumn . '`) AS month, COUNT(*) AS total FROM `' . $module . '` WHERE archived_at IS NULL AND `' . $dateColumn . '` >= ? AND `' . $dateColumn . '` < ? GROUP BY MONTH(`' . $dateColumn . '`)');
            $query->execute([$year . '-01-01', ($year + 1) . '-01-01']);
            foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) $monthly[(int)$row['month']] = (int)$row['total'];
        }
        $stats[$module] = compact('label', 'count', 'monthly', 'dateColumn');
    } catch (PDOException $e) { error_log('Dashboard query failed: ' . $module); $loadError = true; }
}
?>
<link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/assets/dashboard.css?v=<?= ui_asset_version(__DIR__.'/assets/dashboard.css') ?>">
<div class="dashboard-intro">
    <div><p class="dashboard-eyebrow"><?= htmlspecialchars($companyName ?: 'Рабочее пространство') ?></p><h1>Обзор TenderCRM</h1><p>Реестры и динамика по разделам, к которым у вас есть доступ.</p></div>
</div>
<?php if ($loadError): ?><div class="error-message" role="alert">Часть статистики временно недоступна. Повторите попытку позже.</div><?php endif; ?>
<?php if (!$stats && !$loadError): ?>
<div class="empty-state"><h2>Разделы пока не назначены</h2><p>Попросите администратора выдать права на нужные разделы. После этого они появятся в меню и на этой странице.</p></div>
<?php elseif ($stats): ?>
<div class="dashboard-stats">
    <?php foreach ($stats as $module => $stat): ?>
    <a class="dashboard-stat" href="<?= htmlspecialchars($baseUrl . '/' . $module . '/index.php') ?>" aria-label="<?= htmlspecialchars($stat['label'] . ': ' . $stat['count'] . '. Открыть реестр') ?>">
        <span class="stat-head"><span class="stat-icon"><?= ui_icon('section-' . $module) ?></span><span class="stat-label"><?= htmlspecialchars($stat['label']) ?></span></span>
        <span class="stat-body"><span class="stat-total"><strong class="stat-value"><?= number_format($stat['count'], 0, ',', ' ') ?></strong><small class="stat-caption">в реестре</small></span><span class="stat-arrow"><?= ui_icon('forward') ?></span></span>
    </a>
    <?php endforeach; ?>
</div>
<section aria-labelledby="dynamics-heading">
    <div class="dashboard-section-heading"><h2 id="dynamics-heading">Динамика по месяцам</h2>
        <form method="get" class="dashboard-year"><label for="dashboard-year">Год<select id="dashboard-year" name="year"><?php for ($option = $latestYear; $option >= 2020; $option--): ?><option value="<?= $option ?>"<?= $option === $year ? ' selected' : '' ?>><?= $option ?></option><?php endfor; ?></select></label><button type="submit" class="ui-btn ui-btn--primary">Показать</button></form>
    </div>
    <div class="dashboard-charts">
    <?php foreach ($stats as $module => $stat): if ($stat['dateColumn'] === null) continue; $max = max(1, max($stat['monthly'])); ?>
        <figure class="dashboard-chart">
            <figcaption><?= htmlspecialchars($stat['label']) ?> · <?= $year ?></figcaption>
            <p class="dashboard-chart-summary">Записей за выбранный год: <?= array_sum($stat['monthly']) ?><?php if ($module === 'tenders'): ?> · По окончанию подачи заявок<?php elseif (in_array($module, ['customers', 'executors'], true)): ?> · По дате добавления<?php elseif ($module === 'commercial_offers'): ?> · По дате отправки<?php elseif ($module === 'bank_guarantees'): ?> · По дате выдачи<?php else: ?> · По дате начала<?php endif; ?></p>
            <p class="chart-scale-note">Каждый график использует собственный масштаб. Нажмите месяц, чтобы открыть записи.</p>
            <div class="monthly-bars"><?php foreach ($stat['monthly'] as $month => $value): ?><?php $first=sprintf('%04d-%02d-01',$year,$month);$last=(new DateTimeImmutable($first))->format('Y-m-t');$monthUrl=$baseUrl.'/'.$module.'/index.php?'.http_build_query(['date_field'=>$stat['dateColumn'],'date_from'=>$first,'date_to'=>$last]); ?><a class="monthly-bar" href="<?= htmlspecialchars($monthUrl) ?>" aria-label="<?= htmlspecialchars($stat['label'].', '.$monthNames[$month-1].' '.$year.': '.$value.' записей') ?>"><span class="monthly-bar-value" aria-hidden="true"><?= $value ?></span><span class="monthly-bar-track" style="height:<?= max(1, (int)round($value / $max * 82)) ?>%"></span><span class="monthly-bar-label"><?= $monthShort[$month - 1] ?></span></a><?php endforeach; ?></div>
            <details><summary>Данные по месяцам</summary><table><caption class="sr-only"><?= htmlspecialchars($stat['label']) ?> за <?= $year ?></caption><thead><tr><th scope="col">Месяц</th><th scope="col">Количество</th></tr></thead><tbody><?php foreach ($stat['monthly'] as $month => $value): ?><tr><th scope="row"><?= $monthNames[$month - 1] ?></th><td><?= $value ?></td></tr><?php endforeach; ?></tbody></table></details>
        </figure>
    <?php endforeach; ?>
    </div>
</section>
<?php render_dashboard_workday($pdo); ?>
<?php endif; ?>
<?php require_once __DIR__ . '/footer.php'; ?>
