# 🧰 Технологии TenderCRM 0.4.0

<table width="100%">
<thead><tr><th width="250" align="left">Компонент</th><th width="250" align="left">Версия/требование</th><th width="500" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">PHP</td><td align="left" valign="top" width="25%">8.3+</td><td align="left" valign="top" width="50%">Нативное сервер&shy;ное прило&shy;жение, PHP-FPM/CLI; сторон&shy;ний PHP framework и Composer зависи&shy;мости отсут&shy;ствуют</td></tr>
<tr><td align="left" valign="top" width="25%">PDO / pdo_mysql</td><td align="left" valign="top" width="25%">Расши&shy;рение PHP</td><td align="left" valign="top" width="50%">Подго&shy;товлен&shy;ные SQL-запросы, тран&shy;закции, MySQL/MariaDB</td></tr>
<tr><td align="left" valign="top" width="25%">mbstring / fileinfo</td><td align="left" valign="top" width="25%">Расши&shy;рения PHP</td><td align="left" valign="top" width="50%">Unicode, длина строк и проверка MIME</td></tr>
<tr><td align="left" valign="top" width="25%">OpenSSL / DOM</td><td align="left" valign="top" width="25%">Расши&shy;рения PHP</td><td align="left" valign="top" width="50%">Подпи&shy;санный реестр файлов выпуска и проверка HTML атрибу&shy;ции</td></tr>
<tr><td align="left" valign="top" width="25%">session / json / hash / filter</td><td align="left" valign="top" width="25%">Расши&shy;рения PHP</td><td align="left" valign="top" width="50%">Сессии, JSON, кон&shy;троль&shy;ные суммы и валида&shy;ция</td></tr>
<tr><td align="left" valign="top" width="25%">MySQL</td><td align="left" valign="top" width="25%">8.0.16+</td><td align="left" valign="top" width="50%">InnoDB, utf8mb4; чистая схема 16 таблиц</td></tr>
<tr><td align="left" valign="top" width="25%">MariaDB</td><td align="left" valign="top" width="25%">10.6+</td><td align="left" valign="top" width="50%">Совме&shy;стимый вариант; кон&shy;кретные версии CI прове&shy;ряются отдельно</td></tr>
<tr><td align="left" valign="top" width="25%">HTML 5 / CSS3 / JavaScript</td><td align="left" valign="top" width="25%">Без npm-зависи&shy;мостей в рабочем прило&shy;жении</td><td align="left" valign="top" width="50%">Семан&shy;тиче&shy;ские формы, авто&shy;номные темы, SVG-графики, про&shy;грес&shy;сивные улучше&shy;ния</td></tr>
<tr><td align="left" valign="top" width="25%">Nginx / Apache</td><td align="left" valign="top" width="25%">По окруже&shy;нию</td><td align="left" valign="top" width="50%">HTTPS, правила запрета доступа и передача только раз&shy;решён&shy;ных PHP-обра&shy;ботчи&shy;ков</td></tr>
<tr><td align="left" valign="top" width="25%">Python</td><td align="left" valign="top" width="25%">3, стан&shy;дартная библио&shy;тека</td><td align="left" valign="top" width="50%">Локаль&shy;ная про&shy;грамма наблю&shy;дения и часть прове&shy;рочных сцена&shy;риев; не требу&shy;ется для обычных запросов прило&shy;жения</td></tr>
<tr><td align="left" valign="top" width="25%">Node.js</td><td align="left" valign="top" width="25%">Для проверок; 22.12+ согласно зависи&shy;мости axe</td><td align="left" valign="top" width="50%">npm ci, Playwright/axe; не требу&shy;ется прило&shy;жению на хостинге</td></tr>
<tr><td align="left" valign="top" width="25%">Playwright</td><td align="left" valign="top" width="25%">Из package-lock.json</td><td align="left" valign="top" width="50%">Брау&shy;зерные тесты; Edge локально или Chromium в CI</td></tr>
<tr><td align="left" valign="top" width="25%">Git / GitHub Actions</td><td align="left" valign="top" width="25%">Инстру&shy;менты разра&shy;ботки</td><td align="left" valign="top" width="50%">Чистая история, проверка измене&shy;ний и автома&shy;тиче&shy;ские проверки; не встро&shy;енное развёр&shy;тывание</td></tr>
</tbody>
</table>

## 🧰 Все закреплённые npm-пакеты

Это зависимости инструментов разработки и тестирования из `package-lock.json`, включая косвенные и условные пакеты. Они устанавливаются командой `npm ci` на стенде разработчика; рабочему хостингу каталог `node_modules` не нужен.

<table width="100%">
<thead><tr><th width="250" align="left">Пакет</th><th width="250" align="left">Точная версия</th><th width="500" align="left">Лицензия</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>@axe-core/playwright</code></td><td align="right" valign="top" width="25%"><code>4.14.0</code></td><td align="left" valign="top" width="50%">MPL-2.0</td></tr>
<tr><td align="left" valign="top" width="25%"><code>@playwright/test</code></td><td align="right" valign="top" width="25%"><code>1.64.1</code></td><td align="left" valign="top" width="50%">Apache-2.0</td></tr>
<tr><td align="left" valign="top" width="25%"><code>axe-core</code></td><td align="right" valign="top" width="25%"><code>4.14.0</code></td><td align="left" valign="top" width="50%">MPL-2.0</td></tr>
<tr><td align="left" valign="top" width="25%"><code>playwright</code></td><td align="right" valign="top" width="25%"><code>1.64.1</code></td><td align="left" valign="top" width="50%">Apache-2.0</td></tr>
<tr><td align="left" valign="top" width="25%"><code>playwright-core</code></td><td align="right" valign="top" width="25%"><code>1.64.1</code></td><td align="left" valign="top" width="50%">Apache-2.0</td></tr>
</tbody>
</table>

Приложение использует собственные стили и локальные ресурсы; установка Bootstrap, Composer и внешнего сервиса графиков не требуется. Версии PHP и СУБД рабочего сервера проверяйте в его конфигурации. Состав автоматической проверки совместимости приведён в [TESTING.md](TESTING.md).

[К README](../README.md#technologies)
