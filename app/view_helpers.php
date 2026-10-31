<?php
/** Safe list context and standalone HTML errors; no redirects to arbitrary URLs. */
require_once __DIR__.'/ui_helpers.php';
require_once __DIR__.'/attribution.php';
function business_return_url(string $section, $candidate = null): string {
    $sections=['tenders','customers','executors','responsible_persons','contracts','bank_guarantees','commercial_offers'];
    $base=rtrim((string)($GLOBALS['baseUrl']??''),'/');
    $fallback=$base.'/'.(in_array($section,$sections,true)?$section.'/index.php':'index.php');
    $candidate=$candidate??($_POST['return_to']??$_GET['return_to']??null);
    if(!is_string($candidate)||strlen($candidate)>8000||preg_match('/[\x00-\x20\\\\]/',$candidate))return $fallback;
    $url=parse_url($candidate);if($url===false||isset($url['user'])||isset($url['pass']))return $fallback;
    if(isset($url['scheme'])||isset($url['host'])){
        $origin=parse_url($base);
        if(!$origin||strtolower($url['scheme']??'')!==strtolower($origin['scheme']??'')||strtolower($url['host']??'')!==strtolower($origin['host']??'')||($url['port']??null)!==($origin['port']??null))return $fallback;
    }
    $path=rawurldecode($url['path']??'');$basePath=rtrim((string)(parse_url($base,PHP_URL_PATH)??''),'/');
    if($basePath!==''&&str_starts_with($path,$basePath.'/'))$path=substr($path,strlen($basePath));
    if($path==='index.php')$path='/'.$section.'/index.php';
    if(!preg_match('~^/(tenders|customers|executors|responsible_persons|contracts|bank_guarantees|commercial_offers)/index\.php$~D',$path,$match))return $fallback;
    if(isset($_SESSION['user'])&&!hasAction($match[1],'read'))return $fallback;
    parse_str($url['query']??'',$query);$safe=[];
    foreach($query as $key=>$value){
        if(!is_string($key)||!preg_match('/^[a-z][a-z0-9_]{0,63}$/D',$key)||preg_match('/password|parol|csrf|token|return_to/',$key)||!is_string($value)||strlen($value)>2000)continue;
        if($key==='per_page')$value=$value==='10'?'10':'25';
        if($key==='page'&&(!ctype_digit($value)||(int)$value<1))$value='1';
        $safe[$key]=$value;
    }
    return $base.$path.($safe?'?'.http_build_query($safe,'','&',PHP_QUERY_RFC3986):'');
}
function app_error_page(int $status,string $message,?string $back=null):never {
    if($status<400||$status>599)$status=400;
    if(!headers_sent()){http_response_code($status);header('Content-Type: text/html; charset=utf-8');header('Cache-Control: no-store');}
    $base=rtrim((string)($GLOBALS['baseUrl']??''),'/');
    $section=explode('/',request_route())[0]??'';
    $back=business_return_url($section,$back);
    $h=static fn($s)=>htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    $theme=function_exists('getActiveTheme')?getActiveTheme():'default';
    echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Запрос не выполнен — TenderCRM</title><link rel="stylesheet" href="'.$h($base.'/assets/app.css?v='.ui_asset_version(__DIR__.'/../assets/app.css')).'"><body class="theme-'.$h($theme).'"><main class="content"><section class="form-errors" role="alert"><h1>Запрос не выполнен</h1><p>'.$h($message).'</p><p>Код ответа: '.$status.'</p><div class="button-group"><a class="ui-btn" href="'.$h($back).'">Вернуться к списку</a><a class="ui-btn" href="'.$h($base.'/index.php').'">На главную</a></div></section></main>'.tender_attribution_html('error').'</body></html>';
    exit;
}
