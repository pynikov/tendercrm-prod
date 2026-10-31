<section id="users-list" aria-labelledby="users-heading">
    <div class="settings-header">
        <h2 id="users-heading">Учетные записи</h2>
        <div class="user-actions row-actions">
            <a class="ui-btn btn-action btn-edit" href="<?= htmlspecialchars($baseUrl) ?>/users/add.php"><?= ui_icon('plus') ?> Добавить пользователя</a>

        </div>
    </div>
    <p class="form-note">Роль определяет общий уровень доступа, индивидуальные права — доступные разделы. Проверьте роль перед сохранением.</p>
    <?php if (!empty($error)): ?><div class="error-message" role="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (empty($users)): ?>
        <div class="empty-state">Пользователи пока не добавлены.</div>
    <?php else: ?>
    <div class="table-region" role="region" aria-label="Учетные записи" tabindex="0"><table class="users-table crm-table crm-table--cards">
        <caption class="sr-only">Учетные записи, роли и состояние доступа</caption>
        <thead><tr><th scope="col">Логин</th><th scope="col">Сотрудник</th><th scope="col">Роль</th><th scope="col" class="col-status">Статус</th><th scope="col" class="col-date">Создана</th><th scope="col" class="col-actions">Действия</th></tr></thead>
        <tbody><?php foreach ($users as $user): ?><tr class="registry-row">
            <th scope="row" data-label="Логин"><?= htmlspecialchars($user['username']) ?><?php if ((int)$user['id'] === (int)$_SESSION['user']['id']): ?> <small>(вы)</small><?php endif; ?></th>
            <td data-label="Сотрудник"><?= htmlspecialchars($user['fio_ispolnitelya'] ?: 'Без привязки к сотруднику') ?></td>
            <td data-label="Роль"><?= htmlspecialchars($user['role']) ?><?php if(!empty($user['is_read_only'])): ?><small class="form-note"> · Только чтение</small><?php endif; ?></td>
            <td class="col-status" data-label="Статус"><span class="user-status <?= $user['is_active'] ? 'active' : 'inactive' ?>"><?= $user['is_active'] ? 'Активна' : 'Заморожена' ?></span></td>
            <td class="col-date" data-label="Создана"><?= !empty($user['created_at']) ? date('d.m.Y', strtotime($user['created_at'])) : '—' ?></td>
            <td class="col-actions" data-label="Действия"><div class="user-actions row-actions">
                <a href="<?= htmlspecialchars($baseUrl) ?>/users/edit.php?id=<?= (int)$user['id'] ?>" class="ui-btn ui-btn--icon btn-action btn-edit" aria-label="Редактировать <?= htmlspecialchars($user['username']) ?>" title="Редактировать"><?= ui_icon('edit') ?></a>
                <?php if ((int)$user['id'] !== (int)$_SESSION['user']['id']): ?>
                <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/users/toggle.php" class="inline-form" data-confirm="Изменить состояние доступа этой учетной записи?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$user['id'] ?>"><input type="hidden" name="_revision" value="<?= (int)$user['revision'] ?>"><button type="submit" class="ui-btn ui-btn--icon btn-action btn-freeze" aria-label="<?= $user['is_active'] ? 'Заморозить' : 'Разморозить' ?> <?= htmlspecialchars($user['username']) ?>" title="<?= $user['is_active'] ? 'Заморозить' : 'Разморозить' ?>"><?= ui_icon('toggle') ?></button></form>
                <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/users/delete.php" class="inline-form" data-confirm="Удалить учетную запись? Сотрудник останется в реестре, а доступ в CRM будет удален."><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$user['id'] ?>"><input type="hidden" name="_revision" value="<?= (int)$user['revision'] ?>"><button type="submit" class="ui-btn ui-btn--icon btn-action btn-delete" aria-label="Удалить <?= htmlspecialchars($user['username']) ?>" title="Удалить"><?= ui_icon('delete') ?></button></form>
                <?php endif; ?>
            </div></td>
        </tr><?php endforeach; ?></tbody>
    </table></div>
    <?php endif; ?>
    <?php renderPagination($usersPage, $usersTotalPages, $usersTotal, $usersPerPage, 'users_page', 'users-list'); ?>
</section>
