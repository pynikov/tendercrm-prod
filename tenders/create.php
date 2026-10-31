<?php

// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'tenders_create';

// Подключаем общий header (включая main.css, авторизацию, config.php)
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('tenders')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/tenders/index.php');

/* ====================== 1) Готовим списки для выпадающих полей ====================== */

// Загружаем справочники из базы данных
try {
    $stmt = $pdo->query("SELECT name FROM dict_tip_zakupki WHERE is_active = 1 ORDER BY sort_order, name");
    $tipZakupkiList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $tipZakupkiList = ['223-ФЗ', '44-ФЗ', 'B2B Закупки'];
}

try {
    $stmt = $pdo->query("SELECT name FROM dict_status_zayavki WHERE is_active = 1 ORDER BY sort_order, name");
    $statusZayavkiList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $statusZayavkiList = ['Подготовка заявки', 'Подача заявки', 'Работа комиссии', 'Заявка подана', 'Подведение итогов', 'Закупка завершена'];
}

try {
    $stmt = $pdo->query("SELECT name FROM dict_rezultat WHERE is_active = 1 ORDER BY sort_order, name");
    $rezultatList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $rezultatList = ['Играем', 'Не играем', 'Отменен', 'Победа', 'Проигрыш'];
}

try {
    $stmt = $pdo->query("SELECT name FROM dict_sposob_opredeleniya WHERE is_active = 1 ORDER BY sort_order, name");
    $sposobOpredeleniyaList = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $sposobOpredeleniyaList = ['Аукцион в электронной форме', 'Запрос котировок', 'Запрос котировок в электронной форме', 'Запрос предложений в электронной форме', 'Конкурс в электронной форме', 'Открытый аукцион в электронной форме', 'Электронный аукцион', 'Открытый конкурс', 'Иной способ'];
}

// Список исполнителей
$executors=array_map(static fn($option)=>['id'=>$option['id'],'fio_ispolnitelya'=>$option['label']],business_lookup_options($pdo,'executors',null));

/* ====================== 2) Обработка отправки формы (INSERT) ====================== */

$uiRecord=business_ui_prefill($pdo,'tenders');
$formErrors = business_process_form($pdo, 'tenders');
require_once __DIR__ . '/../header.php';
?>

    <!-- Подключаем стили для tenders -->
    <link rel="stylesheet" href="<?= getThemeCSS('tenders.css') ?>?v=<?= time() ?>">

    <div class="tenders-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <div class="form-container">
            <?php business_form_feedback($formErrors ?? []); ?>
