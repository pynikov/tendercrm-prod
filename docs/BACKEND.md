# 🔧 Серверная часть

Приложение обрабатывает страницы на PHP, хранит записи в MySQL/MariaDB и выдаёт документы из закрытого хранилища после проверки доступа. Браузерные улучшения не заменяют серверных правил. Ниже разделены обработка запроса, установка, обслуживание и отдельно настраиваемые задания сервера. Подробное назначение каждого общего компонента приведено в [SCRIPTS.md](SCRIPTS.md).

<table width="100%">
<thead><tr><th width="250" align="left">Компонент</th><th width="250" align="left">Запуск</th><th width="500" align="left">Результат</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><a href="../app/bootstrap.php">app/bootstrap.php</a></td><td align="left" valign="top" width="25%">Начало HTTP/CLI-запроса</td><td align="left" valign="top" width="50%">Подпись → конфи&shy;гурация → прива&shy;тное храни&shy;лище → сессия/заголо&shy;вки → PDO</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/security.php">app/security.php</a></td><td align="left" valign="top" width="25%">Каждый защищё&shy;нный запрос</td><td align="left" valign="top" width="50%">Сессия, роли/действия, CSRF, режимы чтения и демо&shy;нстра&shy;ции, разре&shy;шённые маршруты</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/business_mutations.php">business mutations.php</a></td><td align="left" valign="top" width="25%">Сохра&shy;нение/архив/восста&shy;новле&shy;ние</td><td align="left" valign="top" width="50%">Транза&shy;кции, версия записи, журнал измене&shy;ний и постоя&shy;нные пути вложений</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/business_workflow.php">business workflow.php</a></td><td align="left" valign="top" width="25%">Формы и серве&shy;рная проверка</td><td align="left" valign="top" width="50%">Черно&shy;вики, связа&shy;нные сделки, рекви&shy;зиты и аккаунт сотру&shy;дника</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/business_ui.php">app/business_ui.php</a></td><td align="left" valign="top" width="25%">Списки/карточки/печать</td><td align="left" valign="top" width="50%">Общие компо&shy;ненты, корре&shy;ктное отобра&shy;жение неизве&shy;стных значений, точные денежные строки</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/accounts.php">app/accounts.php</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор и профиль</td><td align="left" valign="top" width="50%">Роли, грану&shy;лярные права, пароли и защита после&shy;днего админи&shy;стра&shy;тора</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/audit.php">app/audit.php</a></td><td align="left" valign="top" width="25%">Внутри транза&shy;кции</td><td align="left" valign="top" width="50%">История версий и удаление секретов из данных журнала</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/maintenance.php">app/maintenance.php</a></td><td align="left" valign="top" width="25%">Настройки и копия</td><td align="left" valign="top" width="50%">Безопа&shy;сное обслу&shy;живание, SQL-снимок и блоки&shy;ровка операций</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../app/attribution.php">app/attribution.php</a></td><td align="left" valign="top" width="25%">До обраще&shy;ния к БД</td><td align="left" valign="top" width="50%">Лока&shy;льная подпись, обяза&shy;тельная атрибу&shy;ция и контроль ответа</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../bin/install.php">bin/install.php</a></td><td align="left" valign="top" width="25%">Кома&shy;ндная строка, JSON через станда&shy;ртный ввод</td><td align="left" valign="top" width="50%">Чистая пустая БД → схема, справо&shy;чники и первый админи&shy;стратор</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../bin/migrate.php">bin/migrate.php</a></td><td align="left" valign="top" width="25%">Кома&shy;ндная строка, вручную</td><td align="left" valign="top" width="50%">Аудит и повто&shy;ряемая стру&shy;ктурная миграция</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../deploy/monitor.py">deploy/monitor.py</a></td><td align="left" valign="top" width="25%">Кома&shy;ндная строка или systemd; конфи&shy;гурация JSON</td><td align="left" valign="top" width="50%">HTTPS/серти&shy;фикат/службы/диск/5xx/свежесть архива → лока&shy;льный статус и журнал</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../deploy/router.php">deploy/router.php</a></td><td align="left" valign="top" width="25%">Только лока&shy;льный сервер PHP</td><td align="left" valign="top" width="50%">Запреты доступа для файлов и служе&shy;бных катало&shy;гов</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../deploy/attribution-prepend.php.example">attribution prepend.php.example</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор PHP-FPM</td><td align="left" valign="top" width="50%">Внешняя проверка под контро&shy;лем админи&shy;стра&shy;тора сервера до запуска PHP-обрабо&shy;тчика; пример, не автома&shy;тиче&shy;ская устано&shy;вка</td></tr>
</tbody>
</table>

