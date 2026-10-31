<?php

// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'contracts_create';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('contracts')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/contracts/index.php'); // общий header + main.css + config + session_start()

$uiRecord=business_ui_prefill($pdo,'contracts');
$formErrors = business_process_form($pdo, 'contracts');
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('contracts.css') ?>?v=<?= time() ?>">

<script>
            document.addEventListener('DOMContentLoaded', function() {
                const input    = document.getElementById('customer_search');
                const hiddenId = document.getElementById('customer_id');
                const suggestions = document.getElementById('search-suggestions');

                input.addEventListener('input', function() {
                    const query = input.value.trim();
                    hiddenId.value = '';
                    input.setCustomValidity('');
                    if (query.length < 2) {
                        suggestions.innerHTML = '';
                        suggestions.style.display = 'none';
                        hiddenId.value = '';
                        return;
                    }

                    // Запрос к customer_search.php
                    fetch('customer_search.php?query=' + encodeURIComponent(query), {
                            credentials: 'same-origin'
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (query !== input.value.trim()) return;
                            suggestions.innerHTML = '';
                            if (data.length === 0) {
                                suggestions.style.display = 'none';
                                hiddenId.value = '';
                                return;
                            }
                            data.forEach(item => {
                                const li = document.createElement('li');
                                li.textContent = item.inn + ' — ' + item.polnoe_naimenovanie;
                                li.addEventListener('click', function() {
                                    input.value = item.inn + ' — ' + item.polnoe_naimenovanie;
                                    hiddenId.value = item.id;
                                    suggestions.innerHTML = '';
                                    suggestions.style.display = 'none';
                                });
                                suggestions.appendChild(li);
                            });
                            suggestions.style.display = 'block';
                        })
                        .catch(err => {
                            console.error('Ошибка автокомплита:', err);
                        });
                });
            });
        </script>

        <style>
            .customer-search-wrapper {
                position: relative;
                width: 100%;
            }
            .search-suggestions {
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
            .search-suggestions li {
                padding: 0.8rem 1rem;
                cursor: pointer;
                transition: all 0.2s ease;
                border-bottom: 1px solid #f0f0f0;
            }
            .search-suggestions li:last-child {
                border-bottom: none;
            }
            .search-suggestions li:hover {
                background: #f8f9fa;
                color: #1a1a1a;
            }
        </style>

<div class="contracts-page">
    <h1><?= htmlspecialchars($pageHeading) ?></h1>

    <div class="form-container">
        <!-- Форма с id="contractForm" -->
        <?php business_form_feedback($formErrors ?? []); ?>
<form method="post" enctype="multipart/form-data" id="contractForm">
<?= csrf_field() ?>
<?php business_ui_form('contracts', $uiRecord); ?>
            <div class="form-grid">

                <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Основная информация</div>

                <!-- Номер договора -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-nomer_dogovora">Номер договора:</label>
                    <div class="form-field">
                        <input type="text" name="nomer_dogovora" required id="field-nomer_dogovora">
                    </div>
                </div>

                <!-- Предмет договора -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-predmet_dogovora">Предмет договора:</label>
                    <div class="form-field">
                        <textarea name="predmet_dogovora" rows="3" required id="field-predmet_dogovora"></textarea>
                    </div>
                </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('contracts', $uiRecord); ?></div>


                <!-- Заказчик (автокомплит) -->
                <div class="form-row full-width">
                    <label class="form-label" for="customer_search">Заказчик:</label>
                    <div class="form-field">
                        <div class="customer-search-wrapper">
                            <input type="text" id="customer_search" name="lookup_customer_label" placeholder="ИНН или наименование" required>
                            <input type="hidden" id="customer_id" name="customer_id" required>
                            <ul id="search-suggestions" class="search-suggestions"></ul>
                        </div>
                    </div>
                </div>

                <!-- БЛОК: СРОКИ ДЕЙСТВИЯ -->
                <div class="form-section-header">Сроки действия</div>

                <!-- Дата начала -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-data_nachala">Дата начала:</label>
                    <div class="form-field">
                        <input type="date" name="data_nachala" required id="field-data_nachala">
                    </div>
                </div>

                <!-- Дата окончания -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-data_okonchaniya">Дата окончания:</label>
                    <div class="form-field">
                        <input type="date" name="data_okonchaniya" required id="field-data_okonchaniya">
                    </div>
                </div>

                <!-- Автопродление -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-avtoprodlenie_dogovora">Автопродление:</label>
                    <div class="form-field">
                        <select name="avtoprodlenie_dogovora" required id="field-avtoprodlenie_dogovora"><option value="">Не указано</option>
                            <option value="ДА">ДА</option>
                            <option value="НЕТ">НЕТ</option>
                        </select>
                    </div>
                </div>

                <!-- БЛОК: ФИНАНСОВЫЕ УСЛОВИЯ -->
                <div class="form-section-header">Финансовые условия</div>

                <!-- Стоимость -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-stoimost_dogovora">Стоимость:</label>
                    <div class="form-field">
                        <input type="number" min="0" name="stoimost_dogovora" step="0.01" required id="field-stoimost_dogovora">
                    </div>
                </div>

                <!-- БЛОК: ДОКУМЕНТАЦИЯ -->
                <div class="form-section-header">Документация</div>

                <!-- Множественная загрузка файлов -->
                <div class="form-row full-width">
                    <label class="form-label" for="filesInput">Документы:</label>
                    <div class="form-field">
                        <label for="filesInput" class="file-upload-button" id="filesLabel">
                            <span class="file-icon">📄</span>
                            <span class="file-text">Выберите файлы</span>
                        </label>
                        <input type="file" name="files[]" multiple id="filesInput" accept=".pdf,.doc,.docx,.xls,.xlsx,.odt,.ods,.txt,.csv,.zip,.rar,.png,.jpg,.jpeg">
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
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('contracts')) ?>" >&larr; Вернуться к списку</a>
                </div>

            </div><!-- /.form-grid -->
        </form>
    </div><!-- /.form-container -->
</div><!-- /.contracts-page -->

    <!-- JS-проверка расширений и обновление текста кнопки -->
    <script>
        // Функция обновления текста кнопки загрузки файлов
        function updateFileLabel() {
            const input = document.getElementById('filesInput');
            const label = document.getElementById('filesLabel');
            const textSpan = label.querySelector('.file-text');

            if (input.files.length > 0) {
                textSpan.textContent = input.files.length + ' файл(ов) выбрано';
            } else {
                textSpan.textContent = 'Выберите файлы';
            }
        }

        document.getElementById('filesInput').addEventListener('change', updateFileLabel);

        // Проверка расширений
        (function(){
            const allowedExtensions = ["pdf","doc","docx","xls","xlsx","odt","ods","txt","csv","zip","rar","png","jpg","jpeg"];

            const form  = document.getElementById('contractForm');
            const files = document.getElementById('filesInput');

            form.addEventListener('submit', function(e) {
                const fileList = files.files;
                for (let i = 0; i < fileList.length; i++) {
                    const fileName = fileList[i].name;
                    const parts    = fileName.split('.');
                    const ext      = (parts[parts.length - 1] || '').toLowerCase();

                    if (!allowedExtensions.includes(ext)) {
                        alert('Нельзя загрузить файл: ' + fileName +
                            '\nРазрешённые форматы: ' + allowedExtensions.join(', '));
                        e.preventDefault();
                        return;
                    }
                }
            });
        })();
    </script>

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php';
?>
