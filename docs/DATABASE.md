# 💾 База данных TenderCRM 0.4.0

Источник — <a href="../database/schema.sql">database/schema.sql</a>. Это чистая структура, без данных рабочей системы. 16 таблиц; количество столбцов и определения ниже получены из SQL, не из демонстрационной базы.

<table width="100%">
<thead><tr><th align="left" width="320">Таблица</th><th align="left" width="100">Столбцов</th><th align="left" width="580">Назначение</th></tr></thead>
<tbody>
<tr><td><code>app_settings</code></td><td>4</td><td>Название, оформление и служебные настройки установки</td></tr>
<tr><td><code>audit_events</code></td><td>11</td><td>История версий и действий; снимки до и после, автор и изменения</td></tr>
<tr><td><code>bank_guarantees</code></td><td>21</td><td>Гарантии, вид обеспечения, сроки, суммы, заказчик и связанные сделки</td></tr>
<tr><td><code>commercial_offers</code></td><td>18</td><td>Предложения, сроки, результат, документы и необязательный тендер</td></tr>
<tr><td><code>contracts</code></td><td>20</td><td>Договоры, период действия, стоимость, заказчик, предложение и тендер</td></tr>
<tr><td><code>customers</code></td><td>21</td><td>Организации и российские/иностранные/неизвестные реквизиты</td></tr>
<tr><td><code>dict_rezultat</code></td><td>7</td><td>Результаты, устойчивые коды и признак завершения</td></tr>
<tr><td><code>dict_sposob_opredeleniya</code></td><td>5</td><td>Способы определения победителя</td></tr>
<tr><td><code>dict_status_zayavki</code></td><td>7</td><td>Статусы заявки, устойчивые коды и признак завершения</td></tr>
<tr><td><code>dict_tip_zakupki</code></td><td>5</td><td>Виды закупок</td></tr>
<tr><td><code>executors</code></td><td>17</td><td>Профили сотрудников; отдельны от учётных записей</td></tr>
<tr><td><code>responsible_persons</code></td><td>15</td><td>Контактные лица и связь с организацией</td></tr>
<tr><td><code>seo_settings</code></td><td>8</td><td>Заголовки и метаданные страниц</td></tr>
<tr><td><code>tenders</code></td><td>32</td><td>Процедуры закупок, сроки, результаты и три группы документов</td></tr>
<tr><td><code>trade_platforms</code></td><td>5</td><td>Справочник торговых площадок</td></tr>
<tr><td><code>users</code></td><td>28</td><td>Учётные записи, хеши паролей, роли и права действий</td></tr>
</tbody>
</table>

Связи `audit_events.section + record_id` полиморфные: это логическая ссылка на сущность, не один внешний ключ. Справочники вида/статуса/результата/способа закупки связываются с историческими текстовыми значениями; не следует изображать их строгими FK. Связь площадки с тендером и связи заказчика в составных ключах заданы в SQL. Архив не удаляет объект; история хранит версии и ссылки на документы.

Старые `executors.login_ispolnitelya` и `parol_ispolnitelya` сохранены только для совместимости прежних данных. Источник авторизации — `users`; новый профиль сотрудника не создаёт доступ автоматически. Содержимое паролей/хешей не публикуется ни в схеме, ни в журнале. Денежные столбцы имеют разные точные DECIMAL-типы — их определения приведены ниже; отображение не использует двоичный float для денежных строк.


<details>
<summary><strong>💾 <code>app_settings</code> · 4 столбцов</strong></summary>

