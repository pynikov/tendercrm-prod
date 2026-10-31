<?php
declare(strict_types=1);
function settings_private_dir(string $name): string {
    if(!in_array($name,['backups','security','branding'],true))throw new InvalidArgumentException('Недопустимый каталог.');
    $root=storage_path();
    if(!is_dir($root)&&!mkdir($root,0750,true)&&!is_dir($root))throw new RuntimeException('Не удалось подготовить хранилище.');
    $dir=storage_path($name);
    if(is_link($dir))throw new RuntimeException('Символические ссылки в хранилище запрещены.');
    if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new RuntimeException('Не удалось подготовить закрытое хранилище.');
    $base=realpath($root);$resolved=realpath($dir);
    if(!$base||!$resolved||!str_starts_with(str_replace('\\','/',$resolved).'/',rtrim(str_replace('\\','/',$base),'/').'/'))throw new RuntimeException('Каталог находится вне хранилища.');
    return $dir;
}
function settings_checked_write($stream,string $text):void {
    $length=strlen($text);$offset=0;
    while($offset<$length){$written=fwrite($stream,substr($text,$offset));if($written===false||$written===0)throw new RuntimeException('Не удалось записать резервную копию.');$offset+=$written;}
}
function settings_source_hashes(): array {
    $root=dirname(__DIR__);$hashes=[];
    $filter=new RecursiveCallbackFilterIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),static function(SplFileInfo $f):bool{return !$f->isLink()&&(!$f->isDir()||!in_array($f->getFilename(),['.git','node_modules','vendor','tests','test-results','backups','security','uploads','dogovora','guarantees','docs'],true));});
    foreach(new RecursiveIteratorIterator($filter) as $f){
        if(!$f->isFile()||!in_array(strtolower($f->getExtension()),['php','css','js'],true))continue;
        $relative=str_replace('\\','/',substr($f->getPathname(),strlen($root)+1));
        $hashes[$relative]=['hash'=>hash_file('sha256',$f->getPathname()),'size'=>$f->getSize(),'modified'=>$f->getMTime()];
    }
    ksort($hashes);return $hashes;
}
function settings_atomic_json(string $path,array $data):void {
    $dir=settings_private_dir('security');
    if($path!==$dir.'/file_hashes.json'||is_link($path))throw new RuntimeException('Недопустимый путь снимка.');
    $tmp=$path.'.'.bin2hex(random_bytes(6)).'.tmp';
    $encoded=json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    if(file_put_contents($tmp,$encoded,LOCK_EX)!==strlen($encoded)){@unlink($tmp);throw new RuntimeException('Не удалось записать снимок.');}
    chmod($tmp,0600);if(is_file($path))chmod($path,0600);
    if(!rename($tmp,$path)){@unlink($tmp);throw new RuntimeException('Не удалось сохранить снимок.');}
}
function settings_create_backup(PDO $pdo):string {
    $path=settings_private_dir('backups').'/.create.lock';
    if(is_link($path))throw new RuntimeException('Недопустимый файл блокировки копирования.');
    $lock=fopen($path,'c');
    if(!$lock)throw new RuntimeException('Не удалось открыть блокировку копирования.');
    if(!flock($lock,LOCK_EX|LOCK_NB)){fclose($lock);throw new InvalidArgumentException('Создание резервной копии уже выполняется. Повторите операцию позже.');}
    try{return settings_create_backup_locked($pdo);}
    finally{flock($lock,LOCK_UN);fclose($lock);}
}
function settings_create_backup_locked(PDO $pdo):string {
    $dir=settings_private_dir('backups');$name='backup_'.date('Y-m-d_H-i-s').'.sql';
    if(is_file($dir.'/'.$name))throw new InvalidArgumentException('Копия за эту секунду уже существует. Повторите операцию.');
    $tmp=$dir.'/'.bin2hex(random_bytes(12)).'.tmp';$fp=fopen($tmp,'xb');
    if(!$fp)throw new RuntimeException('Не удалось открыть файл резервной копии.');chmod($tmp,0600);
    $bufferAttribute=defined('Pdo\\Mysql::ATTR_USE_BUFFERED_QUERY')?constant('Pdo\\Mysql::ATTR_USE_BUFFERED_QUERY'):PDO::MYSQL_ATTR_USE_BUFFERED_QUERY;
    $wasBuffered=$pdo->getAttribute($bufferAttribute);
    $previousTimezone=$pdo->query('SELECT @@session.time_zone')->fetchColumn();
    try{
        $pdo->exec("SET time_zone='+00:00'");
        $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');$pdo->beginTransaction();
        settings_checked_write($fp,"-- TenderCRM consistent SQL backup\nSET NAMES utf8mb4;\nSET @TENDERCRM_OLD_SQL_MODE=@@SQL_MODE;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\nSET @TENDERCRM_OLD_TIME_ZONE=@@TIME_ZONE;\nSET TIME_ZONE='+00:00';\nSET FOREIGN_KEY_CHECKS=0;\n");
        $tables=$pdo->query("SHOW FULL TABLES WHERE Table_type='BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);
        // Establish the data snapshot and record the exact append-only audit bound.
        // Restores compare that prefix, not legitimate later events such as download.
        $auditHighwater=in_array('audit_events',$tables,true)?(int)$pdo->query('SELECT COALESCE(MAX(id),0) FROM audit_events')->fetchColumn():0;
        settings_checked_write($fp,'-- TENDERCRM_AUDIT_HIGHWATER='.$auditHighwater."\n");
        // Remove every old table before creating any table. Existing older parent
        // indexes must not interfere with restoring newly introduced composite FKs.
        foreach($tables as $table){
            if(!preg_match('/^[A-Za-z0-9_]+$/',$table))throw new RuntimeException('Неожиданное имя таблицы.');
            settings_checked_write($fp,"DROP TABLE IF EXISTS `$table`;\n");
        }
        $pdo->setAttribute($bufferAttribute,false);
        foreach($tables as $table){
            if(!preg_match('/^[A-Za-z0-9_]+$/',$table))throw new RuntimeException('Неожиданное имя таблицы.');
            $createQuery=$pdo->query("SHOW CREATE TABLE `$table`");$create=$createQuery->fetch(PDO::FETCH_NUM)[1];$createQuery->closeCursor();settings_checked_write($fp,$create.";\n");
            $rows=$pdo->query("SELECT * FROM `$table`");
            while($row=$rows->fetch(PDO::FETCH_ASSOC)){
                $columns='`'.implode('`,`',array_keys($row)).'`';$values=implode(',',array_map(static fn($v)=>$v===null?'NULL':$pdo->quote((string)$v),array_values($row)));
                settings_checked_write($fp,"INSERT INTO `$table` ($columns) VALUES ($values);\n");
            }
            $rows->closeCursor();
        }
        settings_checked_write($fp,"SET FOREIGN_KEY_CHECKS=1;\nSET TIME_ZONE=@TENDERCRM_OLD_TIME_ZONE;\nSET SQL_MODE=@TENDERCRM_OLD_SQL_MODE;\n");if(!fflush($fp))throw new RuntimeException('Не удалось сохранить резервную копию.');fclose($fp);$fp=null;$pdo->commit();
        if(!rename($tmp,$dir.'/'.$name))throw new RuntimeException('Не удалось завершить резервную копию.');return $name;
    }catch(Throwable $e){if(isset($rows))$rows->closeCursor();if($pdo->inTransaction())$pdo->rollBack();if(is_resource($fp))fclose($fp);@unlink($tmp);throw $e;}
    finally{$pdo->setAttribute($bufferAttribute,$wasBuffered);$pdo->exec('SET time_zone='.$pdo->quote((string)$previousTimezone));}
}
function settings_favicon_upload(array $file):?string {
    $error=(int)($file['error']??UPLOAD_ERR_NO_FILE);if($error===UPLOAD_ERR_NO_FILE)return null;
    if($error!==UPLOAD_ERR_OK||!is_uploaded_file((string)($file['tmp_name']??'')))throw new InvalidArgumentException('Не удалось загрузить значок сайта.');
    $tmp=$file['tmp_name'];$size=filesize($tmp);if(!$size||$size>1024*1024)throw new InvalidArgumentException('Размер значка должен быть от 1 байта до 1 МБ.');
    if(!class_exists('finfo'))throw new RuntimeException('Для загрузки нужен PHP fileinfo.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);$ext=['image/png'=>'png','image/jpeg'=>'jpg','image/gif'=>'gif'][$mime]??null;$image=@getimagesize($tmp);
    if(!$ext||!$image||$image[0]>2048||$image[1]>2048)throw new InvalidArgumentException('Выберите PNG, JPEG или GIF до 2048 × 2048 пикселей.');
    settings_private_dir('branding');$relative='branding/favicon_'.bin2hex(random_bytes(12)).'.'.$ext;
    if(!move_uploaded_file($tmp,storage_path($relative)))throw new RuntimeException('Не удалось сохранить значок.');chmod(storage_path($relative),0640);return $relative;
}
