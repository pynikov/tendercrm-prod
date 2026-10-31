<?php
/** Shared document/input helpers; domain and transaction implementations are separate. */
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/business_workflow.php';
require_once __DIR__ . '/business_mutations.php';

function business_document_paths($raw): array {
    if (is_array($raw)) return array_values(array_filter($raw, 'is_string'));
    $raw = trim((string)$raw);
    if ($raw === '') return [];
    $json = json_decode($raw, true);
    if (is_array($json)) return array_values(array_filter($json, 'is_string'));
    return array_values(array_filter(array_map('trim', preg_split('/[|,]/', $raw)), 'strlen'));
}

function business_document_name(string $path): string {
    if(str_contains($path,'/download.php?')){parse_str((string)parse_url($path,PHP_URL_QUERY),$query);$path=(string)($query['file']??'');}
    $name=basename(str_replace('\\','/',rawurldecode($path)));
    return preg_replace('/^[a-f0-9]{32}_/i','',$name) ?: $name;
}

function business_storage_relative(string $path, string $section): string {
    if (str_contains($path, '/download.php?')) {
        parse_str((string)parse_url($path, PHP_URL_QUERY), $query);
        $path = (string)($query['file'] ?? '');
    }
    $path = rawurldecode($path);
    $path = ltrim($path, '/');
    if ($section === 'tenders' && str_starts_with($path, 'uploads/')) $path = 'tenders/' . $path;
    $prefixes = ['tenders'=>'tenders/uploads/', 'contracts'=>'contracts/dogovora/', 'bank_guarantees'=>'bank_guarantees/guarantees/', 'commercial_offers'=>'commercial_offers/docs/'];
    if (!isset($prefixes[$section]) || !str_starts_with($path, $prefixes[$section]) || preg_match('~(?:^|/)(?:\.|\.\.)(?:/|$)|[\x00-\x1f\\\\]~', $path)) {
        throw new InvalidArgumentException('Недопустимый путь документа.');
    }
    return $path;
}

function business_delete_document(string $path, string $section): bool {
    try { $relative = business_storage_relative($path, $section); } catch (InvalidArgumentException $e) { return false; }
    $roots = [storage_path(), dirname(__DIR__)];
    foreach ($roots as $root) {
        $candidate = rtrim($root, '/\\') . '/' . $relative;
        if (!is_file($candidate)) continue;
        $resolved = realpath($candidate);
        $allowed = realpath($root);
        if ($resolved === false || $allowed === false || !str_starts_with($resolved, $allowed . DIRECTORY_SEPARATOR) || is_link($candidate)) return false;
        if (!unlink($candidate)) { error_log('Document removal failed for section ' . $section); return false; }
    }
    return true;
}

