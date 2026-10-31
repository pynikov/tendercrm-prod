<?php
/**
 * footer.php — подвал сайта
 * Подключается в самом низу страницы
 */
?>

</main> <!-- Закрываем .content из header.php -->

<?= tender_attribution_html($attributionContext ?? 'footer') ?>

<script src="<?= htmlspecialchars($baseUrl) ?>/assets/filters.js?v=<?= ui_asset_version(__DIR__ . '/assets/filters.js') ?>" defer></script>
</body>
</html>
