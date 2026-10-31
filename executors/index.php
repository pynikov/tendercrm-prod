<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'executors';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
require_once __DIR__ . '/../pagination.php';
business_validate_filters(); // Общий header + main.css + config + session_start()

// Проверка прав доступа
requireAccess('executors');

// Получаем параметры фильтров из GET
$filterLogin = $_GET['login'] ?? '';
$filterFio = $_GET['fio'] ?? '';
$filterPosition = $_GET['position'] ?? '';
$filterPhone = $_GET['phone'] ?? '';
$filterEmail = $_GET['email'] ?? '';
$filterStatus = $_GET['status'] ?? '';

// Параметры пагинации
$perPage = paginationPerPage($_GET['per_page'] ?? null);
$currentPage = paginationPage($_GET['page'] ?? null);

// Строим SQL запрос с фильтрами
$sql = 'SELECT executors.*, account.username AS account_username FROM executors LEFT JOIN users account ON account.executor_id=executors.id WHERE 1=1';
[$uiWhere,$uiParams] = business_ui_scope('executors','executors');
foreach ($uiWhere as $uiCondition) $sql .= ' AND '.str_replace(array_keys($uiParams), array_fill(0,count($uiParams),'?'),$uiCondition);
$params = array_values($uiParams);

if ($filterLogin !== '') {
    $sql .= ' AND account.username LIKE ?';
    $params[] = '%' . $filterLogin . '%';
}

if ($filterFio !== '') {
    $sql .= ' AND fio_ispolnitelya LIKE ?';
    $params[] = '%' . $filterFio . '%';
}

if ($filterPosition !== '') {
    $sql .= ' AND dolzhnost_ispolnitelya LIKE ?';
    $params[] = '%' . $filterPosition . '%';
}

if ($filterPhone !== '') {
    $sql .= ' AND telefon LIKE ?';
    $params[] = '%' . $filterPhone . '%';
}

if ($filterEmail !== '') {
    $sql .= ' AND email LIKE ?';
    $params[] = '%' . $filterEmail . '%';
}

if (!empty($filterStatus)) {
    $sql .= ' AND status = ?';
    $params[] = $filterStatus;
}

$sql .= ' ORDER BY executors.id';

// Подсчитываем общее количество записей для пагинации
$countSql = preg_replace('/SELECT.*?FROM/s', 'SELECT COUNT(*) FROM', $sql, 1);
$countSql = preg_replace('/ORDER BY.*$/s', '', $countSql);
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$currentPage = min($currentPage, $totalPages);

// Добавляем LIMIT и OFFSET
$offset = ($currentPage - 1) * $perPage;
$sql .= " LIMIT ? OFFSET ?";

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key + 1, $value);
}
$stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
$stmt->execute();
$executors = $stmt->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__ . '/../header.php';
?>
<!-- Подключаем модульные стили -->
<link rel="stylesheet" href="<?= getThemeCSS('executors.css') ?>?v=<?= time() ?>">
<link rel="stylesheet" href="<?= getThemeCSS('filters.css') ?>?v=<?= time() ?>">

<div class="executors-page">

<h1><?= htmlspecialchars($pageHeading) ?></h1>
<?php business_ui_list_heading('executors'); ?>
<div class="registry-top-pagination" id="registry-top"><?php renderPagination($currentPage,$totalPages,(int)$totalRecords,$perPage); ?></div>
<?php business_ui_empty('executors',(int)$totalRecords); ?>

    <!-- Форма фильтров -->
    <form method="GET" action="index.php" class="executors-filters-form"><?php business_ui_filter_context(); ?>
