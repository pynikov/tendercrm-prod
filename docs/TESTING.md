# Проверки TenderCRM 0.4.0

Все тесты с БД предназначены для отдельного локального стенда: `TENDERCRM_ENV=testing`, имя базы строго соответствует `^tendercrm_qa_[A-Za-z0-9_]+$`, сервер БД — loopback (`localhost`, `127.0.0.1` или `::1`), storage находится вне webroot. Они создают и удаляют только синтетические записи. Никогда не направляйте suite на production.

## Подготовка

Нужны PHP 8.3+ с pdo_mysql, mbstring, fileinfo, openssl и session; MySQL 8 либо совместимая MariaDB; Node.js 24+, Python 3 и `npm ci`. PHP/Python должны быть доступны в PATH. Для Windows используйте существующие установленные бинарники; никакой путь к локальной переносимой среде оператора в тестах не зашит.

Для чистого стенда задайте параметры `TENDERCRM_*` через окружение или приватный `TENDERCRM_ENV_FILE`. Установите схему через `bin/install.php`, затем `php bin/migrate.php`. Установщик не перезаписывает непустую БД. Миграцию выполните повторно, затем `php bin/migrate.php --audit-only` — повторный запуск не должен менять уже приведённую схему.

Создайте отдельную **целевую** базу восстановления и задайте `TENDERCRM_TEST_RESTORE_DB`, например `tendercrm_qa_restore_local`. Она должна отличаться от основной QA, строго соответствовать `^tendercrm_qa_[A-Za-z0-9_]+$` и находиться на loopback-сервере. Тестовому DB-пользователю нужны права на обе базы. Production-приложению такие дополнительные права не нужны. Переменная `TENDERCRM_TEST_RESTORE_DB` обязательна: значения по умолчанию нет, без неё тест завершается отказом.

Только при первоначальной подготовке, когда другие тесты/контексты закрыты:

```text
php tests/seed.php
```

Seed меняет тестовые пароли и права. Его **нельзя** запускать во время других проверок на том же стенде. Случайные пароли сохраняются в игнорируемом `tests/.qa-users.json`, в stdout не печатаются. Fixtures включают администратора, руководителя, нулевые/отдельные права, только для чтения, read/write/delete варианты и readonly-admin. Последний не считается управляющим администратором для last-admin protection.

Запустите сервер отдельно:

```text
php -d upload_max_filesize=20M -d post_max_size=25M -d max_file_uploads=100 -d max_input_vars=10000 -S 127.0.0.1:8107 -t . deploy/router.php
```

Если Windows PHP не загрузил fileinfo, проверьте `php -m` и добавьте `-d extension=fileinfo` к запуску сервера. Не отключайте MIME-проверку для обхода ошибки настройки. Установите `TENDERCRM_TEST_URL` и `TENDERCRM_QA_URL` в точный адрес стенда. Development server слушает только loopback и не заменяет production PHP-FPM.

## Последовательные команды

```text
npm run test:pure
npm run test:db
npm run test:http
```

Или после подготовки схемы/seed/сервера: `npm run test:quality`. Этот orchestrator не запускает seed, не меняет пароли подготовки и не стартует сервер автоматически. `node tests/run-quality.cjs --plan` только показывает команды. Для переопределения CLI можно задать `TENDERCRM_PHP_BINARY`, `TENDERCRM_PYTHON_BINARY`; `TENDERCRM_PHP_ARGS` — JSON-массив аргументов, например `["-d","extension=fileinfo"]`. Вложенным утилитам также нужен правильный PHP в PATH.

- **pure:** security56, foundation RBAC/режим только чтения/safe-return/revision/audit-redaction, assets, pagination88, static route rules, изолированные browser fixtures filters/pagination/geometry. БД не подключается.
- **db:** business validation/workflow, черновик/relations/identifiers/profile; настоящие транзакции revision/archive/history/restore и retained documents, rollback и mutex ручной SQL-копии. Fixtures принадлежат тесту и очищаются в finally.
- **http:** создаёт синтетический baseline, проверяет routes/rendered JS, затем запускает весь `tests/e2e` одним процессом, workers1/retries0. Включает independent clients stale409, stable document paths, history-bound downloads, role actions/режимы чтения и демонстрации, CSRF, archive/restore, account/employee separation и существующие CRUD/upload/settings regressions.

Baseline — синтетический набор для последующих тестов, его ссылки сохраняются в `tests/.qa-records.json`. Повторные полные прогоны лучше выполнять на новой выделенной QA-копии; это не команда сброса рабочей базы.

Никогда не запускайте параллельно suites, меняющие общую тему, backup comparison или глобальную operations EX-блокировку. Для отдельных диагностических прогонов задавайте уникальные `TENDERCRM_TEST_RUN_NAME` и output. Отчёты `test-results/<run>-quality.json`, Playwright JSON/HTML и traces не публикуются: ошибки могут содержать тестовые доступы.

## Браузеры и визуальное подтверждение

По умолчанию используется установленный Edge (`msedge`). На Linux/CI:

```text
npx playwright install --with-deps chromium
```

и `TENDERCRM_BROWSER_CHANNEL=chromium`. Самостоятельные Chromium scripts принимают ту же переменную; успешный Chromium-run не означает проверку Edge, Firefox, WebKit или физического телефона.

Для длинных заполненных визуальных fixtures отдельно выполните `node tests/visual-fixtures.cjs`, затем `node tests/visual-matrix.cjs`. Обе темы запускаются последовательно, ширины 320/360/390/768/1280/1440/1920. Параметры `UX_WIDTHS`, `UX_THEMES`, `UX_ROUTES` сужают диагностику. При проверке темы без изменения данных используйте `UX_NO_THEME_SWITCH=1` с единственной актуальной темой. Матрица проверяет все поля, отсутствие вложенного scroll/clipping, смысловые даты/суммы, формы и действия. Снимки нужно смотреть вручную — geometry PASS не доказывает, что дизайн принят человеком.

Старые параметры 50/100/200 и неизвестный support-tab проверяются только как **legacy/fallback**, а основной сценарий использует 25 и 8 существующих settings tabs. В обычной таблице действия расположены горизонтально; кнопки с иконками имеют размер 32 px на компьютере и 44 px на телефоне. Высота обычных полей — 44 px. Карточки только для чтения, черновики и архив проверяются отдельно.

## GitHub Actions

Workflow определяет PHP 8.3/8.4/8.5 + MySQL 8.4 и PHP 8.3/8.5 + MariaDB 10.11. Каждый job ставит чистую схему, делает повторную миграцию/audit, создаёт изолированные fixtures/storage и запускает pure/db/HTTP gates в Chromium. Ни production-секретов, ни deploy step, ни автоматической публикации диагностик нет.

Это описание **конфигурации**, а не подтверждение выполненного Actions-run. Статус каждого job нужно проверять отдельно. Непроверенная версия СУБД/браузера и предыдущий выпуск не считаются пройденной проверкой текущего кода.
