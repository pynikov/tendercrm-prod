<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'contracts_edit';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('contracts')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/contracts/index.php'); // общий header + main.css + config + session_start()

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($id < 1) {
    app_error_page(400, 'Не указан корректный номер записи.', '/contracts/index.php');
}

// (1) Если форма отправлена (POST)
$formErrors = business_process_form($pdo, 'contracts', (int)$id);

// (2) Иначе (GET): читаем данные договора для формы
$stmt = $pdo->prepare("SELECT * FROM contracts WHERE id = ?");
$stmt->execute([$id]);
$contract = $stmt->fetch(PDO::FETCH_ASSOC);
// Получаем ИНН и название заказчика для отображения
$customerDisplayName = '';
if (!empty($contract['customer_id'])) {
    $stmtCust = $pdo->prepare("SELECT inn, polnoe_naimenovanie FROM customers WHERE id = ?");
    $stmtCust->execute([$contract['customer_id']]);
    $customerData = $stmtCust->fetch(PDO::FETCH_ASSOC);
    if ($customerData) {
        $customerDisplayName = $customerData['inn'] . ' — ' . $customerData['polnoe_naimenovanie'];
    }
}

if (!$contract) {
    app_error_page(404, 'Запись не найдена.', '/contracts/index.php');
}

// Разбираем строку с уже прикреплёнными файлами
$docsRaw  = $contract['dokumenty'] ?? '';
$oldFiles = business_document_paths($docsRaw);

