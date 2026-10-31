            <div class="permissions-section">
<section class="settings-card settings-access-card">
<div class="permissions-header">
            <h2>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                    <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                    <polyline points="13 2 13 9 20 9"></polyline>
                </svg>
                Права на папки загрузки
            </h2>
            <?php if (!$allPermissionsOk): ?><p class="form-note">Проверьте владельца и права каталогов на сервере. Изменение прав из браузера отключено.</p><?php endif; ?>
        </div>

        <?php if ($allPermissionsOk): ?>
            <div class="overall-status ok">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="overall-status-icon">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Все папки имеют корректные права доступа</span>
            </div>
        <?php else: ?>
            <div class="overall-status warning">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="overall-status-icon">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <span>Обнаружены проблемы с правами доступа. Рекомендуется исправить.</span>
            </div>
        <?php endif; ?>

        <table class="permissions-table">
            <thead>
                <tr>
                    <th>Папка</th>
                    <th>Путь</th>
                    <th>Права</th>
                    <th>Владелец</th>
                    <th>Запись</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dirPermissions as $dir => $info): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($info['description']) ?></strong></td>
                        <td><span class="perm-path"><?= htmlspecialchars($dir) ?></span></td>
                        <td>
                            <?php if ($info['exists']): ?>
                                <span class="perm-code"><?= htmlspecialchars($info['permissions']) ?></span>
                            <?php else: ?>
                                <span style="color: #526278;">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($info['owner'] ?? '—') ?></td>
                        <td>
                            <?php if ($info['writable']): ?>
                                <span style="color: #000; font-weight: 700;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    Да
                                </span>
                            <?php else: ?>
                                <span style="color: #000; font-weight: 700;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                    Нет
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($info['status'] === 'ok'): ?>
                                <span class="perm-status ok">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    OK
                                </span>
                            <?php elseif ($info['status'] === 'warning'): ?>
                                <span class="perm-status warning">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                        <line x1="12" y1="9" x2="12" y2="13"></line>
                                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                    </svg>
                                    Требуется исправление
                                </span>
                            <?php else: ?>
                                <span class="perm-status error">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                    Папка не существует
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        </section>

        <!-- Статистика размеров -->
        <div class="storage-stats-section settings-card">
            <h2>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="9" y1="3" x2="9" y2="21"></line>
                </svg>
                Статистика использования хранилища
            </h2>

            <?php
            // Функция для подсчета размера директории
            function getDirSize($dir) {
                $size = 0;
                if (!is_dir($dir)) return 0;

                try {
                    $directory = new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS);
                    $filter = new RecursiveCallbackFilterIterator($directory, static function ($entry) {
                        return !$entry->isLink() && !in_array($entry->getFilename(), ['.git', 'node_modules', 'vendor', 'tests', 'test-results', 'playwright-report', 'storage'], true);
                    });
                    $iterator = new RecursiveIteratorIterator($filter);

                    foreach ($iterator as $file) {
                        if ($file->isFile()) {
                            $size += $file->getSize();
                        }
                    }
                } catch (Exception $e) {
                    return 0;
                }

                return $size;
            }

            // Функция для форматирования размера
            function formatSize($bytes) {
                if ($bytes >= 1073741824) {
                    return number_format($bytes / 1073741824, 2) . ' GB';
                } elseif ($bytes >= 1048576) {
                    return number_format($bytes / 1048576, 2) . ' MB';
                } elseif ($bytes >= 1024) {
                    return number_format($bytes / 1024, 2) . ' KB';
                } else {
                    return $bytes . ' B';
                }
            }

            // Подсчет размеров папок
            $folderSizes = [];
            $totalUploadSize = 0;

            foreach ($uploadDirs as $dir => $description) {
                $fullPath = storage_path($dir);
                $size = getDirSize($fullPath);
                $folderSizes[$dir] = [
                    'description' => $description,
                    'size' => $size,
                    'formatted' => formatSize($size)
                ];
                $totalUploadSize += $size;
            }

            // Размер всего проекта
            $projectSize = getDirSize(__DIR__ . '/../');

            // Размер базы данных
            try {
                $dbSizeQuery = $pdo->query("
                    SELECT
                        SUM(data_length + index_length) as size
                    FROM information_schema.TABLES
                    WHERE table_schema = '$dbName'
                ");
                $dbSizeResult = $dbSizeQuery->fetch(PDO::FETCH_ASSOC);
                $dbSize = $dbSizeResult['size'] ?? 0;
            } catch (PDOException $e) {
                $dbSize = 0;
            }
            ?>

            <table class="storage-table">
                <thead>
                    <tr>
                        <th>Категория</th>
                        <th>Описание</th>
                        <th>Размер</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($folderSizes as $dir => $info): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($info['description']) ?></strong></td>
                            <td><span class="perm-path"><?= htmlspecialchars($dir) ?></span></td>
                            <td><span class="size-badge"><?= $info['formatted'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td colspan="2"><strong>Всего вложения</strong></td>
                        <td><span class="size-badge total"><?= formatSize($totalUploadSize) ?></span></td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2"><strong>Размер базы данных</strong></td>
                        <td><span class="size-badge database"><?= formatSize($dbSize) ?></span></td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2"><strong>Общий размер проекта</strong></td>
                        <td><span class="size-badge project"><?= formatSize($projectSize) ?></span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Параметры сервера -->
        <div class="server-params-section settings-card">
            <h2>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                    <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                    <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                    <line x1="6" y1="6" x2="6.01" y2="6"></line>
                    <line x1="6" y1="18" x2="6.01" y2="18"></line>
                </svg>
                Параметры сервера
            </h2>

            <?php
            // Функция для конвертации значений в байты
            function convertToBytes($value) {
                $value = trim($value);
                $lastChar = strtolower($value[strlen($value)-1]);
                $number = (int)$value;

                switch($lastChar) {
                    case 'g':
                        $number *= 1024;
                    case 'm':
                        $number *= 1024;
                    case 'k':
                        $number *= 1024;
                }

                return $number;
            }

            // Получаем параметры PHP
            $uploadMaxFilesize = ini_get('upload_max_filesize');
            $postMaxSize = ini_get('post_max_size');
            $memoryLimit = ini_get('memory_limit');
            $maxExecutionTime = ini_get('max_execution_time');
            $maxInputTime = ini_get('max_input_time');
            $maxFileUploads = ini_get('max_file_uploads');
            $outputBuffering = ini_get('output_buffering');

            // Конвертируем в байты для сравнения
            $uploadMaxBytes = convertToBytes($uploadMaxFilesize);
            $postMaxBytes = convertToBytes($postMaxSize);
            $memoryLimitBytes = convertToBytes($memoryLimit);

            // Проверяем рекомендации
            $recommendations = [];

            if ($uploadMaxBytes < 20 * 1024 * 1024) {
                $recommendations['upload_max_filesize'] = 'Для вложений до 20 МБ установите не меньше 20M';
            }

            if ($postMaxBytes > 0 && $postMaxBytes < 25 * 1024 * 1024) {
                $recommendations['post_max_size'] = 'Рекомендуется 25M. Общий размер запроса также ограничивает веб-сервер.';
            }

            if ($memoryLimitBytes > 0 && $postMaxBytes > 0 && $memoryLimitBytes < $postMaxBytes * 1.5) {
                $recommendations['memory_limit'] = 'Должно быть минимум в 1.5 раза больше post_max_size';
            }

            if ($maxExecutionTime < 60 && $maxExecutionTime != 0) {
                $recommendations['max_execution_time'] = 'Рекомендуется установить 300 секунд для больших файлов';
            }

            if ($maxFileUploads < 20) {
                $recommendations['max_file_uploads'] = 'Рекомендуется установить 20 или больше';
            }

            // Output buffering concerns responses; uploads do not require it.

            // Получаем версии ПО
            $phpVersion = phpversion();
            $apacheVersion = function_exists('apache_get_version') ? apache_get_version() : $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';

            // Проверяем доступные расширения
            $extensions = [
                'mysqli' => extension_loaded('mysqli'),
                'pdo_mysql' => extension_loaded('pdo_mysql'),
                'gd' => extension_loaded('gd'),
                'fileinfo' => extension_loaded('fileinfo'),
                'zip' => extension_loaded('zip'),
                'curl' => extension_loaded('curl'),
                'mbstring' => extension_loaded('mbstring')
            ];
            ?>

            <table class="server-params-table">
                <thead>
                    <tr>
                        <th>Параметр</th>
                        <th>Текущее значение</th>
                        <th>Статус</th>
                        <th>Рекомендация</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Версия PHP</strong></td>
                        <td><span class="param-value"><?= $phpVersion ?></span></td>
                        <td>
                            <?php if (version_compare($phpVersion, '7.4.0', '>=')): ?>
                                <span class="status-badge ok">OK</span>
                            <?php else: ?>
                                <span class="status-badge warning">Устарела</span>
                            <?php endif; ?>
                        </td>
                        <td><?= version_compare($phpVersion, '7.4.0', '<') ? 'Обновите до PHP 7.4 или выше' : '—' ?></td>
                    </tr>

                    <tr>
                        <td><strong>Версия Apache</strong></td>
                        <td><span class="param-value"><?= $apacheVersion ?></span></td>
                        <td><span class="status-badge ok">OK</span></td>
                        <td>—</td>
                    </tr>

                    <tr class="<?= isset($recommendations['upload_max_filesize']) ? 'warning-row' : '' ?>">
                        <td><strong>upload_max_filesize</strong></td>
                        <td><span class="param-value"><?= $uploadMaxFilesize ?></span></td>
                        <td>
                            <?php if (isset($recommendations['upload_max_filesize'])): ?>
                                <span class="status-badge warning">Мало</span>
                            <?php else: ?>
                                <span class="status-badge ok">OK</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $recommendations['upload_max_filesize'] ?? '—' ?></td>
                    </tr>

                    <tr class="<?= isset($recommendations['post_max_size']) ? 'warning-row' : '' ?>">
                        <td><strong>post_max_size</strong></td>
                        <td><span class="param-value"><?= $postMaxSize ?></span></td>
                        <td>
                            <?php if (isset($recommendations['post_max_size'])): ?>
                                <span class="status-badge warning">Мало</span>
                            <?php else: ?>
                                <span class="status-badge ok">OK</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $recommendations['post_max_size'] ?? '—' ?></td>
                    </tr>

                    <tr class="<?= isset($recommendations['memory_limit']) ? 'warning-row' : '' ?>">
                        <td><strong>memory_limit</strong></td>
                        <td><span class="param-value"><?= $memoryLimit ?></span></td>
                        <td>
                            <?php if (isset($recommendations['memory_limit'])): ?>
                                <span class="status-badge warning">Мало</span>
                            <?php else: ?>
                                <span class="status-badge ok">OK</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $recommendations['memory_limit'] ?? '—' ?></td>
                    </tr>

                    <tr class="<?= isset($recommendations['max_execution_time']) ? 'warning-row' : '' ?>">
                        <td><strong>max_execution_time</strong></td>
                        <td><span class="param-value"><?= $maxExecutionTime == 0 ? 'Unlimited' : $maxExecutionTime . ' сек' ?></span></td>
                        <td>
                            <?php if (isset($recommendations['max_execution_time'])): ?>
                                <span class="status-badge warning">Мало</span>
                            <?php else: ?>
                                <span class="status-badge ok">OK</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $recommendations['max_execution_time'] ?? '—' ?></td>
                    </tr>

                    <tr>
                        <td><strong>max_input_time</strong></td>
                        <td><span class="param-value"><?= $maxInputTime == -1 ? 'Unlimited' : $maxInputTime . ' сек' ?></span></td>
                        <td><span class="status-badge ok">OK</span></td>
                        <td>—</td>
                    </tr>

                    <tr class="<?= isset($recommendations['max_file_uploads']) ? 'warning-row' : '' ?>">
                        <td><strong>max_file_uploads</strong></td>
                        <td><span class="param-value"><?= $maxFileUploads ?></span></td>
                        <td>
                            <?php if (isset($recommendations['max_file_uploads'])): ?>
                                <span class="status-badge warning">Мало</span>
                            <?php else: ?>
                                <span class="status-badge ok">OK</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $recommendations['max_file_uploads'] ?? '—' ?></td>
                    </tr>

                    <tr class="<?= isset($recommendations['output_buffering']) ? 'warning-row' : '' ?>">
                        <td><strong>output_buffering</strong></td>
                        <td><span class="param-value"><?= $outputBuffering === '0' || $outputBuffering === 0 || $outputBuffering === false || strtolower($outputBuffering) === 'off' ? 'Off (0)' : ($outputBuffering === '1' || $outputBuffering === 1 || strtolower($outputBuffering) === 'on' ? 'On' : $outputBuffering) ?></span></td>
                        <td>
                            <?php if (isset($recommendations['output_buffering'])): ?>
                                <span class="status-badge error">ВЫКЛ</span>
                            <?php else: ?>
                                <span class="status-badge ok">OK</span>
                            <?php endif; ?>
                        </td>
                        <td>Буферизация ответа не влияет на приём вложений.</td>
                    </tr>
                </tbody>
            </table>

            <h3 style="margin-top: 2rem; margin-bottom: 1rem; color: #4A4A4A; font-size: 14px; font-weight: 700; text-transform: uppercase;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                    <polyline points="16 18 22 12 16 6"></polyline>
                    <polyline points="8 6 2 12 8 18"></polyline>
                </svg>
                Установленные расширения PHP
            </h3>

            <table class="extensions-table">
                <thead>
                    <tr>
                        <th>Расширение</th>
                        <th>Статус</th>
                        <th>Назначение</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>mysqli</strong></td>
                        <td>
                            <?php if ($extensions['mysqli']): ?>
                                <span class="status-badge ok">Установлено</span>
                            <?php else: ?>
                                <span class="status-badge error">Отсутствует</span>
                            <?php endif; ?>
                        </td>
                        <td>Работа с MySQL базой данных</td>
                    </tr>

                    <tr>
                        <td><strong>pdo_mysql</strong></td>
                        <td>
                            <?php if ($extensions['pdo_mysql']): ?>
                                <span class="status-badge ok">Установлено</span>
                            <?php else: ?>
                                <span class="status-badge error">Отсутствует</span>
                            <?php endif; ?>
                        </td>
                        <td>PDO драйвер для MySQL</td>
                    </tr>

                    <tr>
                        <td><strong>gd</strong></td>
                        <td>
                            <?php if ($extensions['gd']): ?>
                                <span class="status-badge ok">Установлено</span>
                            <?php else: ?>
                                <span class="status-badge warning">Отсутствует</span>
                            <?php endif; ?>
                        </td>
                        <td>Обработка изображений</td>
                    </tr>

                    <tr>
                        <td><strong>fileinfo</strong></td>
                        <td>
                            <?php if ($extensions['fileinfo']): ?>
                                <span class="status-badge ok">Установлено</span>
                            <?php else: ?>
                                <span class="status-badge warning">Отсутствует</span>
                            <?php endif; ?>
                        </td>
                        <td>Определение типа файлов</td>
                    </tr>

                    <tr>
                        <td><strong>zip</strong></td>
                        <td>
                            <?php if ($extensions['zip']): ?>
                                <span class="status-badge ok">Установлено</span>
                            <?php else: ?>
                                <span class="status-badge warning">Отсутствует</span>
                            <?php endif; ?>
                        </td>
                        <td>Работа с ZIP архивами</td>
                    </tr>

                    <tr>
                        <td><strong>curl</strong></td>
                        <td>
                            <?php if ($extensions['curl']): ?>
                                <span class="status-badge ok">Установлено</span>
                            <?php else: ?>
                                <span class="status-badge warning">Отсутствует</span>
                            <?php endif; ?>
                        </td>
                        <td>HTTP запросы</td>
                    </tr>

                    <tr>
                        <td><strong>mbstring</strong></td>
                        <td>
                            <?php if ($extensions['mbstring']): ?>
                                <span class="status-badge ok">Установлено</span>
                            <?php else: ?>
                                <span class="status-badge warning">Отсутствует</span>
                            <?php endif; ?>
                        </td>
                        <td>Многобайтовые строки (UTF-8)</td>
                    </tr>
                </tbody>
            </table>

            <?php if (count($recommendations) > 0): ?>
                <div class="recommendations-box">
                    <h3>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        Рекомендации по настройке
                    </h3>
                    <p>Параметры PHP меняет администратор сервера. Способ применения настроек зависит от используемого окружения.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Проверка вложений -->
        <div class="attachments-check-section settings-card">
            <h2>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                    <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                </svg>
                Проверка вложений
            </h2>

            <div class="check-buttons">
                <button type="button" class="ui-btn btn-check-attachments" onclick="checkOrphanedFiles()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    Найти неиспользуемые файлы
                </button>

                <button type="button" class="ui-btn btn-clean-attachments" onclick="cleanOrphanedFiles()" disabled id="cleanBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                    Удалить неиспользуемые файлы
                </button>
            </div>

            <div id="orphanedFilesResult" class="check-result"></div>
        </div>

        <script>
        const canCleanOrphanedFiles = <?= json_encode(hasAction('settings','write')) ?>;
        let orphanedFilesList = [];
        let orphanedFilesBusy = false;
        function escapeFileText(value) { const span = document.createElement('span'); span.textContent = String(value); return span.innerHTML; }
        function setOrphanedFilesBusy(busy) {
            orphanedFilesBusy = busy;
            document.querySelector('.btn-check-attachments').disabled = busy;
            document.getElementById('cleanBtn').disabled = !canCleanOrphanedFiles || busy || orphanedFilesList.length === 0;
            document.getElementById('orphanedFilesResult').setAttribute('aria-busy', String(busy));
        }

        function checkOrphanedFiles() {
            if (orphanedFilesBusy) return;
            // A new scan invalidates every previously offered cleanup batch.
            orphanedFilesList = [];
            setOrphanedFilesBusy(true);
            const resultDiv = document.getElementById('orphanedFilesResult');
            resultDiv.setAttribute('role', 'status');
            resultDiv.innerHTML = '<div class="loading">Проверка файлов...</div>';

            fetch('<?= $baseUrl ?>/settings/check_orphaned_files.php', {
                    credentials: 'same-origin'
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok || !data.success || !Array.isArray(data.orphanedFiles) || !data.orphanedFiles.every(file => typeof file === 'string')) throw new Error('Scan failed');
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        orphanedFilesList = data.orphanedFiles;

                        if (orphanedFilesList.length === 0) {
                            resultDiv.innerHTML = `
                                <div class="check-success">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    Все файлы используются. Неиспользуемых файлов не найдено.
                                </div>
                            `;
                            document.getElementById('cleanBtn').disabled = true;
                        } else {
                            let html = `
                                <div class="check-warning">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                        <line x1="12" y1="9" x2="12" y2="13"></line>
                                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                    </svg>
                                    Найдено неиспользуемых файлов: ${orphanedFilesList.length}
                                </div>
                                <div class="orphaned-files-list">
                                    <h3>Список файлов:</h3>
                                    <ul>
                            `;

                            orphanedFilesList.forEach(file => {
                                html += `<li>${escapeFileText(file)}</li>`;
                            });

                            html += `
                                    </ul>
                                </div>
                            `;

                            resultDiv.innerHTML = html;
                            document.getElementById('cleanBtn').disabled = !canCleanOrphanedFiles;
                        }
                    } else {
                        resultDiv.innerHTML = `<div class="check-error">Ошибка: ${escapeFileText(data.error)}</div>`;
                    }
                })
                .catch(error => {
                    orphanedFilesList = [];
                    resultDiv.setAttribute('role', 'alert');
                    resultDiv.innerHTML = `<div class="check-error">Ошибка при проверке файлов</div>`;
                    console.error('Error:', error);
                })
                .finally(() => setOrphanedFilesBusy(false));
        }

        function cleanOrphanedFiles() {
            if (!canCleanOrphanedFiles || orphanedFilesBusy || orphanedFilesList.length === 0) return;
            if (!confirm(`Вы уверены, что хотите удалить ${orphanedFilesList.length} неиспользуемых файлов? Это действие необратимо!`)) {
                return;
            }

            const files = orphanedFilesList.slice();
            // A failed or completed cleanup requires a fresh server scan.
            orphanedFilesList = [];
            setOrphanedFilesBusy(true);
            const resultDiv = document.getElementById('orphanedFilesResult');
            resultDiv.setAttribute('role', 'status');
            resultDiv.innerHTML = '<div class="loading">Удаление файлов...</div>';

            fetch('<?= $baseUrl ?>/settings/clean_orphaned_files.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name=csrf-token]').content,
                },
                credentials: 'same-origin',
                body: JSON.stringify({ files })
            })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok || !data.success || !Number.isInteger(data.deleted) || data.deleted < 0) throw new Error('Cleanup failed');
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        resultDiv.innerHTML = `
                            <div class="check-success">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Успешно удалено файлов: ${data.deleted}
                            </div>
                        `;
                        orphanedFilesList = [];
                        document.getElementById('cleanBtn').disabled = true;

                        // Обновляем статистику через 1 секунду
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        resultDiv.innerHTML = `<div class="check-error">Ошибка: ${escapeFileText(data.error)}</div>`;
                    }
                })
                .catch(error => {
                    resultDiv.setAttribute('role', 'alert');
                    resultDiv.innerHTML = `<div class="check-error">Ошибка при удалении файлов</div>`;
                    console.error('Error:', error);
                })
                .finally(() => setOrphanedFilesBusy(false));
        }
        </script>
    </div>

