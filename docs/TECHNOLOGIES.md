# 🧰 Технологии TenderCRM 0.4.0

<table width="100%">
<thead><tr><th align="left" width="250">Компонент</th><th align="left" width="450">Версия/требование</th><th align="left" width="300">Применение</th></tr></thead>
<tbody>
<tr><td>PHP</td><td>8.3+</td><td>Нативное серверное приложение, PHP-FPM/CLI; сторонний PHP framework и Composer зависимости отсутствуют</td></tr>
<tr><td>PDO / pdo_mysql</td><td>Расширение PHP</td><td>Подготовленные SQL-запросы, транзакции, MySQL/MariaDB</td></tr>
<tr><td>mbstring / fileinfo</td><td>Расширения PHP</td><td>Unicode, длина строк и проверка MIME</td></tr>
<tr><td>OpenSSL / DOM</td><td>Расширения PHP</td><td>Подписанный реестр файлов выпуска и проверка HTML атрибуции</td></tr>
<tr><td>session / json / hash / filter</td><td>Расширения PHP</td><td>Сессии, JSON, контрольные суммы и валидация</td></tr>
<tr><td>MySQL</td><td>8.0+</td><td>InnoDB, utf8mb4; чистая схема 16 таблиц</td></tr>
<tr><td>MariaDB</td><td>10.5+</td><td>Совместимый вариант; конкретные версии CI проверяются отдельно</td></tr>
<tr><td>HTML 5 / CSS3 / JavaScript</td><td>Без npm-зависимостей в рабочем приложении</td><td>Семантические формы, автономные темы, SVG-графики, прогрессивные улучшения</td></tr>
<tr><td>Nginx / Apache</td><td>По окружению</td><td>HTTPS, правила запрета доступа и передача только разрешённых PHP-обработчиков</td></tr>
<tr><td>Python</td><td>3, стандартная библиотека</td><td>Локальная программа наблюдения и часть проверочных сценариев; не требуется для обычных запросов приложения</td></tr>
<tr><td>Node.js</td><td>Для проверок; 22.12+ согласно зависимости axe</td><td>npm ci, Playwright/axe; не требуется приложению на хостинге</td></tr>
<tr><td>Playwright</td><td>Из package-lock.json</td><td>Браузерные тесты; Edge локально или Chromium в CI</td></tr>
<tr><td>Git / GitHub Actions</td><td>Инструменты разработки</td><td>Чистая история, проверка изменений и автоматические проверки; не встроенное развёртывание</td></tr>
</tbody>
</table>

## 🧰 Все закреплённые npm-пакеты

Это dev/test зависимости, включая транзитивные и условные пакеты, из package-lock.json. Они не поставляются в архив для хостинга как node_modules.

<table width="100%">
<thead><tr><th align="left" width="250">Пакет</th><th align="left" width="450">Точная версия</th><th align="left" width="300">Лицензия</th></tr></thead>
<tbody>
<tr><td><code>@axe-core/playwright</code></td><td><code>4.14.0</code></td><td>MPL-2.0</td></tr>
<tr><td><code>@playwright/test</code></td><td><code>1.64.1</code></td><td>Apache-2.0</td></tr>
<tr><td><code>axe-core</code></td><td><code>4.14.0</code></td><td>MPL-2.0</td></tr>
<tr><td><code>playwright</code></td><td><code>1.64.1</code></td><td>Apache-2.0</td></tr>
<tr><td><code>playwright-core</code></td><td><code>1.64.1</code></td><td>Apache-2.0</td></tr>
</tbody>
</table>

Никакого Bootstrap, Google Charts CDN, мобильного приложения, Composer vendor или API ЕИС в этом выпуске нет. Эксплуатационные версии PHP-FPM/СУБД не следует угадывать по машине разработчика. Диапазоны требований не равны результату теста каждой версии.

[К README](../README.md#technologies)
