# Полный каталог файлов TenderCRM 0.4.0

**Файлы: 437.** Здесь перечислены файлы репозитория, их назначение и тип. Каждый путь приведён один раз; рабочие данные и установленные зависимости в каталог не входят.

[Все каталоги](STRUCTURE.md) · [Машинная версия](FILE_CATALOG.json)

## Корневые файлы

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../.editorconfig"><code>.editorconfig</code></a></td><td>Единые кодировка, окончания строк и пробелы.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../.env.example"><code>.env.example</code></a></td><td>Шаблон переменных окружения без действующих паролей и подключений.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../.gitattributes"><code>.gitattributes</code></a></td><td>Правила Git для языков, окончаний строк и сохранения подписанных байтов.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../.gitignore"><code>.gitignore</code></a></td><td>Исключает секреты, рабочие данные, зависимости и результаты проверок из Git.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../.htaccess"><code>.htaccess</code></a></td><td>Правила Apache: маршруты и запрет прямого доступа к служебным файлам.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../.user.ini"><code>.user.ini</code></a></td><td>Локальные параметры PHP для каталогов приложения на совместимом хостинге.</td><td>Настройка / документ</td></tr>

<tr><td><a href="../CHANGELOG.md"><code>CHANGELOG.md</code></a></td><td>Изменения продукта по выпускам.</td><td>Документ</td></tr>
<tr><td><a href="../INSTALL.html"><code>INSTALL.html</code></a></td><td>Самостоятельная пошаговая инструкция для готового архива хостинга.</td><td>HTML</td></tr>
<tr><td><a href="../LICENSE"><code>LICENSE</code></a></td><td>Полный текст лицензии на использование и распространение исходников.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../NOTICE"><code>NOTICE</code></a></td><td>Авторство WDSR и обязательные уведомления при распространении.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../README.md"><code>README.md</code></a></td><td>Обзор продукта, ссылки на установку, разделы, схемы и галерею экранов.</td><td>Документ</td></tr>
<tr><td><a href="../RELEASE-MANIFEST.json"><code>RELEASE-MANIFEST.json</code></a></td><td>Состав исходного выпуска и контрольные суммы SHA-256 файлов.</td><td>JSON</td></tr>
<tr><td><a href="../SECURITY.md"><code>SECURITY.md</code></a></td><td>Поддерживаемые версии и порядок сообщения об уязвимости.</td><td>Документ</td></tr>
<tr><td><a href="../VERSION"><code>VERSION</code></a></td><td>Точная версия продукта, используемая сборщиком выпуска.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../archive.php"><code>archive.php</code></a></td><td>Просмотр архивных записей и разрешённое возвращение из архива.</td><td>PHP</td></tr>
<tr><td><a href="../config.php"><code>config.php</code></a></td><td>Подключает общий запуск приложения и внешнюю конфигурацию.</td><td>PHP</td></tr>
<tr><td><a href="../download.php"><code>download.php</code></a></td><td>Выдаёт доступное пользователю вложение по безопасной ссылке.</td><td>PHP</td></tr>
<tr><td><a href="../download_backup.php"><code>download_backup.php</code></a></td><td>Выдаёт SQL-копию только при разрешённом административном доступе.</td><td>PHP</td></tr>
<tr><td><a href="../favicon.php"><code>favicon.php</code></a></td><td>Возвращает разрешённый значок сайта из приватного хранилища.</td><td>PHP</td></tr>
<tr><td><a href="../favicon.png"><code>favicon.png</code></a></td><td>Стандартный значок сайта, используемый без загруженного брендинга.</td><td>PNG</td></tr>
<tr><td><a href="../fix-permissions.php"><code>fix-permissions.php</code></a></td><td>Закрытый старый служебный адрес, не меняющий права сервера.</td><td>PHP</td></tr>
<tr><td><a href="../footer.php"><code>footer.php</code></a></td><td>Общий низ страницы, подключение сценариев и обязательное авторство.</td><td>PHP</td></tr>
<tr><td><a href="../header.php"><code>header.php</code></a></td><td>Общая шапка, навигация, оформление и контекст текущего раздела.</td><td>PHP</td></tr>
<tr><td><a href="../health.php"><code>health.php</code></a></td><td>Минимальный безопасный ответ для разрешённой проверки работоспособности.</td><td>PHP</td></tr>
<tr><td><a href="../help.html"><code>help.html</code></a></td><td>Открытая пользовательская справка, если включена в состав выпуска.</td><td>HTML</td></tr>
<tr><td><a href="../history.php"><code>history.php</code></a></td><td>Сравнение изменений и восстановление разрешённой исторической версии записи.</td><td>PHP</td></tr>
<tr><td><a href="../index.php"><code>index.php</code></a></td><td>Главная страница с показателями, сроками, историей и шестью месячными графиками.</td><td>PHP</td></tr>
<tr><td><a href="../install.php"><code>install.php</code></a></td><td>Браузерный мастер новой пустой установки; после завершения закрывается.</td><td>PHP</td></tr>
<tr><td><a href="../instruction.php"><code>instruction.php</code></a></td><td>Пользовательское руководство внутри рабочего пространства.</td><td>PHP</td></tr>
<tr><td><a href="../login.php"><code>login.php</code></a></td><td>Совместимый адрес входа и форма авторизации с ограничением попыток.</td><td>PHP</td></tr>
<tr><td><a href="../logout.php"><code>logout.php</code></a></td><td>Выход с завершением сессии по подтверждённому POST-запросу.</td><td>PHP</td></tr>
<tr><td><a href="../package-lock.json"><code>package-lock.json</code></a></td><td>Точные версии npm-зависимостей для воспроизводимой установки тестов.</td><td>JSON</td></tr>
<tr><td><a href="../package.json"><code>package.json</code></a></td><td>Команды разработки и тестирования, а также версии npm-зависимостей.</td><td>JSON</td></tr>
<tr><td><a href="../pagination.php"><code>pagination.php</code></a></td><td>Общая пагинация: 10 или 25 записей, параметры списка и границы страниц.</td><td>PHP</td></tr>
<tr><td><a href="../playwright.config.js"><code>playwright.config.js</code></a></td><td>Настройка браузера, последовательного запуска и безопасности E2E-стенда.</td><td>JavaScript</td></tr>
<tr><td><a href="../profile.php"><code>profile.php</code></a></td><td>Собственный аккаунт и смена пароля с проверкой текущего секрета.</td><td>PHP</td></tr>
<tr><td><a href="../robots.txt"><code>robots.txt</code></a></td><td>Правила индексации служебного приложения поисковыми роботами.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../settings.php"><code>settings.php</code></a></td><td>Общий контейнер восьми административных вкладок настроек.</td><td>PHP</td></tr>
<tr><td><a href="../setup.php"><code>setup.php</code></a></td><td>Закрытый совместимый адрес старого установщика, не запускающий настройку БД.</td><td>PHP</td></tr>
<tr><td><a href="../sitemap.xml"><code>sitemap.xml</code></a></td><td>Публичные адреса, перечисленные для поисковых систем.</td><td>XML</td></tr>
<tr><td><a href="../sync_executors.php"><code>sync_executors.php</code></a></td><td>Совместимый переход к явному созданию аккаунта без массовой синхронизации.</td><td>PHP</td></tr>
<tr><td><a href="../theme_config.php"><code>theme_config.php</code></a></td><td>Загрузка доступных тем и выбор активного оформления.</td><td>PHP</td></tr>
<tr><td><a href="../%D0%9B%D0%98%D0%A6%D0%95%D0%9D%D0%97%D0%98%D0%AF.md"><code>ЛИЦЕНЗИЯ.md</code></a></td><td>Русское пояснение условий использования и сохранения авторства.</td><td>Документ</td></tr>
<tr><td><a href="../%D0%9E%D0%9F%D0%98%D0%A1%D0%90%D0%9D%D0%98%D0%95.md"><code>ОПИСАНИЕ.md</code></a></td><td>Краткое русское описание назначения и состава системы.</td><td>Документ</td></tr>
</tbody></table>

## .github/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../.github/workflows/ci.yml"><code>.github/workflows/ci.yml</code></a></td><td>Пять сочетаний PHP и MySQL/MariaDB: чистая установка, проверки и браузерные сценарии.</td><td>CI / YAML</td></tr>
<tr><td><a href="../.github/workflows/documentation.yml"><code>.github/workflows/documentation.yml</code></a></td><td>Проверка ссылок, каталогов, Nginx, подписи и воспроизводимости архивов.</td><td>CI / YAML</td></tr>
<tr><td><a href="../.github/workflows/publication.yml"><code>.github/workflows/publication.yml</code></a></td><td>Проверка всей доступной истории и публикуемых файлов на секреты.</td><td>CI / YAML</td></tr>

</tbody></table>

