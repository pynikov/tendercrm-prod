<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'responsible_persons_create';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('responsible_persons')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/responsible_persons/index.php'); // общий header + main.css + config + session_start()

// Если форма отправлена
$uiRecord=business_ui_prefill($pdo,'responsible_persons');
$formErrors = business_process_form($pdo, 'responsible_persons');

// Если форма ещё не отправлена, возможно, получаем ?customer_id
$customerId = (int)($_GET['customer_id'] ?? 0);
$customers=array_map(static fn($option)=>['id'=>$option['id'],'polnoe_naimenovanie'=>$option['label']],business_lookup_options($pdo,'customers',null));
require_once __DIR__ . '/../header.php';
?>
<link rel="stylesheet" href="<?= getThemeCSS('responsible_persons.css') ?>?v=<?= time() ?>">
<style>
    .form-field input.error,
    .form-field textarea.error,
    .form-field select.error {
        border: 2px solid #e74c3c !important;
        background-color: #ffe6e6 !important;
    }
    .form-field .error-message {
        color: #e74c3c;
        font-size: 12px;
        margin-top: 5px;
        display: none;
    }
    .form-field .error-message.show {
        display: block;
    }
    .form-label.required::after {
        content: ' *';
        color: #e74c3c;
        font-weight: bold;
    }
</style>

    <div class="responsible-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <?php if (isset($error)): ?>
        <div class="alert alert-error" style="background: #e74c3c; color: white; padding: 15px; margin: 20px 0; border-radius: 5px;">
            <strong>Ошибка:</strong> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <div class="form-container">
        <?php business_form_feedback($formErrors ?? []); ?>
<form method="post">
<?= csrf_field() ?>
<?php business_ui_form('responsible_persons', $uiRecord); ?>
            <div class="form-grid">
                <div class="form-row full-width">
                    <label class="form-label" for="contact-customer">Заказчик:</label>
                    <div class="form-field"><select name="customer_id" id="contact-customer" required>
                        <option value="">Выберите заказчика</option>
                        <?php foreach ($customers as $customer): ?>
                        <option value="<?= (int)$customer['id'] ?>" <?= (int)$customer['id'] === $customerId ? 'selected' : '' ?>><?= htmlspecialchars($customer['polnoe_naimenovanie'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select></div>
                </div>

                <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                <div class="form-section-header">Основная информация</div>

                <!-- ФИО -->
                <div class="form-row full-width">
                    <label class="form-label required" for="fio_otvetstvennogo">ФИО:</label>
                    <div class="form-field">
                        <input type="text" name="fio_otvetstvennogo" id="fio_otvetstvennogo" required placeholder="Введите ФИО" maxlength="255">
                        <div class="error-message" id="error_fio">Поле ФИО обязательно для заполнения</div>
                    </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('responsible_persons', $uiRecord); ?></div>

                </div>

                <!-- Должность -->
                <div class="form-row full-width">
                    <label class="form-label required" for="dolzhnost">Должность:</label>
                    <div class="form-field">
                        <input type="text" name="dolzhnost" id="dolzhnost" required placeholder="Введите должность" maxlength="255">
                        <div class="error-message" id="error_dolzhnost">Поле Должность обязательно для заполнения</div>
                    </div>
                </div>

                <!-- БЛОК: КОНТАКТНЫЕ ДАННЫЕ -->
                <div class="form-section-header">Контактные данные</div>

                <!-- Телефон -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-telefon">Телефон:</label>
                    <div class="form-field">
                        <input type="text" name="telefon" placeholder="+7 (999) 123-45-67" maxlength="20" id="field-telefon">
                    </div>
                </div>

                <!-- Email -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-email">Email:</label>
                    <div class="form-field">
                        <input type="email" name="email" placeholder="example@domain.com" maxlength="100" id="field-email">
                    </div>
                </div>

                <!-- БЛОК: ДОПОЛНИТЕЛЬНО -->
                <div class="form-section-header">Дополнительно</div>

                <!-- Примечание (textarea) -->
                <div class="form-row full-width">
                    <label class="form-label" for="field-primechanie">Примечание:</label>
                    <div class="form-field">
                        <textarea name="primechanie" rows="4" placeholder="Дополнительная информация..." id="field-primechanie"></textarea>
                    </div>
                </div>

                <!-- Кнопки -->
                <div class="form-actions">
                    <button class="ui-btn ui-btn--primary" type="submit">Добавить</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('responsible_persons')) ?>" >
                        ← Вернуться к списку
                    </a>
                </div>
            </div>
        </form>
        </div><!-- /.form-container -->
    </div><!-- /.responsible-page -->

<script src="<?= $baseUrl ?>/assets/contact-form.js?v=<?= ui_asset_version(__DIR__.'/../assets/contact-form.js') ?>" defer></script>

<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php';
