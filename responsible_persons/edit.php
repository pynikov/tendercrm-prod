<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'responsible_persons_edit';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('responsible_persons')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/responsible_persons/index.php'); // общий header + main.css + config + session_start()

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($id < 1) {
    app_error_page(400, 'Не указан корректный номер записи.', '/responsible_persons/index.php');
}

// Если форма была отправлена (POST)
$formErrors = business_process_form($pdo, 'responsible_persons', (int)$id);

// Читаем данные ответственного (для отображения формы или при ошибке)
$stmt = $pdo->prepare("SELECT * FROM responsible_persons WHERE id = ?");
$stmt->execute([$id]);
$resp = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$resp) {
    app_error_page(404, 'Запись не найдена.', '/responsible_persons/index.php');
}

// Если была ошибка при POST, восстанавливаем введенные данные
if (isset($error) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $resp['fio_otvetstvennogo'] = $_POST['fio_otvetstvennogo'] ?? $resp['fio_otvetstvennogo'];
    $resp['dolzhnost'] = $_POST['dolzhnost'] ?? $resp['dolzhnost'];
    $resp['telefon'] = $_POST['telefon'] ?? $resp['telefon'];
    $resp['email'] = $_POST['email'] ?? $resp['email'];
    $resp['primechanie'] = $_POST['primechanie'] ?? $resp['primechanie'];
    $resp['customer_id'] = $_POST['customer_id'] ?? $resp['customer_id'];
}

// Список компаний для <select>
$customers=array_map(static fn($option)=>['id'=>$option['id'],'polnoe_naimenovanie'=>$option['label']],business_lookup_options($pdo,'customers',(int)($resp['customer_id']??0)));
if (!empty($resp['archived_at'])) app_error_page(409, 'Запись находится в архиве. Сначала восстановите её.', '/responsible_persons/index.php?archived=1');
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
<?php business_ui_form('responsible_persons', $resp); ?>
                <div class="form-grid">
                    <!-- БЛОК: ОСНОВНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Основная информация</div>

                    <!-- ФИО -->
                    <div class="form-row full-width">
                        <label class="form-label required" for="fio_otvetstvennogo">ФИО:</label>
                        <div class="form-field">
                            <input type="text" name="fio_otvetstvennogo" id="fio_otvetstvennogo"
                                   value="<?= business_ui_escape($resp['fio_otvetstvennogo'] ?? '') ?>" required maxlength="255">
                            <div class="error-message" id="error_fio">Поле ФИО обязательно для заполнения</div>
                        </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('responsible_persons', $resp); ?></div>

                    </div>

                    <!-- Должность -->
                    <div class="form-row full-width">
                        <label class="form-label required" for="dolzhnost">Должность:</label>
                        <div class="form-field">
                            <input type="text" name="dolzhnost" id="dolzhnost"
                                   value="<?= business_ui_escape($resp['dolzhnost'] ?? '') ?>" required maxlength="255">
                            <div class="error-message" id="error_dolzhnost">Поле Должность обязательно для заполнения</div>
                        </div>
                    </div>

                    <!-- БЛОК: КОНТАКТНЫЕ ДАННЫЕ -->
                    <div class="form-section-header">Контактные данные</div>

                    <!-- Телефон -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-telefon">Телефон:</label>
                        <div class="form-field">
                            <input type="text" name="telefon"
                                   value="<?= business_ui_escape($resp['telefon'] ?? '') ?>" maxlength="20" id="field-telefon">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-email">Email:</label>
                        <div class="form-field">
                            <input type="email" name="email"
                                   value="<?= business_ui_escape($resp['email'] ?? '') ?>" maxlength="100" id="field-email">
                        </div>
                    </div>

                    <!-- БЛОК: ДОПОЛНИТЕЛЬНО -->
                    <div class="form-section-header">Дополнительно</div>

                    <!-- Примечание -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-primechanie">Примечание:</label>
                        <div class="form-field">
                            <textarea name="primechanie" rows="4" id="field-primechanie"><?= htmlspecialchars((string)($resp['primechanie'] ?? '')) ?></textarea>
                        </div>
                    </div>

                    <!-- Компания -->
                    <div class="form-row full-width">
                        <label class="form-label required" for="customer_id">Компания:</label>
                        <div class="form-field">
                            <p>Текущая компания: <strong data-original-company-name><?= business_ui_escape(array_column($customers,'polnoe_naimenovanie','id')[(int)($resp['customer_id']??0)]??'Не указано') ?></strong></p><label class="checkbox-label"><input type="checkbox" data-contact-transfer> Перенести контакт в другую компанию</label><select name="customer_id" id="customer_id" required data-contact-company><option value="">Не указано</option>
                                <?php foreach ($customers as $cust): ?>
                                    <option value="<?= $cust['id'] ?>"
                                        <?= ($cust['id'] == $resp['customer_id'] ? 'selected' : '') ?>>
                                        <?= business_ui_escape($cust['polnoe_naimenovanie'] ?? '') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="customer_id" data-original-company value="<?= (int)$resp['customer_id'] ?>">
                            <div class="error-message" id="error_customer">Поле Компания обязательно для заполнения</div>
                        </div>
                    </div>

                    <!-- Кнопки -->
                    <div class="form-actions">
                        <button class="ui-btn ui-btn--primary" type="submit">Сохранить изменения</button>
<?php business_ui_draft_button(); ?>
                        <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('responsible_persons')) ?>"
                           >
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
