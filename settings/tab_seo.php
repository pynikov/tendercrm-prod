            <div class="settings-header">
                <h2>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 8px;">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    Настройки страниц
                </h2>
            </div>





            <div class="seo-pages-grid">
                <?php if (empty($seoSettings)): ?>
                    <div style="padding: 30px; text-align: center; background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; grid-column: 1/-1;">
                        <p style="margin: 0; font-size: 1.1rem; color: #856404;">⚠️ Нет настроек SEO в базе данных</p>
                        <p style="margin: 10px 0 0 0; font-size: 0.9rem; color: #856404;">Добавьте записи в таблицу seo_settings или проверьте подключение к БД</p>
                    </div>
                <?php endif; ?>
                <?php foreach ($seoSettings as $seo): ?>
                    <div class="seo-page-card">
                        <form method="POST" action="<?= $baseUrl ?>/settings.php"><?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_seo">
                            <input type="hidden" name="page_key" value="<?= htmlspecialchars($seo['page_key']) ?>">

                            <div class="seo-card-header">
                                <h3><?= htmlspecialchars($seo['h1_heading']) ?></h3>
                                <span class="page-key-badge"><?= htmlspecialchars($seo['page_key']) ?></span>
                            </div>

                            <div class="form-group">
                                <label for="seo-<?= htmlspecialchars($seo['page_key']) ?>-page_title">Заголовок страницы (Title)</label>
                                <input type="text" id="seo-<?= htmlspecialchars($seo['page_key']) ?>-page_title" name="page_title" value="<?= htmlspecialchars($seo['page_title']) ?>" class="form-control" required>
                                <small style="color: #526278;">Отображается в заголовке браузера и в поисковой выдаче</small>
                            </div>

                            <div class="form-group">
                                <label for="seo-<?= htmlspecialchars($seo['page_key']) ?>-h1_heading">Заголовок H1</label>
                                <input type="text" id="seo-<?= htmlspecialchars($seo['page_key']) ?>-h1_heading" name="h1_heading" value="<?= htmlspecialchars($seo['h1_heading']) ?>" class="form-control" required>
                                <small style="color: #526278;">Основной заголовок на странице</small>
                            </div>

                            <div class="form-group">
                                <label for="seo-<?= htmlspecialchars($seo['page_key']) ?>-meta_description">Описание (Meta Description)</label>
                                <textarea id="seo-<?= htmlspecialchars($seo['page_key']) ?>-meta_description" name="meta_description" class="form-control" rows="3"><?= htmlspecialchars($seo['meta_description']) ?></textarea>
                                <small style="color: #526278;">Краткое описание страницы для поисковых систем (до 160 символов)</small>
                            </div>

                            <div class="form-group">
                                <label for="seo-<?= htmlspecialchars($seo['page_key']) ?>-meta_keywords">Ключевые слова (Meta Keywords)</label>
                                <input type="text" id="seo-<?= htmlspecialchars($seo['page_key']) ?>-meta_keywords" name="meta_keywords" value="<?= htmlspecialchars($seo['meta_keywords']) ?>" class="form-control">
                                <small style="color: #526278;">Список ключевых слов через запятую</small>
                            </div>

                            <button type="submit" class="ui-btn btn-save">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Сохранить
                            </button>

                            <div class="update-time">
                                Обновлено: <?= date('d.m.Y H:i', strtotime($seo['updated_at'])) ?>
                            </div>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
