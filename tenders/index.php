<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'tenders';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
require_once __DIR__ . '/../pagination.php';
business_validate_filters(); // общий header + main.css + config + session_start()

// Проверка прав доступа
requireAccess('tenders');

/***********************************************************
 * 1) Подготовка списка (год-месяц) из БД
 ***********************************************************/
$monthList = $pdo->query("
    SELECT DISTINCT DATE_FORMAT(data_okonchaniya_podachi_zayavok, '%Y-%m') AS ym
    FROM tenders
    WHERE data_okonchaniya_podachi_zayavok IS NOT NULL
    ORDER BY ym DESC
")->fetchAll(PDO::FETCH_COLUMN);

// Если пусто, используем текущий месяц
if (empty($monthList)) {
    $monthList = [date('Y-m')];
}

/***********************************************************
 * 2) Считываем GET-параметры
 ***********************************************************/
$showAllMonths = !isset($_GET['filter_period']) || (isset($_GET['show_all_months']) && $_GET['show_all_months'] === '1');
$filterPeriod   = $_GET['filter_period']   ?? date('Y-m');
$filterNomer    = $_GET['filter_nomer']    ?? '';
$filterObekt    = $_GET['filter_obekt']    ?? '';
$filterDateEnd  = $_GET['filter_date_end'] ?? '';
$filterCustomer = $_GET['filter_customer'] ?? '';
$filterExecutor = $_GET['filter_executor'] ?? '';
$filterTip      = $_GET['filter_tip']      ?? '';
$filterStatus   = $_GET['filter_status']   ?? '';
$filterRezultat = $_GET['filter_rezultat'] ?? '';
$sortBy         = $_GET['sort_by']         ?? '';

// Параметры пагинации
$perPage = paginationPerPage($_GET['per_page'] ?? null);
$currentPage = paginationPage($_GET['page'] ?? null);

/***********************************************************
 * 3) Формируем WHERE (учитывая год-месяц + фильтры)
 ***********************************************************/
[$where,$params] = business_ui_scope('tenders','t');
$deadlineBucket=$_GET['deadline_bucket']??'';
if(!is_string($deadlineBucket)||!in_array($deadlineBucket,['','upcoming','elapsed'],true))app_error_page(400,'Некорректная группа сроков.','/tenders/index.php');
if($deadlineBucket!==''){
    if(($_GET['date_field']??'')!=='data_okonchaniya_podachi_zayavok')app_error_page(400,'Группа сроков доступна только для окончания подачи заявок.','/tenders/index.php');
    $where[]='t.data_okonchaniya_podachi_zayavok '.($deadlineBucket==='upcoming'?'>=':'<').' CURRENT_TIMESTAMP';
}

// Фильтр по месяцу - только если НЕ включен чекбокс "Показать все"
if (!$showAllMonths) {
    $startOfMonth = $filterPeriod . '-01 00:00:00';
    $endOfMonth   = date('Y-m-d 23:59:59', strtotime("$startOfMonth +1 month -1 second"));

    $where[] = " t.data_okonchaniya_podachi_zayavok BETWEEN :startMonth AND :endMonth ";
    $params[':startMonth'] = $startOfMonth;
    $params[':endMonth']   = $endOfMonth;
}

if ($filterNomer !== '') {
    $where[] = " t.nomer_procedury LIKE :nomer ";
    $params[':nomer'] = "%{$filterNomer}%";
}
if ($filterObekt !== '') {
    $where[] = " t.obekt_zakupki LIKE :obekt ";
    $params[':obekt'] = "%{$filterObekt}%";
}
switch ($filterDateEnd) {
    case '1day':
        $where[] = " t.data_okonchaniya_podachi_zayavok BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 1 DAY) ";
        break;
    case '3days':
        $where[] = " t.data_okonchaniya_podachi_zayavok BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 3 DAY) ";
        break;
    case '7days':
        $where[] = " t.data_okonchaniya_podachi_zayavok BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY) ";
        break;
}
if ($filterCustomer !== '') {
    $where[] = " (c.inn LIKE :cust OR c.polnoe_naimenovanie LIKE :custName) ";
    $params[':cust'] = "%{$filterCustomer}%";
    $params[':custName'] = "%{$filterCustomer}%";
}
if ($filterExecutor !== '') {
    $where[] = " e.fio_ispolnitelya LIKE :exec ";
    $params[':exec'] = "%{$filterExecutor}%";
}
if ($filterTip !== '') {
    $where[] = " t.tip_zakupki = :fTip ";
    $params[':fTip'] = $filterTip;
}
if ($filterStatus !== '') {
    $where[] = " t.status_zayavki = :fStat ";
    $params[':fStat'] = $filterStatus;
}
if ($filterRezultat !== '') {
    $where[] = " t.rezultat = :fRez ";
    $params[':fRez'] = $filterRezultat;
}

/***********************************************************
 * 4) Собираем SQL (добавляем c.id AS customer_id, e.id AS executor_id)
 ***********************************************************/
$sql = "
    SELECT
        t.*,
        t.nomer_procedury,
        t.obekt_zakupki,
        t.nachalnaya_cena_kontrakta,
        t.tip_zakupki,
        t.status_zayavki,
        t.rezultat,
        t.data_okonchaniya_podachi_zayavok,
        t.ssylka_na_istochnik,
        t.primechanie,

        p.name AS ploshchadka_name,

        c.id AS customer_id,   -- для ссылки на заказчика
        c.polnoe_naimenovanie AS customer_name,

        e.id AS executor_id,   -- добавили для ссылки на исполнителя
        e.fio_ispolnitelya AS executor_name

    FROM tenders t
    LEFT JOIN customers c ON t.customers_id = c.id
    LEFT JOIN executors e ON t.executors_id = e.id
    LEFT JOIN trade_platforms p ON t.torgovaya_ploshchadka_id = p.id
";

// WHERE
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Сортировка
if ($sortBy === 'price_asc') {
    $sql .= " ORDER BY t.nachalnaya_cena_kontrakta ASC, t.id ASC";
} elseif ($sortBy === 'price_desc') {
    $sql .= " ORDER BY t.nachalnaya_cena_kontrakta DESC, t.id ASC";
} else {
    // По умолчанию сортируем по дате окончания, с учётом (если просрочено?)
    $sql .= "
      ORDER BY
        (CASE WHEN t.data_okonchaniya_podachi_zayavok < NOW() THEN 1 ELSE 0 END) ASC,
        t.data_okonchaniya_podachi_zayavok ASC, t.id ASC
    ";
}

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

// Выполняем запрос
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$tenders = $stmt->fetchAll(PDO::FETCH_ASSOC);

/***********************************************************
 * 5) Для <select> (тип закупки, статус, результат)
 ***********************************************************/
// Загружаем справочники из базы данных для фильтров
try {
    $uiHistoricaltipZakupkiList = array_column(business_filter_dictionary_options($pdo,'dict_tip_zakupki','tip_zakupki'),'is_active','name');
    $tipZakupkiList=array_keys($uiHistoricaltipZakupkiList);
} catch (PDOException $e) {
    $tipZakupkiList = $pdo->query("SELECT DISTINCT tip_zakupki FROM tenders WHERE tip_zakupki <> '' ORDER BY tip_zakupki")->fetchAll(PDO::FETCH_COLUMN);
}

try {
    $uiHistoricalstatusZayavkiList = array_column(business_filter_dictionary_options($pdo,'dict_status_zayavki','status_zayavki'),'is_active','name');
    $statusZayavkiList=array_keys($uiHistoricalstatusZayavkiList);
} catch (PDOException $e) {
    $statusZayavkiList = ['Подготовка заявки', 'Подача заявки', 'Работа комиссии', 'Заявка подана', 'Подведение итогов', 'Закупка завершена'];
}

try {
    $uiHistoricalrezultatList = array_column(business_filter_dictionary_options($pdo,'dict_rezultat','rezultat'),'is_active','name');
    $rezultatList=array_keys($uiHistoricalrezultatList);
} catch (PDOException $e) {
    $rezultatList = ['Играем', 'Не играем', 'Отменен', 'Победа', 'Проигрыш'];
}
require_once __DIR__ . '/../header.php';
?>

    <link rel="stylesheet" href="<?= getThemeCSS('tenders.css') ?>?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= getThemeCSS('filters.css') ?>?v=<?= time() ?>">

    <div class="tenders-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>
<?php business_ui_list_heading('tenders'); ?>
<div class="registry-top-pagination" id="registry-top"><?php renderPagination($currentPage,$totalPages,(int)$totalRecords,$perPage); ?></div>
<?php business_ui_empty('tenders',(int)$totalRecords); ?>

        <div class="filters-form">
            <form method="get" class="filters-form-inner"><?php business_ui_filter_context(); ?>
<input type="hidden" name="archived" value="<?= ($_GET['archived']??'')==='1'?'1':'0' ?>">
            <input type="hidden" name="per_page" value="<?= (int)$perPage ?>">
                <!-- 1) Месяц (год-месяц) -->
                <div class="filter-item filter-period">
                    <label class="filter-label">Месяц:</label>
                    <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
                        <select name="filter_period" class="filter-select" id="filter_period" <?= $showAllMonths ? 'disabled' : '' ?> style="flex: 1;">
                            <?php foreach ($monthList as $ym): ?>
                                <option value="<?= htmlspecialchars($ym) ?>"
                                    <?= ($ym === $filterPeriod ? 'selected' : '') ?>>
                                    <?= htmlspecialchars($ym) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label style="white-space: nowrap; margin: 0; display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="show_all_months" value="1" id="show_all_months"
                                   <?= $showAllMonths ? 'checked' : '' ?>
                                   onchange="document.getElementById('filter_period').disabled = this.checked;">
                            <span>Показать все</span>
                        </label>
                    </div>
                </div>

                <!-- 2) Номер процедуры -->
                <div class="filter-item filter-nomer">
                    <label class="filter-label" for="tenders-filter-filter_nomer">№ процедуры:</label>
                    <input type="text" name="filter_nomer" class="filter-input"
                           value="<?= htmlspecialchars($filterNomer) ?>" id="tenders-filter-filter_nomer">
                </div>

                <!-- 3) Объект закупки -->
                <div class="filter-item filter-obekt">
                    <label class="filter-label" for="tenders-filter-filter_obekt">Объект:</label>
                    <input type="text" name="filter_obekt" class="filter-input"
                           value="<?= htmlspecialchars($filterObekt) ?>" id="tenders-filter-filter_obekt">
                </div>

                <!-- 4) Окончание подачи -->
                <div class="filter-item filter-dateend">
                    <label class="filter-label" for="tenders-filter-filter_date_end">Подача:</label>
                    <select name="filter_date_end" class="filter-select" id="tenders-filter-filter_date_end">
                        <option value="">(все)</option>
                        <option value="1day"  <?= ($filterDateEnd==='1day' ? 'selected' : '') ?>>Меньше 1 дня</option>
                        <option value="3days" <?= ($filterDateEnd==='3days' ? 'selected' : '') ?>>Меньше 3 дней</option>
                        <option value="7days" <?= ($filterDateEnd==='7days' ? 'selected' : '') ?>>Меньше 7 дней</option>
                    </select>
                </div>

                <!-- 5) Заказчик -->
                <div class="filter-item filter-customer">
                    <label class="filter-label" for="tenders-filter-filter_customer">Заказчик:</label>
                    <input type="text" name="filter_customer" class="filter-input"
                           value="<?= htmlspecialchars($filterCustomer) ?>" id="tenders-filter-filter_customer">
                </div>

                <!-- 6) Исполнитель -->
                <div class="filter-item filter-executor">
                    <label class="filter-label" for="tenders-filter-filter_executor">Исполнитель:</label>
                    <input type="text" name="filter_executor" class="filter-input"
                           value="<?= htmlspecialchars($filterExecutor) ?>" id="tenders-filter-filter_executor">
                </div>

                <!-- 7) Тип закупки -->
                <div class="filter-item filter-tip">
                    <label class="filter-label" for="tenders-filter-filter_tip">Тип:</label>
                    <select name="filter_tip" class="filter-select" id="tenders-filter-filter_tip">
                        <option value="">(все)</option>
                        <?php foreach ($tipZakupkiList as $val): ?>
                            <option value="<?= business_ui_escape($val) ?>"
                                <?= ($val === $filterTip ? 'selected' : '') ?>>
                                <?= business_ui_escape($val.(!($uiHistoricaltipZakupkiList[$val]??1)?' · историческое':'')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 8) Статус заявки -->
                <div class="filter-item filter-status">
                    <label class="filter-label" for="tenders-filter-filter_status">Статус:</label>
                    <select name="filter_status" class="filter-select" id="tenders-filter-filter_status">
                        <option value="">(все)</option>
                        <?php foreach ($statusZayavkiList as $val): ?>
                            <option value="<?= business_ui_escape($val) ?>"
                                <?= ($val === $filterStatus ? 'selected' : '') ?>>
                                <?= business_ui_escape($val.(!($uiHistoricalstatusZayavkiList[$val]??1)?' · историческое':'')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 9) Результат -->
                <div class="filter-item filter-rezultat">
                    <label class="filter-label" for="tenders-filter-filter_rezultat">Результат:</label>
                    <select name="filter_rezultat" class="filter-select" id="tenders-filter-filter_rezultat">
                        <option value="">(все)</option>
                        <?php foreach ($rezultatList as $val): ?>
                            <option value="<?= business_ui_escape($val) ?>"
                                <?= ($val === $filterRezultat ? 'selected' : '') ?>>
                                <?= business_ui_escape($val.(!($uiHistoricalrezultatList[$val]??1)?' · историческое':'')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 10) Сортировка по цене -->
                <div class="filter-item filter-sort">
                    <label class="filter-label" for="tenders-filter-sort_by">Цена:</label>
                    <select name="sort_by" class="filter-select" id="tenders-filter-sort_by">
                        <option value="" <?= ($sortBy==='' ? 'selected' : '') ?>>(нет)</option>
                        <option value="price_asc"  <?= ($sortBy==='price_asc' ? 'selected' : '') ?>>Возрастание</option>
                        <option value="price_desc" <?= ($sortBy==='price_desc' ? 'selected' : '') ?>>Убывание</option>
                    </select>
                </div>

                <!-- Кнопки фильтра -->
                <div class="filter-actions">
                    <button type="submit" class="filter-button apply ui-btn ui-btn--primary">Применить</button>
                    <a href="<?= $baseUrl ?>/tenders/index.php" class="filter-button reset ui-btn">Сбросить</a>
                </div>
            </form>
        </div><!-- /.filters-form -->

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <?php if (hasFormAccess('tenders') && ($_GET['archived']??'')!=='1'): ?><a href="<?= business_ui_escape(business_ui_url('tenders','create')) ?>" class="tenders-btn ui-btn ui-btn--primary">Добавить тендер</a><?php endif; ?>

            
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
        <div class="tenders-table-wrapper">
            <table class="tenders-table crm-table crm-table--cards" data-module="tenders">
                <thead>
                <tr>
                    <th scope="col" class="col-index" aria-label="Номер записи">№</th>
                    <th scope="col" class="col-id">№ процедуры</th>
                    <th scope="col" class="col-title">Объект закупки</th>
                    <th scope="col" class="col-money">Начальная цена тендера</th>
                    <th scope="col" class="col-title">Тип закупки</th>
                    <th scope="col" class="col-status">Статус заявки</th>
                    <th scope="col" class="col-datetime">Окончание подачи</th>
                    <th scope="col" class="col-name">Торговая площадка</th>
                    <th scope="col" class="col-url">Ссылка на источник</th>
                    <th scope="col" class="col-name">Заказчик</th>
                    <th scope="col" class="col-name">Исполнитель</th>
                    <th scope="col" class="col-status">Результат тендера</th>
                    <th scope="col" class="col-note">Примечание</th>
                    <th scope="col" class="col-actions">Действия</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tenders as $index => $row): ?>
                    <?php
                    // Логика раскраски строк (по оставшимся дням)
                    $rowClass = '';
                    if (!empty($row['data_okonchaniya_podachi_zayavok'])) {
                        $rowDate = new DateTime($row['data_okonchaniya_podachi_zayavok']);
                        $now = new DateTime();
                        $diffDays = ($rowDate->getTimestamp() - $now->getTimestamp()) / 86400;
                        if ($diffDays < 0) {
                            $rowClass = 'gray-row';   // просрочено
                        } elseif ($diffDays < 1) {
                            $rowClass = 'red-row';    // меньше 1 дня
                        } elseif ($diffDays < 3) {
                            $rowClass = 'yellow-row'; // меньше 3 дней
                        } else {
                            $rowClass = 'green-row';  // иначе
                        }
                    }
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td class="col-index" data-label="№"><?= $offset + $index + 1 ?><?php business_ui_record_badges($row); ?></td>

                        <!-- Номер процедуры -->
                        <td class="col-id" data-label="№ процедуры">
                            <span class="tenders-table-unified-cell">
                                <?= business_ui_escape($row['nomer_procedury'] ?? 'Не указано') ?>
                            </span>
                        </td>

                        <!-- Объект закупки -->
                        <td class="col-title" data-label="Объект закупки">
                            <span class="tenders-table-unified-cell">
                                <?= business_ui_escape($row['obekt_zakupki'] ?? 'Не указано') ?>
                            </span>
                        </td>

                        <!-- Начальная цена -->
                        <td class="col-money" data-label="Начальная цена тендера"><?= business_ui_value($pdo,'nachalnaya_cena_kontrakta',$row['nachalnaya_cena_kontrakta']??null) ?></td>

                        <!-- Тип закупки -->
                        <td class="col-title" data-label="Тип закупки">
                            <span class="type-badge">
                                <?= business_ui_escape($row['tip_zakupki'] ?? 'Не указано') ?>
                            </span>
                        </td>

                        <!-- Статус заявки -->
                        <td class="col-status" data-label="Статус заявки">
                            <span class="status-badge status-<?= strtolower(str_replace(' ', '-', (string)($row['status_zayavki']??''))) ?>">
                                <?= business_ui_escape($row['status_zayavki'] ?? 'Не указано') ?>
                            </span>
                        </td>

                        <!-- Дата окончания подачи -->
                        <td class="col-datetime" data-label="Окончание подачи">
                            <?php if (!empty($row['data_okonchaniya_podachi_zayavok'])): ?>
                                <span class="date-badge">
                                    <?= (new DateTime($row['data_okonchaniya_podachi_zayavok']))->format('d.m.Y H:i') ?>
                                </span>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>

                        <!-- Торговая площадка -->
                        <td class="col-name" data-label="Торговая площадка">
                            <span class="tenders-table-unified-cell">
                                <?= htmlspecialchars($row['ploshchadka_name'] ?? '-') ?>
                            </span>
                        </td>

                        <!-- Ссылка на источник -->
                        <td class="col-url" data-label="Ссылка на источник">
                            <?php if (!empty($row['ssylka_na_istochnik'])): ?>
                                <a href="<?= business_ui_escape($row['ssylka_na_istochnik'] ?? 'Не указано') ?>"
                                   target="_blank"
                                   class="tenders-external-link">
                                    🔗 Открыть
                                </a>
                            <?php else: ?>
                                <span class="tenders-table-unified-cell">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Заказчик -->
                        <td class="col-name" data-label="Заказчик">
                            <?php if (!empty($row['customer_name'])): ?>
                                <a href="<?= business_ui_escape(business_ui_url('customers','card',(int)($row['customer_id']??0),business_ui_return('tenders'))) ?>"
                                   class="tenders-table-link">
                                    <?= business_ui_escape($row['customer_name'] ?? 'Не указано') ?>
                                </a>
                            <?php else: ?>
                                <span class="tenders-table-unified-cell">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Исполнитель -->
                        <td class="col-name" data-label="Исполнитель">
                            <?php if (!empty($row['executor_name'])): ?>
                                <a href="<?= business_ui_escape(business_ui_url('executors','card',(int)($row['executor_id']??0),business_ui_return('tenders'))) ?>"
                                   class="tenders-table-link">
                                    <?= business_ui_escape($row['executor_name'] ?? 'Не указано') ?>
                                </a>
                            <?php else: ?>
                                <span class="tenders-table-unified-cell">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Результат -->
                        <td class="col-status" data-label="Результат тендера">
                            <?php
                            $rezultat = $row['rezultat'] ?? '';
                            $badgeClass = '';
                            switch ($rezultat) {
                                case 'Победа':
                                    $badgeClass = 'result-badge result-win';
                                    break;
                                case 'Проигрыш':
                                    $badgeClass = 'result-badge result-loss';
                                    break;
                                case 'Играем':
                                    $badgeClass = 'result-badge result-playing';
                                    break;
                                case 'Не играем':
                                    $badgeClass = 'result-badge result-not-playing';
                                    break;
                                case 'Отменен':
                                    $badgeClass = 'result-badge result-canceled';
                                    break;
                                default:
                                    $badgeClass = 'result-badge';
                            }
                            ?>
                            <?php if (!empty($rezultat)): ?>
                                <span class="<?= $badgeClass ?>">
                                    <?= htmlspecialchars($rezultat) ?>
                                </span>
                            <?php else: ?>
                                <span class="tenders-table-unified-cell">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Примечание -->
                        <td class="col-note" data-label="Примечание">
                            <span class="tenders-table-unified-cell">
                                <?= !empty($row['primechanie']) ? htmlspecialchars((string)($row['primechanie'] ?? '')) : '-' ?>
                            </span>
                        </td>

                        <!-- Действия -->
                        <td class="col-actions actions-cell" data-label="Действия"><?php business_ui_actions('tenders', $row); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div><!-- /.tenders-table-wrapper -->
        <?php renderPagination($currentPage, $totalPages, (int)$totalRecords, $perPage); ?>
<p class="registry-jump"><a class="ui-btn" href="#registry-top">К переходам между страницами ↑</a></p>
    </div><!-- /.tenders-page -->

<?php
require_once __DIR__ . '/../footer.php';
