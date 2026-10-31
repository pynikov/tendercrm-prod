<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'commercial_offers_edit';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('commercial_offers')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/commercial_offers/index.php');

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($id <= 0) { app_error_page(400, 'Не указан корректный номер записи.', '/commercial_offers/index.php'); }

// читаем запись
$stmt = $pdo->prepare('SELECT * FROM commercial_offers WHERE id=?');
$stmt->execute([$id]);
$offer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$offer) {
    app_error_page(404, 'Запись не найдена.', '/commercial_offers/index.php'); }

function parseDocumentsField($dokumentyStr) {
    $dokumentyStr = trim((string)$dokumentyStr);
    if ($dokumentyStr === '' || $dokumentyStr === '[]') { return []; }
    $tryJson = json_decode($dokumentyStr,true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($tryJson)) {
        return $tryJson;
    }
    return array_filter(explode(',', $dokumentyStr));
}

$existingFiles = parseDocumentsField($offer['dokumenty'] ?? '');

$formErrors = business_process_form($pdo, 'commercial_offers', (int)$id);

// текущее название заказчика
$currentCustLabel = '';
if ($offer['customer_id']) {
    $stmtC = $pdo->prepare("SELECT inn, polnoe_naimenovanie FROM customers WHERE id=?");
    $stmtC->execute([$offer['customer_id']]);
    if ($cust = $stmtC->fetch(PDO::FETCH_ASSOC)) {
        if ($cust['inn'] && $cust['polnoe_naimenovanie']) {
            $currentCustLabel = $cust['inn'].' / '.$cust['polnoe_naimenovanie'];
        } else {
            $currentCustLabel = $cust['polnoe_naimenovanie'];
        }
    }
}
if (!empty($offer['archived_at'])) app_error_page(409, 'Запись находится в архиве. Сначала восстановите её.', '/commercial_offers/index.php?archived=1');
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('commercial_offers.css') ?>?v=<?= time() ?>">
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
<?php business_ui_form('commercial_offers', $offer); ?>
            <div class="form-grid">

                <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Основная информация</div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-tema_predlozheniya">Тема:</label>
                    <div class="form-field">
                        <input type="text" name="tema_predlozheniya"
                               value="<?= htmlspecialchars($offer['tema_predlozheniya'] ?? '') ?>" required id="field-tema_predlozheniya">
                    </div>
                </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('commercial_offers', $offer); ?></div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-tip_predlozheniya">Тип:</label>
                    <div class="form-field">
                        <input type="text" name="tip_predlozheniya"
                               value="<?= htmlspecialchars($offer['tip_predlozheniya'] ?? '') ?>" required id="field-tip_predlozheniya">
                    </div>
                </div>

                <!-- БЛОК: ДАТЫ И РЕЗУЛЬТАТЫ -->
                <div class="form-section-header">Даты и результаты</div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-data_otpravki">Дата отправки:</label>
                    <div class="form-field">
                        <input type="date" name="data_otpravki"
                               value="<?= htmlspecialchars((string)($offer['data_otpravki'] ?? '') ?? '') ?>" required id="field-data_otpravki">
                    </div>
                </div>
                <div class="form-row full-width">
                    <label class="form-label">Дата ответа:</label>
                    <div class="form-field">
                        <input type="date" name="data_otvета"
                               value="<?= htmlspecialchars((string)($offer['data_otveta'] ?? '') ?? '') ?>">
                    </div>
                </div>
                <div class="form-row full-width">
                    <label class="form-label" for="field-rezultat">Результат:</label>
                    <div class="form-field">
                        <textarea name="rezultat" rows="3" id="field-rezultat"><?= htmlspecialchars($offer['rezultat'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- БЛОК: ДОКУМЕНТЫ -->
                <div class="form-section-header">Документы</div>

                <?php if (!empty($existingFiles)): ?>
                    <div class="form-row full-width">
                        <div class="form-label" id="existing-files-heading">Прикреплённые файлы:</div>
                        <div class="form-field">
                            <ul class="attached-files-list" aria-labelledby="existing-files-heading">
                                <?php foreach ($existingFiles as $idx => $fileUrl): ?>
                                    <?php
                                    $encoded = business_document_name($fileUrl);
                                    $decoded = rawurldecode($encoded);
                                    $fileExt = strtolower(pathinfo($decoded, PATHINFO_EXTENSION));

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
                                                        <?= htmlspecialchars($decoded) ?>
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

                <div class="form-row full-width">
                    <label class="form-label" for="field-primechanie">Примечание:</label>
                    <div class="form-field">
                        <textarea name="primechanie" rows="3" id="field-primechanie"><?= htmlspecialchars((string)($offer['primechanie'] ?? '') ?? '') ?></textarea>
                    </div>
                </div>
                <div class="form-row full-width" style="position: relative;">
                    <label class="form-label" for="customer-input">Заказчик:</label>
                    <div class="form-field">
                        <input type="text" id="customer-input" name="lookup_customer_label"
                               value="<?= htmlspecialchars($currentCustLabel) ?>" placeholder="ИНН или наименование..." required>
                        <input type="hidden" name="customer_id" id="customer_id"
                               value="<?= business_ui_escape($offer['customer_id'] ?? '') ?>" required>
                        <div id="customer-suggestions" class="autocomplete-list"></div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="submit-button ui-btn ui-btn--primary">Сохранить</button>
<?php business_ui_draft_button(); ?>
                <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('commercial_offers')) ?>" >← Вернуться к списку</a>
            </div>
        </form>
    </div>
</div>
<script>
    // проверка формата файлов
    (function() {
        const allowed = ["pdf","doc","docx","xls","xlsx","odt","ods","txt","csv","zip","rar","png","jpg","jpeg"];
        document.getElementById('myForm').addEventListener('submit', function(e) {
            const files = document.getElementById('fileInput').files;
            for (let i=0; i<files.length; i++) {
                const parts = files[i].name.split('.');
                const ext   = parts[parts.length-1].toLowerCase();
                if (!allowed.includes(ext)) {
                    alert('Формат файла не разрешён: ' + files[i].name + '\\nРазрешённые форматы: ' + allowed.join(', '));
                    e.preventDefault();
                    return;
                }
            }
        });
    })();
    // автокомплит
    (function() {
        const inputEl  = document.getElementById('customer-input');
        const hiddenEl = document.getElementById('customer_id');
        const sugEl    = document.getElementById('customer-suggestions');
        inputEl.addEventListener('input', function() {
            const query = inputEl.value.trim();
                    hiddenEl.value = '';
                    inputEl.setCustomValidity('');
            if (query.length < 2) {
                sugEl.innerHTML = '';
                sugEl.style.display = 'none';
                hiddenEl.value = '';
                return;
            }
            const url = 'customer_search.php?query=' + encodeURIComponent(query);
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
                        } else {
                            label = item.polnoe_naimenovanie || item.id;
                        }
                        div.textContent = label;
                        div.addEventListener('click', function() {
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
<?php require_once __DIR__ . '/../footer.php'; ?>
