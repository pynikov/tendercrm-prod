<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'tenders_edit';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('tenders')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/tenders/index.php'); // общий header + main.css + config + session_start()

// 1. Получаем ID из GET
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($id < 1) {
    app_error_page(400, 'Не указан корректный номер записи.', '/tenders/index.php');
}

// 2. Ищем существующий тендер
$stmt = $pdo->prepare("SELECT * FROM tenders WHERE id = ?");
$stmt->execute([$id]);
$tender = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$tender) {
    app_error_page(404, 'Запись не найдена.', '/tenders/index.php');
}

// =============== 3) Готовим списки для выпадающих (загружаем из базы) ===============
try {
    $stmt = $pdo->prepare("SELECT name FROM dict_tip_zakupki WHERE is_active = 1 OR name = ? ORDER BY sort_order, name");
    $stmt->execute([$tender['tip_zakupki']]);
    $tipZakupkiList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $tipZakupkiList = ['223-ФЗ', '44-ФЗ', 'B2B Закупки'];
}

try {
    $stmt = $pdo->prepare("SELECT name FROM dict_status_zayavki WHERE is_active = 1 OR name = ? ORDER BY sort_order, name");
    $stmt->execute([$tender['status_zayavki']]);
    $statusZayavkiList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $statusZayavkiList = ['Подготовка заявки', 'Подача заявки', 'Работа комиссии', 'Заявка подана', 'Подведение итогов', 'Закупка завершена'];
}

try {
    $stmt = $pdo->prepare("SELECT name FROM dict_rezultat WHERE is_active = 1 OR name = ? ORDER BY sort_order, name");
    $stmt->execute([$tender['rezultat']]);
    $rezultatList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $rezultatList = ['Играем', 'Не играем', 'Отменен', 'Победа', 'Проигрыш'];
}

try {
    $stmt = $pdo->prepare("SELECT name FROM dict_sposob_opredeleniya WHERE is_active = 1 OR name = ? ORDER BY sort_order, name");
    $stmt->execute([$tender['sposob_opredeleniya_pobeditelya']]);
    $sposobOpredeleniyaList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $sposobOpredeleniyaList = ['Аукцион в электронной форме', 'Запрос котировок', 'Запрос котировок в электронной форме', 'Запрос предложений в электронной форме', 'Конкурс в электронной форме', 'Открытый аукцион в электронной форме', 'Электронный аукцион', 'Открытый конкурс', 'Иной способ'];
}

// Список исполнителей
$executors=array_map(static fn($option)=>['id'=>$option['id'],'fio_ispolnitelya'=>$option['label']],business_lookup_options($pdo,'executors',(int)($tender['executors_id']??0)));

// =============== 4) При отправке формы (UPDATE) ===============
$formErrors = business_process_form($pdo, 'tenders', (int)$id);

// =============== 5) Подготовка данных для AJAX полей (заказчик, торговая площадка) ===============

// Заказчик
$customerName = '';
if ($tender['customers_id']) {
    $stmtC = $pdo->prepare("SELECT inn, polnoe_naimenovanie FROM customers WHERE id=?");
    $stmtC->execute([$tender['customers_id']]);
    $custRow = $stmtC->fetch(PDO::FETCH_ASSOC);
    if ($custRow) {
        $customerName = $custRow['inn'] . ' — ' . $custRow['polnoe_naimenovanie'];
    }
}

// Торговая площадка
$platformName = '';
if (!empty($tender['torgovaya_ploshchadka_id'])) {
    $stmtP = $pdo->prepare("SELECT name FROM trade_platforms WHERE id=?");
    $stmtP->execute([$tender['torgovaya_ploshchadka_id']]);
    $plRow = $stmtP->fetch(PDO::FETCH_ASSOC);
    if ($plRow) {
        $platformName = $plRow['name'];
    }
}
if (!empty($tender['archived_at'])) app_error_page(409, 'Запись находится в архиве. Сначала восстановите её.', '/tenders/index.php?archived=1');
require_once __DIR__ . '/../header.php';
?>

    <link rel="stylesheet" href="<?= getThemeCSS('tenders.css') ?>?v=<?= time() ?>">

    <div class="tenders-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <div class="form-container">
            <?php business_form_feedback($formErrors ?? []); ?>
