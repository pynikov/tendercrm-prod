            <div class="settings-header">
                <h2>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M12 1v6m0 6v6m5.196-15.196l-4.243 4.243m-1.906 1.906l-4.243 4.243m15.389 0l-4.243-4.243m-1.906-1.906l-4.243-4.243"></path>
                    </svg>
                    Настройки платформы
                </h2>
            </div>





            <?php if (!isset($platformSettings) || empty($platformSettings)): ?>
                <div style="padding: 30px; text-align: center; background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px;">
                    <p style="margin: 0; font-size: 1.1rem; color: #856404;">⚠️ Настройки платформы не загружены из БД</p>
                    <p style="margin: 10px 0 0 0; font-size: 0.9rem; color: #856404;">Проверьте таблицу app_settings или подключение к базе данных</p>
                </div>
            <?php else: ?>
            <div>
                <form class="settings-card settings-organization-form" method="POST" action="<?= $baseUrl ?>/settings.php" enctype="multipart/form-data" style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"><?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_platform">

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label for="organization-company-name" style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            Название организации
                        </label>
                        <input type="text" id="organization-company-name" name="company_name" aria-describedby="organization-company-help" value="<?= htmlspecialchars($platformSettings['company_name'] ?? 'TenderCRM') ?>" class="form-control" maxlength="150" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                        <small id="organization-company-help" style="color: #526278; display: block; margin-top: 6px;">Это название будет отображаться на главной странице системы</small>
                    </div>

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label for="organization-favicon" style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            Фавиконка (favicon)
                        </label>

                        <?php if (!empty($platformSettings['favicon_path'])): ?>
                            <div style="margin-bottom: 12px; padding: 12px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; gap: 12px;">
                                <img src="<?= htmlspecialchars($baseUrl) ?>/favicon.php?v=<?= time() ?>" alt="favicon" style="width: 32px; height: 32px; border: 1px solid #ddd; border-radius: 4px;">
                                <div style="flex: 1;">
                                    <div style="font-weight: 500; color: #333;">Текущая фавиконка</div>
                                    <div style="font-size: 13px; color: #666;">Иконка сайта</div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <input type="file" id="organization-favicon" name="favicon" aria-describedby="organization-favicon-help" accept="image/png,image/jpeg,image/gif" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                        <small id="organization-favicon-help" style="color: #526278; display: block; margin-top: 6px;">PNG, JPEG или GIF · до 1 МБ · не более 2048 × 2048 пикселей.</small>
                    </div>

                    <button type="submit" class="ui-btn btn-action btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Сохранить настройки
                    </button>
                </form>
            </div>
            <?php endif; ?>
