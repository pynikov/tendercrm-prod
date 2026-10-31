<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'commercial_offers_create';

// подгружаем header (в нём $pdo, авторизация и main.css)
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('commercial_offers')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/commercial_offers/index.php');

$uiRecord=business_ui_prefill($pdo,'commercial_offers');
$formErrors = business_process_form($pdo, 'commercial_offers');
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('commercial_offers.css') ?>?v=<?= time() ?>">
<style>
    .autocomplete-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #ffffff;
        border: 2px solid #e5e5e5;
        border-radius: 8px;
        max-height: 200px;
        overflow-y: auto;
        list-style: none;
            margin: 0.5rem 0 0 0;
            padding: 0;
            display: none;
            z-index: 999;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .autocomplete-item {
            padding: 0.8rem 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        .autocomplete-item:last-child {
            border-bottom: none;
        }
        .autocomplete-item:hover {
            background: #f8f9fa;
            color: #1a1a1a;
        }
</style>

<div class="offers-page">
    <h1><?= htmlspecialchars($pageHeading) ?></h1>

    <div class="form-container">
        <?php business_form_feedback($formErrors ?? []); ?>
<form method="post" enctype="multipart/form-data" id="myForm">
<?= csrf_field() ?>
<?php business_ui_form('commercial_offers', $uiRecord); ?>
            <div class="form-grid">

                <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Основная информация</div>

                <!-- Тема -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-tema_predlozheniya">Тема:</label>
                    <div class="form-field">
                        <input type="text" name="tema_predlozheniya" required id="field-tema_predlozheniya">
                    </div>
                </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('commercial_offers', $uiRecord); ?></div>


                <!-- Тип -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-tip_predlozheniya">Тип:</label>
                    <div class="form-field">
                        <input type="text" name="tip_predlozheniya" required id="field-tip_predlozheniya">
                    </div>
                </div>

                <!-- Заказчик (автокомплит) -->
                <div class="form-row full-width">
                    <label class="form-label" for="customer-input">Заказчик:</label>
                    <div class="form-field" style="position: relative;">
                        <input type="text" id="customer-input" name="lookup_customer_label" placeholder="ИНН или наименование..." required>
                        <input type="hidden" name="customer_id" id="customer_id" required>
                        <div id="customer-suggestions" class="autocomplete-list"></div>
                    </div>
                </div>

                <!-- БЛОК: СРОКИ -->
                <div class="form-section-header">Сроки</div>

                <!-- Дата отправки -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-data_otpravki">Дата отправки:</label>
                    <div class="form-field">
                        <input type="date" name="data_otpravki" required id="field-data_otpravki">
                    </div>
                </div>

                <!-- Дата ответа -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-data_otveta">Дата ответа:</label>
                    <div class="form-field">
                        <input type="date" name="data_otveta" id="field-data_otveta">
                    </div>
                </div>

                <!-- БЛОК: РЕЗУЛЬТАТЫ -->
                <div class="form-section-header">Результаты</div>

                <!-- Результат -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-rezultat">Результат:</label>
                    <div class="form-field">
                        <textarea name="rezultat" rows="3" id="field-rezultat"></textarea>
                    </div>
                </div>

                <!-- БЛОК: ДОКУМЕНТАЦИЯ -->
                <div class="form-section-header">Документация</div>

                <!-- Файлы -->
                <div class="form-row full-width">
                    <label class="form-label" for="fileInput">Документы:</label>
                    <div class="form-field">
                        <label for="fileInput" class="file-upload-button" id="fileLabel">
                            <span class="file-icon">📄</span>
                            <span class="file-text">Выберите файлы</span>
                        </label>
                        <input type="file" name="files[]" multiple id="fileInput" accept=".pdf,.doc,.docx,.xls,.xlsx,.odt,.ods,.txt,.csv,.zip,.rar,.png,.jpg,.jpeg">
                        <p class="form-note">
                            Разрешены: PDF, DOC(X), XLS(X), ODT, ODS, TXT, CSV, ZIP, RAR, PNG, JPG. До 20 МБ на файл.
                        </p>
                    </div>
                </div>

                <!-- Примечание -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-primechanie">Примечание:</label>
                    <div class="form-field">
                        <textarea name="primechanie" rows="3" id="field-primechanie"></textarea>
                    </div>
                </div>

                <!-- Легенда обязательных полей -->
                <div class="form-required-legend">
                    <span class="required-star">*</span> — Обязательные для заполнения поля
                </div>

                <!-- Кнопки -->
                <div class="form-actions">
                    <button class="ui-btn ui-btn--primary" type="submit">Добавить</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('commercial_offers')) ?>" >&larr; Вернуться к списку</a>
                </div>

            </div><!-- /.form-grid -->
        </form>
    </div><!-- /.form-container -->
</div><!-- /.offers-page -->
<script>
    // Функция обновления текста кнопки загрузки файлов
    function updateFileLabel() {
        const input = document.getElementById('fileInput');
        const label = document.getElementById('fileLabel');
        const textSpan = label.querySelector('.file-text');

        if (input.files.length > 0) {
            textSpan.textContent = input.files.length + ' файл(ов) выбрано';
        } else {
            textSpan.textContent = 'Выберите файлы';
        }
    }

    document.getElementById('fileInput').addEventListener('change', updateFileLabel);

    // проверяем расширение файлов
    (function () {
        const allowed = ["pdf","doc","docx","xls","xlsx","odt","ods","txt","csv","zip","rar","png","jpg","jpeg"];
        document.getElementById('myForm').addEventListener('submit', function(e) {
            const files = document.getElementById('fileInput').files;
            for (let i=0; i<files.length; i++) {
                const parts = files[i].name.split('.');
                const ext = parts[parts.length - 1].toLowerCase();
                if (!allowed.includes(ext)) {
                    alert('Формат файла не разрешён: ' + files[i].name + '\\nРазрешённые форматы: ' + allowed.join(', '));
                    e.preventDefault();
                    return;
                }
            }
        });
    })();
    // автокомплит заказчика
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
                .then(resp => resp.json())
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
                        let label = '';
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
</script>

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php require_once __DIR__ . '/../footer.php'; ?>