## 🔧 Расписание из репозитория

<table width="100%">
<thead><tr><th align="left" width="190">Механизм</th><th align="left" width="170">Время / выражение</th><th align="left" width="250">Задание</th><th align="left" width="390">Назначение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top">systemd timer</td><td align="left" valign="top">OnCalendar=*:0/5; RandomizedDelaySec=20; Persistent=true</td><td align="left" valign="top">tendercrm-monitor.service</td><td align="left" valign="top">Лока&shy;льный контроль каждые 5 минут с разбро&shy;сом до 20 секунд; пропу&shy;щенное событие дого&shy;няется при запуске</td></tr>
<tr><td align="left" valign="top">systemd service</td><td align="left" valign="top">Type=oneshot; TimeoutStartSec=60</td><td align="left" valign="top">python3 /usr/local/sbin/tendercrm-monitor --config /etc/tendercrm-monitor/config.json</td><td align="left" valign="top">Систе&shy;мные проверки и атома&shy;рная публи&shy;кация лока&shy;льного файла состоя&shy;ния JSON</td></tr>
<tr><td align="left" valign="top">Полное резе&shy;рвиро&shy;вание</td><td align="left" valign="top">Отде&shy;льная настройка владе&shy;льца</td><td align="left" valign="top">база SQL, код, закрытые докуме&shy;нты, секреты и серве&shy;рная конфи&shy;гурация</td><td align="left" valign="top">В репози&shy;тории нет утве&shy;рждё&shy;нного распи&shy;сания полного резе&shy;рвиро&shy;вания; пользо&shy;вате&shy;льская SQL-кнопка не полная резе&shy;рвная копия</td></tr>
</tbody>
</table>

OnCalendar интерпретируется в часовом поясе сервера: в файле таймера не указан отдельный часовой пояс. Приложение использует TENDERCRM_TIMEZONE (по умолчанию Europe/Moscow), а время событий журнала обрабатывается в UTC. После настройки включите таймер и проверьте действующее расписание командой `systemctl list-timers`.

Программа наблюдения не отправляет email/Telegram, не копирует архивы наружу и не планирует бизнес-напоминания. Требуются Python 3 и стандартная библиотека. SQL-операции интерфейса берут общую блокировку операций; сценарий полного внешнего резервирования должен удерживать исключительную блокировку. Встроенного автоматического уничтожения бизнес-архива нет.

