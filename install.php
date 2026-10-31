<?php
// Keep this entry parseable before the supported-runtime check.
ini_set('display_errors','0');
header('Content-Type: text/html; charset=UTF-8');header('Cache-Control: no-store, private');header('Referrer-Policy: no-referrer');header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
function tender_install_fallback_footer(){return '<footer><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a><p>© 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»</p><p>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</p></footer>';}
$blocked=array();if(PHP_VERSION_ID<80300)$blocked[]='Выберите PHP 8.3 или новее в панели хостинга.';
foreach(array('openssl_verify','random_bytes','session_start','session_regenerate_id','json_decode','json_encode','hash','hash_equals','ob_start','ob_get_level','ob_end_clean') as $function)if(!function_exists($function))$blocked[]='Включите функцию '.$function.' в настройках PHP.';
if(!class_exists('DOMDocument'))$blocked[]='Включите расширение DOM (XML) в панели хостинга.';
if($blocked){http_response_code(503);echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Требования установки — TenderCRM</title><body><h1>Проверьте настройки PHP</h1><ul>';foreach($blocked as $message)echo '<li>'.htmlspecialchars($message,ENT_QUOTES,'UTF-8').'</li>';echo '</ul><p>Настройки и база данных ещё не создавались.</p>'.tender_install_fallback_footer().'</body></html>';exit;}
try{require_once __DIR__.'/app/attribution.php';TenderAttribution::bootstrap();require_once __DIR__.'/app/installer.php';$installer=new TenderInstaller(__DIR__);TenderInstaller::render($installer->handle());}
catch(Throwable $error){http_response_code(503);if(class_exists('TenderAttribution',false)){try{echo TenderAttribution::failurePage();exit;}catch(Throwable $ignored){}}echo '<!doctype html><html lang="ru"><meta charset="utf-8"><title>Установка приостановлена</title><body><h1>Не удалось открыть установщик</h1><p>Проверьте версию PHP, расширения и целостность файлов сборки.</p>'.tender_install_fallback_footer().'</body></html>';}