function business_upload_files(string $field, string $section, string $kind = 'documents'): array {
    if (!isset($_FILES[$field])) return [];
    $group = $_FILES[$field];
    $items = [];
    if (is_array($group['name'] ?? null)) {
        if (count($group['name']) > 20) throw new InvalidArgumentException('За один раз можно загрузить не более 20 файлов.');
        foreach ($group['name'] as $i => $name) {
            $item = [];
            foreach (['name','tmp_name','error','size','type'] as $key) $item[$key] = $group[$key][$i] ?? null;
            $items[] = $item;
        }
    } else $items[] = $group;
    $paths = [];
    try {
        foreach ($items as $item) {
            $error = (int)($item['error'] ?? UPLOAD_ERR_NO_FILE);
            if ($error === UPLOAD_ERR_NO_FILE) continue;
            if ($error !== UPLOAD_ERR_OK) throw new InvalidArgumentException('Не удалось загрузить файл. Проверьте размер и повторите попытку.');
            $tmp = (string)($item['tmp_name'] ?? '');
            if (!is_uploaded_file($tmp)) throw new InvalidArgumentException('Некорректная загрузка файла.');
            $size = filesize($tmp);
            if ($size === false || $size < 1 || $size > 20 * 1024 * 1024) throw new InvalidArgumentException('Размер файла должен быть от 1 байта до 20 МБ.');
            $name = basename(str_replace('\\', '/', (string)($item['name'] ?? '')));
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $archiveOnly = $section === 'tenders';
            $allowed = $archiveOnly ? ['zip','rar'] : ['pdf','doc','docx','xls','xlsx','odt','ods','txt','csv','zip','rar','png','jpg','jpeg'];
            if (!in_array($ext, $allowed, true)) throw new InvalidArgumentException('Недопустимый формат файла. Разрешены: ' . implode(', ', $allowed) . '.');
            if (!class_exists('finfo')) throw new RuntimeException('Для загрузки файлов требуется расширение PHP fileinfo.');
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
            $mimes = [
                'pdf'=>['application/pdf'], 'zip'=>['application/zip','application/x-zip-compressed'],
                'rar'=>['application/vnd.rar','application/x-rar','application/x-rar-compressed'],
                'doc'=>['application/msword','application/x-ole-storage','application/CDFV2'],
                'xls'=>['application/vnd.ms-excel','application/x-ole-storage','application/CDFV2'],
                'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip'],
                'xlsx'=>['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','application/zip'],
                'odt'=>['application/vnd.oasis.opendocument.text','application/zip'],
                'ods'=>['application/vnd.oasis.opendocument.spreadsheet','application/zip'],
                'txt'=>['text/plain'], 'csv'=>['text/plain','text/csv','application/csv'],
                'png'=>['image/png'], 'jpg'=>['image/jpeg'], 'jpeg'=>['image/jpeg']
            ];
            if (!in_array($mime, $mimes[$ext], true)) throw new InvalidArgumentException('Содержимое файла не соответствует его расширению.');
            $prefix = ['tenders'=>'tenders/uploads/' . (['techdocs'=>'techdocs','zayavka'=>'zayavka','protokoly'=>'protokoly'][$kind] ?? 'techdocs'), 'contracts'=>'contracts/dogovora', 'bank_guarantees'=>'bank_guarantees/guarantees', 'commercial_offers'=>'commercial_offers/docs'][$section] ?? null;
            if ($prefix === null) throw new InvalidArgumentException('Недопустимый раздел для загрузки.');
            $safe = preg_replace('/[^\pL\pN._-]+/u', '_', pathinfo($name, PATHINFO_FILENAME));
            $safe = preg_replace('/\.{2,}/', '_', (string)$safe);
            $safe = mb_substr(trim((string)$safe, '._-'), 0, 80) ?: 'document';
            $relative = $prefix . '/' . bin2hex(random_bytes(16)) . '_' . $safe . '.' . $ext;
            $destination = storage_path($relative);
            if (!is_dir(dirname($destination)) && !mkdir(dirname($destination), 0750, true) && !is_dir(dirname($destination))) throw new RuntimeException('Не удалось подготовить хранилище файлов.');
            $root = realpath(storage_path()); $directory = realpath(dirname($destination));
            if ($root === false || $directory === false || !str_starts_with($directory, $root . DIRECTORY_SEPARATOR)) throw new RuntimeException('Недопустимая конфигурация хранилища.');
            if (!move_uploaded_file($tmp, $destination)) throw new RuntimeException('Не удалось сохранить файл.');
            chmod($destination, 0640);
            $paths[] = $relative;
        }
    } catch (Throwable $e) {
        foreach ($paths as $path) business_delete_document($path, $section);
        throw $e;
    }
    return $paths;
}

function business_validate_upload_request(): void {
    $count=0;$bytes=0;
    foreach($_FILES as $group){
        if(!is_array($group)||!array_key_exists('error',$group))throw new BusinessValidationException(['files'=>'Некорректная структура загрузки.']);
        $errors=is_array($group['error'])?$group['error']:[$group['error']];
        $sizes=is_array($group['size']??null)?$group['size']:[$group['size']??0];
        foreach($errors as $key=>$error){
            if(!is_int($error))throw new BusinessValidationException(['files'=>'Некорректная структура загрузки.']);
            if($error===UPLOAD_ERR_NO_FILE)continue;
            $count++;$bytes+=(int)($sizes[$key]??0);
        }
    }
    if($count>20)throw new BusinessValidationException(['files'=>'За один запрос можно загрузить не более 20 файлов.']);
    if($bytes>24*1024*1024)throw new BusinessValidationException(['files'=>'Общий размер файлов в одном запросе не должен превышать 24 МБ.']);
}