## app/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../app/accounts.php"><code>app/accounts.php</code></a></td><td>Проверяет роли, отдельные разрешения и поля учётной записи; сохраняет изменения с проверкой версии и не допускает потери последнего действующего администратора.</td><td>PHP</td></tr>
<tr><td><a href="../app/attribution.php"><code>app/attribution.php</code></a></td><td>До обращения к базе сверяет публичный ключ, RSA-подпись и контрольные суммы защищённых файлов; формирует обязательную подпись разработчика и проверяет HTML-ответ.</td><td>PHP</td></tr>
<tr><td><a href="../app/audit.php"><code>app/audit.php</code></a></td><td>Внутри той же транзакции записывает автора, действие, поля до и после изменения; исключает пароли, хеши и токены.</td><td>PHP</td></tr>
<tr><td><a href="../app/bootstrap.php"><code>app/bootstrap.php</code></a></td><td>Общий порядок запуска: проверка целостности, загрузка внешней конфигурации или установочного указателя, проверка хранилища, заголовки, сессия и подключение к БД.</td><td>PHP</td></tr>
<tr><td><a href="../app/business_helpers.php"><code>app/business_helpers.php</code></a></td><td>Общие средства форм: разбор фильтров, денежных значений и дат, загрузка и имена документов, возврат введённых полей после ошибок.</td><td>PHP</td></tr>
<tr><td><a href="../app/business_mutations.php"><code>app/business_mutations.php</code></a></td><td>Создаёт и изменяет бизнес-записи в транзакции, проверяет версию, архивирует и возвращает их из архива, восстанавливает историческую версию.</td><td>PHP</td></tr>
<tr><td><a href="../app/business_ui.php"><code>app/business_ui.php</code></a></td><td>Показывает списки, карточки и печатные виды, отображает неизвестные значения и суммы без потери точности.</td><td>PHP</td></tr>
<tr><td><a href="../app/business_workflow.php"><code>app/business_workflow.php</code></a></td><td>Определяет поля и полноту черновиков/рабочих записей, сверяет заказчика и связанные сделки, контрольные цифры реквизитов и исторические значения.</td><td>PHP</td></tr>
<tr><td><a href="../app/dashboard.php"><code>app/dashboard.php</code></a></td><td>Собирает показатели главной страницы, месячные данные и ближайшие сроки в пределах доступных разделов.</td><td>PHP</td></tr>
<tr><td><a href="../app/demo_seed.php"><code>app/demo_seed.php</code></a></td><td>Заполняет новую учебную установку 273 вымышленными бизнес-записями и 284 PDF/ZIP-вложениями.</td><td>PHP</td></tr>
<tr><td><a href="../app/install_storage.php"><code>app/install_storage.php</code></a></td><td>Выбирает закрытую папку вне сайта либо проверенную защищённую папку внутри сайта.</td><td>PHP</td></tr>
<tr><td><a href="../app/installer.php"><code>app/installer.php</code></a></td><td>Управляет шестью шагами мастера, требованиями сервера, секретами в сессии, проверкой пустой базы и созданием схемы.</td><td>PHP</td></tr>
<tr><td><a href="../app/installer_view.php"><code>app/installer_view.php</code></a></td><td>Формирует русские страницы начала, требований, подключения к БД, доступа администратора, подтверждения и результата.</td><td>PHP</td></tr>
<tr><td><a href="../app/maintenance.php"><code>app/maintenance.php</code></a></td><td>Обеспечивает безопасные операции с приватными файлами, блокировку изменений и создание согласованной SQL-копии.</td><td>PHP</td></tr>
<tr><td><a href="../app/security.php"><code>app/security.php</code></a></td><td>Проверяет действующую сессию, пользователя и связанного сотрудника, права чтения/изменения/архива, CSRF и режим демонстрации.</td><td>PHP</td></tr>
<tr><td><a href="../app/settings_services.php"><code>app/settings_services.php</code></a></td><td>Проверяет настройки, загружаемый значок сайта и снимки целостности, формирует SQL-копию.</td><td>PHP</td></tr>
<tr><td><a href="../app/ui_helpers.php"><code>app/ui_helpers.php</code></a></td><td>Выдаёт общие SVG-иконки и версии CSS/JavaScript по содержимому файлов.</td><td>PHP</td></tr>
<tr><td><a href="../app/view_helpers.php"><code>app/view_helpers.php</code></a></td><td>Проверяет внутренние адреса возврата и показывает единые HTML-ошибки с правильным HTTP-кодом и обязательной подписью разработчика.</td><td>PHP</td></tr>
</tbody></table>

## assets/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../assets/accessible-lookups.js"><code>assets/accessible-lookups.js</code></a></td><td>Клавиатурное управление подсказками: стрелки, Enter, Escape, фокус и доступные состояния ARIA.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/app.css"><code>assets/app.css</code></a></td><td>Общие размеры, таблицы, карточки, формы и навигация приложения.</td><td>CSS</td></tr>
<tr><td><a href="../assets/app.js"><code>assets/app.js</code></a></td><td>Общая навигация, раскрытие мобильного меню и адаптация таблиц в карточки без потери полей.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/attribution.css"><code>assets/attribution.css</code></a></td><td>Вид обязательной подписи разработчика и экрана нарушения целостности.</td><td>CSS</td></tr>
<tr><td><a href="../assets/attribution.js"><code>assets/attribution.js</code></a></td><td>Проверяет текст, ссылку и видимость подписи разработчика.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/business-forms.js"><code>assets/business-forms.js</code></a></td><td>Меняет обязательность полей при выборе черновика, переносит разрешённые сведения выбранных связей и предупреждает об уходе с несохранённой формы.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/contact-form.js"><code>assets/contact-form.js</code></a></td><td>Проверяет поля ответственного лица, связывает ошибки с полями и подтверждает перенос между заказчиками.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/dashboard.css"><code>assets/dashboard.css</code></a></td><td>Оформление показателей, сроков и графиков главной страницы.</td><td>CSS</td></tr>
<tr><td><a href="../assets/demo-preview.js"><code>assets/demo-preview.js</code></a></td><td>Отключает изменяющие поля и кнопки публичной демонстрации, сохраняя просмотр настоящих форм.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/docs/er.svg"><code>assets/docs/er.svg</code></a></td><td>Основные связи девяти рабочих таблиц и перечень остальных семи.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/platform.svg"><code>assets/docs/platform.svg</code></a></td><td>Схема ролей, рабочих разделов, операций и данных команды.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/server.svg"><code>assets/docs/server.svg</code></a></td><td>Схема HTTPS, веб-сервера, PHP, БД, хранилища и сопровождения.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/structure.svg"><code>assets/docs/structure.svg</code></a></td><td>Графическая карта всех корневых каталогов с рекурсивными количествами.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technologies.svg"><code>assets/docs/technologies.svg</code></a></td><td>Панель 13 подлинных логотипов технологий в общих карточках.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/LICENSE"><code>assets/docs/technology-logos/LICENSE</code></a></td><td>Лицензия MIT для включённых логотипов Devicon.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../assets/docs/technology-logos/SOURCE.json"><code>assets/docs/technology-logos/SOURCE.json</code></a></td><td>Проверяемые источники и SHA-256 оригинальных 13 логотипов.</td><td>JSON</td></tr>
<tr><td><a href="../assets/docs/technology-logos/apache.svg"><code>assets/docs/technology-logos/apache.svg</code></a></td><td>Оригинальный векторный логотип Apache из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/css3.svg"><code>assets/docs/technology-logos/css3.svg</code></a></td><td>Оригинальный векторный логотип CSS3 из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/git.svg"><code>assets/docs/technology-logos/git.svg</code></a></td><td>Оригинальный векторный логотип Git из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/github.svg"><code>assets/docs/technology-logos/github.svg</code></a></td><td>Оригинальный векторный логотип GitHub из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/githubactions.svg"><code>assets/docs/technology-logos/githubactions.svg</code></a></td><td>Оригинальный векторный логотип GitHub Actions из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/html5.svg"><code>assets/docs/technology-logos/html5.svg</code></a></td><td>Оригинальный векторный логотип HTML5 из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/javascript.svg"><code>assets/docs/technology-logos/javascript.svg</code></a></td><td>Оригинальный векторный логотип JavaScript из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/linux.svg"><code>assets/docs/technology-logos/linux.svg</code></a></td><td>Оригинальный векторный логотип Linux из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/mysql.svg"><code>assets/docs/technology-logos/mysql.svg</code></a></td><td>Оригинальный векторный логотип MySQL из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/nginx.svg"><code>assets/docs/technology-logos/nginx.svg</code></a></td><td>Оригинальный векторный логотип Nginx из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/nodejs.svg"><code>assets/docs/technology-logos/nodejs.svg</code></a></td><td>Оригинальный векторный логотип Node.js из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/php.svg"><code>assets/docs/technology-logos/php.svg</code></a></td><td>Оригинальный векторный логотип PHP из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/technology-logos/python.svg"><code>assets/docs/technology-logos/python.svg</code></a></td><td>Оригинальный векторный логотип Python из Devicon; источник и SHA-256 указаны в SOURCE.json.</td><td>SVG</td></tr>
<tr><td><a href="../assets/docs/tendercrm-mark.svg"><code>assets/docs/tendercrm-mark.svg</code></a></td><td>Векторный знак продукта: молоток закупок и документ.</td><td>SVG</td></tr>
<tr><td><a href="../assets/filters.js"><code>assets/filters.js</code></a></td><td>Сворачивает и раскрывает GET-фильтры, показывает применённые условия и сохраняет доступность с клавиатуры.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/help.css"><code>assets/help.css</code></a></td><td>Общее адаптивное оформление публичного руководства CRM.</td><td>CSS</td></tr>
<tr><td><a href="../assets/help.js"><code>assets/help.js</code></a></td><td>Поиск по разделам и навигация публичного руководства CRM.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/installer.css"><code>assets/installer.css</code></a></td><td>Единое оформление шагов, форм и итогов браузерной установки.</td><td>CSS</td></tr>
<tr><td><a href="../assets/installer.js"><code>assets/installer.js</code></a></td><td>Улучшает формы мастера: показывает подходящий вариант пути хранилища и состояние ожидания при отправке.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/print.css"><code>assets/print.css</code></a></td><td>Предпросмотр и печать карточек с сохранением всех доступных полей.</td><td>CSS</td></tr>
<tr><td><a href="../assets/settings-dictionaries.js"><code>assets/settings-dictionaries.js</code></a></td><td>Добавляет строки справочников, открывает редактирование, сохраняет, отменяет и показывает ошибки запроса.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/settings.css"><code>assets/settings.css</code></a></td><td>Оформление вкладок, таблиц, форм и служебных состояний настроек.</td><td>CSS</td></tr>
<tr><td><a href="../assets/settings.js"><code>assets/settings.js</code></a></td><td>Отмечает несохранённые настройки и предупреждает об уходе на другую вкладку.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/tender-lookups.js"><code>assets/tender-lookups.js</code></a></td><td>Ищет заказчиков по ИНН/названию и действующие торговые площадки.</td><td>JavaScript</td></tr>
<tr><td><a href="../assets/tendercrm-mark.svg"><code>assets/tendercrm-mark.svg</code></a></td><td>Фирменный знак на странице входа; точная копия векторного знака документации.</td><td>SVG</td></tr>
</tbody></table>

