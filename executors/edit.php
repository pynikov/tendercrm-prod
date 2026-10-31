<?php
// SEO настройки загружаются из БД по ключу страницы
$pageKey = 'executors_edit';

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/business_helpers.php';
require_once __DIR__ . '/../app/business_ui.php';
if (!hasFormAccess('executors')) app_error_page(403, 'У вас нет права изменять этот раздел.', '/executors/index.php'); // общий header + main.css + config + session_start()

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
if ($id < 1) {
    app_error_page(400, 'Не указан корректный номер записи.', '/executors/index.php');
}

// Если форма была отправлена
$formErrors = business_process_form($pdo, 'executors', (int)$id);

// Если форма не отправлена, получаем данные об исполнителе
$stmt = $pdo->prepare("SELECT * FROM executors WHERE id = ?");
$stmt->execute([$id]);
$executor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$executor) {
    app_error_page(404, 'Запись не найдена.', '/executors/index.php');
}
$linkedUser = $pdo->prepare('SELECT id FROM users WHERE executor_id=? LIMIT 1');
$linkedUser->execute([$id]);
$employeeAuthRestricted = ($_SESSION['user']['role'] ?? '') !== 'Администратор' && (bool)$linkedUser->fetchColumn();
if (!empty($executor['archived_at'])) app_error_page(409, 'Запись находится в архиве. Сначала восстановите её.', '/executors/index.php?archived=1');
require_once __DIR__ . '/../header.php';
?>
    <link rel="stylesheet" href="<?= getThemeCSS('executors.css') ?>?v=<?= time() ?>">

    <div class="tenders-page">
        <h1><?= htmlspecialchars($pageHeading) ?></h1>

        <div class="form-container">
            
            <?php business_form_feedback($formErrors ?? []); ?>
<form method="post">
<?= csrf_field() ?>
<?php business_ui_form('executors', $executor); ?>
                <div class="form-grid">

                    <!-- БЛОК: ЛИЧНЫЕ ДАННЫЕ -->
                    <div class="form-section-header">Личные данные</div>

                    <!-- ФИО исполнителя -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-fio_ispolnitelya">ФИО исполнителя:</label>
                        <div class="form-field">
                            <input type="text"
                                   name="fio_ispolnitelya"
                                   value="<?= business_ui_escape($executor['fio_ispolnitelya'] ?? '') ?>"
                                   required id="field-fio_ispolnitelya">
                        </div>
                    </div>
<div class="business-workflow-slot full-width"><?php render_business_workflow_fields('executors', $executor); ?></div>


                    <!-- Должность -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-dolzhnost_ispolnitelya">Должность:</label>
                        <div class="form-field">
                            <input type="text"
                                   name="dolzhnost_ispolnitelya"
                                   value="<?= business_ui_escape($executor['dolzhnost_ispolnitelya'] ?? '') ?>"
                                   required id="field-dolzhnost_ispolnitelya">
                        </div>
                    </div>

                    <!-- БЛОК: КОНТАКТНАЯ ИНФОРМАЦИЯ -->
                    <div class="form-section-header">Контактная информация</div>

                    <!-- Телефон -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-telefon">Телефон:</label>
                        <div class="form-field">
                            <input type="text"
                                   name="telefon"
                                   value="<?= business_ui_escape($executor['telefon'] ?? '') ?>"
                                   required id="field-telefon">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-email">Email:</label>
                        <div class="form-field">
                            <input type="email"
                                   name="email"
                                   value="<?= business_ui_escape($executor['email'] ?? '') ?>"
                                   required id="field-email">
                        </div>
                    </div>

                    <!-- БЛОК: СТАТУС И ПРИМЕЧАНИЯ -->
                    <div class="form-section-header">Статус и примечания</div>

                    <!-- Статус: <select><option value="">Не указано</option> (Работает / Не работает) -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-status">Статус:</label>
                        <div class="form-field">
                            
                            <select name="status" required  id="field-status">
                                <option value="Работает"
                                    <?= ($executor['status'] === 'Работает' ? 'selected' : '') ?>>
                                    Работает
                                </option>
                                <option value="Не работает"
                                    <?= ($executor['status'] === 'Не работает' ? 'selected' : '') ?>>
                                    Не работает
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Примечание -->
                    <div class="form-row full-width">
                        <label class="form-label" for="field-primechanie">Примечание:</label>
                        <div class="form-field">
                            <textarea name="primechanie" rows="4" id="field-primechanie"><?= htmlspecialchars((string)($executor['primechanie'] ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Кнопки -->
                <div class="form-actions">
                    <button type="submit" class="submit-button ui-btn ui-btn--primary">Сохранить изменения</button>
<?php business_ui_draft_button(); ?>
                    <a class="ui-btn ui-btn--secondary back-link" href="<?= business_ui_escape(business_ui_return('executors')) ?>" >← Вернуться к списку</a>
                </div>
            </form>
        </div>
    </div>
<script src="<?= $baseUrl ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
<?php
require_once __DIR__ . '/../footer.php';
