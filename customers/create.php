<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'customers_create';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('customers')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/customers/index.php'); // общий header + main.css + config + session_start()

// Если форма была отправлена
$uiRecord=business_ui_prefill($pdo,'customers');
$formErrors = business_process_form($pdo, 'customers');
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('customers.css') ?>?v=<?= time() ?>">

<div class="customers-page">
    <h1><?= htmlspecialchars($pageHeading) ?></h1>

    <div class="form-container">
        <?php business_form_feedback($formErrors ?? []); ?>
<form method="post">
<?= csrf_field() ?>
<?php business_ui_form('customers', $uiRecord); ?>
            <div class="form-grid">

                <!-- БЛОК: ОСНОВНЫЕ СВЕДЕНИЯ -->
                <div class="form-section-header">Основные сведения</div>

                <!-- Полное наименование - теперь textarea rows="4" -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-polnoe_naimenovanie">Полное наименование:</label>
                    <div class="form-field">
                        <textarea name="polnoe_naimenovanie" rows="4" required id="field-polnoe_naimenovanie"></textarea>
                    </div>
                </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('customers', $uiRecord); ?></div>


                <div class="form-row full-width">
                    <label class="form-label" for="field-inn">ИНН:</label>
                    <div class="form-field">
                        <input type="text" name="inn" pattern="(?:[0-9]{10}|[0-9]{12})" title="Только цифры, 10 или 12 символов" required id="field-inn">
                    </div>
                </div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-ogrn">ОГРН:</label>
                    <div class="form-field">
                        <input type="text" name="ogrn" pattern="(?:[0-9]{13}|[0-9]{15})" title="Только цифры, 13 или 15 символов" required id="field-ogrn">
                    </div>
                </div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-yuridicheskiy_adres">Юридический адрес:</label>
                    <div class="form-field">
                        <input type="text" name="yuridicheskiy_adres" required id="field-yuridicheskiy_adres">
                    </div>
                </div>

                <!-- БЛОК: КОНТАКТНОЕ ЛИЦО -->
                <div class="form-section-header">Контактное лицо</div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-fio_rukovoditelya">ФИО руководителя:</label>
                    <div class="form-field">
                        <input type="text" name="fio_rukovoditelya" required id="field-fio_rukovoditelya">
                    </div>
                </div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-dolzhnost">Должность:</label>
                    <div class="form-field">
                        <input type="text" name="dolzhnost" required id="field-dolzhnost">
                    </div>
                </div>

                <!-- БЛОК: КОНТАКТНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Контактная информация</div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-telefon">Телефон:</label>
                    <div class="form-field">
                        <input type="text" name="telefon" required id="field-telefon">
                    </div>
                </div>

                <div class="form-row full-width">
                    <label class="form-label" for="field-email">Email:</label>
                    <div class="form-field">
                        <input type="email" name="email" required id="field-email">
                    </div>
                </div>

                <!-- БЛОК: ДОПОЛНИТЕЛЬНО -->
                <div class="form-section-header">Дополнительно</div>

                <!-- Примечание - тоже textarea rows="4" -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-primechanie">Примечание:</label>
                    <div class="form-field">
                        <textarea name="primechanie" rows="4" id="field-primechanie"></textarea>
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
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('customers')) ?>" >&larr; Вернуться к списку</a>
                </div>
            </div><!-- /.form-grid -->
        </form>
    </div><!-- /.form-container -->
</div><!-- /.customers-page -->

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php'; // общий footer
