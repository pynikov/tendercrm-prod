# Структура TenderCRM 0.4.0

В таблице перечислены все каталоги репозитория и корень. Прямые количества учитывают только файлы и папки непосредственно в указанном каталоге. На схеме и в машинном реестре приведены рекурсивные количества по всему поддереву.

<p><strong>Файлы: 436 · Каталоги: 35 · Строки с корнем: 36.</strong></p>

Версия 0.4.0 · Ветка `main`.

[Назначение каждого файла](FILE_CATALOG.md) · [Полный машинный реестр](REPOSITORY_INVENTORY.json) · [К README](../README.md#structure)

<table width="100%"><thead><tr><th align="left" width="300">Каталог</th><th align="left" width="560">Назначение</th><th align="left" width="80">Файлы напрямую</th><th align="left" width="80">Папки напрямую</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>.</code></td><td align="left" valign="top">Корневые страницы, общая настройка, установка и документы выпуска.</td><td align="right" valign="top">44</td><td align="right" valign="top">21</td></tr>
<tr><td align="left" valign="top"><code>.github/</code></td><td align="left" valign="top">Автоматические проверки репозитория на GitHub.</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>.github/workflows/</code></td><td align="left" valign="top">Сценарии CI: PHP, базы данных, браузер, документация и сборка.</td><td align="right" valign="top">3</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>app/</code></td><td align="left" valign="top">Общие компоненты приложения: доступ, данные, история, установка и представление.</td><td align="right" valign="top">18</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>assets/</code></td><td align="left" valign="top">Локальные стили и браузерные сценарии приложения.</td><td align="right" valign="top">20</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>assets/docs/</code></td><td align="left" valign="top">Векторные схемы и фирменный знак для документации.</td><td align="right" valign="top">6</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>assets/docs/technology-logos/</code></td><td align="left" valign="top">Оригинальные логотипы технологий, лицензия и источники.</td><td align="right" valign="top">15</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>bank_guarantees/</code></td><td align="left" valign="top">Раздел «Банковские гарантии»: реестр, формы, карточка, печать и архивирование.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>bin/</code></td><td align="left" valign="top">Инструменты установки, миграции, инвентаризации и сборки выпуска.</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>commercial_offers/</code></td><td align="left" valign="top">Раздел «Коммерческие предложения»: реестр, формы, карточка, печать и архивирование.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>contracts/</code></td><td align="left" valign="top">Раздел «Договоры»: реестр, формы, карточка, печать и архивирование.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>customers/</code></td><td align="left" valign="top">Раздел «Заказчики»: реестр, формы, карточка, печать и архивирование.</td><td align="right" valign="top">7</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>database/</code></td><td align="left" valign="top">Начальная структура базы данных без рабочих записей.</td><td align="right" valign="top">1</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>database/migrations/</code></td><td align="left" valign="top">Контролируемое обновление структуры существующей базы.</td><td align="right" valign="top">1</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>deploy/</code></td><td align="left" valign="top">Примеры веб-сервера, PHP-FPM и эксплуатационного монитора.</td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>docs/</code></td><td align="left" valign="top">Руководства пользователя и сопровождающего, каталоги файлов и устройства приложения.</td><td align="right" valign="top">29</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/</code></td><td align="left" valign="top">Локальные ресурсы документации.</td><td align="right" valign="top">2</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/menu/</code></td><td align="left" valign="top">Локальные кнопки единого меню разделов README.</td><td align="right" valign="top">32</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/wdsr/</code></td><td align="left" valign="top">Значки социальных ссылок, источники и лицензия CC0.</td><td align="right" valign="top">9</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>executors/</code></td><td align="left" valign="top">Раздел «Сотрудники»: реестр, формы, карточка, печать и архивирование.</td><td align="right" valign="top">7</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>resources/</code></td><td align="left" valign="top">Открытый ключ и данные проверки подписи приложения.</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>responsible_persons/</code></td><td align="left" valign="top">Раздел «Ответственные заказчиков»: реестр, формы, карточка, печать и архивирование.</td><td align="right" valign="top">7</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>screenshots/</code></td><td align="left" valign="top">Снимки реального интерфейса, сгруппированные по версии.</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/</code></td><td align="left" valign="top">Галерея интерфейса для версии 0.4.0.</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/application/</code></td><td align="left" valign="top">Снимки реального рабочего пространства и реестров демонстрации.</td><td align="right" valign="top">12</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/application/catalog/</code></td><td align="left" valign="top">Дополнительные экраны форм, карточек и печати рабочей демонстрации.</td><td align="right" valign="top">29</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>screenshots/0.4.0/installer/</code></td><td align="left" valign="top">Снимки шести шагов мастера установки на широком и узком экране.</td><td align="right" valign="top">13</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>settings/</code></td><td align="left" valign="top">Содержимое восьми вкладок настроек и их обработчики.</td><td align="right" valign="top">14</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>tenders/</code></td><td align="left" valign="top">Раздел «Тендеры»: реестр, формы, карточка, печать и архивирование.</td><td align="right" valign="top">9</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>tests/</code></td><td align="left" valign="top">Проверки безопасности, бизнес-правил, установки, интерфейса и выпуска.</td><td align="right" valign="top">55</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><code>tests/e2e/</code></td><td align="left" valign="top">Браузерные проверки HTTP-операций на изолированном стенде.</td><td align="right" valign="top">25</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>themes/</code></td><td align="left" valign="top">Два варианта оформления рабочих страниц.</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top"><code>themes/default/</code></td><td align="left" valign="top">Классическая тема: стили общих страниц и отдельных реестров.</td><td align="right" valign="top">16</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>themes/minimal/</code></td><td align="left" valign="top">Минимальная тема: стили общих страниц и отдельных реестров.</td><td align="right" valign="top">16</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>tools/</code></td><td align="left" valign="top">Инструменты контроля оформления и безопасной публикации.</td><td align="right" valign="top">2</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><code>users/</code></td><td align="left" valign="top">Формы и операции управления учётными записями.</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td></tr>
</tbody></table>

Рабочая БД, конфигурация с паролями, закрытый ключ подписи, пользовательские документы, резервные копии, логи, кеши и установленные зависимости в репозиторий не входят. Архив для хостинга содержит только файлы, необходимые для установки и работы приложения.

SHA-256 и размер самих REPOSITORY_INVENTORY.json и RELEASE-MANIFEST.json равны null: эти два файла входят в количества, но исключены из самоссылочных контрольных сумм.
