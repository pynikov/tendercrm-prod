<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'customers_edit';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('customers')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/customers/index.php'); // общий header + main.css + config + session_start()

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($id < 1) {
    app_error_page(400, 'Не указан корректный номер записи.', '/customers/index.php');
}

$formErrors = business_process_form($pdo, 'customers', (int)$id);

// Читаем компанию из БД
$stmt = $pdo->prepare('SELECT * FROM customers WHERE id=?');
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$customer) {
    app_error_page(404, 'Запись не найдена.', '/customers/index.php');
}
if (!empty($customer['archived_at'])) app_error_page(409, 'Запись находится в архиве. Сначала восстановите её.', '/customers/index.php?archived=1');
require_once __DIR__ . '/../header.php';
?>
    <link rel="stylesheet" href="<?= getThemeCSS('customers.css') ?>?v=<?= time() ?>">

    <div class="tenders-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <div class="form-container">
            <?php business_form_feedback($formErrors ?? []); ?>
<form method="post">
<?= csrf_field() ?>
<?php business_ui_form('customers', $customer); ?>
                <div class="form-grid">

                    <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Основная информация</div>

                    <!-- ID (только для просмотра, без изменения) -->
                    <div class="form-row full-width">
                        <label class="form-label">ID (нельзя изменить):</label>
                        <div class="form-field">
                            <input type="text" value="<?= business_ui_escape($customer['id'] ?? '') ?>" disabled>
                        </div>
                    </div>

                    <!-- "Полное наименование" -> textarea rows="4" -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-polnoe_naimenovanie">Полное наименование:</label>
                        <div class="form-field">
                            <textarea name="polnoe_naimenovanie" rows="4" required id="field-polnoe_naimenovanie"><?= business_ui_escape($customer['polnoe_naimenovanie'] ?? '') ?></textarea>
                        </div>
                    </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('customers', $customer); ?></div>


                    <!-- БЛОК: РЕКВИЗИТЫ -->
                    <div class="form-section-header">Реквизиты</div>

                    <!-- ИНН, ОГРН, Юр. адрес -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-inn">ИНН:</label>
                        <div class="form-field">
                            <input type="text" name="inn" pattern="(?:[0-9]{10}|[0-9]{12})" title="Только цифры, 10 или 12 символов"
                                   value="<?= business_ui_escape($customer['inn'] ?? '') ?>" required id="field-inn">
                        </div>
                    </div>

                    <div class="form-row full-width">
                        <label class="form-label" for="field-ogrn">ОГРН:</label>
                        <div class="form-field">
                            <input type="text" name="ogrn" pattern="(?:[0-9]{13}|[0-9]{15})" title="Только цифры, 13 или 15 символов"
                                   value="<?= business_ui_escape($customer['ogrn'] ?? '') ?>" required id="field-ogrn">
                        </div>
                    </div>

                    <div class="form-row full-width">
                        <label class="form-label" for="field-yuridicheskiy_adres">Юридический адрес:</label>
                        <div class="form-field">
                            <input type="text" name="yuridicheskiy_adres"
                                   value="<?= business_ui_escape($customer['yuridicheskiy_adres'] ?? '') ?>" required id="field-yuridicheskiy_adres">
                        </div>
                    </div>

                    <!-- БЛОК: КОНТАКТНОЕ ЛИЦО -->
                    <div class="form-section-header">Контактное лицо</div>

                    <!-- ФИО руководителя, Должность, Телефон, Email -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-fio_rukovoditelya">ФИО руководителя:</label>
                        <div class="form-field">
                            <input type="text" name="fio_rukovoditelya"
                                   value="<?= business_ui_escape($customer['fio_rukovoditelya'] ?? '') ?>" required id="field-fio_rukovoditelya">
                        </div>
                    </div>

                    <div class="form-row full-width">
                        <label class="form-label" for="field-dolzhnost">Должность:</label>
                        <div class="form-field">
                            <input type="text" name="dolzhnost"
                                   value="<?= business_ui_escape($customer['dolzhnost'] ?? '') ?>" required id="field-dolzhnost">
                        </div>
                    </div>

                    <div class="form-row full-width">
                        <label class="form-label" for="field-telefon">Телефон:</label>
                        <div class="form-field">
                            <input type="text" name="telefon"
                                   value="<?= business_ui_escape($customer['telefon'] ?? '') ?>" required id="field-telefon">
                        </div>
                    </div>

                    <div class="form-row full-width">
                        <label class="form-label" for="field-email">Email:</label>
                        <div class="form-field">
                            <input type="email" name="email"
                                   value="<?= business_ui_escape($customer['email'] ?? '') ?>" required id="field-email">
                        </div>
                    </div>

                    <!-- БЛОК: ДОПОЛНИТЕЛЬНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Дополнительная информация</div>

                    <!-- Примечание -> textarea rows="4" -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-primechanie">Примечание:</label>
                        <div class="form-field">
                            <textarea name="primechanie" rows="4" id="field-primechanie"><?= htmlspecialchars((string)($customer['primechanie'] ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Кнопки -->
                <div class="form-actions">
                    <button type="submit" class="submit-button ui-btn ui-btn--primary">Сохранить</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('customers')) ?>" >← Вернуться к списку</a>
                </div>
            </form>
        </div>
    </div>
<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php'; // общий footer
