<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'contracts';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
require_once __DIR__ . '/../pagination.php';
business_validate_filters(); // общий header + main.css + config + session_start()

// Проверка прав доступа
requireAccess('contracts');

// --- Шаг A. Сформируем список всех доступных лет (по дате окончания) ---
$sqlYears = "
    SELECT DISTINCT YEAR(data_okonchaniya) AS year
    FROM contracts
    WHERE data_okonchaniya IS NOT NULL

    ORDER BY year DESC
";
$yearsStmt = $pdo->query($sqlYears);
$yearsList = $yearsStmt->fetchAll(PDO::FETCH_COLUMN);  // массив (например, [2026, 2025, 2024...])

// Текущий год
$currentYear = date('Y');

// --- Шаг B. Считываем GET‑параметры (если есть). Если нет, по умолчанию = текущий год
if (isset($_GET['filter_end_year'])) {
    $filterEndYear = $_GET['filter_end_year'];  // "все" (пусто) или конкретный год
} else {
    $filterEndYear = '';  // По умолчанию показываем все договоры, включая завершенные.
}

$filterNumber         = $_GET['filter_number']          ?? '';
$filterPredmet        = $_GET['filter_predmet']         ?? '';
$filterCustomer       = $_GET['filter_customer']        ?? '';
$filterDateStartFrom  = $_GET['filter_date_start_from'] ?? '';
$filterDateStartTo    = $_GET['filter_date_start_to']   ?? '';

// Параметры пагинации
$perPage = paginationPerPage($_GET['per_page'] ?? null);
$currentPage = paginationPage($_GET['page'] ?? null);

// Сортировка по дате начала
$sortStart = $_GET['sort_start'] ?? 'desc';
if (!in_array($sortStart, ['asc','desc'], true)) {
    $sortStart = 'desc';
}

// --- Шаг C. Формируем основной SQL с фильтрами ---
$sql = "
    SELECT
        c.*,
        cust.polnoe_naimenovanie,
        cust.inn,
        cust.id AS customer_id
    FROM contracts c
    LEFT JOIN customers cust ON c.customer_id = cust.id
    WHERE 1=1
";
[$uiWhere,$params] = business_ui_scope('contracts','c');
$sql .= ' AND '.implode(' AND ',$uiWhere);

// Фильтр: номер
if ($filterNumber !== '') {
    $sql .= " AND c.nomer_dogovora LIKE :number ";
    $params[':number'] = "%{$filterNumber}%";
}

// Фильтр: предмет
if ($filterPredmet !== '') {
    $sql .= " AND c.predmet_dogovora LIKE :predmet ";
    $params[':predmet'] = "%{$filterPredmet}%";
}

// Фильтр: заказчик (ИНН или наименование)
if ($filterCustomer !== '') {
    $sql .= " AND (cust.polnoe_naimenovanie LIKE :cust OR cust.inn LIKE :custName) ";
    $params[':cust'] = "%{$filterCustomer}%";
    $params[':custName'] = "%{$filterCustomer}%";
}

// Фильтр: дата начала &laquo;от&raquo;
if ($filterDateStartFrom !== '') {
    $sql .= " AND c.data_nachala >= :dateStartFrom ";
    $params[':dateStartFrom'] = $filterDateStartFrom;
}
// Фильтр: дата начала &laquo;до&raquo;
if ($filterDateStartTo !== '') {
    $sql .= " AND c.data_nachala <= :dateStartTo ";
    $params[':dateStartTo'] = $filterDateStartTo;
}

// Фильтр: год окончания (если не пуст)
if ($filterEndYear !== '') {
    $sql .= " AND YEAR(c.data_okonchaniya) = :endYear ";
    $params[':endYear'] = $filterEndYear;
}

// Сортировка
$sql .= " ORDER BY c.data_nachala " . strtoupper($sortStart) . ", c.id ASC";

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
$sql .= " LIMIT :limit OFFSET :offset";

// --- Шаг D. Выполняем ---
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__ . '/../header.php';
?>
<!-- Подключаем модульные стили -->
<link rel="stylesheet" href="<?= getThemeCSS('contracts.css') ?>?v=<?= time() ?>">
<link rel="stylesheet" href="<?= getThemeCSS('filters.css') ?>?v=<?= time() ?>">

<style>
    /* Добавим стили для .doc-wrap, чтобы ограничить ширину и переносить длинные ссылки */
    .doc-wrap {
        min-width: 200px;          /* например, ограничиваем до 200px */
        display: inline-block;
        word-wrap: break-word;     /* поддержка в старых браузерах */
        overflow-wrap: anywhere;   /* современный перенос */
        white-space: normal;
        vertical-align: top;
    }
</style>

<div class="contracts-page">

