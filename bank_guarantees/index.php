<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'bank_guarantees';

// Подключаем общий header (с авторизацией, $pdo, main.css и т.п.)
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
require_once __DIR__ . '/../pagination.php';
business_validate_filters();

// Проверка прав доступа
requireAccess('bank_guarantees');

// Получаем параметры фильтров из GET
$filterReestr = $_GET['reestr'] ?? '';
$filterBank = $_GET['bank'] ?? '';
$filterRazmer = $_GET['razmer'] ?? '';
$filterStoimost = $_GET['stoimost'] ?? '';
$filterDataVidachi = $_GET['data_vidachi'] ?? '';
$filterSrokOkonchaniya = $_GET['srok_okonchaniya'] ?? '';
$filterTender = $_GET['tender'] ?? '';
$filterCustomer = $_GET['customer'] ?? '';

// Параметры пагинации
$perPage = paginationPerPage($_GET['per_page'] ?? null);
$currentPage = paginationPage($_GET['page'] ?? null);

// Строим SQL запрос с фильтрами
$sql = "
    SELECT bg.*,
           c.id AS customer_id,
           c.polnoe_naimenovanie AS customer_name,
           t.id AS tender_id,
           t.nomer_procedury AS tender_number
    FROM bank_guarantees bg
    LEFT JOIN customers c ON bg.customer_id = c.id
    LEFT JOIN tenders   t ON bg.tender_id   = t.id
    WHERE 1=1
";
[$uiWhere,$uiParams] = business_ui_scope('bank_guarantees','bg');
foreach ($uiWhere as $uiCondition) $sql .= ' AND '.str_replace(array_keys($uiParams), array_fill(0,count($uiParams),'?'),$uiCondition);
$params = array_values($uiParams);

if ($filterReestr !== '') {
    $sql .= ' AND bg.reestr_nomer LIKE ?';
    $params[] = '%' . $filterReestr . '%';
}

if ($filterBank !== '') {
    $sql .= ' AND bg.bank_garant LIKE ?';
    $params[] = '%' . $filterBank . '%';
}

if ($filterRazmer !== '') {
    $sql .= ' AND bg.razmer_garantii LIKE ?';
    $params[] = '%' . $filterRazmer . '%';
}

if ($filterStoimost !== '') {
    $sql .= ' AND bg.stoimost_garantii LIKE ?';
    $params[] = '%' . $filterStoimost . '%';
}

if (!empty($filterDataVidachi)) {
    $sql .= ' AND bg.data_vidachi LIKE ?';
    $params[] = '%' . $filterDataVidachi . '%';
}

if (!empty($filterSrokOkonchaniya)) {
    $sql .= ' AND bg.srok_okonchaniya LIKE ?';
    $params[] = '%' . $filterSrokOkonchaniya . '%';
}

if ($filterTender !== '') {
    $sql .= ' AND t.nomer_procedury LIKE ?';
    $params[] = '%' . $filterTender . '%';
}

if ($filterCustomer !== '') {
    $sql .= ' AND c.polnoe_naimenovanie LIKE ?';
    $params[] = '%' . $filterCustomer . '%';
}

$sql .= ' ORDER BY bg.id';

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
$bank_guarantees = $stmt->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__ . '/../header.php';
?>
        <!-- Подключаем стили, адаптированные для банка гарантий -->
        <link rel="stylesheet" href="<?= getThemeCSS('bank_guarantees.css') ?>?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= getThemeCSS('filters.css') ?>">

    <div class="bankg-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>
<?php business_ui_list_heading('bank_guarantees'); ?>
<div class="registry-top-pagination" id="registry-top"><?php renderPagination($currentPage,$totalPages,(int)$totalRecords,$perPage); ?></div>
<?php business_ui_empty('bank_guarantees',(int)$totalRecords); ?>

        <!-- Форма фильтров -->
        <form method="GET" action="<?= $baseUrl ?>/bank_guarantees/index.php" class="bankg-filters-form">
