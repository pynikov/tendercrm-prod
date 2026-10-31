<?php
declare(strict_types=1);
require dirname(__DIR__) . '/pagination.php';
$checks = 0;
function check_page(bool $ok, string $message): void {
    global $checks;
    if (!$ok) throw new RuntimeException($message);
    $checks++;
}
function page_html(int $page, int $rows, int $size = 25, array $query = []): string {
    $_GET = $query;
    ob_start();
    renderPagination($page, 999, $rows, $size);
    return (string)ob_get_clean();
}
$empty = page_html(1, 0);
check_page(str_contains($empty, 'Показано записей 0–0 из 0'), 'Empty range must be 0–0');
check_page(!str_contains($empty, 'pagination-buttons'), 'Empty result must not offer page links');
check_page(!str_contains($empty, 'aria-current'), 'Empty result has no current-page button');
$first = page_html(1, 51, 25, ['filter_name' => 'Тест', 'per_page' => '25']);
check_page(str_contains($first, 'Показано записей 1–25 из 51'), 'First-page range');
check_page(str_contains($first, 'aria-label="Следующая страница"'), '51 rows require a next link');
check_page(str_contains($first, 'aria-current="page" aria-label="Текущая страница 1"'), 'Current page is accessible');
$last = page_html(999999, 51);
check_page(str_contains($last, 'Показано записей 51–51 из 51'), 'Out-of-range page must clamp');
check_page(str_contains($last, 'Текущая страница 3'), 'Clamped current page');
check_page(!str_contains($last, 'Следующая страница'), 'Last page has no next link');
check_page(str_contains($last, 'Предыдущая страница'), 'Last page has a previous link');
$negative = page_html(-4, 51);
check_page(str_contains($negative, 'Показано записей 1–25 из 51'), 'Negative page clamps to one');
$large = page_html(2, 251, 10);
check_page(str_contains($large, 'Показано записей 11–20 из 251'), '10-row range');
check_page(str_contains($large, 'value="10" selected'), 'Current page size remains selected');
$unsafe = 'Компания "<&script>alert(1)</script>';
$filtered = page_html(1, 151, 25, ['filter_name' => $unsafe, 'filter_inn' => '0', 'sort_by' => 'price_desc', 'per_page' => '25', 'page' => '999']);
preg_match_all('/<a\b[^>]*href="([^"]+)"[^>]*>/', $filtered, $links);
check_page(count($links[1]) >= 2, 'Expected multiple page links');
foreach ($links[1] as $href) {
    check_page(str_contains($href, '&amp;'), 'HTML attributes escape query separators');
    parse_str((string)parse_url(html_entity_decode($href, ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY), $query);
    check_page(($query['filter_name'] ?? null) === $unsafe, 'Filter text survives URL encoding');
    check_page(($query['filter_inn'] ?? null) === '0', 'Zero-valued filters survive');
    check_page(($query['sort_by'] ?? null) === 'price_desc' && ($query['per_page'] ?? null) === '25', 'Sort and page size survive');
    check_page(in_array((int)($query['page'] ?? 0), [2, 3, 7], true), 'Link page overrides stale page');
}
check_page(!str_contains($filtered, '<script>'), 'Filter cannot inject HTML');
preg_match('/<select id="([^"]+)"/', $first, $oneId);
preg_match('/<select id="([^"]+)"/', $last, $twoId);
check_page($oneId[1] !== $twoId[1], 'Repeated pagination components use unique IDs');
check_page(str_contains(html_entity_decode($filtered, ENT_QUOTES, 'UTF-8'), 'u.searchParams.set("page",\'1\')'), 'Changing page size resets page one');
foreach ([null,50,100,200,'50','100','200',0,-1,'x','25x',[],['10']] as $value) check_page(paginationPerPage($value)===25,'Invalid/obsolete size must cap at25');
foreach ([10,'10'] as $value) check_page(paginationPerPage($value)===10,'10 remains supported');
foreach ([null,0,-1,'-1','1.2',[],['2'],'bad'] as $value) check_page(paginationPage($value)===1,'Invalid page must default to1');
$_GET=['tab'=>'dictionaries','dict_page_a'=>'3','dict_page_b'=>'2','filter'=>'0','bad'=>['x'],'per_page'=>'200'];
ob_start();renderPagination(2,999,61,25,'dict_page_a','dictionary-a');$independent=(string)ob_get_clean();
preg_match_all('/href="([^"]+)"/', $independent, $independentLinks);
foreach($independentLinks[1] as $href){
 $href=html_entity_decode($href,ENT_QUOTES,'UTF-8');parse_str((string)parse_url($href,PHP_URL_QUERY),$q);
 check_page(($q['dict_page_b']??null)==='2'&&($q['tab']??null)==='dictionaries'&&($q['filter']??null)==='0','Independent list/filter context preserved');
 check_page(!isset($q['bad'])&&($q['per_page']??null)==='25','Array excluded and size normalized');
 check_page(parse_url($href,PHP_URL_FRAGMENT)==='dictionary-a','List anchor preserved');
}
check_page(str_contains(html_entity_decode($independent,ENT_QUOTES,'UTF-8'),'[...u.searchParams.keys()]'),'Shared size change resets snapshot of all list page keys');
$fixture=range(1,63);$union=[];
for($page=1;$page<=3;$page++){ $size=paginationPerPage(200);$current=min(paginationPage($page),(int)ceil(count($fixture)/$size));$ids=array_slice($fixture,($current-1)*$size,$size);check_page(count($ids)<=25,'Fixture slice capped');$union=array_merge($union,$ids); }
check_page($union===$fixture,'First/next/last fixture IDs exact union without duplicates or omissions');
echo json_encode(['status' => 'passed', 'checks' => $checks], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
