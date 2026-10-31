<?php

// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'bank_guarantees_edit';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('bank_guarantees')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/bank_guarantees/index.php'); // Здесь $pdo, session и т.д.

// 1) Получаем ID
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($id <= 0) {
    app_error_page(400, 'Не указан корректный номер записи.', '/bank_guarantees/index.php');
}

// 2) Ищем запись в bank_guarantees
$stmt = $pdo->prepare("SELECT * FROM bank_guarantees WHERE id=?");
$stmt->execute([$id]);
$bg = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$bg) {
    app_error_page(404, 'Запись не найдена.', '/bank_guarantees/index.php');
}

/**
 * Функция для получения массива файлов из поля dokumenty.
 * Если оно в JSON-формате, декодируем. Если нет — пытаемся
 * разбить по запятой (старый формат).
 */
function parseDocumentsField($dokumentyStr) {
    $dokumentyStr = trim($dokumentyStr);
    if ($dokumentyStr === '') {
        return [];
    }
    // Считаем, что если это корректный JSON — используем его.
    $tryJson = json_decode($dokumentyStr, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($tryJson)) {
        return $tryJson;
    }
    // Иначе (старый формат) разбиваем по запятой
    return array_filter(explode(',', $dokumentyStr));
}

// Получаем текущие файлы как массив
$existingFiles = parseDocumentsField($bg['dokumenty'] ?? '');

// 3) Если POST, обрабатываем форму
$formErrors = business_process_form($pdo, 'bank_guarantees', (int)$id);

// 4) Подготовка к показу формы
$docsArray = $existingFiles;

// Заказчик (автокомплит)
$currentCustLabel = '';
if ($bg['customer_id']) {
    $stmtC = $pdo->prepare("SELECT inn, polnoe_naimenovanie FROM customers WHERE id=?");
    $stmtC->execute([$bg['customer_id']]);
    if ($cust = $stmtC->fetch()) {
        $currentCustLabel = $cust['inn'] . ' / ' . $cust['polnoe_naimenovanie'];
    }
}

// Тендер (автокомплит)
$currentTenderLabel = '';
if ($bg['tender_id']) {
    $stmtT = $pdo->prepare("SELECT nomer_procedury FROM tenders WHERE id=?");
    $stmtT->execute([$bg['tender_id']]);
    if ($tn = $stmtT->fetch()) {
        $currentTenderLabel = $tn['nomer_procedury'];
    }
}
if (!empty($bg['archived_at'])) app_error_page(409, 'Запись находится в архиве. Сначала восстановите её.', '/bank_guarantees/index.php?archived=1');
require_once __DIR__ . '/../header.php';
?>
    <link rel="stylesheet" href="<?= getThemeCSS('bank_guarantees.css') ?>?v=<?= time() ?>">
    <style>
        .autocomplete-list {
            position: absolute;
            border: 1px solid #ccc;
            background: #fff;
            z-index: 999;
            max-height: 200px;
            overflow-y: auto;
            width: 100%;
            display: none;
        }
        .autocomplete-item {
            padding: 6px 10px;
            cursor: pointer;
        }
        .autocomplete-item:hover {
            background: #f2f2f2;
        }
        ul.file-list {
            list-style: none;
            padding-left: 0;
        }
        ul.file-list li {
            margin-bottom: 5px;
        }
        .doc-wrap {
            max-width: 100%;
            display: inline-block;
            word-wrap: break-word;
            overflow-wrap: anywhere;
            white-space: normal;
            vertical-align: top;
        }
    </style>

    <div class="tenders-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <div class="form-container">
            <?php business_form_feedback($formErrors ?? []); ?>