<input type="hidden" name="archived" value="<?= ($_GET['archived']??'')==='1'?'1':'0' ?>">
            <input type="hidden" name="per_page" value="<?= (int)$perPage ?>">
        <div class="executors-filter-item">
            <label class="executors-filter-label" for="executors-filter-login">Логин:</label>
            <input type="text"
                   name="login"
                   class="executors-filter-input"
                   value="<?= htmlspecialchars($filterLogin) ?>"
                   placeholder="Поиск по логину" id="executors-filter-login">
        </div>

        <div class="executors-filter-item">
            <label class="executors-filter-label" for="executors-filter-fio">ФИО:</label>
            <input type="text"
                   name="fio"
                   class="executors-filter-input"
                   value="<?= htmlspecialchars($filterFio) ?>"
                   placeholder="Поиск по ФИО" id="executors-filter-fio">
        </div>

        <div class="executors-filter-item">
            <label class="executors-filter-label" for="executors-filter-position">Должность:</label>
            <input type="text"
                   name="position"
                   class="executors-filter-input"
                   value="<?= htmlspecialchars($filterPosition) ?>"
                   placeholder="Поиск по должности" id="executors-filter-position">
        </div>

        <div class="executors-filter-item">
            <label class="executors-filter-label" for="executors-filter-phone">Телефон:</label>
            <input type="text"
                   name="phone"
                   class="executors-filter-input"
                   value="<?= htmlspecialchars($filterPhone) ?>"
                   placeholder="Поиск по телефону" id="executors-filter-phone">
        </div>

        <div class="executors-filter-item">
            <label class="executors-filter-label" for="executors-filter-email">Email:</label>
            <input type="text"
                   name="email"
                   class="executors-filter-input"
                   value="<?= htmlspecialchars($filterEmail) ?>"
                   placeholder="Поиск по email" id="executors-filter-email">
        </div>

        <div class="executors-filter-item">
            <label class="executors-filter-label" for="executors-filter-status">Статус:</label>
            <select name="status" class="executors-filter-input" id="executors-filter-status">
                <option value="">(все)</option>
                <option value="Работает" <?= $filterStatus === 'Работает' ? 'selected' : '' ?>>Работает</option>
                <option value="Не работает" <?= $filterStatus === 'Не работает' ? 'selected' : '' ?>>Не работает</option>
            </select>
        </div>

        <div class="executors-filter-actions">
            <button type="submit" class="executors-filter-button apply ui-btn ui-btn--primary">Применить</button>
            <a href="<?= $baseUrl ?>/executors/index.php" class="executors-filter-button reset ui-btn">Сбросить</a>
        </div>
    </form>

    <!-- Кнопка "Добавить исполнителя" -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <?php if (hasFormAccess('executors') && ($_GET['archived']??'')!=='1'): ?><a class="executors-btn ui-btn ui-btn--primary" href="<?= business_ui_escape(business_ui_url('executors','create')) ?>">Добавить исполнителя</a><?php endif; ?>

        
    </div>

    <script>
    function changePerPage(value) {
        const url = new window.URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.set('page', '1');
        window.location.assign(url.href);
    }
    </script>

    <div class="executors-table-wrapper">
        <table class="executors-table crm-table crm-table--cards" data-module="executors">
            <thead>
            <tr>
                <th scope="col" class="col-index" aria-label="Номер записи">№</th>
                <th scope="col" class="col-id">Учётная запись</th>
                <th scope="col" class="col-name">ФИО</th>
                <th scope="col" class="col-title">Должность</th>
                <th scope="col" class="col-phone">Телефон</th>
                <th scope="col" class="col-email">Email</th>
                <th scope="col" class="col-status">Статус</th>
                <th scope="col" class="col-note">Примечание</th>
                <th scope="col" class="col-actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($executors as $index => $executor): ?>
                <tr>
                    <!-- Порядковый номер -->
                    <td class="col-index" data-label="№"><?= $offset + $index + 1 ?><?php business_ui_record_badges($executor); ?></td>

                    <td class="col-id" data-label="Учётная запись">
                        <span class="login-badge">
                            <?= business_ui_escape($executor['account_username']??'Доступ не выдан') ?>
                        </span>
                    </td>

                    <!-- ФИО как кликабельная ссылка на card.php -->
                    <td class="col-name" data-label="ФИО">
                        <a class="executors-view" href="<?= business_ui_escape(business_ui_url('executors','card',(int)($executor['id']??0),business_ui_return('executors'))) ?>">
                            <?= htmlspecialchars($executor['fio_ispolnitelya'] ?? '-') ?>
                        </a>
                    </td>

                    <td class="col-title" data-label="Должность">
                        <span class="position-badge">
                            <?= business_ui_escape($executor['dolzhnost_ispolnitelya'] ?? 'Не указано') ?>
                        </span>
                    </td>
                    <td class="col-phone" data-label="Телефон">
                        <?php if (!empty($executor['telefon'])): ?>
                            <a href="tel:<?= business_ui_escape($executor['telefon'] ?? 'Не указано') ?>" class="phone-badge">
                                 <?= business_ui_escape($executor['telefon'] ?? 'Не указано') ?>
                            </a>
                        <?php endif; ?>
                    </td>
                    <td class="col-email" data-label="Email">
                        <?php if (!empty($executor['email'])): ?>
                            <a href="mailto:<?= business_ui_escape($executor['email'] ?? 'Не указано') ?>" class="email-link">
                                <?= business_ui_escape($executor['email'] ?? 'Не указано') ?>
                            </a>
                        <?php endif; ?>
                    </td>
                    <td class="col-status" data-label="Статус">
                        <?php
                        $status = $executor['status'];
                        $statusClass = 'status-badge ' . ui_employee_status_class((string)$status);
                        ?>
                        <span class="<?= $statusClass ?>">
                            <?= htmlspecialchars($status) ?>
                        </span>
                    </td>
                    <td class="col-note" data-label="Примечание">
                        <span class="note-badge">
                            <?= htmlspecialchars((string)($executor['primechanie'] ?? '') ?? '-') ?>
                        </span>
                    </td>

                    <td class="col-actions actions-cell" data-label="Действия"><?php business_ui_actions('executors', $executor); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div><!-- /.executors-table-wrapper -->
        <?php renderPagination($currentPage, $totalPages, (int)$totalRecords, $perPage); ?>
<p class="registry-jump"><a class="ui-btn" href="#registry-top">К переходам между страницами ↑</a></p>

</div><!-- /.executors-page -->

<?php
require_once __DIR__ . '/../footer.php';