## bank_guarantees/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../bank_guarantees/card.php"><code>bank_guarantees/card.php</code></a></td><td>Банковские гарантии: полная карточка со связями, документами и доступными действиями.</td><td>PHP</td></tr>
<tr><td><a href="../bank_guarantees/card_print.php"><code>bank_guarantees/card_print.php</code></a></td><td>Банковские гарантии: полный печатный вид карточки в пределах прав пользователя.</td><td>PHP</td></tr>
<tr><td><a href="../bank_guarantees/config.php"><code>bank_guarantees/config.php</code></a></td><td>Банковские гарантии: подключение общего запуска из каталога раздела.</td><td>PHP</td></tr>
<tr><td><a href="../bank_guarantees/create.php"><code>bank_guarantees/create.php</code></a></td><td>Банковские гарантии: форма новой записи или черновика и проверка сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../bank_guarantees/customer_search.php"><code>bank_guarantees/customer_search.php</code></a></td><td>Банковские гарантии: поиск заказчиков для формы.</td><td>PHP</td></tr>
<tr><td><a href="../bank_guarantees/delete.php"><code>bank_guarantees/delete.php</code></a></td><td>Банковские гарантии: архивирование записи после проверки права и версии.</td><td>PHP</td></tr>
<tr><td><a href="../bank_guarantees/edit.php"><code>bank_guarantees/edit.php</code></a></td><td>Банковские гарантии: редактирование с сохранением введённых полей и контролем версии.</td><td>PHP</td></tr>
<tr><td><a href="../bank_guarantees/index.php"><code>bank_guarantees/index.php</code></a></td><td>Банковские гарантии: реестр с фильтрами и серверными страницами до 25 записей.</td><td>PHP</td></tr>
</tbody></table>

## bin/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../bin/build-release.py"><code>bin/build-release.py</code></a></td><td>Собирает отдельные source/hosting ZIP, проверяет подпись, состав и SHA-256.</td><td>Python</td></tr>
<tr><td><a href="../bin/docs-inventory.py"><code>bin/docs-inventory.py</code></a></td><td>Создаёт точные каталоги файлов и папок, русские описания и схему структуры.</td><td>Python</td></tr>
<tr><td><a href="../bin/install.php"><code>bin/install.php</code></a></td><td>Командная установка пустой базы через общий механизм браузерного мастера.</td><td>PHP</td></tr>
<tr><td><a href="../bin/migrate.php"><code>bin/migrate.php</code></a></td><td>Проверка и применение обновлений схемы с аудитом данных и повторным запуском.</td><td>PHP</td></tr>
</tbody></table>

## commercial_offers/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../commercial_offers/card.php"><code>commercial_offers/card.php</code></a></td><td>Коммерческие предложения: полная карточка со связями, документами и доступными действиями.</td><td>PHP</td></tr>
<tr><td><a href="../commercial_offers/card_print.php"><code>commercial_offers/card_print.php</code></a></td><td>Коммерческие предложения: полный печатный вид карточки в пределах прав пользователя.</td><td>PHP</td></tr>
<tr><td><a href="../commercial_offers/config.php"><code>commercial_offers/config.php</code></a></td><td>Коммерческие предложения: подключение общего запуска из каталога раздела.</td><td>PHP</td></tr>
<tr><td><a href="../commercial_offers/create.php"><code>commercial_offers/create.php</code></a></td><td>Коммерческие предложения: форма новой записи или черновика и проверка сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../commercial_offers/customer_search.php"><code>commercial_offers/customer_search.php</code></a></td><td>Коммерческие предложения: поиск заказчиков для формы.</td><td>PHP</td></tr>
<tr><td><a href="../commercial_offers/delete.php"><code>commercial_offers/delete.php</code></a></td><td>Коммерческие предложения: архивирование записи после проверки права и версии.</td><td>PHP</td></tr>
<tr><td><a href="../commercial_offers/edit.php"><code>commercial_offers/edit.php</code></a></td><td>Коммерческие предложения: редактирование с сохранением введённых полей и контролем версии.</td><td>PHP</td></tr>
<tr><td><a href="../commercial_offers/index.php"><code>commercial_offers/index.php</code></a></td><td>Коммерческие предложения: реестр с фильтрами и серверными страницами до 25 записей.</td><td>PHP</td></tr>
</tbody></table>

## contracts/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../contracts/card.php"><code>contracts/card.php</code></a></td><td>Договоры: полная карточка со связями, документами и доступными действиями.</td><td>PHP</td></tr>
<tr><td><a href="../contracts/card_print.php"><code>contracts/card_print.php</code></a></td><td>Договоры: полный печатный вид карточки в пределах прав пользователя.</td><td>PHP</td></tr>
<tr><td><a href="../contracts/config.php"><code>contracts/config.php</code></a></td><td>Договоры: подключение общего запуска из каталога раздела.</td><td>PHP</td></tr>
<tr><td><a href="../contracts/create.php"><code>contracts/create.php</code></a></td><td>Договоры: форма новой записи или черновика и проверка сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../contracts/customer_search.php"><code>contracts/customer_search.php</code></a></td><td>Договоры: поиск заказчиков для формы.</td><td>PHP</td></tr>
<tr><td><a href="../contracts/delete.php"><code>contracts/delete.php</code></a></td><td>Договоры: архивирование записи после проверки права и версии.</td><td>PHP</td></tr>
<tr><td><a href="../contracts/edit.php"><code>contracts/edit.php</code></a></td><td>Договоры: редактирование с сохранением введённых полей и контролем версии.</td><td>PHP</td></tr>
<tr><td><a href="../contracts/index.php"><code>contracts/index.php</code></a></td><td>Договоры: реестр с фильтрами и серверными страницами до 25 записей.</td><td>PHP</td></tr>
</tbody></table>

## customers/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../customers/card.php"><code>customers/card.php</code></a></td><td>Заказчики: полная карточка со связями, документами и доступными действиями.</td><td>PHP</td></tr>
<tr><td><a href="../customers/card_print.php"><code>customers/card_print.php</code></a></td><td>Заказчики: полный печатный вид карточки в пределах прав пользователя.</td><td>PHP</td></tr>
<tr><td><a href="../customers/config.php"><code>customers/config.php</code></a></td><td>Заказчики: подключение общего запуска из каталога раздела.</td><td>PHP</td></tr>
<tr><td><a href="../customers/create.php"><code>customers/create.php</code></a></td><td>Заказчики: форма новой записи или черновика и проверка сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../customers/delete.php"><code>customers/delete.php</code></a></td><td>Заказчики: архивирование записи после проверки права и версии.</td><td>PHP</td></tr>
<tr><td><a href="../customers/edit.php"><code>customers/edit.php</code></a></td><td>Заказчики: редактирование с сохранением введённых полей и контролем версии.</td><td>PHP</td></tr>
<tr><td><a href="../customers/index.php"><code>customers/index.php</code></a></td><td>Заказчики: реестр с фильтрами и серверными страницами до 25 записей.</td><td>PHP</td></tr>
</tbody></table>

## database/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../database/migrations/20261031_workflow.php"><code>database/migrations/20261031_workflow.php</code></a></td><td>Миграция версий записей, истории, архива, прав и связей рабочих сделок.</td><td>PHP</td></tr>
<tr><td><a href="../database/schema.sql"><code>database/schema.sql</code></a></td><td>Начальная схема 16 таблиц, индексов и связей; рабочих записей не содержит.</td><td>SQL</td></tr>
</tbody></table>

## deploy/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../deploy/attribution-prepend.php.example"><code>deploy/attribution-prepend.php.example</code></a></td><td>Пример доверенного серверного запуска проверки подписи до приложения.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../deploy/monitor-config.example.json"><code>deploy/monitor-config.example.json</code></a></td><td>Шаблон параметров локального эксплуатационного монитора.</td><td>JSON</td></tr>
<tr><td><a href="../deploy/monitor.py"><code>deploy/monitor.py</code></a></td><td>Проверяет HTTPS, службы, диск, ошибки и свежесть копии; пишет локальный результат.</td><td>Python</td></tr>
<tr><td><a href="../deploy/nginx.conf.example"><code>deploy/nginx.conf.example</code></a></td><td>Пример разрешённых маршрутов Nginx и закрытых внутренних каталогов.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../deploy/php-fpm.conf.example"><code>deploy/php-fpm.conf.example</code></a></td><td>Пример PHP-FPM: внешняя конфигурация, лимиты загрузки и журнал ошибок.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../deploy/router.php"><code>deploy/router.php</code></a></td><td>Локальный роутер PHP для разработки с закрытием приватных путей.</td><td>PHP</td></tr>
<tr><td><a href="../deploy/tendercrm-monitor.service"><code>deploy/tendercrm-monitor.service</code></a></td><td>Пример службы systemd для одного запуска монитора.</td><td>Служба</td></tr>
<tr><td><a href="../deploy/tendercrm-monitor.timer"><code>deploy/tendercrm-monitor.timer</code></a></td><td>Пример таймера systemd, периодически запускающего монитор.</td><td>Таймер</td></tr>
</tbody></table>

