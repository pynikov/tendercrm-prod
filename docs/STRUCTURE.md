# Структура TenderCRM 0.4.0

В таблице перечислены все каталоги репозитория и корень. Прямые количества учитывают только файлы и папки непосредственно в указанном каталоге. На схеме и в машинном реестре приведены рекурсивные количества по всему поддереву.

<p><strong>Файлы: 436 · Каталоги: 35 · Строки с корнем: 36.</strong></p>

Версия 0.4.0 · Ветка `main`.

[Назначение каждого файла](FILE_CATALOG.md) · [Полный машинный реестр](REPOSITORY_INVENTORY.json) · [К README](../README.md#structure)

<table width="100%"><thead><tr><th align="left" width="300">Каталог</th><th align="left" width="560">Назначение</th><th align="left" width="80">Файлы напрямую</th><th align="left" width="80">Папки напрямую</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>.</code></td><td align="left" valign="top">Корневые страницы, общая настройка, устано&shy;вка и докуме&shy;нты выпуска.</td><td align="right" valign="top">44</td><td align="right" valign="top">21</td></tr>
<tr><td align="left" valign="top"><code>.github/</code></td><td align="left" valign="top">Автома&shy;тиче&shy;ские проверки репози&shy;тория на GitHub.</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>.github/workflows/</code></td><td align="left" valign="top">Сценарии CI: PHP, базы данных, браузер, докуме&shy;нтация и сборка.</td><td align="right" valign="top">3</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>app/</code></td><td align="left" valign="top">Общие компо&shy;ненты прило&shy;жения: доступ, данные, история, устано&shy;вка и пре&shy;дста&shy;вление.</td><td align="right" valign="top">18</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>assets/</code></td><td align="left" valign="top">Лока&shy;льные стили и браузе&shy;рные сценарии прило&shy;жения.</td><td align="right" valign="top">20</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>assets/docs/</code></td><td align="left" valign="top">Векто&shy;рные схемы и фирме&shy;нный знак для докуме&shy;нтации.</td><td align="right" valign="top">6</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>assets/docs/technology-logos/</code></td><td align="left" valign="top">Ориги&shy;нальные логотипы техно&shy;логий, лицензия и исто&shy;чники.</td><td align="right" valign="top">15</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>bank_guarantees/</code></td><td align="left" valign="top">Раздел «Банко&shy;вские гарантии»: реестр, формы, карточка, печать и архиви&shy;рование.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>bin/</code></td><td align="left" valign="top">Инстру&shy;менты устано&shy;вки, миграции, инве&shy;нтари&shy;зации и сборки выпуска.</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>commercial_offers/</code></td><td align="left" valign="top">Раздел «Комме&shy;рческие предло&shy;жения»: реестр, формы, карточка, печать и архиви&shy;рование.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>contracts/</code></td><td align="left" valign="top">Раздел «Договоры»: реестр, формы, карточка, печать и архиви&shy;рование.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>customers/</code></td><td align="left" valign="top">Раздел «Зака&shy;зчики»: реестр, формы, карточка, печать и архиви&shy;рование.</td><td align="right" valign="top">7</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>database/</code></td><td align="left" valign="top">Нача&shy;льная стру&shy;ктура базы данных без рабочих записей.</td><td align="right" valign="top">1</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>database/migrations/</code></td><td align="left" valign="top">Контро&shy;лируе&shy;мое обно&shy;вление стру&shy;ктуры суще&shy;ствую&shy;щей базы.</td><td align="right" valign="top">1</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>deploy/</code></td><td align="left" valign="top">Примеры веб-сервера, PHP-FPM и эксплуатационного монитора.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>docs/</code></td><td align="left" valign="top">Руково&shy;дства пользо&shy;вателя и сопро&shy;вождаю&shy;щего, каталоги файлов и устройства прило&shy;жения.</td><td align="right" valign="top">29</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/</code></td><td align="left" valign="top">Лока&shy;льные ресурсы докуме&shy;нтации.</td><td align="right" valign="top">2</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/menu/</code></td><td align="left" valign="top">Лока&shy;льные кнопки единого меню разделов README.</td><td align="right" valign="top">32</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/wdsr/</code></td><td align="left" valign="top">Значки социа&shy;льных ссылок, исто&shy;чники и лицензия CC0.</td><td align="right" valign="top">9</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>executors/</code></td><td align="left" valign="top">Раздел «Сотру&shy;дники»: реестр, формы, карточка, печать и архиви&shy;рование.</td><td align="right" valign="top">7</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>resources/</code></td><td align="left" valign="top">Открытый ключ и данные проверки подписи прило&shy;жения.</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>responsible_persons/</code></td><td align="left" valign="top">Раздел «Отве&shy;тстве&shy;нные зака&shy;зчиков»: реестр, формы, карточка, печать и архиви&shy;рование.</td><td align="right" valign="top">7</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>screenshots/</code></td><td align="left" valign="top">Снимки реа&shy;льного инте&shy;рфейса, сгру&shy;ппиро&shy;ванные по версии.</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/</code></td><td align="left" valign="top">Галерея инте&shy;рфейса для версии 0.4.0.</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/application/</code></td><td align="left" valign="top">Снимки реа&shy;льного рабочего про&shy;стра&shy;нства и реестров демо&shy;нстра&shy;ции.</td><td align="right" valign="top">12</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/application/catalog/</code></td><td align="left" valign="top">Допо&shy;лните&shy;льные экраны форм, карточек и печати рабочей демо&shy;нстра&shy;ции.</td><td align="right" valign="top">29</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/installer/</code></td><td align="left" valign="top">Снимки шести шагов мастера устано&shy;вки на широком и узком экране.</td><td align="right" valign="top">13</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>settings/</code></td><td align="left" valign="top">Соде&shy;ржимое восьми вкладок настроек и их обрабо&shy;тчики.</td><td align="right" valign="top">14</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>tenders/</code></td><td align="left" valign="top">Раздел «Тендеры»: реестр, формы, карточка, печать и архиви&shy;рование.</td><td align="right" valign="top">9</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>tests/</code></td><td align="left" valign="top">Проверки безопа&shy;сности, бизнес-правил, устано&shy;вки, инте&shy;рфейса и выпуска.</td><td align="right" valign="top">55</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>tests/e2e/</code></td><td align="left" valign="top">Браузе&shy;рные проверки HTTP-операций на изоли&shy;рова&shy;нном стенде.</td><td align="right" valign="top">25</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>themes/</code></td><td align="left" valign="top">Два варианта офо&shy;рмления рабочих страниц.</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top"><code>themes/default/</code></td><td align="left" valign="top">Класси&shy;ческая тема: стили общих страниц и отде&shy;льных реестров.</td><td align="right" valign="top">16</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>themes/minimal/</code></td><td align="left" valign="top">Минима&shy;льная тема: стили общих страниц и отде&shy;льных реестров.</td><td align="right" valign="top">16</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>tools/</code></td><td align="left" valign="top">Инстру&shy;менты контроля офо&shy;рмления и безопа&shy;сной публи&shy;кации.</td><td align="right" valign="top">2</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>users/</code></td><td align="left" valign="top">Формы и операции упра&shy;вления учётными записями.</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td></tr>
</tbody></table>

Рабочая БД, конфигурация с паролями, закрытый ключ подписи, пользовательские документы, резервные копии, логи, кеши и установленные зависимости в репозиторий не входят. Архив для хостинга содержит только файлы, необходимые для установки и работы приложения.

SHA-256 и размер самих REPOSITORY_INVENTORY.json и RELEASE-MANIFEST.json равны null: эти два файла входят в количества, но исключены из самоссылочных контрольных сумм.
