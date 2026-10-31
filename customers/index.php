<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'customers';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
require_once __DIR__ . '/../pagination.php';
business_validate_filters(); // общий header + main.css + config + session_start()

// Проверка прав доступа
requireAccess('customers');

// 1) Считываем фильтры из GET
$filterName = $_GET['filter_name'] ?? '';
$filterInn  = $_GET['filter_inn']  ?? '';
$filterOgrn = $_GET['filter_ogrn'] ?? '';
$filterAddress = $_GET['filter_address'] ?? '';
$filterFio = $_GET['filter_fio'] ?? '';
$filterDolzhnost = $_GET['filter_dolzhnost'] ?? '';
$filterPhone = $_GET['filter_phone'] ?? '';
$filterEmail = $_GET['filter_email'] ?? '';

// Параметры пагинации
$perPage = paginationPerPage($_GET['per_page'] ?? null);
$currentPage = paginationPage($_GET['page'] ?? null);

// 2) Формируем $where и $params для SQL
[$where,$params] = business_ui_scope('customers','c');

// Если введено название (полное наименование)
if ($filterName !== '') {
    $where[] = " c.polnoe_naimenovanie LIKE :fName ";
    $params[':fName'] = "%{$filterName}%";
}

// Если введён ИНН
if ($filterInn !== '') {
    $where[] = " c.inn LIKE :fInn ";
    $params[':fInn'] = "%{$filterInn}%";
}

// Если введён ОГРН
if ($filterOgrn !== '') {
    $where[] = " c.ogrn LIKE :fOgrn ";
    $params[':fOgrn'] = "%{$filterOgrn}%";
}

// Если введён юридический адрес
if ($filterAddress !== '') {
    $where[] = " c.yuridicheskiy_adres LIKE :fAddress ";
    $params[':fAddress'] = "%{$filterAddress}%";
}

// Если введено ФИО руководителя
if ($filterFio !== '') {
    $where[] = " c.fio_rukovoditelya LIKE :fFio ";
    $params[':fFio'] = "%{$filterFio}%";
}

// Если введена должность
if ($filterDolzhnost !== '') {
    $where[] = " c.dolzhnost LIKE :fDolzhnost ";
    $params[':fDolzhnost'] = "%{$filterDolzhnost}%";
}

// Если введён телефон
if ($filterPhone !== '') {
    $where[] = " c.telefon LIKE :fPhone ";
    $params[':fPhone'] = "%{$filterPhone}%";
}

// Если введён email
if ($filterEmail !== '') {
    $where[] = " c.email LIKE :fEmail ";
    $params[':fEmail'] = "%{$filterEmail}%";
}

// 3) SQL с GROUP_CONCAT(ID::FIO)
$sql = "SELECT c.* FROM customers c";

// Если есть условия
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Группировка и сортировка
$sql .= "
    ORDER BY c.id
";

// Подсчитываем общее количество записей для пагинации
$countSql = preg_replace('/SELECT.*?FROM/s', 'SELECT COUNT(DISTINCT c.id) FROM', $sql, 1);
$countSql = preg_replace('/GROUP BY.*$/s', '', $countSql);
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
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Fetch complete contact rows after paging; never serialize names into delimiter strings.
$responsiblesByCustomer=[];
if($customers){$ids=array_map(static fn($customer)=>(int)$customer['id'],$customers);$contacts=$pdo->prepare('SELECT id,customer_id,fio_otvetstvennogo FROM responsible_persons WHERE customer_id IN ('.implode(',',array_fill(0,count($ids),'?')).') AND archived_at IS NULL ORDER BY customer_id,id');$contacts->execute($ids);foreach($contacts->fetchAll(PDO::FETCH_ASSOC) as $person)$responsiblesByCustomer[(int)$person['customer_id']][]=$person;}

require_once __DIR__ . '/../header.php';
?>
<!-- Подключаем модульные стили -->
<link rel="stylesheet" href="<?= getThemeCSS('customers.css') ?>?v=<?= time() ?>">
<link rel="stylesheet" href="<?= getThemeCSS('filters.css') ?>?v=<?= time() ?>">

<div class="customers-page">