## docs/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../docs/ATTRIBUTION.md"><code>docs/ATTRIBUTION.md</code></a></td><td>Авторство WDSR, подпись файлов и порядок подготовки изменённого выпуска.</td><td>Документ</td></tr>
<tr><td><a href="../docs/BACKEND.md"><code>docs/BACKEND.md</code></a></td><td>Компоненты серверной обработки, транзакции и движение данных.</td><td>Документ</td></tr>
<tr><td><a href="../docs/BRANDING.md"><code>docs/BRANDING.md</code></a></td><td>Правила знака продукта и источники графических материалов.</td><td>Документ</td></tr>
<tr><td><a href="../docs/BROWSER-JSON.md"><code>docs/BROWSER-JSON.md</code></a></td><td>JSON-обработчики встроенных форм, их параметры, права доступа и ответы.</td><td>Документ</td></tr>
<tr><td><a href="../docs/DATABASE.md"><code>docs/DATABASE.md</code></a></td><td>Назначение 16 таблиц и связи; переход к полному машинному каталогу схемы.</td><td>Документ</td></tr>
<tr><td><a href="../docs/DEMO.md"><code>docs/DEMO.md</code></a></td><td>Вымышленные данные демонстрации, публичные роли и запрет изменений.</td><td>Документ</td></tr>
<tr><td><a href="../docs/DOCUMENTATION-VALIDATION.md"><code>docs/DOCUMENTATION-VALIDATION.md</code></a></td><td>Порядок проверки ссылок, схем, изображений и каталогов при обновлении документации.</td><td>Документ</td></tr>
<tr><td><a href="../docs/FILE_CATALOG.json"><code>docs/FILE_CATALOG.json</code></a></td><td>Машинная версия полного каталога путей и русских описаний файлов.</td><td>JSON</td></tr>
<tr><td><a href="../docs/FILE_CATALOG.md"><code>docs/FILE_CATALOG.md</code></a></td><td>Полный русскоязычный каталог поставляемых файлов со ссылками и описаниями назначения.</td><td>Документ</td></tr>
<tr><td><a href="../docs/HOSTING-README.md"><code>docs/HOSTING-README.md</code></a></td><td>Самостоятельная инструкция README, помещаемая в корень архива хостинга.</td><td>Документ</td></tr>
<tr><td><a href="../docs/INDEX.md"><code>docs/INDEX.md</code></a></td><td>Навигация по полному комплекту документации проекта.</td><td>Документ</td></tr>
<tr><td><a href="../docs/INSTALL.md"><code>docs/INSTALL.md</code></a></td><td>Пошаговая установка, требования хостинга и безопасное размещение хранилища.</td><td>Документ</td></tr>
<tr><td><a href="../docs/OPERATIONS.md"><code>docs/OPERATIONS.md</code></a></td><td>Эксплуатация, резервирование, восстановление, обновление и мониторинг.</td><td>Документ</td></tr>
<tr><td><a href="../docs/PUBLIC_ENTRY.md"><code>docs/PUBLIC_ENTRY.md</code></a></td><td>Руководство «Публичная страница TenderCRM».</td><td>Документ</td></tr>
<tr><td><a href="../docs/QUALITY-GATES.md"><code>docs/QUALITY-GATES.md</code></a></td><td>Обязательные границы проверок перед выпуском и условия их запуска.</td><td>Документ</td></tr>
<tr><td><a href="../docs/RELEASE-0.4.0.md"><code>docs/RELEASE-0.4.0.md</code></a></td><td>Изменения, состав, требования и ссылки на установку выпуска 0.4.0.</td><td>Документ</td></tr>
<tr><td><a href="../docs/REPOSITORY_INVENTORY.json"><code>docs/REPOSITORY_INVENTORY.json</code></a></td><td>Файлы репозитория: пути, размеры, SHA-256 и прямые и рекурсивные количества.</td><td>JSON</td></tr>
<tr><td><a href="../docs/ROUTES.md"><code>docs/ROUTES.md</code></a></td><td>Понятное описание доступных HTTP-маршрутов и проверок доступа.</td><td>Документ</td></tr>
<tr><td><a href="../docs/ROUTE_CATALOG.json"><code>docs/ROUTE_CATALOG.json</code></a></td><td>Машинный каталог маршрутов, методов, PHP-файлов и их назначения.</td><td>JSON</td></tr>
<tr><td><a href="../docs/SCHEMA_CATALOG.json"><code>docs/SCHEMA_CATALOG.json</code></a></td><td>Полный каталог колонок, индексов, внешних ключей и ограничений БД.</td><td>JSON</td></tr>
<tr><td><a href="../docs/SCREENSHOTS.md"><code>docs/SCREENSHOTS.md</code></a></td><td>Полная галерея экранов с ролями, состояниями и происхождением снимков.</td><td>Документ</td></tr>
<tr><td><a href="../docs/SCRIPTS.md"><code>docs/SCRIPTS.md</code></a></td><td>Назначение внутренних PHP/JS-компонентов, тестов и вспомогательных инструментов.</td><td>Документ</td></tr>
<tr><td><a href="../docs/SECURITY-ARCHITECTURE.md"><code>docs/SECURITY-ARCHITECTURE.md</code></a></td><td>Границы доверия, права, CSRF, сессии, загрузки и приватные документы.</td><td>Документ</td></tr>
<tr><td><a href="../docs/STRUCTURE.md"><code>docs/STRUCTURE.md</code></a></td><td>Все каталоги, их назначение и прямые количества файлов и подкаталогов.</td><td>Документ</td></tr>
<tr><td><a href="../docs/TECHNOLOGIES.md"><code>docs/TECHNOLOGIES.md</code></a></td><td>Используемые технологии, зависимости, лицензии и точные ограничения совместимости.</td><td>Документ</td></tr>
<tr><td><a href="../docs/TESTING.md"><code>docs/TESTING.md</code></a></td><td>Подготовка изолированного стенда и команды запуска проверок.</td><td>Документ</td></tr>
<tr><td><a href="../docs/UI_MAP.md"><code>docs/UI_MAP.md</code></a></td><td>Карта пользовательских экранов, форм, карточек и действий.</td><td>Документ</td></tr>
<tr><td><a href="../docs/UI_SCREENS.json"><code>docs/UI_SCREENS.json</code></a></td><td>Машинный перечень физических экранов и дополнительных состояний интерфейса.</td><td>JSON</td></tr>
<tr><td><a href="../docs/WORKFLOWS.md"><code>docs/WORKFLOWS.md</code></a></td><td>Последовательные сценарии семи реестров, связей, документов, истории и настроек.</td><td>Документ</td></tr>
<tr><td><a href="../docs/assets/menu/01-mobile.svg"><code>docs/assets/menu/01-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/01.svg"><code>docs/assets/menu/01.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/02-mobile.svg"><code>docs/assets/menu/02-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/02.svg"><code>docs/assets/menu/02.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/03-mobile.svg"><code>docs/assets/menu/03-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/03.svg"><code>docs/assets/menu/03.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/04-mobile.svg"><code>docs/assets/menu/04-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/04.svg"><code>docs/assets/menu/04.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/05-mobile.svg"><code>docs/assets/menu/05-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/05.svg"><code>docs/assets/menu/05.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/06-mobile.svg"><code>docs/assets/menu/06-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/06.svg"><code>docs/assets/menu/06.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/07-mobile.svg"><code>docs/assets/menu/07-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/07.svg"><code>docs/assets/menu/07.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/08-mobile.svg"><code>docs/assets/menu/08-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/08.svg"><code>docs/assets/menu/08.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/09-mobile.svg"><code>docs/assets/menu/09-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/09.svg"><code>docs/assets/menu/09.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/10-mobile.svg"><code>docs/assets/menu/10-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/10.svg"><code>docs/assets/menu/10.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/11-mobile.svg"><code>docs/assets/menu/11-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/11.svg"><code>docs/assets/menu/11.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/12-mobile.svg"><code>docs/assets/menu/12-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/12.svg"><code>docs/assets/menu/12.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/13-mobile.svg"><code>docs/assets/menu/13-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/13.svg"><code>docs/assets/menu/13.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/14-mobile.svg"><code>docs/assets/menu/14-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/14.svg"><code>docs/assets/menu/14.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/15-mobile.svg"><code>docs/assets/menu/15-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/15.svg"><code>docs/assets/menu/15.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/16-mobile.svg"><code>docs/assets/menu/16-mobile.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/16.svg"><code>docs/assets/menu/16.svg</code></a></td><td>Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/LICENSE-CC0.txt"><code>docs/assets/wdsr/LICENSE-CC0.txt</code></a></td><td>Лицензия CC0 значков.</td><td>Настройка / документ</td></tr>
<tr><td><a href="../docs/assets/wdsr/SOURCES.json"><code>docs/assets/wdsr/SOURCES.json</code></a></td><td>Источники значков социальных сетей.</td><td>JSON</td></tr>
<tr><td><a href="../docs/assets/wdsr/dzen.svg"><code>docs/assets/wdsr/dzen.svg</code></a></td><td>Значок социальной сети dzen.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/max.svg"><code>docs/assets/wdsr/max.svg</code></a></td><td>Значок социальной сети max.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/rutube.svg"><code>docs/assets/wdsr/rutube.svg</code></a></td><td>Значок социальной сети rutube.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/telegram.svg"><code>docs/assets/wdsr/telegram.svg</code></a></td><td>Значок социальной сети telegram.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/vk.svg"><code>docs/assets/wdsr/vk.svg</code></a></td><td>Значок социальной сети vk.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/x.svg"><code>docs/assets/wdsr/x.svg</code></a></td><td>Значок социальной сети x.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/youtube.svg"><code>docs/assets/wdsr/youtube.svg</code></a></td><td>Значок социальной сети youtube.</td><td>SVG</td></tr>
</tbody></table>

