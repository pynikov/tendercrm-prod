# 💾 База данных TenderCRM 0.4.0

Схема <a href="../database/schema.sql">database/schema.sql</a> содержит 16 таблиц и 224 столбца. Ниже приведены их назначение, определения, ключи и связи.

<table width="100%">
<thead><tr><th width="250" align="left">Таблица</th><th width="250" align="left">Столбцов</th><th width="500" align="left">Назначение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>app_settings</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Название, оформ&shy;ление и служеб&shy;ные настройки уста&shy;новки</td></tr>
<tr><td align="left" valign="top" width="25%"><code>audit_events</code></td><td align="right" valign="top" width="25%">11</td><td align="left" valign="top" width="50%">История версий и действий; снимки до и после, автор и измене&shy;ния</td></tr>
<tr><td align="left" valign="top" width="25%"><code>bank_guarantees</code></td><td align="right" valign="top" width="25%">21</td><td align="left" valign="top" width="50%">Гарантии, вид обеспе&shy;чения, сроки, суммы, заказчик и связан&shy;ные сделки</td></tr>
<tr><td align="left" valign="top" width="25%"><code>commercial_offers</code></td><td align="right" valign="top" width="25%">18</td><td align="left" valign="top" width="50%">Предло&shy;жения, сроки, резуль&shy;тат, доку&shy;менты и необя&shy;затель&shy;ный тендер</td></tr>
<tr><td align="left" valign="top" width="25%"><code>contracts</code></td><td align="right" valign="top" width="25%">20</td><td align="left" valign="top" width="50%">Договоры, период действия, стои&shy;мость, заказчик, предло&shy;жение и тендер</td></tr>
<tr><td align="left" valign="top" width="25%"><code>customers</code></td><td align="right" valign="top" width="25%">21</td><td align="left" valign="top" width="50%">Органи&shy;зации и россий&shy;ские/ино&shy;стран&shy;ные/неиз&shy;вестные рекви&shy;зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_rezultat</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Резуль&shy;таты, устой&shy;чивые коды и признак завер&shy;шения</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_sposob_opredeleniya</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Способы опреде&shy;ления победи&shy;теля</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_status_zayavki</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Статусы заявки, устой&shy;чивые коды и признак завер&shy;шения</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_tip_zakupki</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Виды закупок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>executors</code></td><td align="right" valign="top" width="25%">17</td><td align="left" valign="top" width="50%">Профили сотруд&shy;ников; отдельны от учётных записей</td></tr>
<tr><td align="left" valign="top" width="25%"><code>responsible_persons</code></td><td align="right" valign="top" width="25%">15</td><td align="left" valign="top" width="50%">Кон&shy;тактные лица и связь с органи&shy;зацией</td></tr>
<tr><td align="left" valign="top" width="25%"><code>seo_settings</code></td><td align="right" valign="top" width="25%">8</td><td align="left" valign="top" width="50%">Заго&shy;ловки и мета&shy;данные страниц</td></tr>
<tr><td align="left" valign="top" width="25%"><code>tenders</code></td><td align="right" valign="top" width="25%">32</td><td align="left" valign="top" width="50%">Проце&shy;дуры закупок, сроки, резуль&shy;таты и три группы доку&shy;ментов</td></tr>
<tr><td align="left" valign="top" width="25%"><code>trade_platforms</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Спра&shy;вочник торговых площадок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>users</code></td><td align="right" valign="top" width="25%">28</td><td align="left" valign="top" width="50%">Учётные записи, хеши паролей, роли и права действий</td></tr>
</tbody>
</table>

Связи `audit_events.section + record_id` полиморфные: это логическая ссылка на сущность, не один внешний ключ. Справочники вида/статуса/результата/способа закупки связываются с историческими текстовыми значениями; не следует изображать их строгими FK. Связь площадки с тендером и связи заказчика в составных ключах заданы в SQL. Архив не удаляет объект; история хранит версии и ссылки на документы.

Старые `executors.login_ispolnitelya` и `parol_ispolnitelya` сохранены только для совместимости прежних данных. Источник авторизации — `users`; новый профиль сотрудника не создаёт доступ автоматически. Содержимое паролей/хешей не публикуется ни в схеме, ни в журнале. Денежные столбцы имеют разные точные DECIMAL-типы — их определения приведены ниже; отображение не использует двоичный float для денежных строк.


