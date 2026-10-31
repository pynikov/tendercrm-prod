<?php
declare(strict_types=1);
// Optional local visual fixture: inserts only into an empty QA SEO table.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$host = (string)getenv('TENDERCRM_DB_HOST');
$database = (string)getenv('TENDERCRM_DB_NAME');
$origin = parse_url((string)getenv('TENDERCRM_BASE_URL'));
if (getenv('TENDERCRM_ENV') !== 'testing'
    || !in_array($host, ['127.0.0.1', 'localhost'], true)
    || getenv('TENDERCRM_DB_PORT') !== '33317'
    || !preg_match('/^tendercrm_qa_[A-Za-z0-9_]+$/D', $database)
    || !is_array($origin)
    || !in_array($origin['host'] ?? '', ['127.0.0.1', 'localhost'], true)
    || !in_array($origin['port'] ?? 0, [8107, 8108], true)) {
    throw new RuntimeException('SEO visual fixtures require the existing local testing database on port 33317.');
}
require dirname(__DIR__) . '/config.php';
if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== $database) throw new RuntimeException('Unexpected QA database identity.');
$pdo->beginTransaction();
try {
    $existing = $pdo->query('SELECT id FROM seo_settings FOR UPDATE')->fetchAll(PDO::FETCH_COLUMN);
    if ($existing !== []) {
        $pdo->commit();
        echo json_encode(['status' => 'unchanged_not_empty', 'created' => 0, 'existing_rows' => count($existing)], JSON_THROW_ON_ERROR) . PHP_EOL;
        exit;
    }
    $rows = [
        ['qa_ui_short', 'QA UI — короткий заголовок', 'Короткий заголовок', 'Синтетическая запись для визуальной проверки существующей формы настройки страницы.', 'qa, интерфейс, короткий заголовок'],
        ['qa_ui_long', 'QA UI — длинный заголовок страницы для проверки поля ввода и сохранения читаемого названия в карточке настроек без выхода за границы экрана', 'Синтетическая карточка с длинным заголовком для проверки естественного переноса слов на небольшом экране', str_repeat('Длинное синтетическое описание помогает проверить размер текстового поля, читаемость подписей и расположение соседних элементов формы. ', 4), 'qa, длинное описание, перенос строк, настройки страницы, проверка формы, мобильный экран, доступность'],
        ['qa_ui_wrapping', 'QA UI — проверка обычных слов, чисел 12345 и символов «кавычки» в заполненной форме', 'Настройки демонстрационной страницы: длинные обычные слова и понятные подписи без скрытия содержимого', str_repeat('Эта запись не связана с рабочими страницами. Все значения искусственные и предназначены только для локальной проверки интерфейса. ', 3), 'qa, демонстрационная страница, заполненные поля, обычные слова, мобильная версия'],
    ];
    $insert = $pdo->prepare('INSERT INTO seo_settings (page_key,page_title,h1_heading,meta_description,meta_keywords) VALUES (?,?,?,?,?)');
    foreach ($rows as $row) $insert->execute($row);
    $pdo->commit();
    echo json_encode(['status' => 'created', 'created' => count($rows), 'page_keys' => array_column($rows, 0), 'other_tables_modified' => false], JSON_THROW_ON_ERROR) . PHP_EOL;
} catch (Throwable $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $error;
}