## executors/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../executors/card.php"><code>executors/card.php</code></a></td><td>Сотрудники: полная карточка со связями, документами и доступными действиями.</td><td>PHP</td></tr>
<tr><td><a href="../executors/card_print.php"><code>executors/card_print.php</code></a></td><td>Сотрудники: полный печатный вид карточки в пределах прав пользователя.</td><td>PHP</td></tr>
<tr><td><a href="../executors/config.php"><code>executors/config.php</code></a></td><td>Сотрудники: подключение общего запуска из каталога раздела.</td><td>PHP</td></tr>
<tr><td><a href="../executors/create.php"><code>executors/create.php</code></a></td><td>Сотрудники: форма новой записи или черновика и проверка сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../executors/delete.php"><code>executors/delete.php</code></a></td><td>Сотрудники: архивирование записи после проверки права и версии.</td><td>PHP</td></tr>
<tr><td><a href="../executors/edit.php"><code>executors/edit.php</code></a></td><td>Сотрудники: редактирование с сохранением введённых полей и контролем версии.</td><td>PHP</td></tr>
<tr><td><a href="../executors/index.php"><code>executors/index.php</code></a></td><td>Сотрудники: реестр с фильтрами и серверными страницами до 25 записей.</td><td>PHP</td></tr>
</tbody></table>

## resources/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../resources/attribution-public.pem"><code>resources/attribution-public.pem</code></a></td><td>Открытый RSA-ключ; не даёт возможности подписать изменённое приложение.</td><td>Открытый ключ</td></tr>
<tr><td><a href="../resources/attribution.json"><code>resources/attribution.json</code></a></td><td>Подписанный перечень защищённых файлов и данных авторства.</td><td>JSON</td></tr>
<tr><td><a href="../resources/attribution.sig"><code>resources/attribution.sig</code></a></td><td>RSA-подпись перечня защищённых файлов.</td><td>Подпись</td></tr>
<tr><td><a href="../resources/attribution.template.json"><code>resources/attribution.template.json</code></a></td><td>Исходный шаблон перечня авторства для подготовки владельцем нового выпуска.</td><td>JSON</td></tr>
</tbody></table>

## responsible_persons/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../responsible_persons/card.php"><code>responsible_persons/card.php</code></a></td><td>Ответственные заказчиков: полная карточка со связями, документами и доступными действиями.</td><td>PHP</td></tr>
<tr><td><a href="../responsible_persons/card_print.php"><code>responsible_persons/card_print.php</code></a></td><td>Ответственные заказчиков: полный печатный вид карточки в пределах прав пользователя.</td><td>PHP</td></tr>
<tr><td><a href="../responsible_persons/config.php"><code>responsible_persons/config.php</code></a></td><td>Ответственные заказчиков: подключение общего запуска из каталога раздела.</td><td>PHP</td></tr>
<tr><td><a href="../responsible_persons/create.php"><code>responsible_persons/create.php</code></a></td><td>Ответственные заказчиков: форма новой записи или черновика и проверка сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../responsible_persons/delete.php"><code>responsible_persons/delete.php</code></a></td><td>Ответственные заказчиков: архивирование записи после проверки права и версии.</td><td>PHP</td></tr>
<tr><td><a href="../responsible_persons/edit.php"><code>responsible_persons/edit.php</code></a></td><td>Ответственные заказчиков: редактирование с сохранением введённых полей и контролем версии.</td><td>PHP</td></tr>
<tr><td><a href="../responsible_persons/index.php"><code>responsible_persons/index.php</code></a></td><td>Ответственные заказчиков: реестр с фильтрами и серверными страницами до 25 записей.</td><td>PHP</td></tr>
</tbody></table>

## screenshots/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../screenshots/0.4.0/application/catalog/bank_guarantees-card-1440.png"><code>screenshots/0.4.0/application/catalog/bank_guarantees-card-1440.png</code></a></td><td>Раздел «Банковские гарантии»: карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/bank_guarantees-create-1440.png"><code>screenshots/0.4.0/application/catalog/bank_guarantees-create-1440.png</code></a></td><td>Раздел «Банковские гарантии»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/bank_guarantees-print-1440.png"><code>screenshots/0.4.0/application/catalog/bank_guarantees-print-1440.png</code></a></td><td>Раздел «Банковские гарантии»: печатная карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/commercial_offers-card-1440.png"><code>screenshots/0.4.0/application/catalog/commercial_offers-card-1440.png</code></a></td><td>Раздел «Коммерческие предложения»: карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/commercial_offers-create-1440.png"><code>screenshots/0.4.0/application/catalog/commercial_offers-create-1440.png</code></a></td><td>Раздел «Коммерческие предложения»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/commercial_offers-print-1440.png"><code>screenshots/0.4.0/application/catalog/commercial_offers-print-1440.png</code></a></td><td>Раздел «Коммерческие предложения»: печатная карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/contracts-card-1440.png"><code>screenshots/0.4.0/application/catalog/contracts-card-1440.png</code></a></td><td>Раздел «Договоры»: карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/contracts-create-1440.png"><code>screenshots/0.4.0/application/catalog/contracts-create-1440.png</code></a></td><td>Раздел «Договоры»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/contracts-print-1440.png"><code>screenshots/0.4.0/application/catalog/contracts-print-1440.png</code></a></td><td>Раздел «Договоры»: печатная карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/customers-card-1440.png"><code>screenshots/0.4.0/application/catalog/customers-card-1440.png</code></a></td><td>Раздел «Заказчики»: карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/customers-card-390.png"><code>screenshots/0.4.0/application/catalog/customers-card-390.png</code></a></td><td>Раздел «Заказчики»: карточка, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/customers-create-1440.png"><code>screenshots/0.4.0/application/catalog/customers-create-1440.png</code></a></td><td>Раздел «Заказчики»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/customers-create-390.png"><code>screenshots/0.4.0/application/catalog/customers-create-390.png</code></a></td><td>Раздел «Заказчики»: форма создания, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/customers-print-1440.png"><code>screenshots/0.4.0/application/catalog/customers-print-1440.png</code></a></td><td>Раздел «Заказчики»: печатная карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/dashboard-manager-1440.png"><code>screenshots/0.4.0/application/catalog/dashboard-manager-1440.png</code></a></td><td>Раздел «Главная»: роль «Руководитель», ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/dashboard-user-1440.png"><code>screenshots/0.4.0/application/catalog/dashboard-user-1440.png</code></a></td><td>Раздел «Главная»: роль «Пользователь», ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/executors-card-1440.png"><code>screenshots/0.4.0/application/catalog/executors-card-1440.png</code></a></td><td>Раздел «Сотрудники»: карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/executors-create-1440.png"><code>screenshots/0.4.0/application/catalog/executors-create-1440.png</code></a></td><td>Раздел «Сотрудники»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/executors-print-1440.png"><code>screenshots/0.4.0/application/catalog/executors-print-1440.png</code></a></td><td>Раздел «Сотрудники»: печатная карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/login-1440.png"><code>screenshots/0.4.0/application/catalog/login-1440.png</code></a></td><td>Раздел «Вход»: экран, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/login-390.png"><code>screenshots/0.4.0/application/catalog/login-390.png</code></a></td><td>Раздел «Вход»: экран, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/responsible_persons-card-1440.png"><code>screenshots/0.4.0/application/catalog/responsible_persons-card-1440.png</code></a></td><td>Раздел «Ответственные заказчиков»: карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/responsible_persons-create-1440.png"><code>screenshots/0.4.0/application/catalog/responsible_persons-create-1440.png</code></a></td><td>Раздел «Ответственные заказчиков»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/responsible_persons-print-1440.png"><code>screenshots/0.4.0/application/catalog/responsible_persons-print-1440.png</code></a></td><td>Раздел «Ответственные заказчиков»: печатная карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/tenders-card-1440.png"><code>screenshots/0.4.0/application/catalog/tenders-card-1440.png</code></a></td><td>Раздел «Тендеры»: карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/tenders-card-390.png"><code>screenshots/0.4.0/application/catalog/tenders-card-390.png</code></a></td><td>Раздел «Тендеры»: карточка, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/tenders-create-1440.png"><code>screenshots/0.4.0/application/catalog/tenders-create-1440.png</code></a></td><td>Раздел «Тендеры»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/tenders-create-390.png"><code>screenshots/0.4.0/application/catalog/tenders-create-390.png</code></a></td><td>Раздел «Тендеры»: форма создания, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/catalog/tenders-print-1440.png"><code>screenshots/0.4.0/application/catalog/tenders-print-1440.png</code></a></td><td>Раздел «Тендеры»: печатная карточка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/contacts-1440.png"><code>screenshots/0.4.0/application/contacts-1440.png</code></a></td><td>Раздел «Ответственные заказчиков»: реестр, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/contracts-1440.png"><code>screenshots/0.4.0/application/contracts-1440.png</code></a></td><td>Раздел «Договоры»: реестр, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/customers-1440.png"><code>screenshots/0.4.0/application/customers-1440.png</code></a></td><td>Раздел «Заказчики»: реестр, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/dashboard-1440.png"><code>screenshots/0.4.0/application/dashboard-1440.png</code></a></td><td>Раздел «Главная»: экран, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/dashboard-390.png"><code>screenshots/0.4.0/application/dashboard-390.png</code></a></td><td>Раздел «Главная»: экран, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/dictionaries-1440.png"><code>screenshots/0.4.0/application/dictionaries-1440.png</code></a></td><td>Раздел «Справочники»: экран, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/employees-1440.png"><code>screenshots/0.4.0/application/employees-1440.png</code></a></td><td>Раздел «Сотрудники»: реестр, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/guarantees-1440.png"><code>screenshots/0.4.0/application/guarantees-1440.png</code></a></td><td>Раздел «Банковские гарантии»: реестр, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/manifest.json"><code>screenshots/0.4.0/application/manifest.json</code></a></td><td>Состав галереи и происхождение снимков рабочего приложения.</td><td>JSON</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/offers-1440.png"><code>screenshots/0.4.0/application/offers-1440.png</code></a></td><td>Раздел «Коммерческие предложения»: реестр, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/tender-create-1440.png"><code>screenshots/0.4.0/application/tender-create-1440.png</code></a></td><td>Раздел «Тендеры»: форма создания, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/application/tenders-1440.png"><code>screenshots/0.4.0/application/tenders-1440.png</code></a></td><td>Раздел «Тендеры»: реестр, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-administrator-1440.png"><code>screenshots/0.4.0/installer/installer-administrator-1440.png</code></a></td><td>Мастер установки: доступ администратора, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-administrator-390.png"><code>screenshots/0.4.0/installer/installer-administrator-390.png</code></a></td><td>Мастер установки: доступ администратора, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-database-1440.png"><code>screenshots/0.4.0/installer/installer-database-1440.png</code></a></td><td>Мастер установки: параметры базы, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-database-390.png"><code>screenshots/0.4.0/installer/installer-database-390.png</code></a></td><td>Мастер установки: параметры базы, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-requirements-1440.png"><code>screenshots/0.4.0/installer/installer-requirements-1440.png</code></a></td><td>Мастер установки: проверка требований, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-requirements-390.png"><code>screenshots/0.4.0/installer/installer-requirements-390.png</code></a></td><td>Мастер установки: проверка требований, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-review-1440.png"><code>screenshots/0.4.0/installer/installer-review-1440.png</code></a></td><td>Мастер установки: подтверждение, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-review-390.png"><code>screenshots/0.4.0/installer/installer-review-390.png</code></a></td><td>Мастер установки: подтверждение, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-success-1440.png"><code>screenshots/0.4.0/installer/installer-success-1440.png</code></a></td><td>Мастер установки: готовая установка, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-success-390.png"><code>screenshots/0.4.0/installer/installer-success-390.png</code></a></td><td>Мастер установки: готовая установка, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-welcome-1440.png"><code>screenshots/0.4.0/installer/installer-welcome-1440.png</code></a></td><td>Мастер установки: начало, ширина 1440 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/installer-welcome-390.png"><code>screenshots/0.4.0/installer/installer-welcome-390.png</code></a></td><td>Мастер установки: начало, ширина 390 px.</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/0.4.0/installer/manifest.json"><code>screenshots/0.4.0/installer/manifest.json</code></a></td><td>Состав галереи и происхождение снимков мастера установки.</td><td>JSON</td></tr>
</tbody></table>