function business_form_feedback(array $errors): void {
    if(!$errors)return;
    echo '<div class="form-errors" role="alert" tabindex="-1"><strong>Проверьте заполнение формы</strong><ul>';
    $labels=['polnoe_naimenovanie'=>'Наименование','inn'=>'ИНН','ogrn'=>'ОГРН','yuridicheskiy_adres'=>'Юридический адрес','fio_rukovoditelya'=>'ФИО руководителя','dolzhnost'=>'Должность','telefon'=>'Телефон','email'=>'Email','login_ispolnitelya'=>'Логин','parol_ispolnitelya'=>'Пароль','fio_ispolnitelya'=>'ФИО сотрудника','dolzhnost_ispolnitelya'=>'Должность','status'=>'Статус','fio_otvetstvennogo'=>'ФИО контакта','predmet_dogovora'=>'Предмет договора','nomer_dogovora'=>'Номер договора','data_nachala'=>'Дата начала','data_okonchaniya'=>'Дата окончания','avtoprodlenie_dogovora'=>'Автопродление','stoimost_dogovora'=>'Стоимость договора','customer_id'=>'Заказчик','customers_id'=>'Заказчик','tender_id'=>'Тендер','reestr_nomer'=>'Реестровый номер','bank_garant'=>'Банк','razmer_garantii'=>'Размер гарантии','stoimost_garantii'=>'Стоимость гарантии','data_vidachi'=>'Дата выдачи','srok_okonchaniya'=>'Срок окончания','tema_predlozheniya'=>'Тема предложения','tip_predlozheniya'=>'Тип предложения','data_otpravki'=>'Дата отправки','data_otveta'=>'Дата ответа','nomer_procedury'=>'Номер процедуры','obekt_zakupki'=>'Объект закупки','nachalnaya_cena_kontrakta'=>'Начальная цена','tip_zakupki'=>'Тип закупки','status_zayavki'=>'Статус заявки','rezultat'=>'Результат','sposob_opredeleniya_pobeditelya'=>'Способ определения победителя','data_okonchaniya_podachi_zayavok'=>'Окончание подачи заявок','data_provedeniya_procedury_predlozheniy'=>'Дата процедуры','data_podvedeniya_itogov'=>'Дата итогов','razmer_obespecheniya_zayavki'=>'Обеспечение заявки','razmer_obespecheniya_kontrakta'=>'Обеспечение контракта','ssylka_na_istochnik'=>'Ссылка на источник','files'=>'Файлы'];
    foreach($errors as $field=>$message)echo '<li>'.htmlspecialchars((isset($labels[$field])?$labels[$field].': ':'').$message,ENT_QUOTES,'UTF-8').'</li>';
    echo '</ul>';
    if(isset($errors['conflict'])){
        $section=explode('/',request_route())[0]??'';$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        if($id&&business_fields($section))echo '<p><a class="ui-btn" target="_blank" rel="noopener" href="'.htmlspecialchars(rtrim((string)($GLOBALS['baseUrl']??''),'/').'/'.$section.'/card.php?id='.$id,ENT_QUOTES,'UTF-8').'">Открыть актуальную карточку в новой вкладке</a></p>';
    }
    echo '<p>Выбранные для загрузки файлы при ошибке нужно выбрать заново. Текст формы сохранён.</p></div>';
    $state=[];foreach($_POST as $name=>$value)if(is_scalar($value)&&!preg_match('/password|parol|csrf/i',$name))$state[$name]=$value;
    echo '<script>document.addEventListener("DOMContentLoaded",()=>{const values='.json_encode($state,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE).';const errors='.json_encode($errors,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE).';document.querySelectorAll("form[method=post] [name]").forEach(el=>{if(Object.hasOwn(values,el.name)&&!["password","file","checkbox","radio"].includes(el.type))el.value=values[el.name];if(Object.hasOwn(errors,el.name)){el.setAttribute("aria-invalid","true");el.setAttribute("title",errors[el.name]);if(el.type!=="hidden"){const error=document.createElement("span");error.className="field-error";error.id="field-error-"+Math.random().toString(36).slice(2);error.textContent=errors[el.name];el.after(error);el.setAttribute("aria-describedby",[el.getAttribute("aria-describedby"),error.id].filter(Boolean).join(" "));}}});document.querySelector(".form-errors")?.focus();});</script>';
}

function business_validate_filters(): void {
    foreach($_GET as $key=>$value){
        if($key==='return_to'){
            if(!is_string($value)||strlen($value)>8000)app_error_page(400,'Некорректный контекст возврата.');
            continue;
        }
        if(!is_string($value)||mb_strlen($value)>500){app_error_page(400,'Некорректное значение фильтра.');}
        if(str_contains($key,'date_start')&&$value!==''){$d=DateTimeImmutable::createFromFormat('!Y-m-d',$value);if(!$d||$d->format('Y-m-d')!==$value){app_error_page(400,'Некорректная дата фильтра.');}}
    }
    if(isset($_GET['filter_period'])&&!preg_match('/^(?:19|20|21)\d{2}-(?:0[1-9]|1[0-2])$/D',$_GET['filter_period'])){app_error_page(400,'Некорректный период фильтра.');}
    if(isset($_GET['filter_end_year'])&&$_GET['filter_end_year']!==''&&!preg_match('/^(?:19|20|21)\d{2}$/D',$_GET['filter_end_year'])){app_error_page(400,'Некорректный год фильтра.');}
}
