<div class="dictionaries-section" data-dictionary-endpoint="<?= htmlspecialchars($baseUrl) ?>/settings/dict_handler.php">
    <h2>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
        Управление справочниками
    </h2>

    <p style="color: #666; margin-bottom: 20px;">
        Здесь вы можете добавлять, редактировать и удалять значения справочников, используемых в формах создания и редактирования тендеров.
    </p>

    <?php
    // Загружаем справочники из базы
    $dictionaries = [
        'dict_tip_zakupki' => [
            'title' => 'Тип закупки',
            'icon' => '<path d="M9 2a1 1 0 0 0-1 1v1H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-4V3a1 1 0 0 0-1-1H9z"></path><path d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path>'
        ],
        'dict_status_zayavki' => [
            'title' => 'Статус заявки',
            'icon' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>'
        ],
        'dict_rezultat' => [
            'title' => 'Результат тендера',
            'icon' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>'
        ],
        'dict_sposob_opredeleniya' => [
            'title' => 'Способ определения победителя',
            'icon' => '<rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line>'
        ],
        'trade_platforms' => [
            'title' => 'Торговые площадки',
            'icon' => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line>'
        ]
    ];

    require_once dirname(__DIR__) . '/pagination.php';
    $dictPerPage = paginationPerPage($_GET['per_page'] ?? null);
    foreach ($dictionaries as $tableName => $info):
        // Table identifiers come exclusively from the constant allowlist above.
        $dictPageKey = 'dict_page_' . $tableName;
        $hasTerminal=in_array($tableName,['dict_status_zayavki','dict_rezultat'],true);
        $dictTotal = 0;
        $dictPage = 1;
        $dictTotalPages = 1;
        try {
            $dictTotal = (int)$pdo->query("SELECT COUNT(*) FROM `{$tableName}`")->fetchColumn();
            $dictTotalPages = max(1, (int)ceil($dictTotal / $dictPerPage));
            $dictPage = min(paginationPage($_GET[$dictPageKey] ?? 1), $dictTotalPages);
            $dictOffset = ($dictPage - 1) * $dictPerPage;
            $stmt = $pdo->query("SELECT * FROM `{$tableName}` ORDER BY sort_order, id LIMIT {$dictPerPage} OFFSET {$dictOffset}");
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $items = [];
        }
    ?>

    <section id="dictionary-<?= $tableName ?>" class="dictionary-block" aria-labelledby="dictionary-heading-<?= $tableName ?>" data-dictionary="<?= $tableName ?>">
        <div class="dictionary-header">
            <h3 id="dictionary-heading-<?= $tableName ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                    <?= $info['icon'] ?>
                </svg>
                <?= htmlspecialchars($info['title']) ?>
            </h3>
            <button type="button" class="ui-btn btn-add-dict-item" id="add-button-<?= $tableName ?>" aria-controls="add-form-<?= $tableName ?>" aria-expanded="false" onclick="showAddForm('<?= $tableName ?>')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Добавить
            </button>
        </div>

        <form id="add-form-<?= $tableName ?>" class="dict-add-form" hidden onsubmit="event.preventDefault(); addDictItem('<?= $tableName ?>')">
            <div class="dict-add-field"><label for="new-name-<?= $tableName ?>">Название</label>
            <input type="text" id="new-name-<?= $tableName ?>" placeholder="Введите название" class="dict-input" maxlength="255" required></div>
            <?php if($hasTerminal): ?><label class="form-note"><input type="checkbox" id="new-terminal-<?= $tableName ?>"> Завершает работу по тендеру</label><?php endif; ?>
            <div class="form-actions"><button type="submit" class="ui-btn ui-btn--primary btn-save-dict">Добавить</button>
            <button type="button" onclick="hideAddForm('<?= $tableName ?>')" class="ui-btn ui-btn--secondary btn-cancel-dict">Отмена</button></div>
        </form>
        <p id="dict-feedback-<?= $tableName ?>" class="dict-feedback" role="status" aria-live="polite" hidden></p>

        <div class="table-region" role="region" aria-label="<?= htmlspecialchars($info['title']) ?>" tabindex="0">
        <table class="dict-table crm-table crm-table--cards">
            <thead>
                <tr>
                    <th scope="col" class="dict-id-column col-id">ID</th>
                    <th scope="col">Название</th>
                    <th scope="col" class="dict-order-column col-id">Порядок</th>
                    <?php if($hasTerminal): ?><th scope="col" class="col-status">Завершает работу</th><?php endif; ?>
                    <th scope="col" class="dict-status-column col-status">Статус</th>
                    <th scope="col" class="dict-actions-column col-actions">Действия</th>
                </tr>
            </thead>
            <tbody id="dict-tbody-<?= $tableName ?>">
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="<?= $hasTerminal?6:5 ?>" style="text-align: center; color: #526278;">Нет записей</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr class="registry-row" id="row-<?= $tableName ?>-<?= $item['id'] ?>">
                            <td class="col-id" data-label="ID"><?= $item['id'] ?></td>
                            <td class="col-name" data-label="Название">
                                <span class="dict-name" id="name-<?= $tableName ?>-<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></span>
                                <input type="text" class="dict-edit-input" id="edit-<?= $tableName ?>-<?= $item['id'] ?>" aria-label="Название элемента справочника" maxlength="255" value="<?= htmlspecialchars($item['name']) ?>" hidden>
                            </td>
                            <td class="col-id" data-label="Порядок">
                                <span class="dict-order" id="order-<?= $tableName ?>-<?= $item['id'] ?>"><?= $item['sort_order'] ?></span>
                                <input type="number" class="dict-edit-input dict-order-input" id="edit-order-<?= $tableName ?>-<?= $item['id'] ?>" aria-label="Порядок элемента справочника" min="0" max="1000000" value="<?= $item['sort_order'] ?>" hidden>
                            </td>
                            <?php if($hasTerminal): ?><td class="col-status" data-label="Завершает работу"><span id="terminal-<?= $tableName ?>-<?= $item['id'] ?>"><?= !empty($item['is_terminal'])?'Да':'Нет' ?></span><input type="checkbox" id="edit-terminal-<?= $tableName ?>-<?= $item['id'] ?>" aria-label="Завершает работу по тендеру"<?= !empty($item['is_terminal'])?' checked':'' ?> hidden></td><?php endif; ?>
                            <td class="dict-status-cell col-status" data-label="Статус">
                                <?php if ($item['is_active']): ?>
                                    <span class="status-badge active">Активен</span>
                                <?php else: ?>
                                    <span class="status-badge inactive">Отключен</span>
                                <?php endif; ?>
                            </td>
                            <td class="dict-actions-cell col-actions" data-label="Действия"><div class="dict-actions row-actions" role="group" aria-label="Действия с элементом справочника">
                                <button type="button" class="ui-btn ui-btn--icon btn-icon-dict btn-edit" onclick="editDictItem('<?= $tableName ?>', <?= $item['id'] ?>)" title="Редактировать" aria-label="Редактировать">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <button type="button" class="ui-btn ui-btn--icon btn-icon-dict btn-save" id="save-<?= $tableName ?>-<?= $item['id'] ?>" onclick="saveDictItem('<?= $tableName ?>', <?= $item['id'] ?>)" hidden title="Сохранить" aria-label="Сохранить">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                <button type="button" class="ui-btn ui-btn--icon btn-icon-dict btn-cancel" id="cancel-<?= $tableName ?>-<?= $item['id'] ?>" onclick="cancelEdit('<?= $tableName ?>', <?= $item['id'] ?>)" hidden title="Отмена" aria-label="Отменить редактирование">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                                <button type="button" class="ui-btn ui-btn--icon btn-icon-dict btn-toggle" onclick="toggleDictItem('<?= $tableName ?>', <?= $item['id'] ?>, <?= $item['is_active'] ? 0 : 1 ?>)" title="<?= $item['is_active'] ? 'Отключить' : 'Включить' ?>" aria-label="<?= $item['is_active'] ? 'Отключить' : 'Включить' ?>">
                                    <?php if ($item['is_active']): ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    <?php else: ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                            <line x1="1" y1="1" x2="23" y2="23"></line>
                                        </svg>
                                    <?php endif; ?>
                                </button>
                                <button type="button" class="ui-btn ui-btn--icon btn-icon-dict btn-delete" onclick="deleteDictItem('<?= $tableName ?>', <?= $item['id'] ?>)" title="Удалить" aria-label="Удалить">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
        <?php renderPagination($dictPage, $dictTotalPages, $dictTotal, $dictPerPage, $dictPageKey, 'dictionary-' . $tableName); ?>
    </section>

    <?php endforeach; ?>