## settings/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../settings/check_orphaned_files.php"><code>settings/check_orphaned_files.php</code></a></td><td>Находит старые приватные файлы без текущих и исторических ссылок.</td><td>PHP</td></tr>
<tr><td><a href="../settings/clean_orphaned_files.php"><code>settings/clean_orphaned_files.php</code></a></td><td>Повторно проверяет выбранные кандидаты и безопасно удаляет только сироты.</td><td>PHP</td></tr>
<tr><td><a href="../settings/data_loader.php"><code>settings/data_loader.php</code></a></td><td>Загружает данные вкладок, количества и независимые страницы списков настроек.</td><td>PHP</td></tr>
<tr><td><a href="../settings/dict_handler.php"><code>settings/dict_handler.php</code></a></td><td>Добавляет, изменяет и удаляет элементы только разрешённых справочников.</td><td>PHP</td></tr>
<tr><td><a href="../settings/handlers.php"><code>settings/handlers.php</code></a></td><td>Принимает разрешённые операции настроек с проверкой CSRF и прав.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_backup.php"><code>settings/tab_backup.php</code></a></td><td>Создание и список SQL-копий, восстановление и проверка целостности файлов.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_dictionaries.php"><code>settings/tab_dictionaries.php</code></a></td><td>Таблицы пяти справочников и встроенные формы добавления и изменения.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_history.php"><code>settings/tab_history.php</code></a></td><td>Общий журнал аудита с фильтрами и переходами к истории записи.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_permissions.php"><code>settings/tab_permissions.php</code></a></td><td>Состояние PHP и хранилища, проверка и очистка неиспользуемых файлов.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_platform.php"><code>settings/tab_platform.php</code></a></td><td>Название организации и загрузка значка рабочего пространства.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_seo.php"><code>settings/tab_seo.php</code></a></td><td>Формы заголовков и описаний страниц с контролем доступных ключей.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_support.php"><code>settings/tab_support.php</code></a></td><td>Сохранённый отключённый фрагмент прежней вкладки помощи; в меню не выводится.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_templates.php"><code>settings/tab_templates.php</code></a></td><td>Выбор и предпросмотр тем оформления рабочего пространства.</td><td>PHP</td></tr>
<tr><td><a href="../settings/tab_users.php"><code>settings/tab_users.php</code></a></td><td>Список аккаунтов с отдельными правами, состоянием и действиями администратора.</td><td>PHP</td></tr>
</tbody></table>

## tenders/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../tenders/card.php"><code>tenders/card.php</code></a></td><td>Тендеры: полная карточка со связями, документами и доступными действиями.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/card_print.php"><code>tenders/card_print.php</code></a></td><td>Тендеры: полный печатный вид карточки в пределах прав пользователя.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/config.php"><code>tenders/config.php</code></a></td><td>Тендеры: подключение общего запуска из каталога раздела.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/create.php"><code>tenders/create.php</code></a></td><td>Тендеры: форма новой записи или черновика и проверка сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/delete.php"><code>tenders/delete.php</code></a></td><td>Тендеры: архивирование записи после проверки права и версии.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/edit.php"><code>tenders/edit.php</code></a></td><td>Тендеры: редактирование с сохранением введённых полей и контролем версии.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/index.php"><code>tenders/index.php</code></a></td><td>Тендеры: реестр с фильтрами и серверными страницами до 25 записей.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/search_customers.php"><code>tenders/search_customers.php</code></a></td><td>Тендеры: поиск заказчиков для формы.</td><td>PHP</td></tr>
<tr><td><a href="../tenders/search_platforms.php"><code>tenders/search_platforms.php</code></a></td><td>Тендеры: поиск торговых площадок для формы.</td><td>PHP</td></tr>
</tbody></table>

