<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'commercial_offers';

// подключаем header с $pdo, авторизацией и main.css
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
require_once __DIR__ . '/../pagination.php';
business_validate_filters();

// Проверка прав доступа
requireAccess('commercial_offers');

// Получаем параметры фильтров из GET
$filterTema = $_GET['tema'] ?? '';
$filterTip = $_GET['tip'] ?? '';
$filterDataOtpravki = $_GET['data_otpravki'] ?? '';
$filterDataOtveta = $_GET['data_otveta'] ?? '';
$filterRezultat = $_GET['rezultat'] ?? '';
$filterPrimechanie = $_GET['primechanie'] ?? '';
$filterCustomer = $_GET['customer'] ?? '';

// Параметры пагинации
$perPage = paginationPerPage($_GET['per_page'] ?? null);
$currentPage = paginationPage($_GET['page'] ?? null);

// Строим SQL запрос с фильтрами
$sql = "SELECT co.*, cust.polnoe_naimenovanie AS customer_name
        FROM commercial_offers co
        LEFT JOIN customers cust ON co.customer_id = cust.id
        WHERE 1=1";
[$uiWhere,$uiParams] = business_ui_scope('commercial_offers','co');
foreach ($uiWhere as $uiCondition) $sql .= ' AND '.str_replace(array_keys($uiParams), array_fill(0,count($uiParams),'?'),$uiCondition);
$params = array_values($uiParams);

if ($filterTema !== '') {
    $sql .= ' AND co.tema_predlozheniya LIKE ?';
    $params[] = '%' . $filterTema . '%';
}

if (!empty($filterTip)) {
    $sql .= ' AND co.tip_predlozheniya = ?';
    $params[] = $filterTip;
}

if (!empty($filterDataOtpravki)) {
    $sql .= ' AND co.data_otpravki LIKE ?';
    $params[] = '%' . $filterDataOtpravki . '%';
}

if (!empty($filterDataOtveta)) {
    $sql .= ' AND co.data_otveta LIKE ?';
    $params[] = '%' . $filterDataOtveta . '%';
}

if ($filterRezultat !== '') {
    $sql .= ' AND co.rezultat LIKE ?';
    $params[] = '%' . $filterRezultat . '%';
}

if ($filterPrimechanie !== '') {
    $sql .= ' AND co.primechanie LIKE ?';
    $params[] = '%' . $filterPrimechanie . '%';
}

if ($filterCustomer !== '') {
    $sql .= ' AND cust.polnoe_naimenovanie LIKE ?';
    $params[] = '%' . $filterCustomer . '%';
}

$sql .= ' ORDER BY co.id';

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
$offers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// функция для разбора поля «dokumenty»
function parseDocumentsField($dokumentyStr)
{
    $dokumentyStr = trim((string)$dokumentyStr);
    if ($dokumentyStr === '' || $dokumentyStr === '[]') {
        return [];
    }
    $tryJson = json_decode($dokumentyStr, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($tryJson)) {
        return $tryJson;
    }
    return array_filter(explode(',', $dokumentyStr));
}
require_once __DIR__ . '/../header.php';
?>
    <link rel="stylesheet" href="<?= getThemeCSS('commercial_offers.css') ?>?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= getThemeCSS('filters.css') ?>">

<div class="bankg-page">
    <h1><?= htmlspecialchars($pageHeading) ?></h1>
<?php business_ui_list_heading('commercial_offers'); ?>
<div class="registry-top-pagination" id="registry-top"><?php renderPagination($currentPage,$totalPages,(int)$totalRecords,$perPage); ?></div>
<?php business_ui_empty('commercial_offers',(int)$totalRecords); ?>

    <!-- Форма фильтров -->
    <form method="GET" action="<?= $baseUrl ?>/commercial_offers/index.php" class="bankg-filters-form">