<details>
<summary><strong>💾 <code>app_settings</code> · 4 столбца</strong></summary>

Название, оформление и служебные настройки установки

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>key</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>value</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `key` (`key`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>audit_events</code> · 11 столбцов</strong></summary>

История версий и действий; снимки до и после, автор и изменения

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>actor_user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>actor_name</code></td><td align="left" valign="top" width="67%"><code>varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>section</code></td><td align="left" valign="top" width="67%"><code>varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%"><code>varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>changes</code></td><td align="left" valign="top" width="67%"><code>longtext COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>before_data</code></td><td align="left" valign="top" width="67%"><code>longtext COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>after_data</code></td><td align="left" valign="top" width="67%"><code>longtext COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_audit_record` (`section`,`record_id`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_audit_date` (`created_at`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_audit_actor` (`actor_user_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_audit_actor` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>bank_guarantees</code> · 21 столбец</strong></summary>

Гарантии, вид обеспечения, сроки, суммы, заказчик и связанные сделки

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>reestr_nomer</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;РЕЕСТРОВЫЙ НОМЕР&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>bank_garant</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;БАНК ГАРАНТ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>razmer_garantii</code></td><td align="left" valign="top" width="67%"><code>decimal(20, 2) DEFAULT NULL COMMENT &#x27;РАЗМЕР ГАРАНТИИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>stoimost_garantii</code></td><td align="left" valign="top" width="67%"><code>decimal(10, 2) DEFAULT NULL COMMENT &#x27;СТОИМОСТЬ ГАРАНТИИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_vidachi</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL COMMENT &#x27;ДАТА ВЫДАЧИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>srok_okonchaniya</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL COMMENT &#x27;СРОК ОКОНЧАНИЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>customer_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>tender_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID ТЕНДЕРА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>dokumenty</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>primechanie</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_state</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;, &#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>contract_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>guarantee_type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;application&#x27;, &#x27;performance&#x27;, &#x27;warranty&#x27;, &#x27;other&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;other&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `unique_reestr_nomer` (`reestr_nomer`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `bank_guarantees_customers_id_fk` (`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `bank_guarantees_tenders_id_fk` (`tender_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_guarantee_tender_customer` (`tender_id`,`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_bank_guarantees_archived_by` (`archived_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_bank_guarantees_created_by` (`created_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_bank_guarantees_updated_by` (`updated_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_dashboard_date` (`srok_okonchaniya`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_guarantee_contract_customer` (`contract_id`,`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `bank_guarantees_customers_id_fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `bank_guarantees_tenders_id_fk_r` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_bank_guarantees_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_bank_guarantees_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_bank_guarantees_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_guarantee_contract` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_guarantee_contract_customer` FOREIGN KEY (`contract_id`, `customer_id`) REFERENCES `contracts` (`id`, `customer_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_guarantee_tender_customer` FOREIGN KEY (`tender_id`, `customer_id`) REFERENCES `tenders` (`id`, `customers_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `chk_guarantee_cost` CHECK (((`razmer_garantii` &gt;= 0) and (`stoimost_garantii` &gt;= 0)))</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `chk_guarantee_dates` CHECK ((`srok_okonchaniya` &gt;= `data_vidachi`))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>commercial_offers</code> · 18 столбцов</strong></summary>

Предложения, сроки, результат, документы и необязательный тендер

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>tema_predlozheniya</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ТЕМА КОММЕРЧЕСКОГО ПРЕДЛОЖЕНИЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>tip_predlozheniya</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ТИП КОММЕРЧЕСКОГО ПРЕДЛОЖЕНИЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_otpravki</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL COMMENT &#x27;ДАТА ОТПРАВКИ ПРЕДЛОЖЕНИЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_otveta</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL COMMENT &#x27;ДАТА ОТВЕТА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>rezultat</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;РЕЗУЛЬТАТ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>dokumenty</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>primechanie</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>customer_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_state</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;, &#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>tender_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `uq_offers_customer_link` (`id`,`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `commercial_offers_commercial_offers__fk` (`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_commercial_offers_archived_by` (`archived_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_commercial_offers_created_by` (`created_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_commercial_offers_updated_by` (`updated_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_dashboard_date` (`data_otpravki`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_offer_tender_customer` (`tender_id`,`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `commercial_offers_commercial_offers__fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_commercial_offers_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_commercial_offers_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_commercial_offers_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_offer_tender` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_offer_tender_customer` FOREIGN KEY (`tender_id`, `customer_id`) REFERENCES `tenders` (`id`, `customers_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `chk_offer_dates` CHECK (((`data_otveta` is null) or (`data_otpravki` is null) or (`data_otveta` &gt;= `data_otpravki`)))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>contracts</code> · 20 столбцов</strong></summary>

Договоры, период действия, стоимость, заказчик, предложение и тендер

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>predmet_dogovora</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ПРЕДМЕТ ДОГОВОРА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>nomer_dogovora</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;НОМЕР ДОГОВОРА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_nachala</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL COMMENT &#x27;ДАТА НАЧАЛА ДОГОВОРА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_okonchaniya</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL COMMENT &#x27;ДАТА ОКОНЧАНИЯ ДОГОВОРА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>avtoprodlenie_dogovora</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;ДА&#x27;, &#x27;НЕТ&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>stoimost_dogovora</code></td><td align="left" valign="top" width="67%"><code>decimal(20, 2) DEFAULT NULL COMMENT &#x27;СТОИМОСТЬ ДОГОВОРА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>dokumenty</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>primechanie</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>customer_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_state</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;, &#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>tender_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>commercial_offer_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `uq_contract_customer_link` (`id`,`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `contract_customers_id_fk` (`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_contracts_archived_by` (`archived_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_contracts_created_by` (`created_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_contracts_updated_by` (`updated_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_dashboard_date` (`data_okonchaniya`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_contract_tender_customer` (`tender_id`,`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_contract_offer_customer` (`commercial_offer_id`,`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `contract_customers_id_fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_contract_offer` FOREIGN KEY (`commercial_offer_id`) REFERENCES `commercial_offers` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_contract_offer_customer` FOREIGN KEY (`commercial_offer_id`, `customer_id`) REFERENCES `commercial_offers` (`id`, `customer_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_contract_tender` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_contract_tender_customer` FOREIGN KEY (`tender_id`, `customer_id`) REFERENCES `tenders` (`id`, `customers_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_contracts_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_contracts_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_contracts_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `chk_contract_cost` CHECK ((`stoimost_dogovora` &gt;= 0))</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `chk_contract_dates` CHECK ((`data_okonchaniya` &gt;= `data_nachala`))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>customers</code> · 21 столбец</strong></summary>

Организации и российские/иностранные/неизвестные реквизиты

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>polnoe_naimenovanie</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ПОЛНОЕ НАИМЕНОВАНИЕ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>inn</code></td><td align="left" valign="top" width="67%"><code>varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ИНН&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ogrn</code></td><td align="left" valign="top" width="67%"><code>varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ОГРН&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>yuridicheskiy_adres</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ЮРИДИЧЕСКИЙ АДРЕС&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>fio_rukovoditelya</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ФИО РУКОВОДИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>dolzhnost</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ДОЛЖНОСТЬ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>telefon</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Телефон&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Email&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>primechanie</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;Примечание&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_state</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;, &#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>identifier_mode</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;ru&#x27;, &#x27;unknown&#x27;, &#x27;foreign&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;ru&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>country_code</code></td><td align="left" valign="top" width="67%"><code>char(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>foreign_registration_number</code></td><td align="left" valign="top" width="67%"><code>varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `unique_ogrn` (`ogrn`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `unique_inn` (`inn`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_customers_archived_by` (`archived_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_customers_created_by` (`created_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_customers_updated_by` (`updated_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_dashboard_date` (`created_at`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_customers_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_customers_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_customers_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_rezultat</code> · 7 столбцов</strong></summary>

Результаты, устойчивые коды и признак завершения

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>sort_order</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_terminal</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>semantic_code</code></td><td align="left" valign="top" width="67%"><code>varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `name` (`name`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `uq_semantic_code` (`semantic_code`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_sposob_opredeleniya</code> · 5 столбцов</strong></summary>

Способы определения победителя

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>sort_order</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `name` (`name`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_status_zayavki</code> · 7 столбцов</strong></summary>

Статусы заявки, устойчивые коды и признак завершения

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>sort_order</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_terminal</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>semantic_code</code></td><td align="left" valign="top" width="67%"><code>varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `name` (`name`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `uq_semantic_code` (`semantic_code`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_tip_zakupki</code> · 5 столбцов</strong></summary>

Виды закупок

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>sort_order</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `name` (`name`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>executors</code> · 17 столбцов</strong></summary>

Профили сотрудников; отдельны от учётных записей

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>login_ispolnitelya</code></td><td align="left" valign="top" width="67%"><code>varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ЛОГИН ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>parol_ispolnitelya</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ПАРОЛЬ ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>fio_ispolnitelya</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ФИО ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>dolzhnost_ispolnitelya</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ДОЛЖНОСТЬ ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>telefon</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ТЕЛЕФОН ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;EMAIL ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;Работает&#x27;, &#x27;Не работает&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>primechanie</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_state</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;, &#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `unique_email` (`email`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `unique_login` (`login_ispolnitelya`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_status` (`status`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_executors_archived_by` (`archived_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_executors_created_by` (`created_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_executors_updated_by` (`updated_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_dashboard_date` (`created_at`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_executors_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_executors_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_executors_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>responsible_persons</code> · 15 столбцов</strong></summary>

Контактные лица и связь с организацией

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>fio_otvetstvennogo</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ФИО ОТВЕТСТВЕННОГО&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>dolzhnost</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ДОЛЖНОСТЬ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>telefon</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Телефон&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Email&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>primechanie</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;Примечание&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>customer_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_state</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;, &#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `responsible_persons_customers_id_fk` (`customer_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_responsible_persons_archived_by` (`archived_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_responsible_persons_created_by` (`created_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_responsible_persons_updated_by` (`updated_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_responsible_persons_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_responsible_persons_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_responsible_persons_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `responsible_persons_customers_id_fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>seo_settings</code> · 8 столбцов</strong></summary>

Заголовки и метаданные страниц

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>page_key</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>page_title</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_description</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_keywords</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>h1_heading</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `page_key` (`page_key`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>tenders</code> · 32 столбца</strong></summary>

Процедуры закупок, сроки, результаты и три группы документов

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ТЕНДЕРА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>executors_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">tekhnicheskaya dokumentatsiya</td><td align="left" valign="top" width="67%"><code>tekhnicheskaya_dokumentatsiya</code><br><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ТЕХНИЧЕСКАЯ ДОКУМЕНТАЦИЯ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>nomer_procedury</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;НОМЕР ПРОЦЕДУРЫ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>obekt_zakupki</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ОБЪЕКТ ЗАКУПКИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>nachalnaya_cena_kontrakta</code></td><td align="left" valign="top" width="67%"><code>decimal(12, 2) DEFAULT NULL COMMENT &#x27;НАЧАЛЬНАЯ ЦЕНА КОНТРАКТА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>tip_zakupki</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status_zayavki</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>rezultat</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%">sposob opredeleniya pobeditelya</td><td align="left" valign="top" width="67%"><code>sposob_opredeleniya_pobeditelya</code><br><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%">data okonchaniya podachi zayavok</td><td align="left" valign="top" width="67%"><code>data_okonchaniya_podachi_zayavok</code><br><code>datetime DEFAULT NULL COMMENT &#x27;ДАТА ОКОНЧАНИЯ ПОДАЧИ ЗАЯВКИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">data provedeniya procedury predlozheniy</td><td align="left" valign="top" width="67%"><code>data_provedeniya_procedury_predlozheniy</code><br><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_podvedeniya_itogov</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL COMMENT &#x27;ДАТА ПОДВЕДЕНИЯ ИТОГОВ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">razmer obespecheniya zayavki</td><td align="left" valign="top" width="67%"><code>razmer_obespecheniya_zayavki</code><br><code>decimal(12, 2) DEFAULT NULL COMMENT &#x27;РАЗМЕР ОБЕСПЕЧЕНИЯ ЗАЯВКИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">razmer obespecheniya kontrakta</td><td align="left" valign="top" width="67%"><code>razmer_obespecheniya_kontrakta</code><br><code>decimal(12, 2) DEFAULT NULL COMMENT &#x27;РАЗМЕР ОБЕСПЕЧЕНИЯ КОНТРАКТА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>torgovaya_ploshchadka_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ssylka_na_istochnik</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ССЫЛКА НА ИСТОЧНИК&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>dokumenty_podachi</code></td><td align="left" valign="top" width="67%"><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ДОКУМЕНТЫ ДЛЯ ПОДАЧИ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">protokoly podvedeniya itogov</td><td align="left" valign="top" width="67%"><code>protokoly_podvedeniya_itogov</code><br><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>customers_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>primechanie</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>record_state</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;, &#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>archived_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>award_price</code></td><td align="left" valign="top" width="67%"><code>decimal(20, 2) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>winner_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>actual_result_date</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `unique_nomer_procedury` (`nomer_procedury`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `uq_tenders_customer_link` (`id`,`customers_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `tenders_customers_id_fk` (`customers_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `tenders_executors_id_fk` (`executors_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_status_zayavki` (`status_zayavki`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_data_okonchaniya_podachi` (`data_okonchaniya_podachi_zayavok`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_tenders_trade_platform` (`torgovaya_ploshchadka_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_tenders_archived_by` (`archived_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_tenders_created_by` (`created_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `fk_tenders_updated_by` (`updated_by`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_tenders_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_tenders_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_tenders_trade_platform` FOREIGN KEY (`torgovaya_ploshchadka_id`) REFERENCES `trade_platforms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `fk_tenders_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `tenders_customers_id_fk_r` FOREIGN KEY (`customers_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `tenders_executors_id_fk_r` FOREIGN KEY (`executors_id`) REFERENCES `executors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `chk_tender_cost` CHECK (((`nachalnaya_cena_kontrakta` &gt;= 0) and (`razmer_obespecheniya_zayavki` &gt;= 0) and (`razmer_obespecheniya_kontrakta` &gt;= 0)))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>trade_platforms</code> · 5 столбцов</strong></summary>

Справочник торговых площадок

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>sort_order</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>users</code> · 28 столбцов</strong></summary>

Учётные записи, хеши паролей, роли и права действий

<table width="100%">
<thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>executor_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>username</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>password</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>role</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;Администратор&#x27;, &#x27;Руководитель&#x27;, &#x27;Пользователь&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;Пользователь&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_tenders</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_customers</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_executors</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_contracts</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_bank_guarantees</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_commercial_offers</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_tenders_write</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_tenders_delete</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_customers_write</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_customers_delete</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_executors_write</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_executors_delete</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_contracts_write</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_contracts_delete</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">access bank guarantees write</td><td align="left" valign="top" width="67%"><code>access_bank_guarantees_write</code><br><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">access bank guarantees delete</td><td align="left" valign="top" width="67%"><code>access_bank_guarantees_delete</code><br><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">access commercial offers write</td><td align="left" valign="top" width="67%"><code>access_commercial_offers_write</code><br><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%">access commercial offers delete</td><td align="left" valign="top" width="67%"><code>access_commercial_offers_delete</code><br><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_read_only</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision</code></td><td align="left" valign="top" width="67%"><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `username` (`username`)</code></td></tr>
<tr><td align="left" valign="top"><code>UNIQUE KEY `uq_users_executor` (`executor_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `executor_id` (`executor_id`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `is_active` (`is_active`)</code></td></tr>
<tr><td align="left" valign="top"><code>KEY `role` (`role`)</code></td></tr>
<tr><td align="left" valign="top"><code>CONSTRAINT `users_ibfk_1` FOREIGN KEY (`executor_id`) REFERENCES `executors` (`id`) ON DELETE SET NULL</code></td></tr>
</tbody>
</table>

</details>

[К README](../README.md#database) · [Индекс документации](INDEX.md)