## tests/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../tests/attribution-browser.cjs"><code>tests/attribution-browser.cjs</code></a></td><td>Изолированный настоящий браузер: штатная подпись, скрытие/подмена/удаление, окно 1 px и возврат к обычной ширине.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/business_http_smoke.py"><code>tests/business_http_smoke.py</code></a></td><td>Серверный проход по основным бизнес-формам: создание, изменение и отклонение некорректных значений.</td><td>Python</td></tr>
<tr><td><a href="../tests/business_validation.php"><code>tests/business_validation.php</code></a></td><td>Проверка полей, дат, сумм, реквизитов и ссылок через общий PHP-проверяющий компонент с настоящей тестовой БД.</td><td>PHP</td></tr>
<tr><td><a href="../tests/business_workflow.php"><code>tests/business_workflow.php</code></a></td><td>Проверка черновиков, связей тендер/предложение/договор/гарантия, выдачи доступа сотруднику и смены собственного пароля в изолированной БД.</td><td>PHP</td></tr>
<tr><td><a href="../tests/create_baseline.js"><code>tests/create_baseline.js</code></a></td><td>Создаёт небольшой синтетический набор для браузерных проверок и сохраняет идентификаторы в игнорируемом файле.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/dashboard-pressed-contrast.cjs"><code>tests/dashboard-pressed-contrast.cjs</code></a></td><td>Измеряет читаемость виджетов главной страницы при наведении, фокусе и нажатии; сохраняет визуальные подтверждения на стенде.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/dashboard-stat-states.cjs"><code>tests/dashboard-stat-states.cjs</code></a></td><td>Проверяет состояния плиток статистики, фон, рамку и читаемость текста в темах оформления.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/dashboard_state.php"><code>tests/dashboard_state.php</code></a></td><td>Проверяет выбранный год, месячные диапазоны и состояние данных главной страницы средствами PHP.</td><td>PHP</td></tr>
<tr><td><a href="../tests/db.php"><code>tests/db.php</code></a></td><td>Проверяет соединение, схему, ключи и допустимость тестового окружения перед сценариями с БД.</td><td>PHP</td></tr>
<tr><td><a href="../tests/deploy_routes.py"><code>tests/deploy_routes.py</code></a></td><td>Сверяет правила разрешённых и запрещённых HTTP-путей в конфигурациях веб-сервера и локального маршрутизатора.</td><td>Python</td></tr>
<tr><td><a href="../tests/distribution-privacy.py"><code>tests/distribution-privacy.py</code></a></td><td>Проверяет состав подготовленной поставки на запрещённые каталоги, выгрузки и совпадения с переданными закрытыми образцами.</td><td>Python</td></tr>
<tr><td><a href="../tests/documentation-consistency.py"><code>tests/documentation-consistency.py</code></a></td><td>Проверяет относительные ссылки, якоря, SVG, каталоги файлов, маршрутов и таблиц.</td><td>Python</td></tr>
<tr><td><a href="../tests/e2e/accounts-v3.spec.js"><code>tests/e2e/accounts-v3.spec.js</code></a></td><td>Проверяет сохранение/снятие связи с сотрудником, версии учётной записи, конфликт 409 и раздельные права; подтверждает, что старые поля сотрудника не меняют авторизацию.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/attachment-labels.spec.js"><code>tests/e2e/attachment-labels.spec.js</code></a></td><td>Создаёт по два вложения для трёх редакторов и проверяет уникальность идентификаторов, независимость флажков удаления и нейтральный заголовок группы.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/browser.spec.js"><code>tests/e2e/browser.spec.js</code></a></td><td>Проверяет реальные браузерные страницы, навигацию, формы и ошибки JavaScript на подготовленном стенде.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/business.spec.js"><code>tests/e2e/business.spec.js</code></a></td><td>Проходит создание и изменение семи разделов, ошибки дат/сумм/дубликатов/связей, сохранение цепочки при архивировании и явную выдачу доступа сотруднику.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/contact-browser.spec.js"><code>tests/e2e/contact-browser.spec.js</code></a></td><td>Проверяет в браузере форму ответственного лица, связанные поля и подтверждённый перенос контакта.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/deadline-boundary.spec.js"><code>tests/e2e/deadline-boundary.spec.js</code></a></td><td>Создаёт сроки по обе стороны текущего времени и проверяет совпадение главной страницы и отфильтрованного списка без пересечения диапазонов.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/fixtures.js"><code>tests/e2e/fixtures.js</code></a></td><td>Общие синтетические данные для браузерных сценариев: согласованные заказчики, профили, тендеры и документы.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/form-state.spec.js"><code>tests/e2e/form-state.spec.js</code></a></td><td>Проверяет, что ответ 422 сохраняет подпись выбранного заказчика и его идентификатор в новой и изменяемой форме.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/form-ui.spec.js"><code>tests/e2e/form-ui.spec.js</code></a></td><td>Проверяет клавиатуру и отмену редактора справочника, подписи полей без JavaScript и безопасное отображение текста сотрудника в списке выбора.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/foundation.spec.js"><code>tests/e2e/foundation.spec.js</code></a></td><td>Два независимых клиента, конфликт версий, исторические вложения, архив/восстановление, раздельные права, CSRF и запреты демонстрационного режима.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/helpers.js"><code>tests/e2e/helpers.js</code></a></td><td>Общие функции входа, HTTP-запросов, чтения тестовой БД и очистки принадлежащих сценарию данных.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/lookup-keyboard.spec.js"><code>tests/e2e/lookup-keyboard.spec.js</code></a></td><td>Проверяет стрелки/Enter/Escape/Tab в поиске заказчика и тендера, устаревшие ответы и сброс дочерней связи после смены заказчика.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/maintenance.spec.js"><code>tests/e2e/maintenance.spec.js</code></a></td><td>Проверяет, что исключительная блокировка копирования приостанавливает запись, но сохраняет вход и чтение; очистка отвергает чужие, свежие и используемые документы.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/native-filters.spec.js"><code>tests/e2e/native-filters.spec.js</code></a></td><td>Отправляет настоящие GET-формы фильтров и сверяет применённые значения, сброс, переходы и сохранение контекста.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/platform-v3.spec.js"><code>tests/e2e/platform-v3.spec.js</code></a></td><td>Проверяет общий health GET/HEAD без сессии, фильтры истории, доступную диагностику и совпадение сроков/графиков со списками.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/product-ux.spec.js"><code>tests/e2e/product-ux.spec.js</code></a></td><td>Пустые результаты и сброс, HTTP-ошибки карточек, архив по версии, возврат того же ID и сохранение текста устаревшего редактора.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/profile-v3.spec.js"><code>tests/e2e/profile-v3.spec.js</code></a></td><td>Проверяет смену собственного пароля с текущим паролем, ограничения режима чтения/демо и отзыв старой сессии.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/relations.spec.js"><code>tests/e2e/relations.spec.js</code></a></td><td>Проверяет запрет противоречащей смены заказчика тендера при существующих гарантиях, включая сохранённые архивные связи.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/security-extra.spec.js"><code>tests/e2e/security-extra.spec.js</code></a></td><td>Проверяет право и принадлежность документов, немедленный отзыв сессии после сброса пароля и отсутствие обратной синхронизации старых полей сотрудника.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/security.spec.js"><code>tests/e2e/security.spec.js</code></a></td><td>Проверяет анонимный доступ, подмену метода, отсутствие/ошибку CSRF и попытки пользователя без прав открыть разделы и административные действия.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/seo.spec.js"><code>tests/e2e/seo.spec.js</code></a></td><td>Проверяет существующие ключи страниц и отказ некорректным метаданным без повреждения прежних настроек.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/settings-extra.spec.js"><code>tests/e2e/settings-extra.spec.js</code></a></td><td>Настоящий PNG принимается как значок сайта; SVG, подмена содержимого, чрезмерный размер и габариты отвергаются с сохранением прежнего значка.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/settings.spec.js"><code>tests/e2e/settings.spec.js</code></a></td><td>Проверяет поля настроек, смену темы, действия справочников и создание/проверку/замену/удаление снимков целостности.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/uploads.spec.js"><code>tests/e2e/uploads.spec.js</code></a></td><td>Проверяет группы ZIP тендера и документы других разделов, совпадение скачанных байтов, неверный формат/размер/имя, замену и сохранение файлов для истории.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/e2e/users.spec.js"><code>tests/e2e/users.spec.js</code></a></td><td>Создаёт отдельный доступ, меняет шесть групп прав, отключает/включает, сбрасывает пароль и удаляет его; проверяет дубликаты, массивы и длину пароля в байтах.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/filters-dom.cjs"><code>tests/filters-dom.cjs</code></a></td><td>Автономно проверяет раскрытие фильтров и счётчик применённых значений на браузерных HTML-примерах, без подключения к БД.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/foundation_security.php"><code>tests/foundation_security.php</code></a></td><td>Проверяет роли и действия, режим чтения/демо, безопасные адреса возврата и очистку секретов в данных истории средствами PHP.</td><td>PHP</td></tr>
<tr><td><a href="../tests/foundation_transactions.php"><code>tests/foundation_transactions.php</code></a></td><td>В настоящей тестовой БД проверяет целостность транзакций, версии, историю, архив, откат ошибок и сохранение документов.</td><td>PHP</td></tr>
<tr><td><a href="../tests/hosting-package.py"><code>tests/hosting-package.py</code></a></td><td>Распаковывает архив в отдельную папку, сверяет все файлы и контрольные суммы, синтаксис PHP и подпись; не выполняет установку в рабочую БД.</td><td>Python</td></tr>
<tr><td><a href="../tests/installer-browser.cjs"><code>tests/installer-browser.cjs</code></a></td><td>Проходит настоящий мастер на копии исходников или распакованного архива: чистая/учебная установка, непустая база и отказ DDL, экран 320 px и очистка собственных временных баз.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/installer-db.php"><code>tests/installer-db.php</code></a></td><td>Служебный JSON-мост браузерного теста: создаёт, проверяет и удаляет только базы со строго ограниченными случайными именами; отдельно проверяет подключение учётной записи только для чтения.</td><td>PHP</td></tr>
<tr><td><a href="../tests/installer-router.php"><code>tests/installer-router.php</code></a></td><td>Только локальный маршрутизатор тестового PHP-сервера, использующий корень скопированной поставки.</td><td>PHP</td></tr>
<tr><td><a href="../tests/installer-storage-qa.py"><code>tests/installer-storage-qa.py</code></a></td><td>На собственном локальном HTTP-сервере проверяет закрытое хранилище и отказ до записи секретов при доступном приватном файле, перенаправлении или неверном контрольном ответе.</td><td>Python</td></tr>
<tr><td><a href="../tests/installer.php"><code>tests/installer.php</code></a></td><td>Проверяет правила мастера без БД: конфигурацию, пароль, указатель установленной системы, блокировки, PDF и ZIP.</td><td>PHP</td></tr>
<tr><td><a href="../tests/layout-five-fixes.cjs"><code>tests/layout-five-fixes.cjs</code></a></td><td>Узкий браузерный набор для исправлений компоновки, размеров управляющих элементов и текста в обеих темах.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/monitor.py"><code>tests/monitor.py</code></a></td><td>Проверяет обработку состояний локального монитора, пороги, ошибки и формирование безопасного результата на тестовых входах.</td><td>Python</td></tr>
<tr><td><a href="../tests/nginx-config.py"><code>tests/nginx-config.py</code></a></td><td>Проверяет пример Nginx на изолированной конфигурации, разрешённые маршруты и запреты служебных путей; рабочую службу не перезапускает.</td><td>Python</td></tr>
<tr><td><a href="../tests/pagination-browser.cjs"><code>tests/pagination-browser.cjs</code></a></td><td>PHP формирует настоящие управляющие элементы страниц; браузер проверяет их обработчики на перехваченных локальных страницах без БД и учётных данных.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/pagination-qa.cjs"><code>tests/pagination-qa.cjs</code></a></td><td>Читает ожидаемый порядок ID из локальной тестовой БД и обходит все страницы семи списков по 10/25 строк; не скрывает повторные строки глобальным удалением дубликатов.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/pagination.php"><code>tests/pagination.php</code></a></td><td>Проверяет размер 10/25, пустые списки, границы страниц, независимые параметры, сохранение фильтров и экранирование ссылок без подключения к БД.</td><td>PHP</td></tr>
<tr><td><a href="../tests/public-demo.php"><code>tests/public-demo.php</code></a></td><td>Проверяет отдельные публичные роли и общие серверные запреты режима демонстрации; не переносит общий пароль в пользовательскую установку.</td><td>PHP</td></tr>
<tr><td><a href="../tests/qa-environment.php"><code>tests/qa-environment.php</code></a></td><td>Проверяет допустимые и недопустимые параметры тестового окружения, чтобы сценарии не приняли рабочую БД за стенд.</td><td>PHP</td></tr>
<tr><td><a href="../tests/qa_guard.php"><code>tests/qa_guard.php</code></a></td><td>Общая проверка режима testing, имени базы и локального сервера.</td><td>PHP</td></tr>
<tr><td><a href="../tests/release-build.py"><code>tests/release-build.py</code></a></td><td>Временные копии репозитория: состав двух архивов, повторяемость сборки, исключения и сверка реестра/Git-индекса; сеть и публикация не выполняются.</td><td>Python</td></tr>
<tr><td><a href="../tests/restore.php"><code>tests/restore.php</code></a></td><td>Восстанавливает SQL-копию в явно указанную отдельную тестовую БД и сравнивает таблицы, строки и содержимое.</td><td>PHP</td></tr>
<tr><td><a href="../tests/run-quality.cjs"><code>tests/run-quality.cjs</code></a></td><td>Последовательно запускает наборы без БД, с БД и через HTTP; сохраняет итоговые статусы.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/security_helpers.php"><code>tests/security_helpers.php</code></a></td><td>Проверяет безопасные пути документов, HTTP-методы, CSRF и вспомогательные функции защиты средствами PHP.</td><td>PHP</td></tr>
<tr><td><a href="../tests/seed.php"><code>tests/seed.php</code></a></td><td>Подготавливает тестовые роли, права и случайные пароли в изолированной БД; секреты сохраняет в игнорируемом файле.</td><td>PHP</td></tr>
<tr><td><a href="../tests/seo-visual-fixture.php"><code>tests/seo-visual-fixture.php</code></a></td><td>Добавляет несколько синтетических SEO-строк только в пустую таблицу локального стенда.</td><td>PHP</td></tr>
<tr><td><a href="../tests/ui-refresh-focused.cjs"><code>tests/ui-refresh-focused.cjs</code></a></td><td>Снимает состояния плиток, строк, навигации и фильтров для узкой проверки оформления на синтетическом локальном стенде.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/ui_assets.php"><code>tests/ui_assets.php</code></a></td><td>Проверяет общие иконки, адреса CSS/JavaScript и управление версиями ресурсов без обращения к БД.</td><td>PHP</td></tr>
<tr><td><a href="../tests/ux-audit.cjs"><code>tests/ux-audit.cjs</code></a></td><td>Обходит доступные страницы в браузере и записывает размеры, ошибки и снимки для визуального просмотра на стенде.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/ux-engines.cjs"><code>tests/ux-engines.cjs</code></a></td><td>Сравнивает выбранные браузерные движки на существующих страницах стенда; успех одного движка не означает поддержку всех браузеров.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/ux-fixtures.cjs"><code>tests/ux-fixtures.cjs</code></a></td><td>Подготавливает синтетические примеры для расширенного набора визуальных проверок; не предназначен для рабочего сайта.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/ux-interactions.cjs"><code>tests/ux-interactions.cjs</code></a></td><td>Проверяет настоящие пользовательские взаимодействия: навигацию, фокус и доступные управляющие элементы.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/ux-login-audit.cjs"><code>tests/ux-login-audit.cjs</code></a></td><td>Проверяет страницу входа на разных ширинах, видимость полей, клавиатурный фокус и геометрию.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/ux-print-audit.cjs"><code>tests/ux-print-audit.cjs</code></a></td><td>Проверяет печатные страницы, их ширину и обязательные сведения разработчика.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-accessibility.cjs"><code>tests/visual-accessibility.cjs</code></a></td><td>Измеряет доступные подписи, фокус и состояния полей в браузере; не заменяет ручную проверку экранным диктором.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-baseline.cjs"><code>tests/visual-baseline.cjs</code></a></td><td>Собирает исходные снимки и размеры страниц для сравнения последующих изменений оформления.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-contact-gallery.cjs"><code>tests/visual-contact-gallery.cjs</code></a></td><td>Создаёт обзорные листы из готовых снимков, сохраняя оригиналы; длинные страницы показывает верхним и нижним фрагментом.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-fixtures.cjs"><code>tests/visual-fixtures.cjs</code></a></td><td>Создаёт длинные синтетические записи и имена документов в локальной тестовой базе для проверки переносов и заполненных карточек.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-geometry-selftest.cjs"><code>tests/visual-geometry-selftest.cjs</code></a></td><td>Проверяет сам измеритель геометрии на намеренно правильных и сломанных примерах, чтобы исключить ложный успешный результат.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-geometry.cjs"><code>tests/visual-geometry.cjs</code></a></td><td>Общий измеритель переполнения, пересечений, таблиц, полей и действий.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-matrix.cjs"><code>tests/visual-matrix.cjs</code></a></td><td>Последовательно обходит набор страниц в двух темах и выбранных ширинах; сохраняет снимки и измерения.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-print-inspect.py"><code>tests/visual-print-inspect.py</code></a></td><td>Анализирует полученные печатные материалы и результат вывода; используется после браузерного формирования PDF.</td><td>Python</td></tr>
<tr><td><a href="../tests/visual-print.cjs"><code>tests/visual-print.cjs</code></a></td><td>Формирует настоящие браузерные PDF заполненных синтетических карточек; исходные сведения берёт только из разрешённого локального стенда.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/visual-status.cjs"><code>tests/visual-status.cjs</code></a></td><td>Собирает заполненные состояния статусов для проверки подписей, переносов и размеров элементов.</td><td>JavaScript</td></tr>
<tr><td><a href="../tests/workflow-http.cjs"><code>tests/workflow-http.cjs</code></a></td><td>Проверяет сквозные связи, черновики и права через настоящие HTTP-запросы на изолированном стенде; очищает собственные синтетические записи.</td><td>JavaScript</td></tr>
</tbody></table>

