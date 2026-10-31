<?php
/**
 * tab_templates.php — вкладка управления темами оформления
 */

// Получение списка доступных тем
$availableThemes = function_exists('getAvailableThemes') ? getAvailableThemes() : [];
$activeTheme = function_exists('getActiveTheme') ? getActiveTheme() : 'default';
?>

<style>
    .themes-section {
        padding: 30px;
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .themes-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .themes-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #000000;
        margin: 0 0 10px 0;
    }

    .themes-header p {
        font-size: 1rem;
        color: #666666;
        margin: 0;
    }

    .themes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-top: 25px;
    }

    .theme-card {
        background: #ffffff;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
    }

    .theme-card:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .theme-card.active {
        border-color: #000000;
        box-shadow: 0 0 0 3px rgba(0,0,0,0.1);
    }

    .theme-preview {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .theme-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .theme-preview-placeholder {
        font-size: 4rem;
        color: rgba(255,255,255,0.3);
    }

    .theme-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #000000;
        color: #ffffff;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .theme-info {
        padding: 20px;
    }

    .theme-name {
        font-size: 1.4rem;
        font-weight: 700;
        color: #000000;
        margin: 0 0 8px 0;
    }

    .theme-description {
        font-size: 0.95rem;
        color: #666666;
        margin: 0 0 12px 0;
        line-height: 1.5;
    }

    .theme-meta {
        display: flex;
        gap: 15px;
        font-size: 0.85rem;
        color: #526278;
        margin-bottom: 15px;
    }

    .theme-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .theme-actions {
        display: flex;
        gap: 10px;
    }

    .btn-activate-theme {
        flex: 1;
        background: #000000;
        color: #ffffff;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-activate-theme:hover {
        background: #333333;
        transform: translateY(-1px);
    }

    .btn-activate-theme:disabled {
        background: #cccccc;
        cursor: not-allowed;
        transform: none;
    }

    .alert-message {
        padding: 15px 20px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-weight: 500;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>

<div class="themes-section">
    <div class="themes-header">
        <h2>🎨 Управление темами оформления</h2>
        <p>Выберите тему оформления для вашей системы TenderCRM</p>
    </div>

    <?php if (isset($successMessage)): ?>
        <div class="alert-message alert-success"><?= $successMessage ?></div>
    <?php endif; ?>

    <?php if (isset($errorMessage)): ?>
        <div class="alert-message alert-error"><?= $errorMessage ?></div>
    <?php endif; ?>

    <div class="themes-grid">
        <?php foreach ($availableThemes as $themeName => $themeData): ?>
            <?php
                $isActive = ($themeName === $activeTheme);
                $previewPath = "/themes/{$themeName}/{$themeData['preview']}";
                $previewExists = file_exists(__DIR__ . '/..' . $previewPath);
            ?>
            <div class="theme-card <?= $isActive ? 'active' : '' ?>">
                <div class="theme-preview">
                    <?php if ($previewExists): ?>
                        <img src="<?= $previewPath ?>" alt="<?= htmlspecialchars($themeData['name']) ?>">
                    <?php else: ?>
                        <div class="theme-mock theme-mock-<?= htmlspecialchars($themeName) ?>" role="img" aria-label="Предпросмотр: <?= htmlspecialchars($themeData['name']) ?>"><span class="theme-mock-nav" aria-hidden="true">TenderCRM</span><span class="theme-mock-title" aria-hidden="true">Рабочее пространство</span><span class="theme-mock-cards" aria-hidden="true"><i></i><i></i><i></i></span><span class="theme-mock-lines" aria-hidden="true"></span></div>
                    <?php endif; ?>

                    <?php if ($isActive): ?>
                        <div class="theme-badge">Активна</div>
                    <?php endif; ?>
                </div>

                <div class="theme-info">
                    <h3 class="theme-name"><?= htmlspecialchars($themeData['name']) ?></h3>
                    <p class="theme-description"><?= htmlspecialchars($themeData['description']) ?></p>

                    <div class="theme-meta">
                        <span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <?= htmlspecialchars($themeData['author']) ?>
                        </span>
                        <span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            v<?= htmlspecialchars($themeData['version']) ?>
                        </span>
                    </div>

                    <div class="theme-actions">
                        <form method="post" style="flex: 1;"><?= csrf_field() ?>
                            <input type="hidden" name="action" value="change_theme">
                            <input type="hidden" name="theme_name" value="<?= htmlspecialchars($themeName) ?>">
                            <button
                                type="submit"
                                class="btn-activate-theme"
                                <?= $isActive ? 'disabled' : '' ?>
                            >
                                <?= $isActive ? 'Текущая тема' : 'Активировать' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($availableThemes)): ?>
        <div style="padding: 60px 40px; text-align: center; background: #f8f8f8; border: 2px dashed #d0d0d0; border-radius: 8px;">
            <div style="font-size: 3rem; margin-bottom: 20px;">🎨</div>
            <h3 style="font-size: 1.5rem; font-weight: 700; color: #666; margin: 0 0 10px 0;">Темы не найдены</h3>
            <p style="font-size: 1rem; color: #526278; margin: 0;">Установите хотя бы одну тему в папку /themes/</p>
        </div>
    <?php endif; ?>
</div>
