<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'responsible_persons';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
require_once __DIR__ . '/../pagination.php';
business_validate_filters(); // общий header + main.css + config + session_start()

// 1) Считываем ?customer_id
$customerId = filter_var($_GET['customer_id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if (isset($_GET['customer_id']) && $_GET['customer_id']!=='' && !$customerId) { http_response_code(400); exit('Некорректный идентификатор заказчика.'); }

// 2) Получаем название компании
$companyName = '';
if ($customerId) {
    $stmtCompany = $pdo->prepare("SELECT polnoe_naimenovanie FROM customers WHERE id = ?");
    $stmtCompany->execute([$customerId]);
    $company = $stmtCompany->fetch(PDO::FETCH_ASSOC);
    if (!$company) { http_response_code(404); exit('Заказчик не найден.'); }
    $companyName = $company['polnoe_naimenovanie'];
}

$search=trim((string)($_GET['search']??''));
[$where,$params]=business_ui_scope('responsible_persons','rp');
if($customerId){$where[]='rp.customer_id=:ui_customer';$params[':ui_customer']=$customerId;}
if($search!==''){$where[]='(rp.fio_otvetstvennogo LIKE :q_name OR rp.telefon LIKE :q_phone OR rp.email LIKE :q_email OR c.polnoe_naimenovanie LIKE :q_company)';foreach(['name','phone','email','company'] as $key)$params[':q_'.$key]='%'.$search.'%';}
$from=' FROM responsible_persons rp LEFT JOIN customers c ON rp.customer_id=c.id WHERE '.implode(' AND ',$where);
$q=$pdo->prepare('SELECT COUNT(*)'.$from);$q->execute($params);$totalRecords=(int)$q->fetchColumn();
$perPage=paginationPerPage($_GET['per_page']??null);$totalPages=max(1,(int)ceil($totalRecords/$perPage));$currentPage=min(paginationPage($_GET['page']??null),$totalPages);$offset=($currentPage-1)*$perPage;
$q=$pdo->prepare('SELECT rp.*, c.polnoe_naimenovanie AS company_name'.$from.' ORDER BY rp.id LIMIT :ui_limit OFFSET :ui_offset');foreach($params as $key=>$value)$q->bindValue($key,$value);$q->bindValue(':ui_limit',$perPage,PDO::PARAM_INT);$q->bindValue(':ui_offset',$offset,PDO::PARAM_INT);$q->execute();$responsibles=$q->fetchAll(PDO::FETCH_ASSOC);
$companies=$pdo->query('SELECT id,polnoe_naimenovanie,archived_at FROM customers ORDER BY polnoe_naimenovanie')->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('responsible_persons.css') ?>?v=<?= time() ?>">

    <div class="responsible-page">
        <h1><?= $customerId ? 'Ответственные лица компании: ' . htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8') : 'Ответственные лица' ?></h1>
<?php business_ui_list_heading('responsible_persons'); ?>
<div class="registry-top-pagination" id="registry-top"><?php renderPagination($currentPage,$totalPages,(int)$totalRecords,$perPage); ?></div>
<?php business_ui_empty('responsible_persons',(int)$totalRecords); ?>

        <form method="get" class="filters-form"><?php business_ui_filter_context(); ?><input type="hidden" name="archived" value="<?= ($_GET['archived']??'')==='1'?'1':'0' ?>"><input type="hidden" name="per_page" value="<?= $perPage ?>">
<div class="filter-group"><label for="contact-search">ФИО, телефон, email или компания</label><input type="search" name="search" id="contact-search" maxlength="200" value="<?= business_ui_escape($search) ?>"></div>
<div class="filter-group"><label for="contact-company">Компания</label><select name="customer_id" id="contact-company"><option value="">Все компании</option><?php foreach($companies as $company): ?><option value="<?= (int)$company['id'] ?>" <?= $customerId===(int)$company['id']?'selected':'' ?>><?= business_ui_escape($company['polnoe_naimenovanie'].(!empty($company['archived_at'])?' · в архиве':'')) ?></option><?php endforeach; ?></select></div>
<div class="form-actions"><button type="submit" class="ui-btn ui-btn--primary">Применить</button><a class="ui-btn" href="/responsible_persons/index.php">Сбросить</a></div></form>
<div class="responsible-controls">
            <?php if (hasFormAccess('responsible_persons') && ($_GET['archived']??'')!=='1'): ?><a class="responsible-btn ui-btn ui-btn--primary" href="<?= business_ui_escape(business_ui_url('responsible_persons','create')) ?>">
                Добавить ответственное лицо
            </a><?php endif; ?>
        </div>

        <div class="responsible-table-wrapper">
            <table class="responsible-table crm-table crm-table--cards" data-module="responsible_persons">
            <thead>
            <tr>
                <th scope="col" class="col-index" aria-label="Номер записи">№</th>
                <th scope="col" class="col-name">ФИО</th>
                <th scope="col" class="col-name">Компания</th><th scope="col" class="col-title">Должность</th>
                <th scope="col" class="col-phone">Телефон</th>
                <th scope="col" class="col-email">Email</th>
                <th scope="col" class="col-note">Примечание</th>
                <th scope="col" class="col-actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!empty($responsibles)): ?>
                <?php foreach ($responsibles as $index => $resp): ?>
                    <tr class="registry-row">
                        <!-- № п/п -->
                        <td class="col-index" data-label="№"><?= $offset + $index + 1 ?><?php business_ui_record_badges($resp); ?></td>

                        <!-- ФИО с бейджем -->
                        <td class="col-name" data-label="ФИО">
                            <span class="name-badge">
                                <?= business_ui_escape($resp['fio_otvetstvennogo'] ?? 'Не указано') ?>
                            </span>
                        </td>

                        <td class="col-name" data-label="Компания"><?= business_ui_value($pdo,'customer_id',$resp['customer_id']) ?></td><!-- Должность с бейджем -->
                        <td class="col-title" data-label="Должность">
                            <span class="position-badge">
                                <?= business_ui_escape($resp['dolzhnost'] ?? 'Не указано') ?>
                            </span>
                        </td>

                        <!-- Телефон с бейджем -->
                        <td class="col-phone" data-label="Телефон">
                            <a href="tel:<?= business_ui_escape($resp['telefon'] ?? 'Не указано') ?>" class="phone-badge">
                                <?= business_ui_escape($resp['telefon'] ?? 'Не указано') ?>
                            </a>
                        </td>

                        <!-- Email -->
                        <td class="col-email" data-label="Email">
                            <div class="email-line">
                                <a href="mailto:<?= business_ui_escape($resp['email'] ?? 'Не указано') ?>" class="email-link">
                                    <?= business_ui_escape($resp['email'] ?? 'Не указано') ?>
                                </a>
                            </div>
                        </td>

                        <!-- Примечание -->
                        <td class="col-note" data-label="Примечание">
                            <span class="note-badge">
                                <?= htmlspecialchars((string)($resp['primechanie'] ?? '') ?? '-') ?>
                            </span>
                        </td>

                        <!-- Действия -->
                        <td class="col-actions actions-cell" data-label="Действия"><?php business_ui_actions('responsible_persons', $resp); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="empty-message">Нет ответственных лиц у этой компании.</td>
                </tr>
            <?php endif; ?>
            </tbody>
            </table>
        </div><!-- /.responsible-table-wrapper -->
        <?php renderPagination($currentPage, $totalPages, $totalRecords, $perPage); ?>
    </div><!-- /.responsible-page -->

<?php
require_once __DIR__ . '/../footer.php';