<h1><?= htmlspecialchars($pageHeading) ?></h1>
<?php business_ui_list_heading('contracts'); ?>
<div class="registry-top-pagination" id="registry-top"><?php renderPagination($currentPage,$totalPages,(int)$totalRecords,$perPage); ?></div>
<?php business_ui_empty('contracts',(int)$totalRecords); ?>

    <!-- Форма фильтров -->
    <form class="contracts-filters-form" method="get"><?php business_ui_filter_context(); ?>
<input type="hidden" name="archived" value="<?= ($_GET['archived']??'')==='1'?'1':'0' ?>">
            <input type="hidden" name="per_page" value="<?= (int)$perPage ?>">

        <!-- Номер -->
        <div class="contracts-filter-item">
            <label class="contracts-filter-label" for="contracts-filter-filter_number">Номер:</label>
            <input type="text" name="filter_number"
                   class="contracts-filter-input"
                   value="<?= htmlspecialchars($filterNumber) ?>" id="contracts-filter-filter_number">
        </div>

        <!-- Предмет -->
        <div class="contracts-filter-item">
            <label class="contracts-filter-label" for="contracts-filter-filter_predmet">Предмет:</label>
            <input type="text" name="filter_predmet"
                   class="contracts-filter-input"
                   value="<?= htmlspecialchars($filterPredmet) ?>" id="contracts-filter-filter_predmet">
        </div>

        <!-- Заказчик -->
        <div class="contracts-filter-item">
            <label class="contracts-filter-label" for="contracts-filter-filter_customer">Заказчик:</label>
            <input type="text" name="filter_customer"
                   class="contracts-filter-input"
                   placeholder="ИНН или Название"
                   value="<?= htmlspecialchars($filterCustomer) ?>" id="contracts-filter-filter_customer">
        </div>

        <!-- Год окончания -->
        <div class="contracts-filter-item">
            <label class="contracts-filter-label" for="contracts-filter-filter_end_year">Год окончания:</label>
            <select name="filter_end_year" class="contracts-filter-input" id="contracts-filter-filter_end_year">
                <option value=""
                    <?php if ($filterEndYear === '') echo 'selected'; ?>>
                    Все года
                </option>
                <?php foreach ($yearsList as $yr): ?>
                    <option value="<?= $yr ?>"
                        <?php if ($filterEndYear == $yr) echo 'selected'; ?>>
                        <?= $yr ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Сортировка (дата начала) -->
        <div class="contracts-filter-item">
            <label class="contracts-filter-label" for="contracts-filter-sort_start">Сортировка:</label>
            <select name="sort_start" class="contracts-filter-input" id="contracts-filter-sort_start">
                <option value="desc" <?= ($sortStart==='desc' ? 'selected' : '') ?>>
                    Новые → Старые
                </option>
                <option value="asc" <?= ($sortStart==='asc' ? 'selected' : '') ?>>
                    Старые → Новые
                </option>
            </select>
        </div>

        <!-- Дата начала ОТ -->
        <div class="contracts-filter-item">
            <label class="contracts-filter-label" for="contracts-filter-filter_date_start_from">Дата с:</label>
            <input type="date" name="filter_date_start_from"
                   class="contracts-filter-input"
                   value="<?= htmlspecialchars($filterDateStartFrom) ?>" id="contracts-filter-filter_date_start_from">
        </div>

        <!-- Дата начала ДО -->
        <div class="contracts-filter-item">
            <label class="contracts-filter-label" for="contracts-filter-filter_date_start_to">Дата по:</label>
            <input type="date" name="filter_date_start_to"
                   class="contracts-filter-input"
                   value="<?= htmlspecialchars($filterDateStartTo) ?>" id="contracts-filter-filter_date_start_to">
        </div>

        <!-- Кнопки -->
        <div class="contracts-filter-actions">
            <button type="submit" class="contracts-filter-button apply ui-btn ui-btn--primary">
                Применить
            </button>
            <a href="<?= $baseUrl ?>/contracts/index.php" class="contracts-filter-button reset ui-btn">
                Сбросить
            </a>
        </div>
    </form>

    <!-- Кнопка "Добавить договор" -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <?php if (hasFormAccess('contracts') && ($_GET['archived']??'')!=='1'): ?><a class="contracts-btn ui-btn ui-btn--primary" href="<?= business_ui_escape(business_ui_url('contracts','create')) ?>">
            Добавить договор
        </a><?php endif; ?>

        
    </div>

    <script>
    function changePerPage(value) {
        const url = new window.URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.set('page', '1');
        window.location.assign(url.href);
    }
    </script>

    <!-- Таблица -->
    <div class="contracts-table-wrapper">
        <table class="contracts-table crm-table crm-table--cards" data-module="contracts">
            <thead>
            <tr>
                <th scope="col" class="col-index" aria-label="Номер записи">№</th>
                <th scope="col" class="col-id">Номер</th>
                <th scope="col" class="col-title">Предмет</th>
                <th scope="col" class="col-date">Дата начала</th>
                <th scope="col" class="col-date">Дата окончания</th>
                <th scope="col" class="col-status">Автопродление</th>
                <th scope="col" class="col-money">Стоимость</th>
                <th scope="col" class="col-documents">Документы</th>
                <th scope="col" class="col-note">Примечание</th>
                <th scope="col" class="col-name">Заказчик</th>
                <th scope="col" class="col-actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($contracts as $index => $contract): ?>
                <tr>
                    <td class="col-index" data-label="№"><?= $offset + $index + 1 ?><?php business_ui_record_badges($contract); ?></td>

                    <!-- Номер -->
                    <td class="col-id" data-label="Номер">
                        <span class="contract-number-badge"><?= business_ui_escape($contract['nomer_dogovora'] ?? 'Не указано') ?></span>
                    </td>

                    <!-- Предмет -->
                    <td class="col-title" data-label="Предмет">
                        <span class="contract-subject-badge"><?= business_ui_escape($contract['predmet_dogovora'] ?? 'Не указано') ?></span>
                    </td>

                    <!-- Дата начала (d.m.Y) -->
                    <td class="col-date" data-label="Дата начала">
                        <?php
                        $startDate = $contract['data_nachala'];
                        if (!empty($startDate) && $startDate !== '0000-00-00') {
                            echo '<span class="date-badge">' . date('d.m.Y', strtotime($startDate)) . '</span>';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>

                    <!-- Дата окончания (d.m.Y) -->
                    <td class="col-date" data-label="Дата окончания">
                        <?php
                        $endDate = $contract['data_okonchaniya'];
                        if (!empty($endDate) && $endDate !== '0000-00-00') {
                            echo '<span class="date-badge">' . date('d.m.Y', strtotime($endDate)) . '</span>';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>

                    <!-- Автопродление -->
                    <td class="col-status" data-label="Автопродление">
                        <?php if (!empty($contract['avtoprodlenie_dogovora'])): ?>
                            <span class="status-badge">
                                <?= business_ui_escape($contract['avtoprodlenie_dogovora'] ?? 'Не указано') ?>
                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- Стоимость -->
                    <td class="col-money" data-label="Стоимость"><?= business_ui_value($pdo,'stoimost_dogovora',$contract['stoimost_dogovora']??null) ?></td>

                    <!-- Документы -->
                    <td class="col-documents" data-label="Документы">
                        <?php
                        $docsStr = trim($contract['dokumenty'] ?? '');
                        if ($docsStr === '') {
                            echo '-';
                        } else {
                            // Разбиваем строку документов на массив, отсекая пустые элементы
                            $docsArr = business_document_paths($docsStr);
                            if (empty($docsArr)) {
                                echo '-';
                            } else {
                                // Выводим ссылки на документы в одну строку через пробел
                                $links = [];
                                foreach ($docsArr as $docPath) {
                                    $fileName = business_document_name($docPath);
                                    $links[] = sprintf(
                                        '<a href="%s" target="_blank">%s</a>',
                                        htmlspecialchars(documentUrl($docPath), ENT_QUOTES, 'UTF-8'),
                                        htmlspecialchars($fileName)
                                    );
                                }
                                echo implode(' &nbsp; ', $links); // Links displayed in one line separated by space
                            }
                        }
                        ?>
                    </td>

                    <!-- Примечание -->
                    <td class="col-note" data-label="Примечание">
                        <span class="note-badge"><?= htmlspecialchars((string)($contract['primechanie'] ?? '')) ?></span>
                    </td>

                    <!-- Заказчик -->
                    <td class="col-name" data-label="Заказчик">
                        <a href="<?= business_ui_escape(business_ui_url('customers','card',(int)($contract['customer_id']??0),business_ui_return('contracts'))) ?>">
                            <?= business_ui_escape($contract['polnoe_naimenovanie'] ?? 'Не указано') ?>
                        </a>
                    </td>

                    <!-- Действия -->
                    <td class="col-actions actions-cell" data-label="Действия"><?php business_ui_actions('contracts', $contract); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div><!-- /.contracts-table-wrapper -->
        <?php renderPagination($currentPage, $totalPages, (int)$totalRecords, $perPage); ?>
<p class="registry-jump"><a class="ui-btn" href="#registry-top">К переходам между страницами ↑</a></p>

</div><!-- /.contracts-page -->

<?php
require_once __DIR__ . '/../footer.php';
?>
