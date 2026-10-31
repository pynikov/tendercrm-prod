# Серверная часть

<table width="100%">
<thead><tr><th align="left">Компонент</th><th align="left">Запуск</th><th align="left">Результат</th></tr></thead>
<tbody>
<tr><td><a href="../app/bootstrap.php">app/bootstrap.php</a></td><td>Начало HTTP/CLI-запроса</td><td>Подпись → конфигурация → приватное хранилище → сессия/заголовки → PDO</td></tr>
<tr><td><a href="../app/security.php">app/security.php</a></td><td>Каждый защищённый запрос</td><td>Сессия, роли/действия, CSRF, режимы чтения и демонстрации, разрешённые маршруты</td></tr>
<tr><td><a href="../app/business_mutations.php">app/business_mutations.php</a></td><td>Сохранение/архив/восстановление</td><td>Транзакции, версия записи, журнал изменений и постоянные пути вложений</td></tr>
<tr><td><a href="../app/business_workflow.php">app/business_workflow.php</a></td><td>Формы и серверная проверка</td><td>Черновики, связанные сделки, реквизиты и аккаунт сотрудника</td></tr>
<tr><td><a href="../app/business_ui.php">app/business_ui.php</a></td><td>Списки/карточки/печать</td><td>Общие компоненты, NULL-safe значения, точные денежные строки</td></tr>
<tr><td><a href="../app/accounts.php">app/accounts.php</a></td><td>Администратор и профиль</td><td>Роли, гранулярные права, пароли и защита последнего администратора</td></tr>
<tr><td><a href="../app/audit.php">app/audit.php</a></td><td>Внутри транзакции</td><td>История версий и удаление секретов из данных журнала</td></tr>
<tr><td><a href="../app/maintenance.php">app/maintenance.php</a></td><td>Настройки и копия</td><td>Безопасное обслуживание, SQL-снимок и блокировка операций</td></tr>
<tr><td><a href="../app/attribution.php">app/attribution.php</a></td><td>До обращения к БД</td><td>Локальная подпись, обязательная атрибуция и контроль ответа</td></tr>
<tr><td><a href="../bin/install.php">bin/install.php</a></td><td>CLI, stdin JSON</td><td>Чистая пустая БД → схема, справочники и первый администратор</td></tr>
<tr><td><a href="../bin/migrate.php">bin/migrate.php</a></td><td>CLI, вручную</td><td>Аудит и повторяемая структурная миграция</td></tr>
<tr><td><a href="../deploy/monitor.py">deploy/monitor.py</a></td><td>CLI/systemd, JSON config</td><td>HTTPS/сертификат/службы/диск/5xx/свежесть архива → локальный статус и журнал</td></tr>
<tr><td><a href="../deploy/router.php">deploy/router.php</a></td><td>Только локальный PHP server</td><td>Deny правила для файлов и служебных каталогов</td></tr>
<tr><td><a href="../deploy/attribution-prepend.php.example">deploy/attribution-prepend.php.example</a></td><td>Администратор PHP-FPM</td><td>Внешняя проверка под контролем администратора сервера до запуска PHP-обработчика; пример, не автоматическая установка</td></tr>
</tbody>
</table>

## Расписание из репозитория

<table width="100%">
<thead><tr><th align="left">Механизм</th><th align="left">Время / выражение</th><th align="left">Задание</th><th align="left">Назначение</th></tr></thead>
<tbody>
<tr><td>systemd timer</td><td>OnCalendar=*:0/5; RandomizedDelaySec=20; Persistent=true</td><td>tendercrm-monitor.service</td><td>Локальный контроль каждые 5 минут с разбросом до 20 секунд; пропущенное событие догоняется при запуске</td></tr>
<tr><td>systemd service</td><td>Type=oneshot; TimeoutStartSec=60</td><td>python3 /usr/local/sbin/tendercrm-monitor --config /etc/tendercrm-monitor/config.json</td><td>Системные проверки и атомарная публикация локального status JSON</td></tr>
<tr><td>Полное резервирование</td><td>Отдельная настройка владельца</td><td>SQL + код + private files + секреты + серверная конфигурация</td><td>В репозитории нет утверждённого cron backup расписания; пользовательская SQL-кнопка не полный backup</td></tr>
</tbody>
</table>

OnCalendar интерпретируется в часовом поясе сервера: в unit не задан отдельный Timezone. Приложение использует TENDERCRM_TIMEZONE (по умолчанию Europe/Moscow), а journal timestamp хранится/обрабатывается как UTC. После установки проверьте реальное расписание через systemctl list-timers; наличие unit в Git не доказывает его запуск.

Monitor не отправляет email/Telegram, не копирует архивы наружу и не планирует бизнес-напоминания. Требуются Python 3 и стандартная библиотека. SQL-операции интерфейса берут общую блокировку операций; полный внешний backup должен удерживать исключительную блокировку. Встроенного автоматического уничтожения бизнес-архива нет.

[Все HTTP/JSON операции](ROUTES.md) · [Эксплуатация](OPERATIONS.md) · [К README](../README.md#backend)


[Все внутренние PHP-компоненты, браузерные JS и QA-скрипты](SCRIPTS.md). Они перечислены отдельно от запускаемых по расписанию сервисов; наличие файла не означает автозапуск.

[Параметры и успешные JSON-ответы браузерных обработчиков](BROWSER-JSON.md).


Сборка: `python bin/build-release.py --check` выполняет проверки исходников/установщика/подписи. Обычная сборка с `--output PATH` создаёт два воспроизводимых ZIP; `--write-manifest` отдельно обновляет корневой manifest. После stage/commit используются `--verify-repository-manifest --verify-git-index`. Это инструмент сопровождающего, не шаг браузерной установки. Он не подписывает файлы, не публикует и не подключается к серверу.
