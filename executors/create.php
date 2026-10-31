<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'executors_create';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('executors')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/executors/index.php'); // общий header + main.css + config + session_start()

$uiRecord=business_ui_prefill($pdo,'executors');
$formErrors = business_process_form($pdo, 'executors');
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('executors.css') ?>?v=<?= time() ?>">

<div class="executors-page">
    <h1><?= htmlspecialchars($pageHeading) ?></h1>

    <div class="form-container">
        <?php business_form_feedback($formErrors ?? []); ?>
<form method="post">
<?= csrf_field() ?>
<?php business_ui_form('executors', $uiRecord); ?>
            <div class="form-grid">

                <!-- БЛОК: ЛИЧНЫЕ ДАННЫЕ -->
                <div class="form-section-header">Личные данные</div>

                <!-- ФИО исполнителя -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-fio_ispolnitelya">ФИО исполнителя:</label>
                    <div class="form-field">
                        <input type="text" name="fio_ispolnitelya" required id="field-fio_ispolnitelya">
                    </div>
                </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('executors', $uiRecord); ?></div>


                <!-- Должность -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-dolzhnost_ispolnitelya">Должность:</label>
                    <div class="form-field">
                        <input type="text" name="dolzhnost_ispolnitelya" required id="field-dolzhnost_ispolnitelya">
                    </div>
                </div>

                <!-- БЛОК: КОНТАКТНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Контактная информация</div>

                <!-- Телефон -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-telefon">Телефон:</label>
                    <div class="form-field">
                        <input type="text" name="telefon" required id="field-telefon">
                    </div>
                </div>

                <!-- Email -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-email">Email:</label>
                    <div class="form-field">
                        <input type="email" name="email" required id="field-email">
                    </div>
                </div>

                <!-- БЛОК: СТАТУС И ПРИМЕЧАНИЯ -->
                <div class="form-section-header">Статус и примечания</div>

                <!-- Статус: используем <select><option value="">Не указано</option> для ENUM('Работает','Не работает') -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-status">Статус:</label>
                    <div class="form-field">
                        <select name="status" required id="field-status">
                            <option value="Работает">Работает</option>
                            <option value="Не работает">Не работает</option>
                        </select>
                    </div>
                </div>

                <!-- Примечание -->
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
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('executors')) ?>" >&larr; Вернуться к списку</a>
                </div>

            </div><!-- /.form-grid -->
        </form>
    </div><!-- /.form-container -->
</div><!-- /.executors-page -->

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php';