[Все HTTP/JSON операции](ROUTES.md) · [Эксплуатация](OPERATIONS.md) · [К README](../README.md#backend)


[Все внутренние PHP-компоненты, JavaScript и проверочные сценарии](SCRIPTS.md). Проверочные инструменты запускает сопровождающий; задания по расписанию устанавливает администратор сервера.

[Параметры и успешные JSON-ответы браузерных обработчиков](BROWSER-JSON.md).


Сборка: `python bin/build-release.py --check` выполняет проверки исходников/установщика/подписи. Обычная сборка с `--output PATH` создаёт два воспроизводимых ZIP; `--write-manifest` отдельно обновляет корневой реестр файлов. После добавления файлов в Git и создания коммита используются `--verify-repository-manifest --verify-git-index`. Это инструмент сопровождающего, не шаг браузерной установки. Он не подписывает файлы, не публикует и не подключается к серверу.


## 🛠️ Установка, конфигурация и подготовка сервера

<table width="100%">
<thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Назначение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="../install.php"><code>install.php</code></a></td><td align="left" valign="top" width="67%">Вход в браузе&shy;рный мастер новой системы. Прове&shy;ряет подпи&shy;санный комплект до сессии и подклю&shy;чения к БД; после заве&shy;ршения постоя&shy;нно закрыт ответом 410.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../app/installer.php"><code>app/installer.php</code></a></td><td align="left" valign="top" width="67%">Общий порядок устано&shy;вки из браузера и кома&shy;ндной строки: требо&shy;вания, пустая база, схема, админи&shy;стратор и блоки&shy;ровка повтора. При части&shy;чном сбое не очищает чужую БД.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../app/install_storage.php">install storage.php</a></td><td align="left" valign="top" width="67%">Выбор папки и реальная HTTP-проверка закры&shy;тости файлов до записи параме&shy;тров подклю&shy;чения. Подде&shy;рживает внешний путь и защищё&shy;нную папку сайта.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../app/demo_seed.php"><code>app/demo_seed.php</code></a></td><td align="left" valign="top" width="67%">Необя&shy;зате&shy;льное учебное напо&shy;лнение новой базы. Создаёт вымы&shy;шленные данные и докуме&shy;нты, сохра&shy;няет выбра&shy;нного админи&shy;стра&shy;тора и выдаёт слу&shy;чайные пароли допо&shy;лните&shy;льных ролей один раз.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../deploy/nginx.conf.example"><code>nginx.conf.example</code></a></td><td align="left" valign="top" width="67%">Пример виртуа&shy;льного хоста Nginx: HTTPS, допу&shy;стимые PHP-адреса и запрет прямого доступа к служе&shy;бным катало&shy;гам. Админи&shy;стратор адапти&shy;рует его к своим путям и серти&shy;фикату.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../deploy/php-fpm.conf.example">php fpm.conf.example</a></td><td align="left" valign="top" width="67%">Пример отде&shy;льного пула PHP-FPM с пользо&shy;вателем прило&shy;жения и ограни&shy;чениями загрузок/испо&shy;лнения. Сам файл в репози&shy;тории не создаёт пул на сервере.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../.htaccess"><code>.htaccess</code></a> и <a href="../.user.ini"><code>.user.ini</code></a></td><td align="left" valign="top" width="67%">Правила Apache и параме&shy;тры PHP для обычного хостинга. Их копируют вместе со скрытыми файлами; Nginx не читает правила Apache.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../deploy/monitor-config.example.json">monitor config.example.json</a></td><td align="left" valign="top" width="67%">Образец конфи&shy;гурации програ&shy;ммы наблю&shy;дения без рабочих секретов. Указы&shy;вает, что прове&shy;рять и куда записы&shy;вать закрытый лока&shy;льный резу&shy;льтат.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../deploy/tendercrm-monitor.service">tendercrm monitor.service</a></td><td align="left" valign="top" width="67%">Разовый запуск програ&shy;ммы наблю&shy;дения службой systemd. Досту&shy;пность серти&shy;фиката, диска и служб прове&shy;ряется по согла&shy;сова&shy;нной конфи&shy;гурации.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../deploy/tendercrm-monitor.timer">tendercrm monitor.timer</a></td><td align="left" valign="top" width="67%">Распи&shy;сание запуска службы. Требует отде&shy;льной устано&shy;вки и включе&shy;ния админи&shy;страто&shy;ром; автома&shy;тиче&shy;ской отправки уведо&shy;млений не доба&shy;вляет.</td></tr>
</tbody></table>

Пользователь обычного хостинга проходит [браузерный мастер](INSTALL.md); ему не нужны Python, Node.js или сборка JavaScript. Утилиты `bin/`, тесты и примеры `deploy/` предназначены сопровождающему. Архив для хостинга содержит необходимые файлы приложения и инструкции запуска. Полный архив дополнительно включает инструменты разработки, тесты и подробную документацию.

## 🔗 Как проходит изменение записи

1. Общий запуск проверяет комплект файлов, конфигурацию, сессию и права.
2. Форма передаёт CSRF-токен и версию изменяемой записи.
3. Компонент предметной области проверяет значения, активные справочники и согласованность связей.
4. Операция сохранения удерживает нужные блокировки, проверяет версию и записывает изменение вместе с историей в одной транзакции.
5. После успеха браузер получает переход к разрешённой странице; при ошибке показаны поля, которые нужно исправить. Для JSON и документов сохраняется их собственный формат ответа.

Наблюдение не управляет стадиями закупки и не создаёт задачи сотрудникам. Встроенная кнопка резервирования создаёт SQL-копию; полный архив кода, документов и закрытой конфигурации организуется отдельно. Эти границы описаны в [эксплуатации](OPERATIONS.md).