<?php
require_once dirname(__DIR__).'/app/dashboard.php';
$monitor=dashboard_monitor_status();
?>
<section class="settings-card" aria-labelledby="monitor-heading"><h2 id="monitor-heading">Проверка работоспособности</h2>
<?php if(!$monitor): ?><p class="form-note">Сведения о последней проверке сервера пока не поступили.</p><?php else:$checked=(new DateTimeImmutable($monitor['checked_at']))->setTimezone(new DateTimeZone(date_default_timezone_get()));$stale=dashboard_monitor_is_stale($monitor); ?>
<p class="form-note"<?= $stale?' role="status"':'' ?>>Последняя проверка: <?= htmlspecialchars($checked->format('d.m.Y H:i')) ?>. <?= $stale?'Результат устарел. Проверьте службу наблюдения.':($monitor['ok']?'Все проверки пройдены.':'Есть пункты, требующие внимания.') ?></p>
<div class="table-region"><table class="crm-table crm-table--cards"><thead><tr><th scope="col">Проверка</th><th scope="col">Результат</th><th scope="col">Подробности</th></tr></thead><tbody>
<?php foreach($monitor['checks']??[] as $check): ?><tr class="registry-row"><th scope="row" data-label="Проверка"><?= htmlspecialchars((string)($check['label']??'Система')) ?></th><td data-label="Результат"><span class="status-badge <?= !empty($check['ok'])?'active':'error' ?>"><?= !empty($check['ok'])?'В порядке':'Проверить' ?></span></td><td data-label="Подробности"><?= htmlspecialchars((string)($check['detail']??'')) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
