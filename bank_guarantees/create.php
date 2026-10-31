<?php

// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'bank_guarantees_create';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('bank_guarantees')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/bank_guarantees/index.php'); // Здесь $pdo, авторизация, main.css и т.д.

// Если форма отправлена (после JS-проверки) — сохраняем на сервер
$uiRecord=business_ui_prefill($pdo,'bank_guarantees');
$formErrors = business_process_form($pdo, 'bank_guarantees');
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('bank_guarantees.css') ?>?v=<?= time() ?>">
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

<div class="bankg-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <div class="form-container">
            <?php business_form_feedback($formErrors ?? []); ?>
<form method="post" enctype="multipart/form-data" id="myForm">
<?= csrf_field() ?>
<?php business_ui_form('bank_guarantees', $uiRecord); ?>
                <div class="form-grid">

                    <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Основная информация</div>

                    <!-- Реестровый номер -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-reestr_nomer">Реестровый номер:</label>
                        <div class="form-field">
                            <input type="text" name="reestr_nomer" required id="field-reestr_nomer">
                        </div>
                    </div>

                    <!-- Банк-гарант -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-bank_garant">Банк-гарант:</label>
                        <div class="form-field">
                            <input type="text" name="bank_garant" required id="field-bank_garant">
                        </div>
                    </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('bank_guarantees', $uiRecord); ?></div>


                    <!-- БЛОК: ФИНАНСОВЫЕ ДАННЫЕ -->
                    <div class="form-section-header">Финансовые данные</div>

                    <!-- Размер гарантии -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-razmer_garantii">Размер гарантии:</label>
                        <div class="form-field">
                            <input type="number" min="0" step="0.01" name="razmer_garantii" required id="field-razmer_garantii">
                        </div>
                    </div>

                    <!-- Стоимость гарантии -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-stoimost_garantii">Стоимость гарантии:</label>
                        <div class="form-field">
                            <input type="number" min="0" step="0.01" name="stoimost_garantii" required id="field-stoimost_garantii">
                        </div>
                    </div>

                    <!-- БЛОК: СРОКИ ДЕЙСТВИЯ -->
                    <div class="form-section-header">Сроки действия</div>

                    <!-- Дата выдачи -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-data_vidachi">Дата выдачи:</label>
                        <div class="form-field">
                            <input type="date" name="data_vidachi" required id="field-data_vidachi">
                        </div>
                    </div>

                    <!-- Срок окончания -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-srok_okonchaniya">Срок окончания:</label>
                        <div class="form-field">
                            <input type="date" name="srok_okonchaniya" required id="field-srok_okonchaniya">
                        </div>
                    </div>

                    <!-- БЛОК: СВЯЗИ -->
                    <div class="form-section-header">Связи</div>

                    <!-- Заказчик (автокомплит) -->
                    <div class="form-row full-width">
                        <label class="form-label" for="customer-input">Заказчик:</label>
                        <div class="form-field" style="position: relative;">
                            <input type="text" id="customer-input" name="lookup_customer_label" placeholder="ИНН или наименование..." required>
                            <input type="hidden" name="customer_id" id="customer_id" required>
                            <div id="customer-suggestions" class="autocomplete-list"></div>
                        </div>
                    </div>

                    <!-- Тендер (автокомплит) -->
                    <div class="form-row full-width">
                        <label class="form-label" for="tender-input">Тендер:</label>
                        <div class="form-field" style="position: relative;">
                            <input type="text" id="tender-input" name="lookup_tender_label" placeholder="Номер процедуры..." required>
                            <input type="hidden" name="tender_id" id="tender_id" required>
                            <div id="tender-suggestions" class="autocomplete-list"></div>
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
                        <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('bank_guarantees')) ?>" >&larr; Вернуться к списку</a>
                    </div>

                </div><!-- /.form-grid -->
            </form>
        </div><!-- /.form-container -->
    </div><!-- /.bankg-page -->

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

        // JS-проверка расширений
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
                                } else if (item.nomer_procedury) {
                                    label = item.nomer_procedury;
                                } else {
                                    label = item.id;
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

            setupAutocomplete('customer-input', 'customer_id', 'customer-suggestions', 'customer');
            setupAutocomplete('tender-input',   'tender_id',   'tender-suggestions',   'tender');
        })();
    </script>

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php';