<form method="post" action="<?= $baseUrl ?>/tenders/create.php" enctype="multipart/form-data">
<?= csrf_field() ?>
<?php business_ui_form('tenders', $uiRecord); ?>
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
                                <option value="<?= $ex['id'] ?>">
                                    <?= business_ui_escape($ex['fio_ispolnitelya'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- 2) Поиск заказчика (ИНН / название, AJAX) -->
                <div class="form-row full-width">
                    <label class="form-label" for="customer_query">Заказчик (ИНН / название):</label>
                    <div class="form-field">
                        <div style="display: flex; gap: 8px;">
                            <input
                                    type="text"
                                    id="customer_query" name="lookup_customer_label"
                                    placeholder="Введите ИНН или название..."
                                    style="flex:1;"
                            >
                            <button type="button" id="btnSearchCustomer" class="search-button">Поиск</button>
                        </div>
                        <div id="search_result" style="margin-top:10px;"></div>
                        <input type="hidden" name="customers_id" id="customers_id">
                    </div>
                </div>

                <!-- 3) Техническая документация -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-tekhnicheskaya_file">Техническая документация:</label>
                    <div class="form-field">
                        <label class="file-upload-button">
                            <input
                                    type="file"
                                    name="tekhnicheskaya_file"
                                    accept=".zip,.rar"
                                    onchange="updateFileLabel(this, 'tech-label')"
                             id="field-tekhnicheskaya_file">
                            <span class="file-icon">📦</span>
                            <span id="tech-label">Выберите архив</span>
                        </label>
                        <p class="form-note">⚠️ Загрузите один архив в формате <strong>ZIP</strong> или <strong>RAR</strong></p>
                    </div>
                </div>

                <!-- БЛОК: ДЕТАЛИ ЗАКУПКИ -->
                <div class="form-section-header">Детали закупки</div>

                <!-- 4) Номер процедуры -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-nomer_procedury">Номер процедуры:</label>
                    <div class="form-field">
                        <input type="text" name="nomer_procedury" required id="field-nomer_procedury">
                    </div>
                </div>

                <!-- 5) Объект закупки -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-obekt_zakupki">Объект закупки:</label>
                    <div class="form-field">
                        <textarea name="obekt_zakupki" rows="4" required id="field-obekt_zakupki"></textarea>
                    </div>
                </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('tenders', $uiRecord); ?></div>


                <!-- 6) Начальная цена -->
                <div class="form-row">
                    <label class="form-label" for="field-nachalnaya_cena_kontrakta">Начальная цена контракта (Без учета НДС):</label>
                    <div class="form-field">
                        <input type="number" min="0" step="0.01" name="nachalnaya_cena_kontrakta" required id="field-nachalnaya_cena_kontrakta">
                    </div>
                </div>

                <!-- 7) Тип закупки -->
                <div class="form-row">
                    <label class="form-label" for="field-tip_zakupki">Тип закупки:</label>
                    <div class="form-field">
                        <select name="tip_zakupki" required id="field-tip_zakupki">
                            <option value="">(выберите)</option>
                            <?php foreach ($tipZakupkiList as $val): ?>
                                <option value="<?= htmlspecialchars($val) ?>">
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
                                <option value="<?= htmlspecialchars($val) ?>">
                                    <?= htmlspecialchars($val) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- 9) Результат тендера -->
                <div class="form-row">
                    <label class="form-label" for="field-rezultat">Результат тендера:</label>
                    <div class="form-field">
                        <select name="rezultat" required id="field-rezultat">
                            <option value="">(выберите)</option>
                            <?php foreach ($rezultatList as $val): ?>
                                <option value="<?= htmlspecialchars($val) ?>">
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
                                <option value="<?= htmlspecialchars($val) ?>">
                                    <?= htmlspecialchars($val) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- БЛОК: ДАТЫ И СРОКИ -->
                <div class="form-section-header">Даты и сроки</div>

                <!-- 11) Дата окончания подачи предложений -->
                <div class="form-row">
                    <label class="form-label" for="field-data_okonchaniya_podachi_zayavok">Дата окончания подачи предложений:</label>
                    <div class="form-field">
                        <input type="datetime-local" name="data_okonchaniya_podachi_zayavok" required id="field-data_okonchaniya_podachi_zayavok">
                    </div>
                </div>

                <!-- 12) Дата проведения торгов -->
                <div class="form-row">
                    <label class="form-label" for="торгов_дата">Дата проведения торгов:</label>
                    <div class="form-field">
                        <div class="datetime-choice">
                            <input type="datetime-local" name="data_provedeniya_procedury_predlozheniy" id="торгов_дата">
                            <label class="checkbox-label">
                                <input type="checkbox" id="без_торгов" style="margin: 0;">
                                Без торгов
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 13) Дата подведения итогов -->
                <div class="form-row">
                    <label class="form-label" for="field-data_podvedeniya_itogov">Дата подведения итогов:</label>
                    <div class="form-field">
                        <input type="date" name="data_podvedeniya_itogov" required id="field-data_podvedeniya_itogov">
                    </div>
                </div>

                <!-- 14) Обеспечение заявки -->
                <div class="form-row">
                    <label class="form-label" for="field-razmer_obespecheniya_zayavki">Обеспечение заявки (руб.):</label>
                    <div class="form-field">
                        <input type="number" min="0" step="0.01" name="razmer_obespecheniya_zayavki" required id="field-razmer_obespecheniya_zayavki">
                    </div>
                </div>

                <!-- 15) Обеспечение контракта -->
                <div class="form-row">
                    <label class="form-label" for="field-razmer_obespecheniya_kontrakta">Обеспечение контракта (руб.):</label>
                    <div class="form-field">
                        <input type="number" min="0" step="0.01" name="razmer_obespecheniya_kontrakta" required id="field-razmer_obespecheniya_kontrakta">
                    </div>
                </div>

                <!-- БЛОК: ДОПОЛНИТЕЛЬНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Дополнительная информация</div>

                <!-- 16) Торговая площадка (AJAX-поиск) -->
                <div class="form-row full-width">
                    <label class="form-label" for="platform_query">Торговая площадка:</label>
                    <div class="form-field">
                        <div style="display: flex; gap: 8px;">
                            <input
                                    type="text"
                                    id="platform_query" name="lookup_platform_label"
                                    placeholder="Начните вводить название площадки..."
                                    style="flex:1;"
                            >
                            <button type="button" id="btnSearchPlatform" class="search-button">Поиск</button>
                        </div>
                        <div id="platform_result" style="margin-top:10px;"></div>
                        <!-- Скрытое поле для ID площадки -->
                        <input type="hidden" name="torgovaya_ploshchadka_id" id="torgovaya_ploshchadka_id">
                    </div>
                </div>

                <!-- 17) Ссылка на источник -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-ssylka_na_istochnik">Ссылка на источник:</label>
                    <div class="form-field">
                        <textarea name="ssylka_na_istochnik" rows="2" required id="field-ssylka_na_istochnik"></textarea>
                    </div>
                </div>

                <!-- 18) Документы подачи -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-podacha_file">Документы подачи:</label>
                    <div class="form-field">
                        <label class="file-upload-button">
                            <input
                                    type="file"
                                    name="podacha_file"
                                    accept=".zip,.rar"
                                    onchange="updateFileLabel(this, 'docs-label')"
                             id="field-podacha_file">
                            <span class="file-icon">📦</span>
                            <span id="docs-label">Выберите архив</span>
                        </label>
                        <p class="form-note">⚠️ Загрузите один архив в формате <strong>ZIP</strong> или <strong>RAR</strong></p>
                    </div>
                </div>

                <!-- 19) Протоколы подведения итогов -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-protokoly_file">Протоколы подведения итогов:</label>
                    <div class="form-field">
                        <label class="file-upload-button">
                            <input
                                    type="file"
                                    name="protokoly_file"
                                    accept=".zip,.rar"
                                    onchange="updateFileLabel(this, 'protokoly-label')"
                             id="field-protokoly_file">
                            <span class="file-icon">📦</span>
                            <span id="protokoly-label">Выберите архив</span>
                        </label>
                        <p class="form-note">⚠️ Загрузите один архив в формате <strong>ZIP</strong> или <strong>RAR</strong></p>
                    </div>
                </div>

                <!-- 20) Примечание -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-primechanie">Примечание:</label>
                    <div class="form-field">
                        <textarea name="primechanie" rows="2" id="field-primechanie"></textarea>
                    </div>
                </div>

                <!-- Легенда обязательных полей -->
                <div class="form-required-legend">
                    <span class="required-star">*</span> — Обязательные для заполнения поля
                </div>

                <!-- Кнопки -->
                <div class="form-actions">
                    <button class="ui-btn ui-btn--primary" type="submit">Сохранить</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('tenders')) ?>" >&larr; Вернуться к списку</a>
                </div>
                </div><!-- /.form-grid -->
            </form>
        </div>
    </div>

    <!-- JS для поиска заказчика -->


    <!-- JS для поиска торговой площадки -->
    <script src="<?= $baseUrl ?>/assets/tender-lookups.js?v=<?= ui_asset_version(__DIR__.'/../assets/tender-lookups.js') ?>"></script>

    <!-- JS для кастомных кнопок загрузки файлов -->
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
                label.textContent = 'Выберите файлы';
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