// Для <select><option value="">Не указано</option> заказчиков
$customers = $pdo->query("
    SELECT id, polnoe_naimenovanie
    FROM customers
    ORDER BY polnoe_naimenovanie
")->fetchAll(PDO::FETCH_ASSOC);
if (!empty($contract['archived_at'])) app_error_page(409, 'Запись находится в архиве. Сначала восстановите её.', '/contracts/index.php?archived=1');
require_once __DIR__ . '/../header.php';
?>

    <link rel="stylesheet" href="<?= getThemeCSS('contracts.css') ?>?v=<?= time() ?>">
    <style>
        .customer-search-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .search-suggestions {
            position: absolute;
            top: 36px;
            left: 0;
            right: 0;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
            margin: 0;
            padding: 0;
            max-height: 200px;
            overflow-y: auto;
            display: none;
            z-index: 999;
        }
        .search-suggestions li {
            padding: 4px 8px;
            cursor: pointer;
        }
        .search-suggestions li:hover {
            background: #f2f2f2;
        }
    </style>

    <div class="tenders-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <div class="form-container">
            <?php business_form_feedback($formErrors ?? []); ?>
<form method="post" enctype="multipart/form-data" id="contractForm">
<?= csrf_field() ?>
<?php business_ui_form('contracts', $contract); ?>
                <div class="form-grid">

                    <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Основная информация</div>

                    <!-- Номер договора -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-nomer_dogovora">Номер договора:</label>
                        <div class="form-field">
                            <input type="text"
                                   name="nomer_dogovora"
                                   value="<?= business_ui_escape($contract['nomer_dogovora'] ?? '') ?>"
                                   required id="field-nomer_dogovora">
                        </div>
                    </div>

                    <!-- Предмет договора -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-predmet_dogovora">Предмет договора:</label>
                        <div class="form-field">
                            <textarea name="predmet_dogovora" rows="3" required id="field-predmet_dogovora"><?= business_ui_escape($contract['predmet_dogovora'] ?? '') ?></textarea>
                        </div>
                    </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('contracts', $contract); ?></div>


                    <!-- БЛОК: СРОКИ И УСЛОВИЯ -->
                    <div class="form-section-header">Сроки и условия</div>

                    <!-- Даты -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-data_nachala">Дата начала:</label>
                        <div class="form-field">
                            <input type="date"
                                   name="data_nachala"
                                   value="<?= business_ui_escape($contract['data_nachala'] ?? '') ?>"
                                   required id="field-data_nachala">
                        </div>
                    </div>
                    <div class="form-row full-width">
                        <label class="form-label" for="field-data_okonchaniya">Дата окончания:</label>
                        <div class="form-field">
                            <input type="date"
                                   name="data_okonchaniya"
                                   value="<?= business_ui_escape($contract['data_okonchaniya'] ?? '') ?>"
                                   required id="field-data_okonchaniya">
                        </div>
                    </div>

                    <!-- Автопродление -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-avtoprodlenie_dogovora">Автопродление:</label>
                        <div class="form-field">
                            <select name="avtoprodlenie_dogovora" id="field-avtoprodlenie_dogovora">
                                <option value="ДА"  <?= ($contract['avtoprodlenie_dogovora'] === 'ДА') ? 'selected' : '' ?>>ДА</option>
                                <option value="НЕТ" <?= ($contract['avtoprodlenie_dogovora'] === 'НЕТ')? 'selected' : '' ?>>НЕТ</option>
                            </select>
                        </div>
                    </div>

                    <!-- БЛОК: ФИНАНСОВЫЕ ДАННЫЕ -->
                    <div class="form-section-header">Финансовые данные</div>

                    <!-- Стоимость -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-stoimost_dogovora">Стоимость:</label>
                        <div class="form-field">
                            <input type="number" min="0"
                                   name="stoimost_dogovora"
                                   step="0.01"
                                   value="<?= business_ui_escape($contract['stoimost_dogovora'] ?? '') ?>"
                                   required id="field-stoimost_dogovora">
                        </div>
                    </div>

                    <!-- БЛОК: ДОКУМЕНТЫ -->
                    <div class="form-section-header">Документы</div>

                    <!-- Список уже прикреплённых файлов -->
                    <?php if (!empty($oldFiles)): ?>
                    <div class="form-row full-width">
                        <div class="form-label" id="existing-files-heading">Прикреплённые файлы:</div>
                        <div class="form-field">
                            <ul class="attached-files-list" aria-labelledby="existing-files-heading">
                                <?php foreach ($oldFiles as $filePath):
                                    $filePath = trim($filePath);
                                    if ($filePath === '') continue;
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
                                                <input type="checkbox" name="delete_files[]" value="<?= htmlspecialchars($filePath) ?>"
                                                       onchange="toggleFileDeletion(this)">
                                                <span class="checkbox-box"></span>
                                                <span class="checkbox-label">Удалить</span>
                                            </label>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <p class="form-note">Отметьте галочкой файлы, которые нужно удалить</p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Добавление новых файлов -->
                    <div class="form-row full-width">
                        <label class="form-label" for="filesInput">Добавить файлы:</label>
                        <div class="form-field">
                            <label class="file-upload-button">
                                <input type="file" name="new_files[]" multiple id="filesInput"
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
                            <textarea name="primechanie" rows="3" id="field-primechanie"><?= htmlspecialchars((string)($contract['primechanie'] ?? '')) ?></textarea>
                        </div>
                    </div>

                    <!-- Заказчик (автокомплит) -->
                    <div class="form-row full-width">
                        <label class="form-label" for="customer_search">Заказчик:</label>
                        <div class="form-field">
                            <div class="customer-search-wrapper">
                                <input type="text"
                                       id="customer_search" name="lookup_customer_label"
                                       placeholder="ИНН или наименование"
                                       value="<?= htmlspecialchars($customerDisplayName) ?>"
                                       required>

                                <input type="hidden"
                                       id="customer_id"
                                       name="customer_id"
                                       value="<?= (int)$contract['customer_id'] ?>"
                                       required>

                                <ul id="search-suggestions" class="search-suggestions"></ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Кнопки -->
                <div class="form-actions">
                    <button type="submit" class="submit-button ui-btn ui-btn--primary">Сохранить</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('contracts')) ?>" >← Вернуться к списку</a>
                </div>
            </form>
        </div>
    </div>

    <!-- JS для автокомплита -->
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

    <!-- JS-проверка расширений -->
    <script>
        (function(){
            // Разрешённые расширения (в нижнем регистре)
            const allowedExtensions = ["pdf","doc","docx","xls","xlsx","odt","ods","txt","csv","zip","rar","png","jpg","jpeg"];

            const form  = document.getElementById('contractForm');
            const files = document.getElementById('filesInput');

            form.addEventListener('submit', function(e) {
                // Получаем все загружаемые файлы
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
?>