<form method="post" enctype="multipart/form-data" id="myForm">
<?= csrf_field() ?>
<?php business_ui_form('bank_guarantees', $bg); ?>
                <div class="form-grid">

                    <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Основная информация</div>

                    <!-- Реестровый номер -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-reestr_nomer">Реестровый номер:</label>
                        <div class="form-field">
                            <input type="text" name="reestr_nomer"
                                   value="<?= htmlspecialchars($bg['reestr_nomer'] ?? '') ?>"
                                   required id="field-reestr_nomer">
                        </div>
                    </div>

                    <!-- Банк-гарант -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-bank_garant">Банк-гарант:</label>
                        <div class="form-field">
                            <input type="text" name="bank_garant"
                                   value="<?= htmlspecialchars($bg['bank_garant'] ?? '') ?>"
                                   required id="field-bank_garant">
                        </div>
                    </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('bank_guarantees', $bg); ?></div>


                    <!-- БЛОК: ФИНАНСОВЫЕ ДАННЫЕ -->
                    <div class="form-section-header">Финансовые данные</div>

                    <!-- Размер гарантии -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-razmer_garantii">Размер гарантии:</label>
                        <div class="form-field">
                            <input type="number" min="0" step="0.01" name="razmer_garantii"
                                   value="<?= htmlspecialchars($bg['razmer_garantii'] ?? '') ?>"
                                   required id="field-razmer_garantii">
                        </div>
                    </div>

                    <!-- Стоимость гарантии -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-stoimost_garantii">Стоимость гарантии:</label>
                        <div class="form-field">
                            <input type="number" min="0" step="0.01" name="stoimost_garantii"
                                   value="<?= htmlspecialchars($bg['stoimost_garantii'] ?? '') ?>"
                                   required id="field-stoimost_garantii">
                        </div>
                    </div>

                    <!-- БЛОК: СРОКИ -->
                    <div class="form-section-header">Сроки</div>

                    <!-- Дата выдачи -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-data_vidachi">Дата выдачи:</label>
                        <div class="form-field">
                            <input type="date" name="data_vidachi"
                                   value="<?= htmlspecialchars($bg['data_vidachi'] ?? '') ?>"
                                   required id="field-data_vidachi">
                        </div>
                    </div>

                    <!-- Срок окончания -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-srok_okonchaniya">Срок окончания:</label>
                        <div class="form-field">
                            <input type="date" name="srok_okonchaniya"
                                   value="<?= htmlspecialchars($bg['srok_okonchaniya'] ?? '') ?>"
                                   required id="field-srok_okonchaniya">
                        </div>
                    </div>

                    <!-- БЛОК: СВЯЗИ -->
                    <div class="form-section-header">Связи</div>

                    <!-- Заказчик (автокомплит) -->
                    <div class="form-row full-width" style="position: relative;">
                        <label class="form-label" for="customer-input">Заказчик:</label>
                        <div class="form-field">
                            <input type="text" id="customer-input" name="lookup_customer_label"
                                   placeholder="ИНН или наименование..."
                                   value="<?= htmlspecialchars($currentCustLabel) ?>"
                                   required>
                            <input type="hidden" name="customer_id" id="customer_id"
                                   value="<?= business_ui_escape($bg['customer_id'] ?? '') ?>"
                                   required>
                            <div id="customer-suggestions" class="autocomplete-list"></div>
                        </div>
                    </div>

                    <!-- Тендер (автокомплит) -->
                    <div class="form-row full-width" style="position: relative;">
                        <label class="form-label" for="tender-input">Тендер:</label>
                        <div class="form-field">
                            <input type="text" id="tender-input" name="lookup_tender_label"
                                   placeholder="Номер процедуры..."
                                   value="<?= htmlspecialchars($currentTenderLabel) ?>"
                                   required>
                            <input type="hidden" name="tender_id" id="tender_id"
                                   value="<?= business_ui_escape($bg['tender_id'] ?? '') ?>"
                                   required>
                            <div id="tender-suggestions" class="autocomplete-list"></div>
                        </div>
                    </div>

                    <!-- БЛОК: ДОКУМЕНТЫ -->
                    <div class="form-section-header">Документы</div>

                    <!-- Уже прикреплённые файлы -->
                    <?php if (!empty($docsArray)): ?>
                        <div class="form-row full-width">
                            <div class="form-label" id="existing-files-heading">Прикреплённые файлы:</div>
                            <div class="form-field">
                                <ul class="attached-files-list" aria-labelledby="existing-files-heading">
                                    <?php foreach ($docsArray as $index => $fileUrl): ?>
                                        <?php
                                        $encodedName = business_document_name($fileUrl);
                                        $decodedName = rawurldecode($encodedName);
                                        $fileExt = strtolower(pathinfo($decodedName, PATHINFO_EXTENSION));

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
                                                        <a href="<?= htmlspecialchars(documentUrl($fileUrl), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="file-name-link">
                                                            <?= htmlspecialchars($decodedName) ?>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="file-delete-control">
                                                <label class="custom-checkbox">
                                                    <input type="checkbox" name="delete_old[]" value="<?= business_ui_escape($fileUrl) ?>"
                                                           onchange="toggleFileDeletion(this)">
                                                    <span class="checkbox-box"></span>
                                                    <span class="checkbox-label">Удалить</span>
                                                </label>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Новые файлы (мультизагрузка) -->
                    <div class="form-row full-width">
                        <label class="form-label" for="fileInput">Новые файлы:</label>
                        <div class="form-field">
                            <label class="file-upload-button">
                                <input type="file" name="files[]" multiple id="fileInput"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.odt,.ods,.txt,.csv,.zip,.rar,.png,.jpg,.jpeg"
                                       onchange="updateFileLabel(this, 'file-label')">
                                <span class="file-icon">📁</span>
                                <span id="file-label">Выберите файлы</span>
                            </label>
                            <p class="form-note">Разрешены: PDF, DOC(X), XLS(X), ODT, ODS, TXT, CSV, ZIP, RAR, PNG, JPG. До 20 МБ на файл.</p>
                        </div>
                    </div>

                    <!-- БЛОК: ДОПОЛНИТЕЛЬНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Дополнительная информация</div>

                    <!-- Примечание -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-primechanie">Примечание:</label>
                        <div class="form-field">
                            <textarea name="primechanie" rows="3" id="field-primechanie"><?= htmlspecialchars((string)($bg['primechanie'] ?? '') ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Кнопки -->
                <div class="form-actions">
                    <button type="submit" class="submit-button ui-btn ui-btn--primary">Сохранить</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('bank_guarantees')) ?>" >← Вернуться к списку</a>
                </div>
            </form>
        </div>
    </div>

    <!-- JS: проверка формата загружаемых файлов (так же, как в create.php) -->
    <script>
        (function() {
            const allowedExtensions = ["pdf","doc","docx","xls","xlsx","odt","ods","txt","csv","zip","rar","png","jpg","jpeg"];

            const form = document.getElementById('myForm');
            const fileInput = document.getElementById('fileInput');

            form.addEventListener('submit', function(e) {
                const files = fileInput.files;
                for (let i = 0; i < files.length; i++) {
                    const fileName = files[i].name;
                    const parts    = fileName.split('.');
                    const ext      = parts[parts.length - 1].toLowerCase();

                    if (!allowedExtensions.includes(ext)) {
                        alert('Формат файла не разрешён: ' + fileName +
                            '\nРазрешённые форматы: ' + allowedExtensions.join(', '));
                        e.preventDefault();
                        return;
                    }
                }
            });
        })();
    </script>

    <!-- Автокомплит (customer/tender) -->
    <script>
        (function(){
            function setupAutocomplete(inputId, hiddenId, suggestionsId, searchType) {
                const inputEl  = document.getElementById(inputId);
                const hiddenEl = document.getElementById(hiddenId);
                const sugEl    = document.getElementById(suggestionsId);

                inputEl.addEventListener('input', function(){
                    const query = inputEl.value.trim();
                    hiddenEl.value = '';
                    inputEl.setCustomValidity('');
                    if (query.length < 2) {
                        sugEl.innerHTML = '';
                        sugEl.style.display = 'none';
                        hiddenEl.value = '';
                        return;
                    }
                    const url = '/bank_guarantees/customer_search.php'
                        + '?type=' + encodeURIComponent(searchType)
                        + '&query=' + encodeURIComponent(query)
                        + '&customer_id=' + encodeURIComponent(document.getElementById('customer_id').value);

                    fetch(url, {
                            credentials: 'same-origin'
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (query !== inputEl.value.trim()) return;
                            sugEl.innerHTML = '';
                            if (!data.length) {
                                hiddenEl.value = '';
                                sugEl.style.display = 'none';
                                return;
                            }
                            data.forEach(item => {
                                const div = document.createElement('div');
                                div.className = 'autocomplete-item';

                                let label;
                                if (item.inn && item.polnoe_naimenovanie) {
                                    label = item.inn + ' / ' + item.polnoe_naimenovanie;
                                }
                                else if (item.nomer_procedury) {
                                    label = item.nomer_procedury;
                                }
                                else {
                                    label = 'ID=' + item.id;
                                }

                                div.textContent = label;
                                div.addEventListener('click', function(){
                                    hiddenEl.value = item.id;
                                    inputEl.value  = label;
                                    sugEl.innerHTML = '';
                                    sugEl.style.display = 'none';
                                });
                                sugEl.appendChild(div);
                            });
                            sugEl.style.display = 'block';
                        })
                        .catch(err => console.error('Autocomplete error:', err));
                });
            }

            // Инициализация автокомплита
            setupAutocomplete('customer-input', 'customer_id', 'customer-suggestions', 'customer');
            setupAutocomplete('tender-input',   'tender_id',   'tender-suggestions',   'tender');
        })();

        // Функция для обновления текста при выборе файлов
        function updateFileLabel(input, labelId) {
            const label = document.getElementById(labelId);
            const fileCount = input.files.length;
            if (fileCount === 0) {
                label.textContent = 'Выберите файлы';
            } else if (fileCount === 1) {
                label.textContent = input.files[0].name;
            } else {
                label.textContent = `Выбрано файлов: ${fileCount}`;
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

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php';
