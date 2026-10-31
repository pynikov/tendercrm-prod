<?php
require_once dirname(__DIR__) . '/pagination.php';
// Paginate only the visible list; keep the complete backup inventory intact.
$backupList = $backups;
usort($backupList, static fn(array $a, array $b): int => strcmp($b['filename'], $a['filename']));
$backupsTotal = count($backupList);
$backupsPerPage = paginationPerPage($_GET['per_page'] ?? null);
$backupsTotalPages = max(1, (int)ceil($backupsTotal / $backupsPerPage));
$backupsPage = min(paginationPage($_GET['backups_page'] ?? 1), $backupsTotalPages);
$backupPageItems = array_slice($backupList, ($backupsPage - 1) * $backupsPerPage, $backupsPerPage);
?>
            <div class="settings-header">
                <h2>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Резервные копии и целостность
                </h2>
            </div>







            <?php if ($_SESSION['user']['role'] !== 'Администратор'): ?>
                <div style="padding: 30px; background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; text-align: center; margin: 20px 0;">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ffc107" stroke-width="2" style="margin-bottom: 15px;">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <h3 style="font-size: 1.5rem; color: #856404; margin: 0;">Недостаточно прав</h3>
                    <p style="color: #856404; margin-top: 10px;">Только администраторы могут управлять защитой и резервным копированием системы</p>
                </div>
            <?php else: ?>

            <!-- Проверка целостности файлов -->
            <div class="settings-card settings-integrity-card">
                <h2 style="font-size: 1.3rem; margin: 0 0 20px 0; color: #333; display: flex; align-items: center; gap: 10px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFB300" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                    Проверка целостности файлов
                </h2>
                <p style="color: #666; margin-bottom: 20px;">Создайте снимок файлов проекта (PHP, CSS, JS) для контроля их целостности и защиты от несанкционированных изменений</p>

                <?php if ($snapshotInfo['exists']): ?>
                    <div style="background: #e8f5e9; border-left: 4px solid #4caf50; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
                            <div>
                                <strong style="color: #2e7d32;">📅 Создан:</strong><br>
                                <span style="color: #555;"><?= htmlspecialchars($snapshotInfo['created_at']) ?></span>
                            </div>
                            <div>
                                <strong style="color: #2e7d32;">👤 Автор:</strong><br>
                                <span style="color: #555;"><?= htmlspecialchars($snapshotInfo['created_by']) ?></span>
                            </div>
                            <div>
                                <strong style="color: #2e7d32;">📁 Файлов:</strong><br>
                                <span style="color: #555;"><?= number_format($snapshotInfo['total_files']) ?></span>
                            </div>
                            <div>
                                <strong style="color: #2e7d32;">🔒 Права:</strong><br>
                                <span style="color: #555; font-family: monospace;"><?= htmlspecialchars($snapshotInfo['permissions']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 4px; margin-bottom: 20px; color: #856404;">
                        <strong>ℹ️ Снимок не создан</strong><br>
                        Создайте первый снимок целостности файлов для начала мониторинга
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['security_check'])): ?>
                    <?php $changes = $_SESSION['security_check']; ?>
                    <?php $totalChanges = count($changes['modified']) + count($changes['deleted']) + count($changes['new']); ?>

                    <?php if ($totalChanges === 0): ?>
                        <div style="background: #e8f5e9; border-left: 4px solid #4caf50; padding: 20px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#4caf50" stroke-width="2" style="margin-bottom: 10px;">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <div style="font-size: 1.3rem; font-weight: 600; color: #2e7d32; margin-bottom: 8px;">✅ Проверка завершена успешно!</div>
                            <div style="color: #388e3c; font-size: 1rem;">Все файлы соответствуют снимку. Изменений не обнаружено.</div>
                        </div>
                    <?php else: ?>
                        <div style="background: #ffebee; border-left: 4px solid #f44336; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                            <strong style="color: #c62828; font-size: 1.1rem;">⚠️ Обнаружены изменения (всего: <?= $totalChanges ?>)</strong>

                            <?php if (count($changes['modified']) > 0): ?>
                                <details style="margin-top: 10px;">
                                    <summary style="cursor: pointer; color: #d32f2f; font-weight: 600;">Изменено файлов: <?= count($changes['modified']) ?></summary>
                                    <ul style="margin: 10px 0 0 20px; color: #666;">
                                        <?php foreach (array_slice($changes['modified'], 0, 10) as $file): ?>
                                            <li style="font-family: monospace; font-size: 0.9em;"><?= htmlspecialchars($file) ?></li>
                                        <?php endforeach; ?>
                                        <?php if (count($changes['modified']) > 10): ?>
                                            <li style="color: #526278;">... и еще <?= count($changes['modified']) - 10 ?> файлов</li>
                                        <?php endif; ?>
                                    </ul>
                                </details>
                            <?php endif; ?>

                            <?php if (count($changes['deleted']) > 0): ?>
                                <details style="margin-top: 10px;">
                                    <summary style="cursor: pointer; color: #d32f2f; font-weight: 600;">Удалено файлов: <?= count($changes['deleted']) ?></summary>
                                    <ul style="margin: 10px 0 0 20px; color: #666;">
                                        <?php foreach (array_slice($changes['deleted'], 0, 10) as $file): ?>
                                            <li style="font-family: monospace; font-size: 0.9em;"><?= htmlspecialchars($file) ?></li>
                                        <?php endforeach; ?>
                                        <?php if (count($changes['deleted']) > 10): ?>
                                            <li style="color: #526278;">... и еще <?= count($changes['deleted']) - 10 ?> файлов</li>
                                        <?php endif; ?>
                                    </ul>
                                </details>
                            <?php endif; ?>

                            <?php if (count($changes['new']) > 0): ?>
                                <details style="margin-top: 10px;">
                                    <summary style="cursor: pointer; color: #f57c00; font-weight: 600;">Новых файлов: <?= count($changes['new']) ?></summary>
                                    <ul style="margin: 10px 0 0 20px; color: #666;">
                                        <?php foreach (array_slice($changes['new'], 0, 10) as $file): ?>
                                            <li style="font-family: monospace; font-size: 0.9em;"><?= htmlspecialchars($file) ?></li>
                                        <?php endforeach; ?>
                                        <?php if (count($changes['new']) > 10): ?>
                                            <li style="color: #526278;">... и еще <?= count($changes['new']) - 10 ?> файлов</li>
                                        <?php endif; ?>
                                    </ul>
                                </details>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="form-actions">
                    <form method="POST" action="<?= $baseUrl ?>/settings.php" class="inline-form"><?= csrf_field() ?>
                        <input type="hidden" name="action" value="create_snapshot">
                        <button type="submit" class="ui-btn btn-action btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M8 12h8"></path>
                                <path d="M12 8v8"></path>
                            </svg>
                            <?= $snapshotInfo['exists'] ? 'Обновить снимок' : 'Создать снимок' ?>
                        </button>
                    </form>

                    <?php if ($snapshotInfo['exists']): ?>
                        <form method="POST" action="<?= $baseUrl ?>/settings.php" class="inline-form"><?= csrf_field() ?>
                            <input type="hidden" name="action" value="verify_snapshot">
                            <button type="submit" class="ui-btn btn-action btn-info">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                Проверить хеши
                            </button>
                        </form>

                        <form method="POST" action="<?= $baseUrl ?>/settings.php" class="inline-form" onsubmit="return confirm('Вы уверены, что хотите удалить снимок?');"><?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete_snapshot">
                            <button type="submit" class="ui-btn btn-action btn-danger">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                                Удалить снимок
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Резервное копирование базы данных -->
            <div id="manual-backups" class="settings-card settings-database-card">
                <h2 style="font-size: 1.3rem; margin: 0 0 20px 0; color: #333; display: flex; align-items: center; gap: 10px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFB300" stroke-width="2">
                        <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                        <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                        <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                    </svg>
                    Резервное копирование базы данных
                </h2>
                <p style="color: #666; margin-bottom: 10px;">Создавайте резервные копии базы данных для защиты от потери информации. Все дампы защищены правами 0400 (только чтение)</p>
                <div style="background: #e3f2fd; border-left: 3px solid #2196F3; padding: 10px 15px; border-radius: 4px; margin-bottom: 20px; font-size: 0.9em; color: #1565c0;">
                    <strong>📁 Путь к файлам:</strong> <code style="background: #fff; padding: 2px 8px; border-radius: 3px; font-family: monospace; color: #333;">/backups/backup_YYYY-MM-DD_HH-MM-SS.sql</code>
                </div>

                <?php if (count($backups) > 0): ?>
                    <div class="settings-backup-list">
                        <strong style="color: #333; margin-bottom: 10px; display: block;">📦 Доступные резервные копии:</strong>
                        <table class="crm-table crm-table--cards backup-table">
                            <thead>
                                <tr style="background: #e0e0e0;">
                                    <th style="padding: 8px; text-align: left; font-size: 0.9em;">Файл</th>
                                    <th style="padding: 8px; text-align: left; font-size: 0.9em;">Размер</th>
                                    <th style="padding: 8px; text-align: left; font-size: 0.9em;">Создан</th>
                                    <th style="padding: 8px; text-align: left; font-size: 0.9em;">Права</th>
                                    <th style="padding: 8px; text-align: center; font-size: 0.9em;">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($backupPageItems as $backup): ?>
                                    <tr class="registry-row">
                                        <td class="col-name" data-label="Файл"><?= htmlspecialchars($backup['filename']) ?></td>
                                        <td class="col-money" data-label="Размер"><?= round($backup['size'] / 1024, 2) ?> КБ</td>
                                        <td class="col-datetime" data-label="Создана"><?= date('Y-m-d H:i:s', $backup['created']) ?></td>
                                        <td data-label="Права" style="padding: 8px; font-family: monospace; font-size: 0.9em; color: <?= $backup['permissions'] === '0400' ? '#4caf50' : '#f44336' ?>;">
                                            <?= htmlspecialchars($backup['permissions']) ?>
                                        </td>
                                        <td class="col-actions" data-label="Действия">
                                            <div class="row-actions">
                                                <?php if(getenv('TENDERCRM_READ_ONLY_DEMO')!=='1'): ?><a class="ui-btn ui-btn--icon" href="<?= htmlspecialchars($baseUrl) ?>/download_backup.php?file=<?= urlencode($backup['filename']) ?>" aria-label="Скачать резервную копию" title="Скачать резервную копию"><?= ui_icon('download') ?></a><?php else: ?><span class="ui-btn ui-btn--icon" aria-label="Скачивание недоступно в демонстрации" title="Скачивание недоступно в демонстрации" aria-disabled="true"><?= ui_icon('download') ?></span><?php endif; ?>

                                                <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="inline-form" onsubmit="return confirm('Вы уверены, что хотите удалить эту резервную копию?\n\nФайл: <?= htmlspecialchars($backup['filename']) ?>');"><?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="delete_backup">
                                                    <input type="hidden" name="filename" value="<?= htmlspecialchars($backup['filename']) ?>">
                                                    <input type="hidden" name="tab" value="backup">
                                                    <button type="submit" class="ui-btn ui-btn--icon btn-delete" aria-label="Удалить резервную копию" title="Удалить резервную копию"><?= ui_icon('delete') ?></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="background: #e3f2fd; border-left: 4px solid #2196F3; padding: 15px; border-radius: 4px; margin-bottom: 20px; color: #1565c0;">
                        <strong>ℹ️ Резервные копии отсутствуют</strong><br>
                        Создайте первую резервную копию базы данных
                    </div>
                <?php endif; ?>

                <?php renderPagination($backupsPage, $backupsTotalPages, $backupsTotal, $backupsPerPage, 'backups_page', 'manual-backups'); ?>

                <form method="POST" action="<?= $baseUrl ?>/settings.php" class="inline-form"><?= csrf_field() ?>
                    <input type="hidden" name="action" value="create_backup">
                    <button type="submit" class="ui-btn btn-action btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Создать резервную копию
                    </button>
                </form>
            </div>

            <?php endif; ?>