## themes/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../themes/default/bank_guarantees.css"><code>themes/default/bank_guarantees.css</code></a></td><td>Стили раздела «Банковские гарантии» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/charts.css"><code>themes/default/charts.css</code></a></td><td>Стили раздела «месячных графиков» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/commercial_offers.css"><code>themes/default/commercial_offers.css</code></a></td><td>Стили раздела «Коммерческие предложения» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/contracts.css"><code>themes/default/contracts.css</code></a></td><td>Стили раздела «Договоры» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/customers.css"><code>themes/default/customers.css</code></a></td><td>Стили раздела «Заказчики» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/executors.css"><code>themes/default/executors.css</code></a></td><td>Стили раздела «Сотрудники» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/filters.css"><code>themes/default/filters.css</code></a></td><td>Стили раздела «фильтров реестра» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/home.css"><code>themes/default/home.css</code></a></td><td>Стили раздела «главной страницы» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/instruction.css"><code>themes/default/instruction.css</code></a></td><td>Стили раздела «пользовательского руководства» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/login.css"><code>themes/default/login.css</code></a></td><td>Стили раздела «формы входа» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/main.css"><code>themes/default/main.css</code></a></td><td>Стили раздела «общей навигации и страниц» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/pagination.css"><code>themes/default/pagination.css</code></a></td><td>Стили раздела «навигации по страницам» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/responsible_persons.css"><code>themes/default/responsible_persons.css</code></a></td><td>Стили раздела «Ответственные заказчиков» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/settings.css"><code>themes/default/settings.css</code></a></td><td>Стили раздела «настроек» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/tenders.css"><code>themes/default/tenders.css</code></a></td><td>Стили раздела «Тендеры» для темы «Классическая».</td><td>CSS</td></tr>
<tr><td><a href="../themes/default/theme_info.json"><code>themes/default/theme_info.json</code></a></td><td>Название, версия и описание темы «Классическая».</td><td>JSON</td></tr>
<tr><td><a href="../themes/minimal/bank_guarantees.css"><code>themes/minimal/bank_guarantees.css</code></a></td><td>Стили раздела «Банковские гарантии» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/charts.css"><code>themes/minimal/charts.css</code></a></td><td>Стили раздела «месячных графиков» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/commercial_offers.css"><code>themes/minimal/commercial_offers.css</code></a></td><td>Стили раздела «Коммерческие предложения» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/contracts.css"><code>themes/minimal/contracts.css</code></a></td><td>Стили раздела «Договоры» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/customers.css"><code>themes/minimal/customers.css</code></a></td><td>Стили раздела «Заказчики» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/executors.css"><code>themes/minimal/executors.css</code></a></td><td>Стили раздела «Сотрудники» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/filters.css"><code>themes/minimal/filters.css</code></a></td><td>Стили раздела «фильтров реестра» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/home.css"><code>themes/minimal/home.css</code></a></td><td>Стили раздела «главной страницы» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/instruction.css"><code>themes/minimal/instruction.css</code></a></td><td>Стили раздела «пользовательского руководства» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/login.css"><code>themes/minimal/login.css</code></a></td><td>Стили раздела «формы входа» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/main.css"><code>themes/minimal/main.css</code></a></td><td>Стили раздела «общей навигации и страниц» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/pagination.css"><code>themes/minimal/pagination.css</code></a></td><td>Стили раздела «навигации по страницам» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/responsible_persons.css"><code>themes/minimal/responsible_persons.css</code></a></td><td>Стили раздела «Ответственные заказчиков» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/settings.css"><code>themes/minimal/settings.css</code></a></td><td>Стили раздела «настроек» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/tenders.css"><code>themes/minimal/tenders.css</code></a></td><td>Стили раздела «Тендеры» для темы «Минимальная».</td><td>CSS</td></tr>
<tr><td><a href="../themes/minimal/theme_info.json"><code>themes/minimal/theme_info.json</code></a></td><td>Название, версия и описание темы «Минимальная».</td><td>JSON</td></tr>
</tbody></table>

## tools/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../tools/check_publication.py"><code>tools/check_publication.py</code></a></td><td>Проверка Gitleaks с подтверждением публичных хешей вместо исключения каталогов.</td><td>Python</td></tr>

<tr><td><a href="../tools/security_public_values.json"><code>tools/security_public_values.json</code></a></td><td>Проверенные открытые отпечатки и идентификаторы; данные авторизации отсутствуют.</td><td>JSON</td></tr>
</tbody></table>

## users/

<table width="100%"><thead><tr><th align="left" width="420">Файл</th><th align="left" width="500">Назначение</th><th align="left" width="100">Тип</th></tr></thead><tbody>
<tr><td><a href="../users/add.php"><code>users/add.php</code></a></td><td>Явное создание аккаунта и назначение отдельных прав администратором.</td><td>PHP</td></tr>
<tr><td><a href="../users/delete.php"><code>users/delete.php</code></a></td><td>Удаление разрешённого аккаунта с защитой последнего администратора.</td><td>PHP</td></tr>
<tr><td><a href="../users/edit.php"><code>users/edit.php</code></a></td><td>Изменение аккаунта с проверкой версии, полей и последнего администратора.</td><td>PHP</td></tr>
<tr><td><a href="../users/toggle.php"><code>users/toggle.php</code></a></td><td>Изменение активности аккаунта с проверкой прав и допустимого состояния.</td><td>PHP</td></tr>
</tbody></table>