<form method="post" enctype="multipart/form-data">
<?= csrf_field() ?>
<?php business_ui_form('tenders', $tender); ?>
                <div class="form-grid">

                <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Основная информация</div>

                <!-- 1) Исполнитель -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-executors_id">Исполнитель:</label>
                    <div class="form-field">
                        <select name="executors_id" id="field-executors_id">
                            <option value="">(не назначен)</option>
                            <?php foreach ($executors as $ex): ?>
                                <option
                                        value="<?= $ex['id'] ?>"
                                    <?= ($ex['id'] == $tender['executors_id']) ? 'selected' : '' ?>
                                >
                                    <?= business_ui_escape($ex['fio_ispolnitelya'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- 2) Заказчик (ИНН/название, AJAX) -->
                <div class="form-row full-width">
                    <label class="form-label" for="customer_query">Заказчик (ИНН / название):</label>
                    <div class="form-field">
                        <div style="display: flex; gap: 8px;">
                            <input
                                    type="text"
                                    id="customer_query" name="lookup_customer_label"
                                    value="<?= htmlspecialchars($customerName) ?>"
                                    placeholder="Введите ИНН или название..."
                                    style="flex:1;"
                            >
                            <button type="button" id="btnSearchCustomer" class="search-button">Поиск</button>
                        </div>
                        <div id="search_result" style="margin-top:10px;"></div>
                        <input
                                type="hidden"
                                name="customers_id"
                                id="customers_id"
                                value="<?= htmlspecialchars($tender['customers_id'] ?? '') ?>"
                        >
                    </div>
                </div>

                <!-- 3) Техническая документация (старые + новые) -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-tekhnicheskaya_file">
                        Техническая документация:<br><small>(новый архив)</small>
                    </label>
                    <div class="form-field">
                        <label class="file-upload-button">
                            <input
                                    type="file"
                                    name="tekhnicheskaya_file"
                                    accept=".zip,.rar"
                                    onchange="updateFileLabel(this, 'tech-label-edit')"
                             id="field-tekhnicheskaya_file">
                            📦 Выбрать архив
                        </label>
                        <span id="tech-label-edit" class="file-label">Архив не выбран</span>
                        <p class="form-note">⚠️ Загрузите один архив в формате <strong>ZIP</strong> или <strong>RAR</strong></p>

                        <?php
                        // Показать ссылки на старые файлы + чекбоксы "Удалить"
                        $oldTech = $tender['tekhnicheskaya_dokumentatsiya'] ?? '';
                        if ($oldTech) {
                            $oldTechArr = explode('|', $oldTech);
                            ?>
                            <div style="margin-top: 1.5rem;">
                                <p style="font-weight: 600; margin-bottom: 0.75rem; color: #1a1a1a;">Прикреплённые файлы:</p>
                                <ul class="attached-files-list">
                                    <?php foreach ($oldTechArr as $filePath):
                                        $fileName = business_document_name($filePath);
                                        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                                        // Определяем иконку по расширению
                                        $icon = '📄';
                                        if (in_array($fileExt, ['pdf'])) $icon = '📕';
                                        elseif (in_array($fileExt, ['doc', 'docx'])) $icon = '📘';
                                        elseif (in_array($fileExt, ['xls', 'xlsx'])) $icon = '📗';
                                        elseif (in_array($fileExt, ['zip', 'rar', '7z'])) $icon = '📦';
                                        elseif (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'tif', 'tiff'])) $icon = '🖼️';
                                    ?>
                                    <li class="file-item">
                                        <div class="file-info">
                                            <span class="file-type-icon"><?= $icon ?></span>
                                            <div class="file-details">
                                                <div class="file-name">
                                                    <a href="<?= htmlspecialchars(documentUrl($filePath), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="file-name-link">
                                                        <?= htmlspecialchars($fileName) ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="file-delete-control">
                                            <label class="custom-checkbox">
                                                <input type="checkbox" name="del_tech[]" value="<?= htmlspecialchars($filePath, ENT_QUOTES) ?>"
                                                       onchange="toggleFileDeletion(this)">
                                                <span class="checkbox-box"></span>
                                                <span class="checkbox-label">Удалить</span>
                                            </label>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- БЛОК: ДЕТАЛИ ТЕНДЕРА -->
                <div class="form-section-header">Детали тендера</div>

                <!-- 4) Номер процедуры -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-nomer_procedury">Номер процедуры:</label>
                    <div class="form-field">
                        <input
                                type="text"
                                name="nomer_procedury"
                                value="<?= business_ui_escape($tender['nomer_procedury'] ?? '') ?>"
                                required
                         id="field-nomer_procedury">
                    </div>
                </div>

                <!-- 5) Объект закупки -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-obekt_zakupki">Объект закупки:</label>
                    <div class="form-field">
                    <textarea
                            name="obekt_zakupki"
                            rows="4"
                            required
                     id="field-obekt_zakupki"><?= business_ui_escape($tender['obekt_zakupki'] ?? '') ?></textarea>
                    </div>
                </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('tenders', $tender); ?></div>


                <!-- 6) Начальная цена -->
                <div class="form-row">
                    <label class="form-label" for="field-nachalnaya_cena_kontrakta">Начальная цена контракта (Без учета НДС):</label>
                    <div class="form-field">
                        <input
                                type="number" min="0"
                                step="0.01"
                                name="nachalnaya_cena_kontrakta"
                                value="<?= business_ui_escape($tender['nachalnaya_cena_kontrakta'] ?? '') ?>"
                                required
                         id="field-nachalnaya_cena_kontrakta">
                    </div>
                </div>

                <!-- 7) Тип закупки -->
                <div class="form-row">
                    <label class="form-label" for="field-tip_zakupki">Тип закупки:</label>
                    <div class="form-field">
                        <select name="tip_zakupki" required id="field-tip_zakupki">
                            <option value="">(выберите)</option>
                            <?php foreach ($tipZakupkiList as $val): ?>
                                <option
                                        value="<?= htmlspecialchars($val) ?>"
                                    <?= ($val == $tender['tip_zakupki']) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($val) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- 8) Статус заявки -->
                <div class="form-row">
                    <label class="form-label" for="field-status_zayavki">Статус заявки:</label>
                    <div class="form-field">
                        <select name="status_zayavki" required id="field-status_zayavki">
                            <option value="">(выберите)</option>
                            <?php foreach ($statusZayavkiList as $val): ?>
                                <option
                                        value="<?= htmlspecialchars($val) ?>"
                                    <?= ($val == $tender['status_zayavki']) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($val) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- 9) Результат -->
                <div class="form-row">
                    <label class="form-label" for="field-rezultat">Результат тендера:</label>
                    <div class="form-field">
                        <select name="rezultat" required id="field-rezultat">
                            <option value="">(выберите)</option>
                            <?php foreach ($rezultatList as $val): ?>
                                <option
                                        value="<?= htmlspecialchars($val) ?>"
                                    <?= ($val == $tender['rezultat']) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($val) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- 10) Способ определения победителя -->
                <div class="form-row">
                    <label class="form-label" for="field-sposob_opredeleniya_pobeditelya">Способ определения победителя:</label>
                    <div class="form-field">
                        <select name="sposob_opredeleniya_pobeditelya" required id="field-sposob_opredeleniya_pobeditelya">
                            <option value="">(выберите)</option>
                            <?php foreach ($sposobOpredeleniyaList as $val): ?>
                                <option
                                        value="<?= htmlspecialchars($val) ?>"
                                    <?= ($val == $tender['sposob_opredeleniya_pobeditelya']) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($val) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- БЛОК: ДАТЫ И СРОКИ -->
                <div class="form-section-header">Даты и сроки</div>

                <!-- 11) Дата окончания подачи -->
                <div class="form-row">
                    <label class="form-label" for="field-data_okonchaniya_podachi_zayavok">Дата окончания подачи предложений:</label>
                    <div class="form-field">
                        <input
                                type="datetime-local"
                                name="data_okonchaniya_podachi_zayavok"
                                value="<?= str_replace(' ', 'T', (string)($tender['data_okonchaniya_podachi_zayavok']??'')) ?>"
                                required
                         id="field-data_okonchaniya_podachi_zayavok">
                    </div>
                </div>

                <!-- 12) Дата проведения торгов -->
                <div class="form-row">
                    <label class="form-label" for="торгов_дата">Дата проведения торгов:</label>
                    <div class="form-field">
                        <div class="datetime-choice">
                            <input
                                    type="datetime-local"
                                    name="data_provedeniya_procedury_predlozheniy"
                                    id="торгов_дата"
                                    value="<?= $tender['data_provedeniya_procedury_predlozheniy'] ? str_replace(' ', 'T', (string)($tender['data_provedeniya_procedury_predlozheniy']??'')) : '' ?>"
                                    <?= empty($tender['data_provedeniya_procedury_predlozheniy']) ? 'disabled' : '' ?>
                            >
                            <label class="checkbox-label">
                                <input type="checkbox" id="без_торгов" style="margin: 0;" <?= empty($tender['data_provedeniya_procedury_predlozheniy']) ? 'checked' : '' ?>>
                                Без торгов
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 13) Дата подведения итогов -->
                <div class="form-row">
                    <label class="form-label" for="field-data_podvedeniya_itogov">Дата подведения итогов:</label>
                    <div class="form-field">
                        <input
                                type="date"
                                name="data_podvedeniya_itogov"
                                value="<?= business_ui_escape($tender['data_podvedeniya_itogov'] ?? '') ?>"
                                required
                         id="field-data_podvedeniya_itogov">
                    </div>
                </div>

                <!-- БЛОК: ФИНАНСОВЫЕ УСЛОВИЯ -->
                <div class="form-section-header">Финансовые условия</div>

                <!-- 14) Обеспечение заявки -->
                <div class="form-row">
                    <label class="form-label" for="field-razmer_obespecheniya_zayavki">Обеспечение заявки (руб.):</label>
                    <div class="form-field">
                        <input
                                type="number" min="0"
                                step="0.01"
                                name="razmer_obespecheniya_zayavki"
                                value="<?= business_ui_escape($tender['razmer_obespecheniya_zayavki'] ?? '') ?>"
                                required
                         id="field-razmer_obespecheniya_zayavki">
                    </div>
                </div>

                <!-- 15) Обеспечение контракта -->
                <div class="form-row">
                    <label class="form-label" for="field-razmer_obespecheniya_kontrakta">Обеспечение контракта (руб.):</label>
                    <div class="form-field">
                        <input
                                type="number" min="0"
                                step="0.01"
                                name="razmer_obespecheniya_kontrakta"
                                value="<?= business_ui_escape($tender['razmer_obespecheniya_kontrakta'] ?? '') ?>"
                                required
                         id="field-razmer_obespecheniya_kontrakta">
                    </div>
                </div>

                <!-- БЛОК: ПЛОЩАДКА И ДОКУМЕНТЫ -->
                <div class="form-section-header">Площадка и документы</div>

                <!-- 16) Торговая площадка (AJAX) -->
                <div class="form-row full-width">
                    <label class="form-label" for="platform_query">Торговая площадка:</label>
                    <div class="form-field">
                        <div style="display: flex; gap: 8px;">
                            <input
                                    type="text"
                                    id="platform_query" name="lookup_platform_label"
                                    value="<?= htmlspecialchars($platformName) ?>"
                                    placeholder="Введите название площадки..."
                                    style="flex:1;"
                            >
                            <button type="button" id="btnSearchPlatform" class="search-button">Поиск</button>
                        </div>
                        <div id="platform_result" style="margin-top:10px;"></div>
                        <!-- Скрытое поле для ID площадки -->
                        <input
                                type="hidden"
                                name="torgovaya_ploshchadka_id"
                                id="torgovaya_ploshchadka_id"
                                value="<?= htmlspecialchars($tender['torgovaya_ploshchadka_id'] ?? '') ?>"
                        >
                    </div>
                </div>

                <!-- 17) Ссылка на источник -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-ssylka_na_istochnik">Ссылка на источник:</label>
                    <div class="form-field">
                    <textarea
                            name="ssylka_na_istochnik"
                            rows="2"
                            required
                     id="field-ssylka_na_istochnik"><?= business_ui_escape($tender['ssylka_na_istochnik'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- 18) Документы подачи (старые + новые) -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-podacha_file">Документы подачи:<br><small>(новый архив)</small></label>
                    <div class="form-field">
                        <label class="file-upload-button">
                            <input
                                    type="file"
                                    name="podacha_file"
                                    accept=".zip,.rar"
                                    onchange="updateFileLabel(this, 'docs-label-edit')"
                             id="field-podacha_file">
                            📦 Выбрать архив
                        </label>
                        <span id="docs-label-edit" class="file-label">Архив не выбран</span>
                        <p class="form-note">⚠️ Загрузите один архив в формате <strong>ZIP</strong> или <strong>RAR</strong></p>

                        <?php
                        // Показать ссылки на старые файлы + чекбоксы "Удалить"
                        $oldPod = $tender['dokumenty_podachi'] ?? '';
                        if ($oldPod) {
                            $oldPodArr = explode('|', $oldPod);
                            ?>
                            <div style="margin-top: 1.5rem;">
                                <p style="font-weight: 600; margin-bottom: 0.75rem; color: #1a1a1a;">Прикреплённые файлы:</p>
                                <ul class="attached-files-list">
                                    <?php foreach ($oldPodArr as $filePath):
                                        $fileName = business_document_name($filePath);
                                        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                                        // Определяем иконку по расширению
                                        $icon = '📄';
                                        if (in_array($fileExt, ['pdf'])) $icon = '📕';
                                        elseif (in_array($fileExt, ['doc', 'docx'])) $icon = '📘';
                                        elseif (in_array($fileExt, ['xls', 'xlsx'])) $icon = '📗';
                                        elseif (in_array($fileExt, ['zip', 'rar', '7z'])) $icon = '📦';
                                        elseif (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'tif', 'tiff'])) $icon = '🖼️';
                                    ?>
                                    <li class="file-item">
                                        <div class="file-info">
                                            <span class="file-type-icon"><?= $icon ?></span>
                                            <div class="file-details">
                                                <div class="file-name">
                                                    <a href="<?= htmlspecialchars(documentUrl($filePath), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="file-name-link">
                                                        <?= htmlspecialchars($fileName) ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="file-delete-control">
                                            <label class="custom-checkbox">
                                                <input type="checkbox" name="del_pod[]" value="<?= htmlspecialchars($filePath, ENT_QUOTES) ?>"
                                                       onchange="toggleFileDeletion(this)">
                                                <span class="checkbox-box"></span>
                                                <span class="checkbox-label">Удалить</span>
                                            </label>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- 19) Протоколы подведения итогов (старые + новые) -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-protokoly_file">
                        Протоколы подведения итогов:<br><small>(новый архив)</small>
                    </label>
                    <div class="form-field">
                        <label class="file-upload-button">
                            <input
                                    type="file"
                                    name="protokoly_file"
                                    accept=".zip,.rar"
                                    onchange="updateFileLabel(this, 'protokoly-label-edit')"
                             id="field-protokoly_file">
                            📦 Выбрать архив
                        </label>
                        <span id="protokoly-label-edit" class="file-label">Архив не выбран</span>
                        <p class="form-note">⚠️ Загрузите один архив в формате <strong>ZIP</strong> или <strong>RAR</strong></p>

                        <?php
                        // Показать ссылки на старые файлы + чекбоксы "Удалить"
                        $oldProtokoly = $tender['protokoly_podvedeniya_itogov'] ?? '';
                        if ($oldProtokoly) {
                            $oldProtokolyArr = explode('|', $oldProtokoly);
                            ?>
                            <div style="margin-top: 1.5rem;">
                                <p style="font-weight: 600; margin-bottom: 0.75rem; color: #1a1a1a;">Прикреплённые файлы:</p>
                                <ul class="attached-files-list">
                                    <?php foreach ($oldProtokolyArr as $filePath):
                                        $fileName = business_document_name($filePath);
                                        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                                        // Определяем иконку по расширению
                                        $icon = '📄';
                                        if (in_array($fileExt, ['pdf'])) $icon = '📕';
                                        elseif (in_array($fileExt, ['doc', 'docx'])) $icon = '📘';
                                        elseif (in_array($fileExt, ['xls', 'xlsx'])) $icon = '📗';
                                        elseif (in_array($fileExt, ['zip', 'rar', '7z'])) $icon = '📦';
                                        elseif (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'tif', 'tiff'])) $icon = '🖼️';
                                    ?>
                                    <li class="file-item">
                                        <div class="file-info">
                                            <span class="file-type-icon"><?= $icon ?></span>
                                            <div class="file-details">
                                                <div class="file-name">
                                                    <a href="<?= htmlspecialchars(documentUrl($filePath), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="file-name-link">
                                                        <?= htmlspecialchars($fileName) ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="file-delete-control">
                                            <label class="custom-checkbox">
                                                <input type="checkbox" name="del_protokoly[]" value="<?= htmlspecialchars($filePath, ENT_QUOTES) ?>"
                                                       onchange="toggleFileDeletion(this)">
                                                <span class="checkbox-box"></span>
                                                <span class="checkbox-label">Удалить</span>
                                            </label>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- 20) Примечание -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-primechanie">Примечание:</label>
                    <div class="form-field">
                    <textarea
                            name="primechanie"
                            rows="2"
                     id="field-primechanie"><?= htmlspecialchars((string)($tender['primechanie'] ?? '') ?? '') ?></textarea>
                    </div>
                </div>

                <!-- 21) Кнопки -->
                <div class="form-actions">
                    <button type="submit" class="submit-button ui-btn ui-btn--primary">Сохранить</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary cancel-button back-link" href="<?= business_ui_escape(business_ui_return('tenders')) ?>" >Отмена</a>
                </div>

                </div><!-- /.form-grid -->
            </form>
        </div><!-- /.form-container -->
    </div><!-- /.tenders-page -->

    <!-- JS для поиска заказчика (аналог create.php) -->


    <!-- JS для поиска торговой площадки -->
    <script src="<?= $baseUrl ?>/assets/tender-lookups.js?v=<?= ui_asset_version(__DIR__.'/../assets/tender-lookups.js') ?>"></script>

    <!-- JS для обновления меток загружаемых файлов -->
    <script>
        function updateFileLabel(input, labelId) {
            const label = document.getElementById(labelId);
            const files = input.files;
            if (files.length > 0) {
                if (files.length === 1) {
                    label.textContent = files[0].name;
                } else {
                    label.textContent = `Выбрано файлов: ${files.length}`;
                }
            } else {
                label.textContent = 'Файлы не выбраны';
            }
        }

        // Функция для визуальной пометки файлов на удаление
        function toggleFileDeletion(checkbox) {
            const fileItem = checkbox.closest('.file-item');
            if (checkbox.checked) {
                fileItem.classList.add('marked-for-deletion');
            } else {
                fileItem.classList.remove('marked-for-deletion');
            }
        }
    </script>

    <!-- JS для чекбокса "Без торгов" -->
    <script>
        const датаТорговInput = document.getElementById('торгов_дата');
        const безТорговCheckbox = document.getElementById('без_торгов');

        безТорговCheckbox.addEventListener('change', function() {
            if (this.checked) {
                датаТорговInput.value = '';
                датаТорговInput.disabled = true;
            } else {
                датаТорговInput.disabled = false;
            }
        });
    </script>

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php';