<?php business_ui_filter_context(); ?>
<input type="hidden" name="archived" value="<?= ($_GET['archived']??'')==='1'?'1':'0' ?>">
            <input type="hidden" name="per_page" value="<?= (int)$perPage ?>">
            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-reestr">Реестровый номер:</label>
                <input type="text"
                       name="reestr"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterReestr) ?>"
                       placeholder="Поиск" id="bank_guarantees-filter-reestr">
            </div>

            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-bank">Банк-гарант:</label>
                <input type="text"
                       name="bank"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterBank) ?>"
                       placeholder="Поиск" id="bank_guarantees-filter-bank">
            </div>

            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-razmer">Размер гарантии:</label>
                <input type="text"
                       name="razmer"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterRazmer) ?>"
                       placeholder="Поиск" id="bank_guarantees-filter-razmer">
            </div>

            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-stoimost">Стоимость гарантии:</label>
                <input type="text"
                       name="stoimost"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterStoimost) ?>"
                       placeholder="Поиск" id="bank_guarantees-filter-stoimost">
            </div>

            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-data_vidachi">Дата выдачи:</label>
                <input type="date"
                       name="data_vidachi"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterDataVidachi) ?>" id="bank_guarantees-filter-data_vidachi">
            </div>

            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-srok_okonchaniya">Срок окончания:</label>
                <input type="date"
                       name="srok_okonchaniya"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterSrokOkonchaniya) ?>" id="bank_guarantees-filter-srok_okonchaniya">
            </div>

            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-tender">Тендер:</label>
                <input type="text"
                       name="tender"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterTender) ?>"
                       placeholder="Номер тендера" id="bank_guarantees-filter-tender">
            </div>

            <div class="bankg-filter-item">
                <label class="bankg-filter-label" for="bank_guarantees-filter-customer">Заказчик:</label>
                <input type="text"
                       name="customer"
                       class="bankg-filter-input"
                       value="<?= htmlspecialchars($filterCustomer) ?>"
                       placeholder="Название заказчика" id="bank_guarantees-filter-customer">
            </div>

            <div class="bankg-filter-actions">
                <button type="submit" class="bankg-filter-button apply ui-btn ui-btn--primary">Применить</button>
                <a href="<?= $baseUrl ?>/bank_guarantees/index.php" class="bankg-filter-button reset ui-btn">Сбросить</a>
            </div>
        </form>

        <!-- Кнопка &laquo;Добавить гарантию&raquo; -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <?php if (hasFormAccess('bank_guarantees') && ($_GET['archived']??'')!=='1'): ?><a class="bankg-btn ui-btn ui-btn--primary" href="<?= business_ui_escape(business_ui_url('bank_guarantees','create')) ?>">Добавить гарантию</a><?php endif; ?>

            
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
        <div class="bankg-table-wrapper">
            <table class="bankg-table crm-table crm-table--cards" data-module="bank_guarantees">
                <thead>
                <tr>
                    <th scope="col" class="col-index" aria-label="Номер записи">№</th>
                    <th scope="col" class="col-id">Реестровый номер</th>
                    <th scope="col" class="col-name">Банк-гарант</th>
                    <th scope="col" class="col-money">Размер гарантии</th>
                    <th scope="col" class="col-money">Стоимость гарантии</th>
                    <th scope="col" class="col-date">Дата выдачи</th>
                    <th scope="col" class="col-date">Срок окончания</th>
                    <th scope="col" class="col-id">Тендер</th>
                    <th scope="col" class="col-name">Заказчик</th>
                    <th scope="col" class="col-documents">Документы</th>
                    <th scope="col" class="col-note">Примечание</th>
                    <th scope="col" class="col-actions">Действия</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($bank_guarantees as $index => $bg): ?>
                    <tr>
                        <!-- Порядковый номер -->
                        <td class="col-index" data-label="№"><?= $offset + $index + 1 ?><?php business_ui_record_badges($bg); ?></td>

                        <td class="col-id" data-label="Реестровый номер">
                            <span class="registry-badge">
                                <?= htmlspecialchars($bg['reestr_nomer'] ?? '-') ?>
                            </span>
                        </td>
                        <td class="col-name" data-label="Банк-гарант">
                            <span class="bank-badge">
                                <?= htmlspecialchars($bg['bank_garant'] ?? '-') ?>
                            </span>
                        </td>

                        <!-- Размер гарантии -->
                        <td class="col-money" data-label="Размер гарантии"><?= business_ui_value($pdo,'razmer_garantii',$bg['razmer_garantii']??null) ?></td>

                        <!-- Стоимость гарантии -->
                        <td class="col-money" data-label="Стоимость гарантии"><?= business_ui_value($pdo,'stoimost_garantii',$bg['stoimost_garantii']??null) ?></td>

                        <td class="col-date" data-label="Дата выдачи">
                            <?php
                            $d = $bg['data_vidachi'] ?? '';
                            if ($d) {
                                $date = date('d.m.Y', strtotime($d));
                                ?>
                                <span class="date-badge"><?= htmlspecialchars($date) ?></span>
                                <?php
                            }
                            ?>
                        </td>

                        <td class="col-date" data-label="Срок окончания">
                            <?php
                            $s = $bg['srok_okonchaniya'] ?? '';
                            if ($s) {
                                $date = date('d.m.Y', strtotime($s));
                                ?>
                                <span class="date-badge"><?= htmlspecialchars($date) ?></span>
                                <?php
                            }
                            ?>
                        </td>


                        <!-- Тендер -->
                        <td class="col-id" data-label="Тендер">
                            <?php if (!empty($bg['tender_id'])): ?>
                                <a href="<?= business_ui_escape(business_ui_url('tenders','card',(int)($bg['tender_id']??0),business_ui_return('bank_guarantees'))) ?>" class="tender-link">
                                    <?= htmlspecialchars($bg['tender_number'] ?? '-') ?>
                                </a>
                            <?php else: ?>
                                <span class="tender-badge">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Заказчик -->
                        <td class="col-name" data-label="Заказчик">
                            <?php if (!empty($bg['customer_id'])): ?>
                                <a href="<?= business_ui_escape(business_ui_url('customers','card',(int)($bg['customer_id']??0),business_ui_return('bank_guarantees'))) ?>" class="customer-link">
                                    <?= htmlspecialchars($bg['customer_name'] ?? '-') ?>
                                </a>
                            <?php else: ?>
                                <span class="customer-badge">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Документы -->
                        <td class="documents-col col-documents" data-label="Документы">
                            <?php
                            $docsStr = trim($bg['dokumenty'] ?? '');

                            // Если пусто или "[]", выводим
                            if ($docsStr === '' || $docsStr === '[]') {
                                echo '<span class="no-docs-badge">Документы отсутствуют</span>';
                            } else {
                                // Пробуем раскодировать как JSON
                                $maybeJson = json_decode($docsStr, true);

                                if (json_last_error() === JSON_ERROR_NONE && is_array($maybeJson)) {
                                    // Если это реальный JSON-массив
                                    if (count($maybeJson) === 0) {
                                        echo '<span class="no-docs-badge">Документы отсутствуют</span>';
                                    } else {
                                        // Перебираем каждый элемент массива (URL к файлу)
                                        foreach ($maybeJson as $docUrl) {
                                            $encodedName = business_document_name($docUrl);
                                            $decodedName = rawurldecode($encodedName);
                                            ?>
                                            <div class="doc-wrap">
                                                <a href="<?= htmlspecialchars(documentUrl($docUrl), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="doc-link">
                                                    📎 <?= htmlspecialchars($decodedName) ?>
                                                </a>
                                            </div>
                                            <?php
                                        }
                                    }
                                } else {
                                    // Fallback: старый вариант, когда храним всё одной строкой
                                    $cleanStr = preg_replace('#^/bank_guarantees/guarantees/#', '', $docsStr);
                                    $parts = explode('/bank_guarantees/guarantees/', $cleanStr);
                                    $parts = array_filter($parts);

                                    if (empty($parts)) {
                                        // Один файл
                                        $encodedName = business_document_name($docsStr);
                                        $decodedName = rawurldecode($encodedName);
                                        ?>
                                        <div class="doc-wrap">
                                            <a href="<?= htmlspecialchars(documentUrl($docsStr), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="doc-link">
                                                📎 <?= htmlspecialchars($decodedName) ?>
                                            </a>
                                        </div>
                                        <?php
                                    } else {
                                        // Несколько файлов
                                        foreach ($parts as $p) {
                                            $docPath = '/bank_guarantees/guarantees/' . $p;
                                            $encodedName = business_document_name($docPath);
                                            $decodedName = rawurldecode($encodedName);
                                            ?>
                                            <div class="doc-wrap">
                                                <a href="<?= htmlspecialchars(documentUrl($docPath), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="doc-link">
                                                    📎 <?= htmlspecialchars($decodedName) ?>
                                                </a>
                                            </div>
                                            <?php
                                        }
                                    }
                                }
                            }
                            ?>
                        </td>

                        <!-- Примечание -->
                        <td class="col-note" data-label="Примечание">
                            <span class="note-badge">
                                <?= htmlspecialchars((string)($bg['primechanie'] ?? '') ?? '-') ?>
                            </span>
                        </td>

                        <!-- Действия -->
                        <td class="col-actions actions-cell" data-label="Действия"><?php business_ui_actions('bank_guarantees', $bg); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div><!-- /.bankg-table-wrapper -->
        <?php renderPagination($currentPage, $totalPages, (int)$totalRecords, $perPage); ?>
<p class="registry-jump"><a class="ui-btn" href="#registry-top">К переходам между страницами ↑</a></p>
    </div><!-- /.bankg-page -->



<?php
require_once __DIR__ . '/../footer.php';