<h1><?= htmlspecialchars($pageHeading) ?></h1>
<?php business_ui_list_heading('customers'); ?>
<div class="registry-top-pagination" id="registry-top"><?php renderPagination($currentPage,$totalPages,(int)$totalRecords,$perPage); ?></div>
<?php business_ui_empty('customers',(int)$totalRecords); ?>

    <!-- Блок фильтров -->
    <div class="filters-form">
        <form class="filters-form-inner" method="get"><?php business_ui_filter_context(); ?>
<input type="hidden" name="archived" value="<?= ($_GET['archived']??'')==='1'?'1':'0' ?>">
            <input type="hidden" name="per_page" value="<?= (int)$perPage ?>">
            <div class="filter-item filter-name">
                <label class="filter-label" for="customers-filter-filter_name">Наименование:</label>
                <input type="text" name="filter_name" class="filter-input"
                       value="<?= htmlspecialchars($filterName) ?>"
                       placeholder="Поиск" id="customers-filter-filter_name">
            </div>
            <div class="filter-item filter-inn">
                <label class="filter-label" for="customers-filter-filter_inn">ИНН:</label>
                <input type="text" name="filter_inn" class="filter-input"
                       value="<?= htmlspecialchars($filterInn) ?>"
                       placeholder="Поиск" id="customers-filter-filter_inn">
            </div>
            <div class="filter-item filter-ogrn">
                <label class="filter-label" for="customers-filter-filter_ogrn">ОГРН:</label>
                <input type="text" name="filter_ogrn" class="filter-input"
                       value="<?= htmlspecialchars($filterOgrn) ?>"
                       placeholder="Поиск" id="customers-filter-filter_ogrn">
            </div>

            <div class="filter-item">
                <label class="filter-label" for="customers-filter-filter_address">Юридический адрес:</label>
                <input type="text" name="filter_address" class="filter-input"
                       value="<?= htmlspecialchars($filterAddress) ?>"
                       placeholder="Поиск" id="customers-filter-filter_address">
            </div>

            <div class="filter-item">
                <label class="filter-label" for="customers-filter-filter_fio">ФИО руководителя:</label>
                <input type="text" name="filter_fio" class="filter-input"
                       value="<?= htmlspecialchars($filterFio) ?>"
                       placeholder="Поиск" id="customers-filter-filter_fio">
            </div>

            <div class="filter-item">
                <label class="filter-label" for="customers-filter-filter_dolzhnost">Должность:</label>
                <input type="text" name="filter_dolzhnost" class="filter-input"
                       value="<?= htmlspecialchars($filterDolzhnost) ?>"
                       placeholder="Поиск" id="customers-filter-filter_dolzhnost">
            </div>

            <div class="filter-item">
                <label class="filter-label" for="customers-filter-filter_phone">Телефон:</label>
                <input type="text" name="filter_phone" class="filter-input"
                       value="<?= htmlspecialchars($filterPhone) ?>"
                       placeholder="Поиск" id="customers-filter-filter_phone">
            </div>

            <div class="filter-item">
                <label class="filter-label" for="customers-filter-filter_email">Email:</label>
                <input type="text" name="filter_email" class="filter-input"
                       value="<?= htmlspecialchars($filterEmail) ?>"
                       placeholder="Поиск" id="customers-filter-filter_email">
            </div>

            <div class="filter-actions">
                <button type="submit" class="filter-button apply ui-btn ui-btn--primary">Применить</button>
                <a href="<?= $baseUrl ?>/customers/index.php" class="filter-button reset ui-btn">Сбросить</a>
            </div>
        </form>
    </div><!-- /.customers-filters -->

    <div class="customers-controls" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <?php if (hasFormAccess('customers') && ($_GET['archived']??'')!=='1'): ?><a href="<?= business_ui_escape(business_ui_url('customers','create')) ?>" class="customers-btn ui-btn ui-btn--primary">Добавить компанию</a><?php endif; ?>

        
    </div>

    <script>
    function changePerPage(value) {
        const url = new window.URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.set('page', '1');
        window.location.assign(url.href);
    }
    </script>

    <div class="customers-table-wrapper">
        <table class="customers-table crm-table crm-table--cards" data-module="customers">
            <thead>
            <tr>
                <th scope="col" class="col-index" aria-label="Номер записи">№</th>
                <th scope="col" class="col-name">Полное наименование</th>
                <th scope="col" class="col-id col-inn">ИНН</th>
                <th scope="col" class="col-id col-ogrn">ОГРН</th>
                <th scope="col" class="col-address">Юридический адрес</th>
                <th scope="col" class="col-name">ФИО руководителя</th>
                <th scope="col" class="col-title">Должность</th>
                <th scope="col" class="col-phone">Телефон</th>
                <th scope="col" class="col-email">Email</th>
                <th scope="col" class="col-note">Примечание</th>
                <th scope="col" class="col-name">Ответственные лица</th>
                <th scope="col" class="col-actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($customers as $index => $customer): ?>
                <tr>
                    <!-- Порядковый номер -->
                    <td class="col-index" data-label="№"><?= $offset + $index + 1 ?><?php business_ui_record_badges($customer); ?></td>

                    <td class="col-name" data-label="Полное наименование">
                        <span class="customers-text-badge">
                            <?= business_ui_escape($customer['polnoe_naimenovanie'] ?? 'Не указано') ?>
                        </span>
                    </td>
                    <td class="col-id col-inn" data-label="ИНН">
                        <span class="customers-inn-badge">
                            <?= business_ui_escape($customer['inn'] ?? 'Не указано') ?>
                        </span>
                    </td>
                    <td class="col-id col-ogrn" data-label="ОГРН">
                        <span class="customers-ogrn-badge">
                            <?= business_ui_escape($customer['ogrn'] ?? 'Не указано') ?>
                        </span>
                    </td>
                    <td class="col-address" data-label="Юридический адрес">
                        <span class="customers-text-badge">
                            <?= business_ui_escape($customer['yuridicheskiy_adres'] ?? 'Не указано') ?>
                        </span>
                    </td>
                    <td class="col-name" data-label="ФИО руководителя">
                        <span class="customers-text-badge">
                            <?= business_ui_escape($customer['fio_rukovoditelya'] ?? 'Не указано') ?>
                        </span>
                    </td>
                    <td class="col-title" data-label="Должность">
                        <span class="customers-position-badge">
                            <?= business_ui_escape($customer['dolzhnost'] ?? 'Не указано') ?>
                        </span>
                    </td>

                    <!-- Телефоны: каждый на новой строке как ссылка -->
                    <td class="col-phone" data-label="Телефон">
                        <?php
                        $phoneList = explode(',', $customer['telefon'] ?? '');
                        $phoneList = array_filter($phoneList);
                        foreach ($phoneList as $phone) {
                            $phone = trim($phone);
                            echo '<div class="phone-line">'
                                . '<a href="tel:' . htmlspecialchars($phone) . '" class="phone-badge">'
                                . ' ' . htmlspecialchars($phone)
                                . '</a></div>';
                        }
                        ?>
                    </td>

                    <!-- Emails: каждый на новой строке как ссылка -->
                    <td class="col-email" data-label="Email">
                        <?php
                        $emailList = explode(',', $customer['email'] ?? '');
                        $emailList = array_filter($emailList);
                        foreach ($emailList as $em) {
                            $em = trim($em);
                            echo '<div class="email-line">'
                                . '<a href="mailto:' . htmlspecialchars($em) . '" class="email-link">'
                                . htmlspecialchars($em)
                                . '</a></div>';
                        }
                        ?>
                    </td>

                    <!-- Примечание -->
                    <td class="col-note" data-label="Примечание">
                        <span class="customers-note-badge">
                            <?= htmlspecialchars((string)($customer['primechanie'] ?? '')) ?>
                        </span>
                    </td>

                    <td class="col-name" data-label="Ответственные лица">
<?php $people=$responsiblesByCustomer[(int)$customer['id']]??[];if(!$people): ?>Контакты не добавлены<?php else: ?><ul class="business-contact-links"><?php foreach($people as $person): ?><li><a href="<?= business_ui_escape(business_ui_url('responsible_persons','card',(int)$person['id'],business_ui_return('customers'))) ?>"><?= business_ui_escape($person['fio_otvetstvennogo']) ?></a></li><?php endforeach; ?></ul><?php endif; ?>
                    </td>

                    <!-- Действия -->
                    <td class="col-actions actions-cell" data-label="Действия"><?php business_ui_actions('customers', $customer); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div><!-- /.customers-table-wrapper -->
        <?php renderPagination($currentPage, $totalPages, (int)$totalRecords, $perPage); ?>
<p class="registry-jump"><a class="ui-btn" href="#registry-top">К переходам между страницами ↑</a></p>

</div><!-- /.customers-page -->

<?php
require_once __DIR__ . '/../footer.php';