</div>

<style>
.dictionaries-section {
    padding: 0;
}

.dictionary-block {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    margin-bottom: 30px;
    overflow: hidden;
}

.dictionary-header {
    background: #f8f9fa;
    padding: 15px 20px;
    border-bottom: 2px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dictionary-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.btn-add-dict-item {
    background: #28a745;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-add-dict-item:hover {
    background: #218838;
}

.dict-add-form {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    gap: 10px;
    align-items: center;
}

.dict-input {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 14px;
}

.btn-save-dict, .btn-cancel-dict {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-save-dict {
    background: #007bff;
    color: white;
}

.btn-save-dict:hover {
    background: #0056b3;
}

.btn-cancel-dict {
    background: #6c757d;
    color: white;
}

.btn-cancel-dict:hover {
    background: #545b62;
}

.dict-table {
    width: 100%;
    border-collapse: collapse;
}

.dict-table thead {
    background: #f8f9fa;
}

.dict-table th {
    padding: 12px 15px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    color: #666;
    border-bottom: 1px solid #e0e0e0;
}

.dict-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
}

.dict-table tbody tr:hover {
    background: #f8f9fa;
}

.dict-edit-input {
    width: 100%;
    padding: 6px 10px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 14px;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
}

.status-badge.active {
    background: #d4edda;
    color: #155724;
}

.status-badge.inactive {
    background: #f8d7da;
    color: #721c24;
}

.btn-icon-dict {
    padding: 6px 8px;
    border: none;
    background: transparent;
    cursor: pointer;
    border-radius: 4px;
    transition: background 0.2s;
}

.btn-icon-dict:hover {
    background: #e9ecef;
}

.btn-icon-dict.btn-edit svg {
    stroke: #007bff;
}

.btn-icon-dict.btn-save svg {
    stroke: #28a745;
}

.btn-icon-dict.btn-cancel svg {
    stroke: #6c757d;
}

.btn-icon-dict.btn-toggle svg {
    stroke: #ffc107;
}

.btn-icon-dict.btn-delete svg {
    stroke: #dc3545;
}
</style>

<script src="<?= htmlspecialchars($baseUrl) ?>/assets/settings-dictionaries.js?v=<?= ui_asset_version(__DIR__ . '/../assets/settings-dictionaries.js') ?>"></script>