Название, оформление и служебные настройки установки

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>key</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>value</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `key` (`key`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>audit_events</code> · 11 столбцов</strong></summary>

История версий и действий; снимки до и после, автор и изменения

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>bigint unsigned NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>actor_user_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>actor_name</code></td><td><code>varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>section</code></td><td><code>varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>record_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>action</code></td><td><code>varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>changes</code></td><td><code>longtext COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>before_data</code></td><td><code>longtext COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>after_data</code></td><td><code>longtext COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>KEY `idx_audit_record` (`section`,`record_id`,`id`)</code></td></tr>
<tr><td><code>KEY `idx_audit_date` (`created_at`)</code></td></tr>
<tr><td><code>KEY `fk_audit_actor` (`actor_user_id`)</code></td></tr>
<tr><td><code>CONSTRAINT `fk_audit_actor` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>bank_guarantees</code> · 21 столбцов</strong></summary>

Гарантии, вид обеспечения, сроки, суммы, заказчик и связанные сделки

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td><code>reestr_nomer</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;РЕЕСТРОВЫЙ НОМЕР&#x27;</code></td></tr>
<tr><td><code>bank_garant</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;БАНК ГАРАНТ&#x27;</code></td></tr>
<tr><td><code>razmer_garantii</code></td><td><code>decimal(20,2) DEFAULT NULL COMMENT &#x27;РАЗМЕР ГАРАНТИИ&#x27;</code></td></tr>
<tr><td><code>stoimost_garantii</code></td><td><code>decimal(10,2) DEFAULT NULL COMMENT &#x27;СТОИМОСТЬ ГАРАНТИИ&#x27;</code></td></tr>
<tr><td><code>data_vidachi</code></td><td><code>date DEFAULT NULL COMMENT &#x27;ДАТА ВЫДАЧИ&#x27;</code></td></tr>
<tr><td><code>srok_okonchaniya</code></td><td><code>date DEFAULT NULL COMMENT &#x27;СРОК ОКОНЧАНИЯ&#x27;</code></td></tr>
<tr><td><code>customer_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td><code>tender_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID ТЕНДЕРА&#x27;</code></td></tr>
<tr><td><code>dokumenty</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>primechanie</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>record_state</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>archived_at</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>archived_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>created_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>contract_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>guarantee_type</code></td><td><code>enum(&#x27;application&#x27;,&#x27;performance&#x27;,&#x27;warranty&#x27;,&#x27;other&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;other&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `unique_reestr_nomer` (`reestr_nomer`)</code></td></tr>
<tr><td><code>KEY `bank_guarantees_customers_id_fk` (`customer_id`)</code></td></tr>
<tr><td><code>KEY `bank_guarantees_tenders_id_fk` (`tender_id`)</code></td></tr>
<tr><td><code>KEY `fk_guarantee_tender_customer` (`tender_id`,`customer_id`)</code></td></tr>
<tr><td><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td><code>KEY `fk_bank_guarantees_archived_by` (`archived_by`)</code></td></tr>
<tr><td><code>KEY `fk_bank_guarantees_created_by` (`created_by`)</code></td></tr>
<tr><td><code>KEY `fk_bank_guarantees_updated_by` (`updated_by`)</code></td></tr>
<tr><td><code>KEY `idx_dashboard_date` (`srok_okonchaniya`)</code></td></tr>
<tr><td><code>KEY `fk_guarantee_contract_customer` (`contract_id`,`customer_id`)</code></td></tr>
<tr><td><code>CONSTRAINT `bank_guarantees_customers_id_fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td><code>CONSTRAINT `bank_guarantees_tenders_id_fk_r` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td><code>CONSTRAINT `fk_bank_guarantees_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_bank_guarantees_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_bank_guarantees_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_guarantee_contract` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_guarantee_contract_customer` FOREIGN KEY (`contract_id`, `customer_id`) REFERENCES `contracts` (`id`, `customer_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_guarantee_tender_customer` FOREIGN KEY (`tender_id`, `customer_id`) REFERENCES `tenders` (`id`, `customers_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `chk_guarantee_cost` CHECK (((`razmer_garantii` &gt;= 0) and (`stoimost_garantii` &gt;= 0)))</code></td></tr>
<tr><td><code>CONSTRAINT `chk_guarantee_dates` CHECK ((`srok_okonchaniya` &gt;= `data_vidachi`))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>commercial_offers</code> · 18 столбцов</strong></summary>

Предложения, сроки, результат, документы и необязательный тендер

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td><code>tema_predlozheniya</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ТЕМА КОММЕРЧЕСКОГО ПРЕДЛОЖЕНИЯ&#x27;</code></td></tr>
<tr><td><code>tip_predlozheniya</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ТИП КОММЕРЧЕСКОГО ПРЕДЛОЖЕНИЯ&#x27;</code></td></tr>
<tr><td><code>data_otpravki</code></td><td><code>date DEFAULT NULL COMMENT &#x27;ДАТА ОТПРАВКИ ПРЕДЛОЖЕНИЯ&#x27;</code></td></tr>
<tr><td><code>data_otveta</code></td><td><code>date DEFAULT NULL COMMENT &#x27;ДАТА ОТВЕТА&#x27;</code></td></tr>
<tr><td><code>rezultat</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;РЕЗУЛЬТАТ&#x27;</code></td></tr>
<tr><td><code>dokumenty</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>primechanie</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td><code>customer_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>record_state</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>archived_at</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>archived_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>created_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>tender_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `uq_offers_customer_link` (`id`,`customer_id`)</code></td></tr>
<tr><td><code>KEY `commercial_offers_commercial_offers__fk` (`customer_id`)</code></td></tr>
<tr><td><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td><code>KEY `fk_commercial_offers_archived_by` (`archived_by`)</code></td></tr>
<tr><td><code>KEY `fk_commercial_offers_created_by` (`created_by`)</code></td></tr>
<tr><td><code>KEY `fk_commercial_offers_updated_by` (`updated_by`)</code></td></tr>
<tr><td><code>KEY `idx_dashboard_date` (`data_otpravki`)</code></td></tr>
<tr><td><code>KEY `fk_offer_tender_customer` (`tender_id`,`customer_id`)</code></td></tr>
<tr><td><code>CONSTRAINT `commercial_offers_commercial_offers__fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td><code>CONSTRAINT `fk_commercial_offers_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_commercial_offers_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_commercial_offers_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_offer_tender` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_offer_tender_customer` FOREIGN KEY (`tender_id`, `customer_id`) REFERENCES `tenders` (`id`, `customers_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `chk_offer_dates` CHECK (((`data_otveta` is null) or (`data_otpravki` is null) or (`data_otveta` &gt;= `data_otpravki`)))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>contracts</code> · 20 столбцов</strong></summary>

Договоры, период действия, стоимость, заказчик, предложение и тендер

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td><code>predmet_dogovora</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ПРЕДМЕТ ДОГОВОРА&#x27;</code></td></tr>
<tr><td><code>nomer_dogovora</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;НОМЕР ДОГОВОРА&#x27;</code></td></tr>
<tr><td><code>data_nachala</code></td><td><code>date DEFAULT NULL COMMENT &#x27;ДАТА НАЧАЛА ДОГОВОРА&#x27;</code></td></tr>
<tr><td><code>data_okonchaniya</code></td><td><code>date DEFAULT NULL COMMENT &#x27;ДАТА ОКОНЧАНИЯ ДОГОВОРА&#x27;</code></td></tr>
<tr><td><code>avtoprodlenie_dogovora</code></td><td><code>enum(&#x27;ДА&#x27;,&#x27;НЕТ&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>stoimost_dogovora</code></td><td><code>decimal(20,2) DEFAULT NULL COMMENT &#x27;СТОИМОСТЬ ДОГОВОРА&#x27;</code></td></tr>
<tr><td><code>dokumenty</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>primechanie</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td><code>customer_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>record_state</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>archived_at</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>archived_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>created_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>tender_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>commercial_offer_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `uq_contract_customer_link` (`id`,`customer_id`)</code></td></tr>
<tr><td><code>KEY `contract_customers_id_fk` (`customer_id`)</code></td></tr>
<tr><td><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td><code>KEY `fk_contracts_archived_by` (`archived_by`)</code></td></tr>
<tr><td><code>KEY `fk_contracts_created_by` (`created_by`)</code></td></tr>
<tr><td><code>KEY `fk_contracts_updated_by` (`updated_by`)</code></td></tr>
<tr><td><code>KEY `idx_dashboard_date` (`data_okonchaniya`)</code></td></tr>
<tr><td><code>KEY `fk_contract_tender_customer` (`tender_id`,`customer_id`)</code></td></tr>
<tr><td><code>KEY `fk_contract_offer_customer` (`commercial_offer_id`,`customer_id`)</code></td></tr>
<tr><td><code>CONSTRAINT `contract_customers_id_fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td><code>CONSTRAINT `fk_contract_offer` FOREIGN KEY (`commercial_offer_id`) REFERENCES `commercial_offers` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_contract_offer_customer` FOREIGN KEY (`commercial_offer_id`, `customer_id`) REFERENCES `commercial_offers` (`id`, `customer_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_contract_tender` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_contract_tender_customer` FOREIGN KEY (`tender_id`, `customer_id`) REFERENCES `tenders` (`id`, `customers_id`) ON DELETE RESTRICT ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_contracts_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_contracts_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_contracts_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `chk_contract_cost` CHECK ((`stoimost_dogovora` &gt;= 0))</code></td></tr>
<tr><td><code>CONSTRAINT `chk_contract_dates` CHECK ((`data_okonchaniya` &gt;= `data_nachala`))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>customers</code> · 21 столбцов</strong></summary>

Организации и российские/иностранные/неизвестные реквизиты

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td><code>polnoe_naimenovanie</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ПОЛНОЕ НАИМЕНОВАНИЕ&#x27;</code></td></tr>
<tr><td><code>inn</code></td><td><code>varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ИНН&#x27;</code></td></tr>
<tr><td><code>ogrn</code></td><td><code>varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ОГРН&#x27;</code></td></tr>
<tr><td><code>yuridicheskiy_adres</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ЮРИДИЧЕСКИЙ АДРЕС&#x27;</code></td></tr>
<tr><td><code>fio_rukovoditelya</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ФИО РУКОВОДИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>dolzhnost</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ДОЛЖНОСТЬ&#x27;</code></td></tr>
<tr><td><code>telefon</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Телефон&#x27;</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Email&#x27;</code></td></tr>
<tr><td><code>primechanie</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;Примечание&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>record_state</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>archived_at</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>archived_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>created_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>identifier_mode</code></td><td><code>enum(&#x27;ru&#x27;,&#x27;unknown&#x27;,&#x27;foreign&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;ru&#x27;</code></td></tr>
<tr><td><code>country_code</code></td><td><code>char(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>foreign_registration_number</code></td><td><code>varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `unique_ogrn` (`ogrn`)</code></td></tr>
<tr><td><code>UNIQUE KEY `unique_inn` (`inn`)</code></td></tr>
<tr><td><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td><code>KEY `fk_customers_archived_by` (`archived_by`)</code></td></tr>
<tr><td><code>KEY `fk_customers_created_by` (`created_by`)</code></td></tr>
<tr><td><code>KEY `fk_customers_updated_by` (`updated_by`)</code></td></tr>
<tr><td><code>KEY `idx_dashboard_date` (`created_at`)</code></td></tr>
<tr><td><code>CONSTRAINT `fk_customers_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_customers_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_customers_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_rezultat</code> · 7 столбцов</strong></summary>

Результаты, устойчивые коды и признак завершения

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>sort_order</code></td><td><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>is_terminal</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>semantic_code</code></td><td><code>varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `name` (`name`)</code></td></tr>
<tr><td><code>UNIQUE KEY `uq_semantic_code` (`semantic_code`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_sposob_opredeleniya</code> · 5 столбцов</strong></summary>

Способы определения победителя

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>sort_order</code></td><td><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `name` (`name`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_status_zayavki</code> · 7 столбцов</strong></summary>

Статусы заявки, устойчивые коды и признак завершения

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>sort_order</code></td><td><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>is_terminal</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>semantic_code</code></td><td><code>varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `name` (`name`)</code></td></tr>
<tr><td><code>UNIQUE KEY `uq_semantic_code` (`semantic_code`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>dict_tip_zakupki</code> · 5 столбцов</strong></summary>

Виды закупок

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>sort_order</code></td><td><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `name` (`name`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>executors</code> · 17 столбцов</strong></summary>

Профили сотрудников; отдельны от учётных записей

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>login_ispolnitelya</code></td><td><code>varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ЛОГИН ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>parol_ispolnitelya</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ПАРОЛЬ ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>fio_ispolnitelya</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ФИО ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>dolzhnost_ispolnitelya</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ДОЛЖНОСТЬ ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>telefon</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ТЕЛЕФОН ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;EMAIL ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;Работает&#x27;,&#x27;Не работает&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>primechanie</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>record_state</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>archived_at</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>archived_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>created_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `unique_email` (`email`)</code></td></tr>
<tr><td><code>UNIQUE KEY `unique_login` (`login_ispolnitelya`)</code></td></tr>
<tr><td><code>KEY `idx_status` (`status`)</code></td></tr>
<tr><td><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td><code>KEY `fk_executors_archived_by` (`archived_by`)</code></td></tr>
<tr><td><code>KEY `fk_executors_created_by` (`created_by`)</code></td></tr>
<tr><td><code>KEY `fk_executors_updated_by` (`updated_by`)</code></td></tr>
<tr><td><code>KEY `idx_dashboard_date` (`created_at`)</code></td></tr>
<tr><td><code>CONSTRAINT `fk_executors_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_executors_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_executors_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>responsible_persons</code> · 15 столбцов</strong></summary>

Контактные лица и связь с организацией

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ЗАПИСИ&#x27;</code></td></tr>
<tr><td><code>fio_otvetstvennogo</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ФИО ОТВЕТСТВЕННОГО&#x27;</code></td></tr>
<tr><td><code>dolzhnost</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;ДОЛЖНОСТЬ&#x27;</code></td></tr>
<tr><td><code>telefon</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Телефон&#x27;</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;Email&#x27;</code></td></tr>
<tr><td><code>primechanie</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;Примечание&#x27;</code></td></tr>
<tr><td><code>customer_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>record_state</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>archived_at</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>archived_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>created_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>KEY `responsible_persons_customers_id_fk` (`customer_id`)</code></td></tr>
<tr><td><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td><code>KEY `fk_responsible_persons_archived_by` (`archived_by`)</code></td></tr>
<tr><td><code>KEY `fk_responsible_persons_created_by` (`created_by`)</code></td></tr>
<tr><td><code>KEY `fk_responsible_persons_updated_by` (`updated_by`)</code></td></tr>
<tr><td><code>CONSTRAINT `fk_responsible_persons_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_responsible_persons_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_responsible_persons_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `responsible_persons_customers_id_fk_r` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>seo_settings</code> · 8 столбцов</strong></summary>

Заголовки и метаданные страниц

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>page_key</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>page_title</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>meta_description</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>meta_keywords</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>h1_heading</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `page_key` (`page_key`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>tenders</code> · 32 столбцов</strong></summary>

Процедуры закупок, сроки, результаты и три группы документов

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT COMMENT &#x27;ID ТЕНДЕРА&#x27;</code></td></tr>
<tr><td><code>executors_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID ИСПОЛНИТЕЛЯ&#x27;</code></td></tr>
<tr><td><code>tekhnicheskaya_dokumentatsiya</code></td><td><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ТЕХНИЧЕСКАЯ ДОКУМЕНТАЦИЯ&#x27;</code></td></tr>
<tr><td><code>nomer_procedury</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT &#x27;НОМЕР ПРОЦЕДУРЫ&#x27;</code></td></tr>
<tr><td><code>obekt_zakupki</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;ОБЪЕКТ ЗАКУПКИ&#x27;</code></td></tr>
<tr><td><code>nachalnaya_cena_kontrakta</code></td><td><code>decimal(12,2) DEFAULT NULL COMMENT &#x27;НАЧАЛЬНАЯ ЦЕНА КОНТРАКТА&#x27;</code></td></tr>
<tr><td><code>tip_zakupki</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>status_zayavki</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>rezultat</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>sposob_opredeleniya_pobeditelya</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>data_okonchaniya_podachi_zayavok</code></td><td><code>datetime DEFAULT NULL COMMENT &#x27;ДАТА ОКОНЧАНИЯ ПОДАЧИ ЗАЯВКИ&#x27;</code></td></tr>
<tr><td><code>data_provedeniya_procedury_predlozheniy</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>data_podvedeniya_itogov</code></td><td><code>date DEFAULT NULL COMMENT &#x27;ДАТА ПОДВЕДЕНИЯ ИТОГОВ&#x27;</code></td></tr>
<tr><td><code>razmer_obespecheniya_zayavki</code></td><td><code>decimal(12,2) DEFAULT NULL COMMENT &#x27;РАЗМЕР ОБЕСПЕЧЕНИЯ ЗАЯВКИ&#x27;</code></td></tr>
<tr><td><code>razmer_obespecheniya_kontrakta</code></td><td><code>decimal(12,2) DEFAULT NULL COMMENT &#x27;РАЗМЕР ОБЕСПЕЧЕНИЯ КОНТРАКТА&#x27;</code></td></tr>
<tr><td><code>torgovaya_ploshchadka_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>ssylka_na_istochnik</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ССЫЛКА НА ИСТОЧНИК&#x27;</code></td></tr>
<tr><td><code>dokumenty_podachi</code></td><td><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ДОКУМЕНТЫ ДЛЯ ПОДАЧИ&#x27;</code></td></tr>
<tr><td><code>protokoly_podvedeniya_itogov</code></td><td><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>customers_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID ЗАКАЗЧИКА&#x27;</code></td></tr>
<tr><td><code>primechanie</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;ПРИМЕЧАНИЕ&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>record_state</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;active&#x27;) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>archived_at</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>archived_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>created_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>award_price</code></td><td><code>decimal(20,2) DEFAULT NULL</code></td></tr>
<tr><td><code>winner_name</code></td><td><code>varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>actual_result_date</code></td><td><code>date DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `unique_nomer_procedury` (`nomer_procedury`)</code></td></tr>
<tr><td><code>UNIQUE KEY `uq_tenders_customer_link` (`id`,`customers_id`)</code></td></tr>
<tr><td><code>KEY `tenders_customers_id_fk` (`customers_id`)</code></td></tr>
<tr><td><code>KEY `tenders_executors_id_fk` (`executors_id`)</code></td></tr>
<tr><td><code>KEY `idx_status_zayavki` (`status_zayavki`)</code></td></tr>
<tr><td><code>KEY `idx_data_okonchaniya_podachi` (`data_okonchaniya_podachi_zayavok`)</code></td></tr>
<tr><td><code>KEY `fk_tenders_trade_platform` (`torgovaya_ploshchadka_id`)</code></td></tr>
<tr><td><code>KEY `idx_record_visibility` (`archived_at`,`record_state`,`id`)</code></td></tr>
<tr><td><code>KEY `fk_tenders_archived_by` (`archived_by`)</code></td></tr>
<tr><td><code>KEY `fk_tenders_created_by` (`created_by`)</code></td></tr>
<tr><td><code>KEY `fk_tenders_updated_by` (`updated_by`)</code></td></tr>
<tr><td><code>CONSTRAINT `fk_tenders_archived_by` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_tenders_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `fk_tenders_trade_platform` FOREIGN KEY (`torgovaya_ploshchadka_id`) REFERENCES `trade_platforms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE</code></td></tr>
<tr><td><code>CONSTRAINT `fk_tenders_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT</code></td></tr>
<tr><td><code>CONSTRAINT `tenders_customers_id_fk_r` FOREIGN KEY (`customers_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td><code>CONSTRAINT `tenders_executors_id_fk_r` FOREIGN KEY (`executors_id`) REFERENCES `executors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE</code></td></tr>
<tr><td><code>CONSTRAINT `chk_tender_cost` CHECK (((`nachalnaya_cena_kontrakta` &gt;= 0) and (`razmer_obespecheniya_zayavki` &gt;= 0) and (`razmer_obespecheniya_kontrakta` &gt;= 0)))</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>trade_platforms</code> · 5 столбцов</strong></summary>

Справочник торговых площадок

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>sort_order</code></td><td><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 <code>users</code> · 28 столбцов</strong></summary>

Учётные записи, хеши паролей, роли и права действий

<table width="100%">
<thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Точное определение SQL</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>executor_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>username</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>password</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>role</code></td><td><code>enum(&#x27;Администратор&#x27;,&#x27;Руководитель&#x27;,&#x27;Пользователь&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT &#x27;Пользователь&#x27;</code></td></tr>
<tr><td><code>access_tenders</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_customers</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_executors</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_contracts</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_bank_guarantees</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_commercial_offers</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>access_tenders_write</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_tenders_delete</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_customers_write</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_customers_delete</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_executors_write</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_executors_delete</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_contracts_write</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_contracts_delete</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_bank_guarantees_write</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_bank_guarantees_delete</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_commercial_offers_write</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>access_commercial_offers_delete</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>is_read_only</code></td><td><code>tinyint(1) NOT NULL DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>revision</code></td><td><code>bigint unsigned NOT NULL DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="1000">Ключи и ограничения</th></tr></thead>
<tbody>
<tr><td><code>PRIMARY KEY (`id`)</code></td></tr>
<tr><td><code>UNIQUE KEY `username` (`username`)</code></td></tr>
<tr><td><code>UNIQUE KEY `uq_users_executor` (`executor_id`)</code></td></tr>
<tr><td><code>KEY `executor_id` (`executor_id`)</code></td></tr>
<tr><td><code>KEY `is_active` (`is_active`)</code></td></tr>
<tr><td><code>KEY `role` (`role`)</code></td></tr>
<tr><td><code>CONSTRAINT `users_ibfk_1` FOREIGN KEY (`executor_id`) REFERENCES `executors` (`id`) ON DELETE SET NULL</code></td></tr>
</tbody>
</table>

</details>

[К README](../README.md#database) · [Индекс документации](INDEX.md)
