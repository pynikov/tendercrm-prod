<?php
declare(strict_types=1);
/** Additive, idempotent feature migration. Called only by the CLI migrator. */
function migrate_workflow_030(PDO $pdo): array {
    $changed=[];
    $hasColumn=static function(string $table,string $column)use($pdo):bool{$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?');$q->execute([$table,$column]);return(bool)$q->fetchColumn();};
    $add=static function(string $table,string $column,string $ddl)use($pdo,$hasColumn,&$changed):void{if(!$hasColumn($table,$column)){$pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $ddl");$changed[]="$table.$column";}};
    $index=static function(string $table,string $name,string $columns,bool $unique=false)use($pdo,&$changed):void{$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?');$q->execute([$table,$name]);if(!$q->fetchColumn()){$pdo->exec("ALTER TABLE `$table` ADD ".($unique?'UNIQUE ':'')."KEY `$name` ($columns)");$changed[]="$table.$name";}};
    $foreign=static function(string $table,string $name,string $column,string $parent,string $onDelete='RESTRICT')use($pdo,&$changed):void{$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME=? AND CONSTRAINT_NAME=?');$q->execute([$table,$name]);if(!$q->fetchColumn()){$pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `$name` FOREIGN KEY (`$column`) REFERENCES `$parent` (`id`) ON DELETE $onDelete ON UPDATE RESTRICT");$changed[]="$table.$name";}};
    $nullable=static function(string $table,array $columns)use($pdo,&$changed):void{foreach($columns as $column){$q=$pdo->prepare('SELECT COLUMN_TYPE,IS_NULLABLE,COLLATION_NAME,COLUMN_COMMENT FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?');$q->execute([$table,$column]);$meta=$q->fetch(PDO::FETCH_ASSOC);if(!$meta)throw new RuntimeException('Missing expected business column');if($meta['IS_NULLABLE']==='YES')continue;$ddl=$meta['COLUMN_TYPE'];if($meta['COLLATION_NAME']){if(!preg_match('/^[A-Za-z0-9_]+$/D',$meta['COLLATION_NAME']))throw new RuntimeException('Unexpected collation');$ddl.=' COLLATE '.$meta['COLLATION_NAME'];}$pdo->exec("ALTER TABLE `$table` MODIFY COLUMN `$column` $ddl NULL DEFAULT NULL COMMENT ".$pdo->quote($meta['COLUMN_COMMENT']));$changed[]="$table.$column.nullable";}};
    $sections=['tenders','customers','executors','responsible_persons','contracts','bank_guarantees','commercial_offers'];
    foreach($sections as $table){
        $add($table,'revision','BIGINT UNSIGNED NOT NULL DEFAULT 1');
        $add($table,'record_state',"ENUM('draft','active') NOT NULL DEFAULT 'active'");
        foreach(['archived_at'=>'DATETIME NULL','archived_by'=>'INT NULL','created_by'=>'INT NULL','updated_by'=>'INT NULL','updated_at'=>'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'] as $column=>$ddl)$add($table,$column,$ddl);
        $index($table,'idx_record_visibility','archived_at,record_state,id');
        foreach(['archived_by','created_by','updated_by'] as $column)$foreign($table,'fk_'.$table.'_'.$column,$column,'users','SET NULL');
    }
    $legacyRights=[];
    foreach(['tenders','customers','executors','contracts','bank_guarantees','commercial_offers'] as $section)foreach(['write','delete'] as $action){$column='access_'.$section.'_'.$action;if(!$hasColumn('users',$column)){$add('users',$column,'TINYINT(1) NOT NULL DEFAULT 0');$legacyRights[$column]='access_'.$section;}}
    // Only newly introduced columns inherit old access; rerunning never escalates rights.
    foreach($legacyRights as $column=>$old)$pdo->exec("UPDATE users SET `$column`=IF(`$old`=1,1,0)");
    $add('users','is_read_only','TINYINT(1) NOT NULL DEFAULT 0');
    $add('users','revision','BIGINT UNSIGNED NOT NULL DEFAULT 1');
    foreach(['dict_status_zayavki'=>['Закупка завершена','Отклонена','Отменена','Завершена'],'dict_rezultat'=>['1 место','2 место','Не допущены','Выигран','Проигран','Не участвуем','Не подали']] as $table=>$terminalNames){
        $initialize=!$hasColumn($table,'is_terminal');
        $add($table,'is_terminal','TINYINT(1) NOT NULL DEFAULT 0');
        $add($table,'semantic_code','VARCHAR(64) NULL');
        $pdo->exec("UPDATE `$table` SET semantic_code=CONCAT('item_',id) WHERE semantic_code IS NULL");
        $index($table,'uq_semantic_code','semantic_code',true);
        if($initialize){$q=$pdo->prepare("UPDATE `$table` SET is_terminal=1 WHERE name IN (".implode(',',array_fill(0,count($terminalNames),'?')).')');$q->execute($terminalNames);}
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS audit_events (id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,actor_user_id INT NULL,actor_name VARCHAR(100) NOT NULL,section VARCHAR(40) NOT NULL,record_id INT NOT NULL,action VARCHAR(40) NOT NULL,revision BIGINT UNSIGNED NOT NULL DEFAULT 1,changes LONGTEXT NOT NULL,before_data LONGTEXT NULL,after_data LONGTEXT NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,KEY idx_audit_record(section,record_id,id),KEY idx_audit_date(created_at),CONSTRAINT fk_audit_actor FOREIGN KEY(actor_user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE RESTRICT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $add('commercial_offers','tender_id','INT NULL');$foreign('commercial_offers','fk_offer_tender','tender_id','tenders');
    $add('contracts','tender_id','INT NULL');$foreign('contracts','fk_contract_tender','tender_id','tenders');
    $add('contracts','commercial_offer_id','INT NULL');$foreign('contracts','fk_contract_offer','commercial_offer_id','commercial_offers');
    $add('bank_guarantees','contract_id','INT NULL');$foreign('bank_guarantees','fk_guarantee_contract','contract_id','contracts');
    $add('bank_guarantees','guarantee_type',"ENUM('application','performance','warranty','other') NOT NULL DEFAULT 'other'");
    $index('commercial_offers','uq_offers_customer_link','id,customer_id',true);
    $index('contracts','uq_contract_customer_link','id,customer_id',true);
    foreach([
        ['commercial_offers','fk_offer_tender_customer','tender_id,customer_id','tenders','id,customers_id'],
        ['contracts','fk_contract_tender_customer','tender_id,customer_id','tenders','id,customers_id'],
        ['contracts','fk_contract_offer_customer','commercial_offer_id,customer_id','commercial_offers','id,customer_id'],
        ['bank_guarantees','fk_guarantee_contract_customer','contract_id,customer_id','contracts','id,customer_id'],
    ] as [$table,$name,$columns,$parent,$parentColumns]){$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME=? AND CONSTRAINT_NAME=?');$q->execute([$table,$name]);if(!$q->fetchColumn()){$pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `$name` FOREIGN KEY ($columns) REFERENCES `$parent` ($parentColumns) ON DELETE RESTRICT ON UPDATE RESTRICT");$changed[]="$table.$name";}}
    foreach(['award_price'=>'DECIMAL(20,2) NULL','winner_name'=>'VARCHAR(255) NULL','actual_result_date'=>'DATE NULL'] as $column=>$ddl)$add('tenders',$column,$ddl);
    $add('customers','identifier_mode',"ENUM('ru','unknown','foreign') NOT NULL DEFAULT 'ru'");$add('customers','country_code','CHAR(2) NULL');$add('customers','foreign_registration_number','VARCHAR(100) NULL');
    $nullable('customers',['inn','ogrn','yuridicheskiy_adres','fio_rukovoditelya','dolzhnost','telefon','email']);
    $nullable('executors',['login_ispolnitelya','parol_ispolnitelya','dolzhnost_ispolnitelya','telefon','email','status']);
    $nullable('responsible_persons',['dolzhnost','telefon','email','customer_id']);
    $nullable('commercial_offers',['tip_predlozheniya','customer_id']);
    $nullable('contracts',['nomer_dogovora','data_nachala','data_okonchaniya','stoimost_dogovora','customer_id','avtoprodlenie_dogovora']);
    $nullable('bank_guarantees',['reestr_nomer','razmer_garantii','stoimost_garantii','data_vidachi','srok_okonchaniya','customer_id','tender_id']);
    $nullable('tenders',['nomer_procedury','nachalnaya_cena_kontrakta','tip_zakupki','status_zayavki','rezultat','sposob_opredeleniya_pobeditelya','data_okonchaniya_podachi_zayavok','data_podvedeniya_itogov','razmer_obespecheniya_zayavki','razmer_obespecheniya_kontrakta','ssylka_na_istochnik']);
    foreach(['customers'=>'created_at','executors'=>'created_at','contracts'=>'data_okonchaniya','bank_guarantees'=>'srok_okonchaniya','commercial_offers'=>'data_otpravki'] as $table=>$column)$index($table,'idx_dashboard_date',$column);
    return ['version'=>'0.3.0','changes'=>$changed,'legacy_right_columns_initialized'=>count($legacyRights)];
}