<?php business_ui_filter_context(); ?>
<input type="hidden" name="archived" value="<?= ($_GET['archived']??'')==='1'?'1':'0' ?>">
            <input type="hidden" name="per_page" value="<?= (int)$perPage ?>">
        <div class="bankg-filter-item">
            <label class="bankg-filter-label" for="commercial_offers-filter-tema">Тема:</label>
            <input type="text"
                   name="tema"
                   class="bankg-filter-input"
                   value="<?= htmlspecialchars($filterTema) ?>"
                   placeholder="Поиск по теме" id="commercial_offers-filter-tema">
        </div>

        <div class="bankg-filter-item">
            <label class="bankg-filter-label" for="commercial_offers-filter-tip">Тип:</label>
            <select name="tip" class="bankg-filter-input" id="commercial_offers-filter-tip">
                <option value="">(все)</option>
                <option value="Аудит" <?= $filterTip === 'Аудит' ? 'selected' : '' ?>>Аудит</option>
                <option value="Аутсорсинг" <?= $filterTip === 'Аутсорсинг' ? 'selected' : '' ?>>Аутсорсинг</option>
                <option value="Безопасность" <?= $filterTip === 'Безопасность' ? 'selected' : '' ?>>Безопасность</option>
                <option value="Дизайн" <?= $filterTip === 'Дизайн' ? 'selected' : '' ?>>Дизайн</option>
                <option value="ИТ-услуги" <?= $filterTip === 'ИТ-услуги' ? 'selected' : '' ?>>ИТ-услуги</option>
                <option value="Консалтинг" <?= $filterTip === 'Консалтинг' ? 'selected' : '' ?>>Консалтинг</option>
                <option value="Логистика" <?= $filterTip === 'Логистика' ? 'selected' : '' ?>>Логистика</option>
                <option value="Маркетинг" <?= $filterTip === 'Маркетинг' ? 'selected' : '' ?>>Маркетинг</option>
                <option value="Мероприятия" <?= $filterTip === 'Мероприятия' ? 'selected' : '' ?>>Мероприятия</option>
                <option value="Образование" <?= $filterTip === 'Образование' ? 'selected' : '' ?>>Образование</option>
                <option value="Поставка" <?= $filterTip === 'Поставка' ? 'selected' : '' ?>>Поставка</option>
                <option value="Разработка ПО" <?= $filterTip === 'Разработка ПО' ? 'selected' : '' ?>>Разработка ПО</option>
                <option value="Реклама" <?= $filterTip === 'Реклама' ? 'selected' : '' ?>>Реклама</option>
                <option value="Сервисные услуги" <?= $filterTip === 'Сервисные услуги' ? 'selected' : '' ?>>Сервисные услуги</option>
                <option value="Финансовые услуги" <?= $filterTip === 'Финансовые услуги' ? 'selected' : '' ?>>Финансовые услуги</option>
                <option value="Юридические услуги" <?= $filterTip === 'Юридические услуги' ? 'selected' : '' ?>>Юридические услуги</option>
            </select>
        </div>

        <div class="bankg-filter-item">
            <label class="bankg-filter-label" for="commercial_offers-filter-data_otpravki">Дата отправки:</label>
            <input type="date"
                   name="data_otpravki"
                   class="bankg-filter-input"
                   value="<?= htmlspecialchars($filterDataOtpravki) ?>" id="commercial_offers-filter-data_otpravki">
        </div>

        <div class="bankg-filter-item">
            <label class="bankg-filter-label" for="commercial_offers-filter-data_otveta">Дата ответа:</label>
            <input type="date"
                   name="data_otveta"
                   class="bankg-filter-input"
                   value="<?= htmlspecialchars($filterDataOtveta) ?>" id="commercial_offers-filter-data_otveta">
        </div>

        <div class="bankg-filter-item">
            <label class="bankg-filter-label" for="commercial_offers-filter-rezultat">Результат:</label>
            <input type="text"
                   name="rezultat"
                   class="bankg-filter-input"
                   value="<?= htmlspecialchars($filterRezultat) ?>"
                   placeholder="Поиск" id="commercial_offers-filter-rezultat">
        </div>

        <div class="bankg-filter-item">
            <label class="bankg-filter-label" for="commercial_offers-filter-primechanie">Примечание:</label>
            <input type="text"
                   name="primechanie"
                   class="bankg-filter-input"
                   value="<?= htmlspecialchars($filterPrimechanie) ?>"
                   placeholder="Поиск" id="commercial_offers-filter-primechanie">
        </div>

        <div class="bankg-filter-item">
            <label class="bankg-filter-label" for="commercial_offers-filter-customer">Заказчик:</label>
            <input type="text"
                   name="customer"
                   class="bankg-filter-input"
                   value="<?= htmlspecialchars($filterCustomer) ?>"
                   placeholder="Название заказчика" id="commercial_offers-filter-customer">
        </div>

        <div class="bankg-filter-actions">
            <button type="submit" class="bankg-filter-button apply ui-btn ui-btn--primary">Применить</button>
            <a href="<?= $baseUrl ?>/commercial_offers/index.php" class="bankg-filter-button reset ui-btn">Сбросить</a>
        </div>
    </form>

    <!-- кнопка -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <?php if (hasFormAccess('commercial_offers') && ($_GET['archived']??'')!=='1'): ?><a class="bankg-btn ui-btn ui-btn--primary" href="<?= business_ui_escape(business_ui_url('commercial_offers','create')) ?>">Добавить предложение</a><?php endif; ?>

        
    </div>

    <script>
    function changePerPage(value) {
        const url = new window.URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.set('page', '1');
        window.location.assign(url.href);
    }
    </script>

    <div class="bankg-table-wrapper">
        <table class="bankg-table crm-table crm-table--cards" data-module="commercial_offers">
            <thead>
            <tr>
                <th scope="col" class="col-index" aria-label="Номер записи">№</th>
                <th scope="col" class="col-title">Тема</th>
                <th scope="col" class="col-status">Тип</th>
                <th scope="col" class="col-date">Дата отправки</th>
                <th scope="col" class="col-date">Дата ответа</th>
                <th scope="col" class="col-status">Результат</th>
                <th scope="col" class="col-documents">Документы</th>
                <th scope="col" class="col-note">Примечание</th>
                <th scope="col" class="col-name">Заказчик</th>
                <th scope="col" class="col-actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($offers as $index => $offer): ?>
                <tr>
                    <td class="col-index" data-label="№"><?= $index + 1 + $offset ?><?php business_ui_record_badges($offer); ?></td>
                    <td class="col-title" data-label="Тема"><span class="tema-badge"><?= htmlspecialchars($offer['tema_predlozheniya'] ?? '') ?></span></td>
                    <td class="col-status" data-label="Тип"><span class="tip-badge"><?= htmlspecialchars($offer['tip_predlozheniya'] ?? '') ?></span></td>
                    <td class="col-date" data-label="Дата отправки">
                        <?php
                        $d = $offer['data_otpravki'] ?? '';
                        if ($d) {
                            $date = date('d.m.Y', strtotime($d));
                            ?>
                            <span class="date-badge"><?= htmlspecialchars($date) ?></span>
                            <?php
                        }
                        ?>
                    </td>
                    <td class="col-date" data-label="Дата ответа">
                        <?php
                        $s = $offer['data_otveta'] ?? '';
                        if ($s) {
                            $date = date('d.m.Y', strtotime($s));
                            ?>
                            <span class="date-badge"><?= htmlspecialchars($date) ?></span>
                            <?php
                        } else {
                            echo '<span class="no-data">—</span>';
                        }
                        ?>
                    </td>
                    <td class="col-status" data-label="Результат"><span class="rezultat-badge"><?= htmlspecialchars($offer['rezultat'] ?? '—') ?></span></td>
                    <td class="documents-col col-documents" data-label="Документы">
                        <?php
                        $docs = parseDocumentsField($offer['dokumenty'] ?? '');
                        if (empty($docs)) {
                            echo '<span class="no-docs-badge">Документы отсутствуют</span>';
                        } else {
                            foreach ($docs as $docUrl) {
                                $encodedName = business_document_name($docUrl);
                                $decodedName = rawurldecode($encodedName);
                                ?>
                                <div class="doc-wrap">
                                    <a href="<?= htmlspecialchars(documentUrl($docUrl), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="doc-link">
                                        <?= htmlspecialchars($decodedName) ?>
                                    </a>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </td>
                    <td class="col-note" data-label="Примечание"><span class="primechanie-badge"><?= htmlspecialchars((string)($offer['primechanie'] ?? '') ?? '—') ?></span></td>
                    <td class="col-name" data-label="Заказчик">
                        <?php if (!empty($offer['customer_id']) && !empty($offer['customer_name'])): ?>
                            <a href="<?= business_ui_escape(business_ui_url('customers','card',(int)($offer['customer_id']??0),business_ui_return('commercial_offers'))) ?>" class="zakazchik-badge" style="text-decoration: none;">
                                <?= business_ui_escape($offer['customer_name'] ?? 'Не указано') ?>
                            </a>
                        <?php else: ?>
                            <span class="zakazchik-badge">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-actions actions-cell" data-label="Действия"><?php business_ui_actions('commercial_offers', $offer); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
        <?php renderPagination($currentPage, $totalPages, (int)$totalRecords, $perPage); ?>
<p class="registry-jump"><a class="ui-btn" href="#registry-top">К переходам между страницами ↑</a></p>
</div>


<?php require_once __DIR__ . '/../footer.php'; ?>
