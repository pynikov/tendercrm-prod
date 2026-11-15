<p align="center"><img src="assets/docs/tendercrm-mark.svg" width="112" alt="TenderCRM — молоток закупок"></p>

<h1 align="center">TenderCRM</h1>

<p align="center"><strong>Закупки · Заказчики · Предложения · Договоры · Гарантии</strong></p>

<p align="center"><strong>Версия 0.4.0</strong> &nbsp; · &nbsp; Веб-приложение для команды закупок</p>

<p align="center"><a href="https://tendercrm.wdsr.ru/"><strong>🚀 Открыть демонстрацию</strong></a> &nbsp; · &nbsp; <a href="https://github.com/pynikov/tendercrm-prod/releases/latest"><strong>📦 Скачать установщик</strong></a> &nbsp; · &nbsp; <a href="https://tendercrm.wdsr.ru/instruction.php"><strong>📖 Руководство по CRM</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr><td align="center" width="250"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" height="64" alt="📌 Обзор"></picture></a></td><td align="center" width="250"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" height="64" alt="🔑 Демо и пароли"></picture></a></td><td align="center" width="250"><a href="#installation"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" height="64" alt="🛠️ Установка"></picture></a></td><td align="center" width="250"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" height="64" alt="💻 Основные экраны"></picture></a></td></tr>
<tr><td align="center" width="250"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" height="64" alt="🧭 Архитектура"></picture></a></td><td align="center" width="250"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" height="64" alt="📂 Структура"></picture></a></td><td align="center" width="250"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" height="64" alt="🌐 Публичная часть"></picture></a></td><td align="center" width="250"><a href="#workspaces"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" height="64" alt="👥 Кабинеты"></picture></a></td></tr>
<tr><td align="center" width="250"><a href="#administration"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" height="64" alt="🔐 Администрирование"></picture></a></td><td align="center" width="250"><a href="#backend"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" height="64" alt="🔧 Серверная часть"></picture></a></td><td align="center" width="250"><a href="#technologies"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" height="64" alt="🧰 Технологии"></picture></a></td><td align="center" width="250"><a href="#database"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" height="64" alt="💾 База данных"></picture></a></td></tr>
<tr><td align="center" width="250"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/13-mobile.svg"><img src="docs/assets/menu/13.svg" width="160" height="64" alt="🕘 История"></picture></a></td><td align="center" width="250"><a href="docs/INDEX.md"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/14-mobile.svg"><img src="docs/assets/menu/14.svg" width="160" height="64" alt="📚 Документация"></picture></a></td><td align="center" width="250"><a href="https://github.com/pynikov/tendercrm-prod/releases/latest"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/15-mobile.svg"><img src="docs/assets/menu/15.svg" width="160" height="64" alt="📦 Скачать версию"></picture></a></td><td align="center" width="250"><a href="https://tendercrm.wdsr.ru/"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/16-mobile.svg"><img src="docs/assets/menu/16.svg" width="160" height="64" alt="🚀 Открыть демо"></picture></a></td></tr>
</table>

---

<a id="overview"></a>

## 📌 Описание приложения

**TenderCRM** — система для ручного ведения закупок, заказчиков и связанных сделок. Команда хранит сведения о процедурах, предложениях, договорах и гарантиях, прикладывает документы и видит историю изменений в одном рабочем пространстве.

Пользователь заводит заказчика и контактных лиц, выбирает сотрудника, заполняет предложение или тендер. Из доступной карточки можно перейти к договору и обеспечению, проверить сроки и скачать документы. Неизвестные сведения разрешено сохранить в черновике и дополнить позже; рабочая запись проходит проверку полноты.

**Рабочий путь:** заказчик и ответственные → предложение или тендер → договор → гарантия → исполнение и архив.
<table width="100%">
<thead><tr>
<th align="left" width="330">Направление</th>
<th align="left" width="670">Что делает пользователь</th>
</tr></thead>
<tbody>
<tr><td>Закупки и предложения</td><td>Ведёт номер, предмет, суммы, сроки, площадку, статус заявки и результат; связывает предложение с тендером, если такая связь известна.</td></tr>
<tr><td>Заказчики и контакты</td><td>Сохраняет российские, иностранные или пока неизвестные реквизиты организации, её контактных лиц и примечания.</td></tr>
<tr><td>Договоры и обеспечение</td><td>Учитывает период действия, стоимость и автопродление договора, банк, вид гарантии и связанные процедуры.</td></tr>
<tr><td>Документы</td><td>Прикладывает разрешённые файлы; скачивает текущие вложения и доступные версии из истории после проверки прав.</td></tr>
<tr><td>Совместная работа</td><td>Видит автора и различия версий; при конфликте получает сохранённый ввод и возможность открыть актуальную запись.</td></tr>
<tr><td>Контроль и порядок</td><td>Смотрит ближайшие сроки и месячные графики, ищет записи, архивирует их с сохранением ID и восстанавливает допустимую версию.</td></tr>
</tbody>
</table>

<details>
<summary><strong>👥 Роли и доступ · 3 роли</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="260">Роль</th>
<th align="left" width="170">Код</th>
<th align="left" width="570">Рабочее пространство</th>
</tr></thead>
<tbody>
<tr><td>Администратор</td><td><code>Администратор</code></td><td>Все семь бизнес-реестров, аккаунты, права, справочники и восемь вкладок настроек. Нельзя лишить систему последнего управляющего администратора.</td></tr>
<tr><td>Руководитель</td><td><code>Руководитель</code></td><td>Бизнес-разделы, карточки, документы, история и разрешённые операции без административных настроек.</td></tr>
<tr><td>Пользователь</td><td><code>Пользователь</code></td><td>Только назначенные разделы с отдельными правами чтения, изменения и архива; ответственные наследуют доступ к заказчикам.</td></tr>
</tbody>
</table>

Профиль сотрудника сам по себе не создаёт доступ. Учётную запись выдаёт администратор отдельно. Режим «Только чтение» ограничивает изменения даже у администратора; вне общей демонстрации пользователь может сменить свой пароль. В публичной демонстрации запрещена и смена пароля.

Одна установка объединяет команду с общей базой заказчиков и сделок. Права назначаются на раздел целиком; ограничений по владельцу отдельной записи нет.

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>

## 🔑 Демонстрация и доступы

Откройте [демонстрационную платформу](https://tendercrm.wdsr.ru/) и выберите готовое рабочее место. Для ручного входа используйте таблицу. Все указанные ниже логины и пароли предназначены **только для отдельной публичной демонстрации**.

**Общий пароль публичных аккаунтов:** `Demo-ReadOnly-2026!`

Можно изучать главную, списки, формы, карточки, печать и доступную историю. Сохранение, загрузка файлов, архивирование, изменение настроек и пароля запрещены сервером. SQL-копии закрыты даже публичному администратору. Записи и документы вымышлены; реальные рабочие материалы сюда загружать не следует.

<details>
<summary><strong>🔑 Все демонстрационные доступы · 3 учётные записи</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="200">Кабинет</th>
<th align="left" width="320">Разделы для просмотра</th>
<th align="left" width="220">Логин</th>
<th align="left" width="260">Пароль</th>
</tr></thead>
<tbody>
<tr><td>Администратор</td><td>Все бизнес-разделы и настройки; без сохранения и SQL-экспорта.</td><td><code>demo.admin</code></td><td><code>Demo-ReadOnly-2026!</code></td></tr>
<tr><td>Руководитель</td><td>Бизнес-разделы и их документы, без административных настроек.</td><td><code>demo.manager</code></td><td><code>Demo-ReadOnly-2026!</code></td></tr>
<tr><td>Пользователь — пример сотрудника</td><td>Тендеры, заказчики и ответственные, коммерческие предложения.</td><td><code>demo.user</code></td><td><code>Demo-ReadOnly-2026!</code></td></tr>
</tbody>
</table>

</details>

### Учебные данные в собственной установке

Вариант «Учебный пример» создаёт **273 бизнес-записи и 284 вложения**: 37 заказчиков, 31 сотрудника, 43 ответственных, 61 тендер, 38 предложений, 34 договора и 29 гарантий. Три группы документов тендеров представлены 183 ZIP-архивами; остальные разделы — 101 PDF-файлом. В каждом реестре больше 25 записей, поэтому можно проверить следующую страницу.

Тендеры распределены по 24 месяцам текущего и следующего года. Будущие предложения, договоры и гарантии сохранены черновиками. Даты добавления заказчиков и сотрудников распределены по последним 12 месяцам.

Собственная учебная установка **позволяет изменения**. Выбранные вами логин и пароль администратора сохраняются; три дополнительных ролевых аккаунта получают разные случайные пароли, показанные один раз. Общий пароль публичной демонстрации в такую установку не переносится. Для рабочей базы выберите «Чистая система». [Подробнее о демонстрации](docs/DEMO.md).


<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="installation"></a>

## 🛠️ Установка

### Установка через браузер на обычный хостинг

1. Скачайте **TenderCRM-0.4.0-hosting.zip** из [релиза](https://github.com/pynikov/tendercrm-prod/releases/latest).
2. Подключите отдельный сайт с HTTPS, выберите PHP 8.3 или новее, создайте пустую базу MySQL/MariaDB и пользователя с доступом к этой базе.
3. Распакуйте **весь архив** в каталог сайта, включая скрытые `.htaccess` и `.user.ini`.
4. Откройте адрес сайта. При отсутствии установки приложение перейдёт к мастеру.
5. Пройдите проверку хостинга, введите параметры базы и выберите место закрытого хранения документов.
6. Задайте свой логин и пароль администратора. На шаге подтверждения выберите чистую систему или учебный пример.
7. Дождитесь завершения. Сохраните свои доступы, а при учебном наполнении — показанные один раз пароли дополнительных ролей.
8. Откройте вход и авторизуйтесь созданным аккаунтом.

После успеха повторный запуск мастера заблокирован ответом 410. **install.php не удаляется:** это подписанный файл выпуска. Не удаляйте и не меняйте его для повторной установки. При ошибке создания таблиц мастер сохраняет блокировку; сначала разберите причину и подготовьте новую пустую базу, не повторяйте импорт поверх частично созданной схемы.

<details>
<summary><strong>🛠️ Как начинается установка 0.4.0</strong></summary>

Откройте сайт после распаковки архива и начните настройку.

<p align="center"><a href="screenshots/0.4.0/installer/installer-welcome-1440.png"><img src="screenshots/0.4.0/installer/installer-welcome-1440.png" width="900" alt="Начало установки TenderCRM 0.4.0"></a></p>

*Владелец новой установки. Версия 0.4.0 · 31.10.2026. Мастер установки TenderCRM 0.4.0 — пример заполнения.*

</details>

### Где хранить документы

<table width="100%">
<thead><tr>
<th align="left" width="330">Вариант</th>
<th align="left" width="670">Что выбирает пользователь</th>
</tr></thead>
<tbody>
<tr><td>Автоматический выбор</td><td>Мастер сначала ищет доступное место вне каталога сайта. Если хостинг ограничивает путь, проверяет защищённую папку внутри сайта.</td></tr>
<tr><td>Внешний путь вручную</td><td>Новая пустая папка вне публичного каталога. Мастер проверяет путь и права; символические ссылки и переходы через .. не допускаются.</td></tr>
<tr><td>Защищённая папка сайта</td><td>Для ограниченного хостинга. До записи секретов мастер проверяет по HTTP реальный запрет доступа к папке и приватным форматам. Если защита не подтверждена, установка не продолжается.</td></tr>
</tbody>
</table>

Не задавайте права 777. Защитные файлы и маркеры созданного хранилища должны сохраняться. Правила `.htaccess` относятся к Apache; для Nginx нужны соответствующие правила веб-сервера. После переноса сайта закрытость папки проверяют заново.

<details>
<summary><strong>🛠️ Требования хостинга и библиотеки · 6 групп</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Требование</th>
<th align="left" width="670">Что проверяется</th>
</tr></thead>
<tbody>
<tr><td>PHP 8.3+</td><td>Сессии, безопасная случайность, хеширование паролей, необходимые функции и запись служебных файлов.</td></tr>
<tr><td>Расширения PHP</td><td>PDO/pdo_mysql, mbstring, fileinfo, OpenSSL, DOM, JSON, session, hash и filter.</td></tr>
<tr><td>MySQL 8.0.16+ / MariaDB 10.6+</td><td>Пустая база, InnoDB, utf8mb4, создание таблиц и ключей.</td></tr>
<tr><td>Загрузка файлов</td><td>Включённые file_uploads и подходящие лимиты PHP. Приложение проверяет тип и размер каждого вложения.</td></tr>
<tr><td>HTTPS и хранилище</td><td>HTTPS для внешнего сайта, доступные приватные сессии и временные папки. Обычный HTTP допускается на локальном стенде.</td></tr>
<tr><td>Веб-сервер</td><td>Nginx с PHP-FPM либо Apache с PHP и запретом доступа к служебным каталогам. npm и Composer для запуска CRM не нужны.</td></tr>
</tbody>
</table>

</details>

**После установки:** проверьте название компании, справочники, профили сотрудников и права аккаунтов. Добавьте заказчика и тестовую запись, проверьте скачивание документа и полный цикл резервного восстановления на копии. Учётные записи не появляются автоматически от добавления профиля.

Полные исходники, тесты и документация находятся в **TenderCRM-0.4.0-source.zip**. [Подробная инструкция и CLI-вариант](docs/INSTALL.md) · [Руководство по CRM](https://tendercrm.wdsr.ru/instruction.php) · [Требования безопасности](SECURITY.md).


<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>

## 💻 Основные экраны

Реальные рабочие пространства TenderCRM **0.4.0**, снятые в Microsoft Edge 31.10.2026. Каждый экран раскрывается отдельно и открывается в полном размере. Данные вымышлены, публичные кабинеты доступны только для просмотра.

[Полный каталог: 52 снимка с ролями и состояниями](docs/SCREENSHOTS.md) · [Карта всех экранов](docs/UI_MAP.md).

<details>
<summary><strong>💻 Вход в систему</strong></summary>

Выбор одного из трёх публичных кабинетов либо ручной вход по логину и паролю.

<p align="center"><a href="screenshots/0.4.0/application/catalog/login-1440.png"><img src="screenshots/0.4.0/application/catalog/login-1440.png" width="900" alt="Вход в систему — Гость"></a></p>

*Гость. Версия 0.4.0 · 31.10.2026 · 1440 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Главная администратора</strong></summary>

Шесть счётчиков и графиков, ближайшие сроки и последние изменения доступных разделов.

<p align="center"><a href="screenshots/0.4.0/application/dashboard-1440.png"><img src="screenshots/0.4.0/application/dashboard-1440.png" width="900" alt="Главная администратора — Администратор"></a></p>

*Администратор. Версия 0.4.0 · 31.10.2026 · 1440 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Рабочее место руководителя</strong></summary>

Бизнес-показатели и разделы команды без административных настроек.

<p align="center"><a href="screenshots/0.4.0/application/catalog/dashboard-manager-1440.png"><img src="screenshots/0.4.0/application/catalog/dashboard-manager-1440.png" width="900" alt="Рабочее место руководителя — Руководитель"></a></p>

*Руководитель. Версия 0.4.0 · 31.10.2026 · 1440 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Рабочее место пользователя</strong></summary>

Главная показывает только разделы, назначенные этому аккаунту.

<p align="center"><a href="screenshots/0.4.0/application/catalog/dashboard-user-1440.png"><img src="screenshots/0.4.0/application/catalog/dashboard-user-1440.png" width="900" alt="Рабочее место пользователя — Пользователь"></a></p>

*Пользователь. Версия 0.4.0 · 31.10.2026 · 1440 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Реестр тендеров</strong></summary>

Записи с фильтрами, суммами, сроками и переходом между страницами.

<p align="center"><a href="screenshots/0.4.0/application/tenders-1440.png"><img src="screenshots/0.4.0/application/tenders-1440.png" width="900" alt="Реестр тендеров — Администратор"></a></p>

*Администратор. Версия 0.4.0 · 31.10.2026 · 1440 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Карточка тендера</strong></summary>

Полные сведения о процедуре, связи, документы и доступные действия.

<p align="center"><a href="screenshots/0.4.0/application/catalog/tenders-card-1440.png"><img src="screenshots/0.4.0/application/catalog/tenders-card-1440.png" width="900" alt="Карточка тендера — Администратор"></a></p>

*Администратор. Версия 0.4.0 · 31.10.2026 · 1440 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Справочники</strong></summary>

Пять последовательных справочников в общей панели настроек.

<p align="center"><a href="screenshots/0.4.0/application/dictionaries-1440.png"><img src="screenshots/0.4.0/application/dictionaries-1440.png" width="900" alt="Справочники — Администратор"></a></p>

*Администратор. Версия 0.4.0 · 31.10.2026 · 1440 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Главная на телефоне</strong></summary>

Та же демонстрация на экране шириной 390 пикселей.

<p align="center"><a href="screenshots/0.4.0/application/dashboard-390.png"><img src="screenshots/0.4.0/application/dashboard-390.png" width="390" alt="Главная на телефоне — Администратор"></a></p>

*Администратор. Версия 0.4.0 · 31.10.2026 · 390 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Форма тендера на телефоне</strong></summary>

Полная форма с рабочими полями; в публичной демонстрации сохранение отключено.

<p align="center"><a href="screenshots/0.4.0/application/catalog/tenders-create-390.png"><img src="screenshots/0.4.0/application/catalog/tenders-create-390.png" width="390" alt="Форма тендера на телефоне — Администратор"></a></p>

*Администратор. Версия 0.4.0 · 31.10.2026 · 390 px. Публичная демонстрация, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Проверка требований установщика</strong></summary>

Расширения PHP, требования среды и доступность приватного хранения перед подключением базы.

<p align="center"><a href="screenshots/0.4.0/installer/installer-requirements-1440.png"><img src="screenshots/0.4.0/installer/installer-requirements-1440.png" width="900" alt="Проверка требований TenderCRM 0.4.0"></a></p>

*Владелец новой установки. Версия 0.4.0 · 31.10.2026. Мастер установки TenderCRM 0.4.0 — пример заполнения.*

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="architecture"></a>

## 🧭 Архитектура комплекса

<p align="center"><a href="assets/docs/platform.svg"><img src="assets/docs/platform.svg" width="1000" alt="Архитектура TenderCRM: роли, рабочие разделы, данные и документы"></a></p>

<details>
<summary><strong>🧩 Компоненты платформы · 6 компонентов</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Компонент</th>
<th align="left" width="670">Назначение</th>
</tr></thead>
<tbody>
<tr><td>Роли и права</td><td>Определяют доступ к разделам и отдельно к чтению, изменению и архивированию; режим только чтения ограничивает все роли.</td></tr>
<tr><td>Браузерные кабинеты</td><td>Показывают главную, формы, полные карточки, таблицы и сворачиваемые фильтры в двух темах.</td></tr>
<tr><td>Бизнес-цепочка</td><td>Связывает заказчика, ответственное лицо, предложение, тендер, договор и обеспечение.</td></tr>
<tr><td>Совместная работа</td><td>Версии записей и транзакции сохраняют изменения; конфликт не затирает правку другого пользователя.</td></tr>
<tr><td>Администрирование</td><td>Отдельные аккаунты, восемь вкладок настроек, справочники, диагностика и резервные SQL-копии.</td></tr>
<tr><td>Данные и документы</td><td>16 таблиц MySQL/MariaDB и закрытое файловое хранилище; скачивание через авторизованный обработчик.</td></tr>
</tbody>
</table>

</details>

<p align="center"><a href="assets/docs/server.svg"><img src="assets/docs/server.svg" width="1000" alt="Сервер TenderCRM: HTTPS, веб-сервер, PHP, SQL и приватное хранилище"></a></p>

<details>
<summary><strong>🔧 Потоки серверной части · 8 потоков</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Поток</th>
<th align="left" width="670">Результат</th>
</tr></thead>
<tbody>
<tr><td>Браузер → веб-сервер</td><td>HTTPS доставляет страницы и разрешённые ресурсы; служебные каталоги и прямые документы закрыты.</td></tr>
<tr><td>Веб-сервер → PHP</td><td>Разрешённый обработчик запускает проверку подписи, конфигурации, сессии и доступа.</td></tr>
<tr><td>Форма → проверка → транзакция</td><td>Сервер проверяет поля, связи и версию; запись и журнал сохраняются совместно.</td></tr>
<tr><td>Форма → приватное хранилище</td><td>Тип, размер и принадлежность вложения проверяются перед сохранением; публичного пути к файлу нет.</td></tr>
<tr><td>Карточка → скачивание</td><td>Повторно проверяются права раздела и связь текущего или исторического документа с записью.</td></tr>
<tr><td>Главная → реестр</td><td>Нажатие месяца или срока открывает реестр с соответствующим фильтром.</td></tr>
<tr><td>Таймер → монитор</td><td>Локальные проверки HTTPS, служб, диска и копий записывают статус для администратора; внешних рассылок нет.</td></tr>
<tr><td>Оператор → полная копия</td><td>Согласованный снимок объединяет SQL, документы, конфигурацию и код; SQL-кнопка не заменяет его.</td></tr>
</tbody>
</table>

</details>

Схемы описывают поставляемое приложение и варианты установки. Правила для Nginx/PHP-FPM находятся в [deploy](deploy); Apache использует [.htaccess](.htaccess).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>

## 📂 Структура проекта

Репозиторий TenderCRM 0.4.0 содержит **437 файлов** и **35 каталогов** без корня. Полный состав приведён в [реестре файлов](docs/REPOSITORY_INVENTORY.json). Рабочие настройки, хранилище, журналы, сессии и установленные зависимости хранятся отдельно.

<p align="center"><a href="assets/docs/structure.svg"><img src="assets/docs/structure.svg" width="1000" alt="Структура TenderCRM: 437 файлов и 35 каталогов"></a></p>

<!-- inventory-summary:start -->
<p><strong>Файлы: 437 · Каталоги: 35.</strong> Корень учтён отдельно. <a href="docs/FILE_CATALOG.md">Назначение каждого файла</a> · <a href="docs/STRUCTURE.md">Все каталоги</a>.</p>
<!-- inventory-summary:end -->

В таблице количества **прямые**: файлы и подкаталоги непосредственно внутри указанной папки. В полном реестре также сохранены рекурсивные количества. Корень — отдельная строка, не дополнительный каталог.

<details>
<summary><strong>📂 35 каталогов и корень</strong></summary>

<table width="100%"><thead><tr><th align="left" width="300">Каталог</th><th align="left" width="560">Назначение</th><th align="left" width="80">Файлы напрямую</th><th align="left" width="80">Папки напрямую</th></tr></thead><tbody>
<tr><td><code>.</code></td><td>Корневые страницы, общая настройка, установка и документы выпуска.</td><td>45</td><td>21</td></tr>
<tr><td><code>.github/</code></td><td>Автоматические проверки репозитория на GitHub.</td><td>0</td><td>1</td></tr>
<tr><td><code>.github/workflows/</code></td><td>Сценарии CI: PHP, базы данных, браузер, документация и сборка.</td><td>4</td><td>0</td></tr>
<tr><td><code>app/</code></td><td>Общие компоненты приложения: доступ, данные, история, установка и представление.</td><td>18</td><td>0</td></tr>
<tr><td><code>assets/</code></td><td>Локальные стили и браузерные сценарии приложения.</td><td>20</td><td>1</td></tr>
<tr><td><code>assets/docs/</code></td><td>Векторные схемы и фирменный знак для документации.</td><td>6</td><td>1</td></tr>
<tr><td><code>assets/docs/technology-logos/</code></td><td>Оригинальные логотипы технологий, лицензия и источники.</td><td>15</td><td>0</td></tr>
<tr><td><code>bank_guarantees/</code></td><td>Раздел «Банковские гарантии»: реестр, формы, карточка, печать и архивирование.</td><td>8</td><td>0</td></tr>
<tr><td><code>bin/</code></td><td>Инструменты установки, миграции, инвентаризации и сборки выпуска.</td><td>4</td><td>0</td></tr>
<tr><td><code>commercial_offers/</code></td><td>Раздел «Коммерческие предложения»: реестр, формы, карточка, печать и архивирование.</td><td>8</td><td>0</td></tr>
<tr><td><code>contracts/</code></td><td>Раздел «Договоры»: реестр, формы, карточка, печать и архивирование.</td><td>8</td><td>0</td></tr>
<tr><td><code>customers/</code></td><td>Раздел «Заказчики»: реестр, формы, карточка, печать и архивирование.</td><td>7</td><td>0</td></tr>
<tr><td><code>database/</code></td><td>Начальная структура базы данных без рабочих записей.</td><td>1</td><td>1</td></tr>
<tr><td><code>database/migrations/</code></td><td>Контролируемое обновление структуры существующей базы.</td><td>1</td><td>0</td></tr>
<tr><td><code>deploy/</code></td><td>Примеры веб-сервера, PHP-FPM и эксплуатационного монитора.</td><td>8</td><td>0</td></tr>
<tr><td><code>docs/</code></td><td>Руководства пользователя и сопровождающего, каталоги файлов и устройства приложения.</td><td>29</td><td>1</td></tr>
<tr><td><code>docs/assets/</code></td><td>Локальные ресурсы документации.</td><td>0</td><td>2</td></tr>
<tr><td><code>docs/assets/menu/</code></td><td>Локальные кнопки единого меню разделов README.</td><td>32</td><td>0</td></tr>
<tr><td><code>docs/assets/wdsr/</code></td><td>Значки социальных ссылок, источники и лицензия CC0.</td><td>9</td><td>0</td></tr>
<tr><td><code>executors/</code></td><td>Раздел «Сотрудники»: реестр, формы, карточка, печать и архивирование.</td><td>7</td><td>0</td></tr>
<tr><td><code>resources/</code></td><td>Открытый ключ и данные проверки подписи приложения.</td><td>4</td><td>0</td></tr>
<tr><td><code>responsible_persons/</code></td><td>Раздел «Ответственные заказчиков»: реестр, формы, карточка, печать и архивирование.</td><td>7</td><td>0</td></tr>
<tr><td><code>screenshots/</code></td><td>Снимки реального интерфейса, сгруппированные по версии.</td><td>0</td><td>1</td></tr>
<tr><td><code>screenshots/0.4.0/</code></td><td>Галерея интерфейса для версии 0.4.0.</td><td>0</td><td>2</td></tr>
<tr><td><code>screenshots/0.4.0/application/</code></td><td>Снимки реального рабочего пространства и реестров демонстрации.</td><td>12</td><td>1</td></tr>
<tr><td><code>screenshots/0.4.0/application/catalog/</code></td><td>Дополнительные экраны форм, карточек и печати рабочей демонстрации.</td><td>29</td><td>0</td></tr>
<tr><td><code>screenshots/0.4.0/installer/</code></td><td>Снимки шести шагов мастера установки на широком и узком экране.</td><td>13</td><td>0</td></tr>
<tr><td><code>settings/</code></td><td>Содержимое восьми вкладок настроек и их обработчики.</td><td>14</td><td>0</td></tr>
<tr><td><code>tenders/</code></td><td>Раздел «Тендеры»: реестр, формы, карточка, печать и архивирование.</td><td>9</td><td>0</td></tr>
<tr><td><code>tests/</code></td><td>Проверки безопасности, бизнес-правил, установки, интерфейса и выпуска.</td><td>55</td><td>1</td></tr>
<tr><td><code>tests/e2e/</code></td><td>Браузерные проверки HTTP-операций на изолированном стенде.</td><td>25</td><td>0</td></tr>
<tr><td><code>themes/</code></td><td>Два варианта оформления рабочих страниц.</td><td>0</td><td>2</td></tr>
<tr><td><code>themes/default/</code></td><td>Классическая тема: стили общих страниц и отдельных реестров.</td><td>16</td><td>0</td></tr>
<tr><td><code>themes/minimal/</code></td><td>Минимальная тема: стили общих страниц и отдельных реестров.</td><td>16</td><td>0</td></tr>
<tr><td><code>tools/</code></td><td>Инструменты контроля оформления и безопасной публикации.</td><td>3</td><td>0</td></tr>
<tr><td><code>users/</code></td><td>Формы и операции управления учётными записями.</td><td>4</td><td>0</td></tr>
</tbody></table>

</details>

Архив для хостинга имеет собственный состав и реестр: тесты, документационные иллюстрации и исходная галерея в него не входят. [Подробная структура](docs/STRUCTURE.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>

## 🌐 Публичная часть

Посетитель может открыть форму входа и начальную установку. Рабочий аккаунт создаёт администратор; самостоятельной регистрации нет. В публичной демонстрации доступны специально опубликованные роли без права изменений.

<details>
<summary><strong>🌐 Страницы и ресурсы без рабочего кабинета · 6 записей</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Назначение</th>
<th align="left" width="300">Исходник</th>
</tr></thead>
<tbody>
<tr><td><code>/</code></td><td>Канонический вход гостя; после входа пользователь видит рабочую главную.</td><td><a href="index.php">index.php</a></td></tr>
<tr><td><code>/login.php</code></td><td>Совместимый адрес входа, нормализуемый к каноническому; не регистрация.</td><td><a href="login.php">login.php</a></td></tr>
<tr><td><code>/install.php</code></td><td>Мастер новой установки; не очищает непустую базу, после успеха закрыт ответом 410.</td><td><a href="install.php">install.php</a></td></tr>
<tr><td><code>/INSTALL.html</code></td><td>Статическая инструкция из архива: распаковка, шесть шагов и хранение документов.</td><td><a href="INSTALL.html">INSTALL.html</a></td></tr>
<tr><td><code>/favicon.php</code></td><td>Выдача разрешённой иконки без прямого доступа к закрытому хранилищу.</td><td><a href="favicon.php">favicon.php</a></td></tr>
<tr><td><code>/health.php</code></td><td>Минимальный статус HTTP 200/503 без сессии, версии пакетов, путей и реквизитов базы.</td><td><a href="health.php">health.php</a></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>⚖️ Условия и сопроводительные документы · 4 материала</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Материал</th>
<th align="left" width="670">Назначение</th>
</tr></thead>
<tbody>
<tr><td><a href="LICENSE">LICENSE</a></td><td>Условия WDSR Attribution License и сохранение видимых сведений разработчика.</td></tr>
<tr><td><a href="NOTICE">NOTICE</a></td><td>Полное первоначальное разрешение MIT и уведомление о первоначальных правах.</td></tr>
<tr><td><a href="SECURITY.md">SECURITY.md</a></td><td>Порядок сообщения о проблеме и требования безопасного развёртывания.</td></tr>
<tr><td><a href="docs/INDEX.md">docs/INDEX.md</a></td><td>Индекс документации полного архива исходников.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🧭 Совместимость и устаревшие инструменты · 3 адреса</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Адрес</th>
<th align="left" width="670">Текущее поведение</th>
</tr></thead>
<tbody>
<tr><td><code>/setup.php</code></td><td>Старая веб-установка недоступна; для CLI используется bin/install.php.</td></tr>
<tr><td><code>/fix-permissions.php</code></td><td>Старая веб-утилита изменения прав отключена; настройку выполняет администратор сервера.</td></tr>
<tr><td><code>/sync_executors.php</code></td><td>Совместимый POST перенаправляет к созданию аккаунта. Автоматически не создаёт логины и пароли из профилей сотрудников.</td></tr>
</tbody>
</table>

</details>

Публичного поиска компаний или закупок, маркетплейса, мобильного API и веб-регистрации в TenderCRM нет. Открытые руководства не дают доступа к рабочей базе или документам.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="workspaces"></a>

## 👥 Кабинеты и рабочие разделы

Администратор и руководитель работают с бизнес-разделами; пользователь видит только назначенные ему права. Ограничение относится к разделу, а не к отдельной «своей» записи. Карточка сотрудника и аккаунт для входа управляются отдельно.

В списках доступны **10 или 25 записей, максимум 25**. Поиск, фильтры, сортировка, страница и возврат из формы сохраняют рабочий контекст. На узком экране таблица становится карточками с подписями всех полей: колонки не исчезают, внутренней горизонтальной прокрутки нет.

<details>
<summary><strong>👥 Общие инструменты кабинетов · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Главная</td><td>Счётчики разрешённых разделов, шесть месячных графиков при полном доступе, сроки заявок/договоров/гарантий и последние изменения. Месяц и срок открывают реестр с соответствующими фильтрами.</td><td><code>/index.php</code></td></tr>
<tr><td>Мой профиль</td><td>Сведения собственного аккаунта и смена пароля с проверкой текущего. После смены прежние сессии отзываются; публичная демонстрация запрещает сохранение.</td><td><code>/profile.php</code></td></tr>
<tr><td>Инструкция</td><td>Сценарии работы с реестрами, формами, связями, документами, историей и архивом.</td><td><code>/instruction.php</code></td></tr>
<tr><td>История записи</td><td>Автор, действия, версия, значения до/после и доступные исторические вложения. Восстановление создаёт новую версию после текущей проверки.</td><td><code>/history.php?section=…&amp;id=…</code></td></tr>
<tr><td>Архив</td><td>Запись остаётся с тем же ID и документами; доступен просмотр архивного списка и разрешённое восстановление.</td><td><code>/archive.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Тендеры · 8 функций</strong></summary>

Ведёт процедуру закупки от известных исходных сведений до результата; автоматическая загрузка ЕИС не выполняется.

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск и фильтры по данным процедуры, заказчику, исполнителю, площадке, типу, статусу и результату; выбор периода и просмотр архива.</td><td><code>/tenders/index.php</code></td></tr>
<tr><td>Новая запись</td><td>Номер, объект, начальная цена, заказчик, исполнитель, вид закупки, площадка и ссылка на источник. Для начала черновика достаточно объекта закупки.</td><td><code>/tenders/create.php</code></td></tr>
<tr><td>Плановые сроки</td><td>Дата и время окончания подачи, плановые дата процедуры и дата итогов. Вариант «Без торгов» не подменяется фиктивной датой.</td><td><code>/tenders/edit.php</code></td></tr>
<tr><td>Фактический результат</td><td>Итоговая цена, победитель и фактическая дата итогов хранятся отдельно от плановых полей и справочного результата.</td><td><code>/tenders/edit.php</code></td></tr>
<tr><td>Обеспечение</td><td>Размеры обеспечения заявки и договора с точным отображением денежных сумм.</td><td><code>/tenders/edit.php</code></td></tr>
<tr><td>Три группы документов</td><td>Техническая документация, документы подачи и протоколы итогов добавляются и просматриваются отдельно.</td><td><code>/tenders/edit.php</code></td></tr>
<tr><td>Карточка и связи</td><td>Полные сведения и документы; переходы к связанным предложениям, договорам и гарантиям. Создание предложения или договора из доступного тендера.</td><td><code>/tenders/card.php</code></td></tr>
<tr><td>Печать</td><td>Отдельное представление полной записи для печати; сведения и доступные документы не скрываются за мобильной компоновкой.</td><td><code>/tenders/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Заказчики · 7 функций</strong></summary>

Хранит организацию, реквизиты и контактный контекст для связанных сделок.

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск по сведениям организации, контакты и список ответственных; фильтры состояния, периода и архива.</td><td><code>/customers/index.php</code></td></tr>
<tr><td>Новый заказчик</td><td>Полное наименование — минимальное поле черновика. Российские реквизиты проверяются при заполнении новой или изменённой рабочей записи.</td><td><code>/customers/create.php</code></td></tr>
<tr><td>Режим реквизитов</td><td>Для российской организации указываются ИНН и ОГРН, для иностранной — код страны и регистрационный номер. Пока неизвестные реквизиты можно заполнить позже.</td><td><code>/customers/edit.php</code></td></tr>
<tr><td>Контакты организации</td><td>Юридический адрес, руководитель, должность, телефон, email и примечание. Неизвестные значения показываются как неуказанные.</td><td><code>/customers/edit.php</code></td></tr>
<tr><td>Ответственные</td><td>Карточка содержит ссылку на отфильтрованный список ответственных этой компании. Сам список, создание и правка контактов открываются в разделе ответственных.</td><td><code>/customers/card.php</code></td></tr>
<tr><td>Карточка</td><td>Полные реквизиты, контакты организации и состояние записи; переходы к истории изменений и списку ответственных.</td><td><code>/customers/card.php</code></td></tr>
<tr><td>Печать</td><td>Печатное представление реквизитов и собственных контактных сведений организации.</td><td><code>/customers/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Ответственные · 7 функций</strong></summary>

Контактные лица заказчика; права чтения, изменения и архива наследуются от раздела заказчиков.

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Общий список</td><td>Поиск ФИО, должности и контактов; выбор организации, состояние записи и архив.</td><td><code>/responsible_persons/index.php</code></td></tr>
<tr><td>Создание</td><td>ФИО — минимальное поле черновика. Для рабочей записи обязательны ФИО, должность и заказчик; телефон и email необязательны.</td><td><code>/responsible_persons/create.php</code></td></tr>
<tr><td>Работа у заказчика</td><td>Создание и список могут открываться в контексте выбранного заказчика, сохраняя ссылку возврата.</td><td><code>/responsible_persons/create.php</code></td></tr>
<tr><td>Редактирование контакта</td><td>Должность, телефон, email, примечание и текущая организация доступны в одной форме.</td><td><code>/responsible_persons/edit.php</code></td></tr>
<tr><td>Перенос</td><td>Изменение организации требует явного подтверждения переноса; случайный выбор другого заказчика не сохраняется молча.</td><td><code>/responsible_persons/edit.php</code></td></tr>
<tr><td>Карточка</td><td>Полные данные контактного лица и переход к заказчику при наличии доступа.</td><td><code>/responsible_persons/card.php</code></td></tr>
<tr><td>Печать</td><td>Отдельная печатная карточка контакта.</td><td><code>/responsible_persons/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Сотрудники · 7 функций</strong></summary>

Профили участников работы; наличие профиля само по себе не даёт права входа.

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск сотрудника, должности и контактов; состояние профиля, период добавления и архив.</td><td><code>/executors/index.php</code></td></tr>
<tr><td>Профиль</td><td>ФИО — минимальное поле черновика; должность, телефон, email, рабочий статус и примечание дополняются отдельно.</td><td><code>/executors/create.php</code></td></tr>
<tr><td>Явная выдача доступа</td><td>Администратор может включить создание связанного аккаунта, задать логин и пароль с подтверждением. Обычное сохранение профиля не создаёт пользователя.</td><td><code>/executors/create.php</code></td></tr>
<tr><td>Изменение</td><td>Рабочие сведения редактируются независимо от административного управления ролью и правами аккаунта.</td><td><code>/executors/edit.php</code></td></tr>
<tr><td>Статус и архив</td><td>Неработающий или архивный профиль ограничивает связанный вход; восстановление профиля не включает аккаунт автоматически.</td><td><code>/executors/edit.php</code></td></tr>
<tr><td>Карточка</td><td>Контакты, состояние профиля, рабочие сведения и переход к истории изменений.</td><td><code>/executors/card.php</code></td></tr>
<tr><td>Печать</td><td>Полная карточка сотрудника для печати без раскрытия паролей и хешей.</td><td><code>/executors/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Договоры · 7 функций</strong></summary>

Учитывает предмет, сроки и стоимость. Договор можно вести самостоятельно или связать с тендером.

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск и фильтры сведений договора, заказчика, периода, состояния и архива; отбор по связанной сделке.</td><td><code>/contracts/index.php</code></td></tr>
<tr><td>Создание</td><td>Предмет — минимальное поле черновика; номер, заказчик, стоимость и плановые даты заполняются по известным данным.</td><td><code>/contracts/create.php</code></td></tr>
<tr><td>Связи</td><td>Необязательные тендер и коммерческое предложение должны относиться к согласованному заказчику. Договор можно начать из доступной исходной карточки.</td><td><code>/contracts/edit.php</code></td></tr>
<tr><td>Срок и автопродление</td><td>Плановые начало и окончание, явный выбор автопродления; неизвестное значение черновика не подставляется как «Да».</td><td><code>/contracts/edit.php</code></td></tr>
<tr><td>Документы</td><td>Договорные документы загружаются в закрытое хранилище и скачиваются после проверки прав.</td><td><code>/contracts/edit.php</code></td></tr>
<tr><td>Карточка и обеспечение</td><td>Полные сведения и связанные гарантии; из договора можно создать гарантию с переносом разрешённого контекста.</td><td><code>/contracts/card.php</code></td></tr>
<tr><td>Печать</td><td>Отдельная печатная карточка договора с периодом, суммой, связями и документами.</td><td><code>/contracts/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Банковские гарантии · 8 функций</strong></summary>

Ведёт банк, размер и стоимость обеспечения, сроки и связь с тендером или договором.

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск номера и банка, заказчик, периоды выдачи/окончания, состояние и архив.</td><td><code>/bank_guarantees/index.php</code></td></tr>
<tr><td>Новая гарантия</td><td>Банк-гарант — минимальное поле черновика; реестровый номер, размеры, стоимость и даты дополняются отдельно.</td><td><code>/bank_guarantees/create.php</code></td></tr>
<tr><td>Вид обеспечения</td><td>Вид обеспечения выбирается в форме: заявка, исполнение договора, гарантийные обязательства или иная гарантия.</td><td><code>/bank_guarantees/edit.php</code></td></tr>
<tr><td>Обязательные связи</td><td>Рабочая гарантия относится к заказчику. Для обеспечения заявки нужен тендер; для остальных видов — тендер либо договор.</td><td><code>/bank_guarantees/edit.php</code></td></tr>
<tr><td>Создание из договора</td><td>Доступный исходный договор передаёт согласованные сведения; недоступная или архивная связь не копируется.</td><td><code>/bank_guarantees/create.php</code></td></tr>
<tr><td>Документы</td><td>Файлы гарантии хранятся закрыто, исключённая текущая ссылка остаётся доступной через разрешённую историю.</td><td><code>/bank_guarantees/edit.php</code></td></tr>
<tr><td>Карточка</td><td>Полные сроки, суммы, вид обеспечения, заказчик и исходная сделка.</td><td><code>/bank_guarantees/card.php</code></td></tr>
<tr><td>Печать</td><td>Отдельная печатная карточка гарантии со всеми основными сведениями и документами.</td><td><code>/bank_guarantees/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Коммерческие предложения · 7 функций</strong></summary>

Фиксирует тему, тип, отправку и ответ по предложению, результат и документы.

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск по предложению и заказчику, фильтры периода и результата, рабочие записи, черновики и архив.</td><td><code>/commercial_offers/index.php</code></td></tr>
<tr><td>Создание</td><td>Тема — минимальное поле черновика; тип, заказчик и известные сроки заполняются без фиктивных значений.</td><td><code>/commercial_offers/create.php</code></td></tr>
<tr><td>Сроки и ответ</td><td>Плановые даты отправки и ответа, результат и примечание хранятся в одной форме.</td><td><code>/commercial_offers/edit.php</code></td></tr>
<tr><td>Связь с тендером</td><td>Необязательная связь; создание из доступного тендера переносит разрешённые сведения и согласованного заказчика.</td><td><code>/commercial_offers/edit.php</code></td></tr>
<tr><td>Документы</td><td>Файлы предложения доступны из карточки и разрешённых исторических версий.</td><td><code>/commercial_offers/edit.php</code></td></tr>
<tr><td>Карточка и договор</td><td>Полные сведения и связанные договоры; можно создать договор из предложения с сохранением контекста.</td><td><code>/commercial_offers/card.php</code></td></tr>
<tr><td>Печать</td><td>Отдельная печатная карточка предложения.</td><td><code>/commercial_offers/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🗂️ Общие действия записей · 6 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Действие</th>
<th align="left" width="520">Что происходит</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Черновик и рабочая запись</td><td>Черновику достаточно поля идентификации раздела; публикация требует текущей проверки полноты и связей.</td><td><code>*/create.php · */edit.php</code></td></tr>
<tr><td>Несохранённый ввод</td><td>Уход из изменённой формы требует подтверждения. После серверной ошибки текст восстанавливается; файл выбирают заново.</td><td><code>*/create.php · */edit.php</code></td></tr>
<tr><td>Конфликт версий</td><td>Устаревшая форма получает 409; её повторная отправка не затирает более новую запись.</td><td><code>*/edit.php</code></td></tr>
<tr><td>Архив и возврат</td><td>Архивирование требует отдельного права и версии; ID, связи и файлы сохраняются. Возврат не восстанавливает доступ аккаунта автоматически.</td><td><code>*/delete.php · /archive.php</code></td></tr>
<tr><td>История и версия</td><td>Автор, изменения и вложения. Восстановление допустимой версии проходит актуальные проверки и создаёт новое событие.</td><td><code>/history.php</code></td></tr>
<tr><td>Скачивание</td><td>Проверяется право раздела и точная принадлежность файла текущей записи или событию истории.</td><td><code>/download.php</code></td></tr>
</tbody>
</table>

</details>

[Карта 43 основных HTML-файлов и дополнительных состояний](docs/UI_MAP.md) · [Полный каталог HTTP-действий](docs/ROUTES.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="administration"></a>

## 🔐 Административный раздел

Настройки доступны только администратору. Руководитель и пользователь не получают административный доступ через известный URL. Режим чтения и публичная демонстрация сохраняют возможность изучить формы, но сервер отклоняет изменения.

<details>
<summary><strong>🔐 Учётные записи · 4 возможности</strong></summary>

Вкладка <code>/settings.php?tab=users</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>Список</td><td>Постраничный список аккаунтов; роль, активность, связанный сотрудник и режим чтения.</td></tr>
<tr><td>Создание и правка</td><td>Отдельные формы users/add.php и users/edit.php для логина, роли, связи с профилем и пароля.</td></tr>
<tr><td>Права действий</td><td>Для пользователя отдельно задаются чтение, изменение и архив шести групп; ответственные наследуют заказчиков.</td></tr>
<tr><td>Управление доступом</td><td>Включение/отключение и удаление аккаунта не уничтожают профиль сотрудника. Последний управляющий администратор защищён.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Файлы и хранилище · 4 возможности</strong></summary>

Вкладка <code>/settings.php?tab=permissions</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>Диагностика</td><td>Хранилище, права доступа, параметры PHP, расширения, лимиты и технические сведения представлены отдельными таблицами.</td></tr>
<tr><td>Контрольные снимки</td><td>Создание, проверка и удаление снимков целостности файлов приложения; это не резервная копия пользовательских данных.</td></tr>
<tr><td>Бесхозные файлы</td><td>Отдельное сканирование без удаления; очистка требует подтверждения и учитывает текущие, архивные и исторические ссылки.</td></tr>
<tr><td>Состояние сервера</td><td>Сводка состояния HTTPS, служб, диска и резервных копий. Монитор настраивает администратор сервера.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Справочники · 4 возможности</strong></summary>

Вкладка <code>/settings.php?tab=dictionaries</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>Пять списков</td><td>Тип закупки, статус заявки, результат, способ определения победителя и торговые площадки.</td></tr>
<tr><td>Изменение</td><td>Название и порядок, активность, добавление строки и правка на месте; отмена возвращает прежний вид без сохранения.</td></tr>
<tr><td>Завершённость</td><td>Статусы и результаты имеют устойчивый код и признак завершения; главная не определяет окончание по произвольному тексту названия.</td></tr>
<tr><td>Исторические значения</td><td>Отключённое использованное значение сохраняется в старой записи; новые связи выбираются из действующих. Пагинация максимум 25 отдельно для каждого списка.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Оформление · 2 возможности</strong></summary>

Вкладка <code>/settings.php?tab=templates</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>Две темы</td><td>default с янтарными акцентами и minimal с тёмными; выбранная тема обозначена, повторное применение заблокировано.</td></tr>
<tr><td>Общее оформление</td><td>Переключение влияет на интерфейс установки в целом; записи, права и документы не меняются.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Метаданные страниц · 2 возможности</strong></summary>

Вкладка <code>/settings.php?tab=seo</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>Поля страницы</td><td>Title, description, keywords и H1 для разрешённых ключей страниц.</td></tr>
<tr><td>Сохранение</td><td>Нативные формы сохраняют конкретную запись настроек; неизвестный ключ не создаёт произвольный обработчик или публичный маршрут.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Платформа · 3 возможности</strong></summary>

Вкладка <code>/settings.php?tab=platform</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>Компания</td><td>Название организации в общих элементах интерфейса.</td></tr>
<tr><td>Иконка</td><td>PNG/JPEG/GIF до 1 МиБ и 2048 px; SVG/ICO не принимаются. Разрешённая иконка выдаётся через favicon.php.</td></tr>
<tr><td>Сведения разработчика</td><td>Видимая атрибуция WDSR сохраняется независимо от собственного названия компании.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Резервные копии · 3 возможности</strong></summary>

Вкладка <code>/settings.php?tab=backup</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>SQL-копия</td><td>Ручное создание согласованного снимка базы с защитой от конкурирующей перезаписи имени.</td></tr>
<tr><td>Список файлов</td><td>Размер, дата, скачивание и удаление приватной копии; максимум 25 строк. В публичной демонстрации экспорт запрещён.</td></tr>
<tr><td>Границы</td><td>Кнопка не копирует документы, код и конфигурацию. Полное восстановление выполняет оператор на проверенной копии; веб-формы восстановления всей системы нет.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 История действий · 3 возможности</strong></summary>

Вкладка <code>/settings.php?tab=history</code>.

<table width="100%">
<thead><tr>
<th align="left" width="330">Инструмент</th>
<th align="left" width="670">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td>Журнал</td><td>Фильтры по разделу, пользователю и датам; автор, действие и изменения записи.</td></tr>
<tr><td>Переход к записи</td><td>Доступная бизнес-карточка и разрешённые детали истории открываются в пределах текущих прав.</td></tr>
<tr><td>Чувствительные настройки</td><td>История аккаунтов и настроек доступна администратору только для просмотра; общая история не восстанавливает пароли и права.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Административные обработчики · 8 групп</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="420">Операция</th>
<th align="left" width="580">Результат</th>
</tr></thead>
<tbody>
<tr><td>POST users/add.php · users/edit.php</td><td>Создание и правка аккаунта, роли, связи с сотрудником и прав действий.</td></tr>
<tr><td>POST users/toggle.php · users/delete.php</td><td>Изменение активности или удаление аккаунта при сохранении профиля и защите последнего администратора.</td></tr>
<tr><td>POST settings.php: change_theme</td><td>Смена выбранной темы всей установки.</td></tr>
<tr><td>POST settings.php: update_seo · update_platform</td><td>Метаданные разрешённых страниц, название компании и безопасная иконка.</td></tr>
<tr><td>POST settings.php: create_snapshot · verify_snapshot · delete_snapshot</td><td>Управление снимками целостности кода.</td></tr>
<tr><td>POST settings.php: create_backup · delete_backup</td><td>Создание и удаление приватных SQL-копий.</td></tr>
<tr><td>POST settings/dict_handler.php</td><td>Добавление, правка, переключение активности и удаление из пяти разрешённых справочников.</td></tr>
<tr><td>GET check_orphaned_files.php · POST clean_orphaned_files.php</td><td>Сканирование и отдельная подтверждённая очистка с повторной проверкой принадлежности файлов.</td></tr>
</tbody>
</table>

</details>

Все изменяющие операции проверяют сессию, CSRF и разрешение. [Все маршруты](docs/ROUTES.md) · [Безопасность](docs/SECURITY-ARCHITECTURE.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="backend"></a>

## 🔧 Серверная часть

<table width="100%">
<thead><tr><th align="left" width="250">Компонент</th><th align="left" width="450">Запуск</th><th align="left" width="300">Результат</th></tr></thead>
<tbody>
<tr><td><a href="app/bootstrap.php">app/bootstrap.php</a></td><td>Начало HTTP/CLI-запроса</td><td>Подпись → конфигурация → приватное хранилище → сессия/заголовки → PDO</td></tr>
<tr><td><a href="app/security.php">app/security.php</a></td><td>Каждый защищённый запрос</td><td>Сессия, роли/действия, CSRF, режимы чтения и демонстрации, разрешённые маршруты</td></tr>
<tr><td><a href="app/business_mutations.php">app/business_mutations.php</a></td><td>Сохранение/архив/восстановление</td><td>Транзакции, версия записи, журнал изменений и постоянные пути вложений</td></tr>
<tr><td><a href="app/business_workflow.php">app/business_workflow.php</a></td><td>Формы и серверная проверка</td><td>Черновики, связанные сделки, реквизиты и аккаунт сотрудника</td></tr>
<tr><td><a href="app/business_ui.php">app/business_ui.php</a></td><td>Списки/карточки/печать</td><td>Общие компоненты, корректное отображение неизвестных значений, точные денежные строки</td></tr>
<tr><td><a href="app/accounts.php">app/accounts.php</a></td><td>Администратор и профиль</td><td>Роли, гранулярные права, пароли и защита последнего администратора</td></tr>
<tr><td><a href="app/audit.php">app/audit.php</a></td><td>Внутри транзакции</td><td>История версий и удаление секретов из данных журнала</td></tr>
<tr><td><a href="app/maintenance.php">app/maintenance.php</a></td><td>Настройки и копия</td><td>Безопасное обслуживание, SQL-снимок и блокировка операций</td></tr>
<tr><td><a href="app/attribution.php">app/attribution.php</a></td><td>До обращения к БД</td><td>Локальная подпись, обязательная атрибуция и контроль ответа</td></tr>
<tr><td><a href="bin/install.php">bin/install.php</a></td><td>Командная строка, JSON через стандартный ввод</td><td>Чистая пустая БД → схема, справочники и первый администратор</td></tr>
<tr><td><a href="bin/migrate.php">bin/migrate.php</a></td><td>Командная строка, вручную</td><td>Аудит и повторяемая структурная миграция</td></tr>
<tr><td><a href="deploy/monitor.py">deploy/monitor.py</a></td><td>Командная строка или systemd; конфигурация JSON</td><td>HTTPS/сертификат/службы/диск/5xx/свежесть архива → локальный статус и журнал</td></tr>
<tr><td><a href="deploy/router.php">deploy/router.php</a></td><td>Только локальный сервер PHP</td><td>Запреты доступа для файлов и служебных каталогов</td></tr>
<tr><td><a href="deploy/attribution-prepend.php.example">deploy/attribution-prepend.php.example</a></td><td>Администратор PHP-FPM</td><td>Внешняя проверка под контролем администратора сервера до запуска PHP-обработчика; пример, не автоматическая установка</td></tr>
</tbody>
</table>

<details>
<summary><strong>🔧 CLI и инструменты выпуска · 5 сценариев</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="280">Сценарий</th>
<th align="left" width="280">Кто и как запускает</th>
<th align="left" width="440">Вход и результат</th>
</tr></thead>
<tbody>
<tr><td><a href="bin/install.php">bin/install.php</a></td><td>Администратор через PHP CLI</td><td>Параметры окружения и JSON первого администратора через stdin; пустая база получает схему и начальные справочники.</td></tr>
<tr><td><a href="bin/migrate.php">bin/migrate.php</a></td><td>Администратор при обновлении</td><td>Текущая база и параметры окружения; повторяемая миграция. --audit-only проверяет схему без прикладного сохранения.</td></tr>
<tr><td><a href="bin/build-release.py">bin/build-release.py</a></td><td>Сопровождающий через Python</td><td>Публичные исходники и подпись → воспроизводимые hosting/source ZIP; --check проверяет, --write-manifest обновляет реестр. Не подписывает и не публикует.</td></tr>
<tr><td><a href="bin/docs-inventory.py">bin/docs-inventory.py</a></td><td>Сопровождающий после фиксации файлов</td><td>Та же политика отбора сборщика → JSON файлов/каталогов, структура README и рисунка. Без сети и базы.</td></tr>
<tr><td><a href="deploy/monitor.py">deploy/monitor.py</a></td><td>Оператор или systemd timer</td><td>Внешняя закрытая конфигурация → локальный статус HTTPS, служб, диска и резервных копий; без email/Telegram.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🕒 Расписание и резервирование · 3 записи</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="230">Механизм</th><th align="left" width="390">Время / выражение</th><th align="left" width="150">Задание</th><th align="left" width="230">Назначение</th></tr></thead>
<tbody>
<tr><td>systemd timer</td><td>OnCalendar=*:0/5; RandomizedDelaySec=20; Persistent=true</td><td>tendercrm-monitor.service</td><td>Локальный контроль каждые 5 минут с разбросом до 20 секунд; пропущенное событие догоняется при запуске</td></tr>
<tr><td>systemd service</td><td>Type=oneshot; TimeoutStartSec=60</td><td>python3 /usr/local/sbin/tendercrm-monitor --config /etc/tendercrm-monitor/config.json</td><td>Системные проверки и атомарная публикация локального файла состояния JSON</td></tr>
<tr><td>Полное резервирование</td><td>Отдельная настройка владельца</td><td>база SQL, код, закрытые документы, секреты и серверная конфигурация</td><td>Расписание настраивает администратор сервера; кнопка SQL-копии в CRM сохраняет только базу данных</td></tr>
</tbody>
</table>

Таймер монитора запускается каждые пять минут с разбросом до 20 секунд. `OnCalendar` использует часовой пояс сервера; часовой пояс приложения задаёт `TENDERCRM_TIMEZONE`, по умолчанию `Europe/Moscow`. Таймер включает администратор сервера.

Полное резервирование оператор настраивает отдельно и проверяет восстановление.

</details>

<details>
<summary><strong>🌐 Браузерные JSON-обработчики · 9 записей</strong></summary>

Это внутренние обработчики текущей сессии, не публичный Mobile/REST SDK. Для изменения нужен X-CSRF-Token; ошибки обрабатываются по HTTP-статусу. Поисковые подсказки ограничены 20 результатами, что отличается от пагинации реестров 10/25.

<table width="100%"><thead><tr><th align="left" width="250">Метод / обработчик</th><th align="left" width="450">Вход</th><th align="left" width="300">Успешный ответ</th></tr></thead><tbody>
<tr><td><a href="tenders/search_customers.php">GET tenders/search_customers.php</a></td><td>q: строка 2–100 символов, поиск по ИНН/названию; только неархивные.</td><td>Массив максимум 20 объектов: id, inn, name.</td></tr>
<tr><td><a href="tenders/search_platforms.php">GET tenders/search_platforms.php</a></td><td>q: строка 2–100 символов; только активные площадки.</td><td>Массив максимум 20: id, name.</td></tr>
<tr><td><a href="contracts/customer_search.php">GET contracts/customer_search.php</a></td><td>query: строка 2–100 символов, поиск заказчика.</td><td>Массив максимум 20: id, inn, polnoe_naimenovanie.</td></tr>
<tr><td><a href="commercial_offers/customer_search.php">GET commercial_offers/customer_search.php</a></td><td>query: строка 2–100 символов, поиск заказчика.</td><td>Массив максимум 20: id, inn, polnoe_naimenovanie.</td></tr>
<tr><td><a href="bank_guarantees/customer_search.php">GET bank_guarantees/customer_search.php</a></td><td>query: строка 2–100; type=customer либо tender; для tender нужен положительный customer_id.</td><td>Заказчики: id/inn/polnoe_naimenovanie; тендеры: id/nomer_procedury, только выбранного заказчика.</td></tr>
<tr><td><a href="settings/check_orphaned_files.php">GET settings/check_orphaned_files.php</a></td><td>Администратор, диагностический запрос без удаления.</td><td>success, orphanedFiles, totalFiles, usedFiles. Сканирование учитывает текущие и исторические ссылки.</td></tr>
<tr><td><a href="settings/clean_orphaned_files.php">POST settings/clean_orphaned_files.php</a></td><td>JSON files: массив путей, максимум 1000; администратор с записью, CSRF.</td><td>success, deleted, errors. Принадлежность, возраст и ссылки повторно проверяются; режимы чтения и демонстрации запрещают эту операцию.</td></tr>
<tr><td><a href="settings/dict_handler.php">POST settings/dict_handler.php</a></td><td>JSON action=add/update/toggle/delete, table из пяти whitelist-справочников; id/name/sort_order/is_active и терминальный признак по операции.</td><td>JSON success либо error; созданный ID и данные по операции. Невалидная таблица/операция 400, поля 422, конфликт 409.</td></tr>
<tr><td><a href="health.php">GET/HEAD health.php</a></td><td>Общий служебный контроль без сессии и раскрытия конфигурации.</td><td>status=ok либо unavailable; HTTP200/503. HEAD не содержит тела.</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🔧 HTML GET-маршруты · 44 записи</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="400">Метод / адрес и исходник</th><th align="left" width="400">Результат</th><th align="left" width="200">Доступ</th></tr></thead>
<tbody>
<tr><td><code>GET</code><br><code>/</code><br><a href="index.php">index.php</a></td><td>Канонический вход для гостя; переход в рабочее пространство после входа</td><td>Гость</td></tr>
<tr><td><code>GET</code><br><code>/login.php</code><br><a href="login.php">login.php</a></td><td>Совместимый адрес входа; нормализация на канонический URL</td><td>Гость</td></tr>
<tr><td><code>GET</code><br><code>/index.php</code><br><a href="index.php">index.php</a></td><td>Показатели, сроки, последние изменения, шесть месячных графиков</td><td>По доступным разделам</td></tr>
<tr><td><code>GET</code><br><code>/profile.php</code><br><a href="profile.php">profile.php</a></td><td>Собственный аккаунт и штатная смена пароля</td><td>Авторизованный пользователь</td></tr>
<tr><td><code>GET</code><br><code>/instruction.php</code><br><a href="instruction.php">instruction.php</a></td><td>Руководство по работе с CRM</td><td>Авторизованный пользователь</td></tr>
<tr><td><code>GET</code><br><code>/settings.php</code><br><a href="settings.php">settings.php</a></td><td>Рабочее пространство настроек, восемь вкладок</td><td>Администратор</td></tr>
<tr><td><code>GET</code><br><code>/history.php?section=…&amp;id=…</code><br><a href="history.php">history.php</a></td><td>Версии записи, изменения, исторические документы</td><td>Чтение соответствующего раздела</td></tr>
<tr><td><code>GET</code><br><code>/tenders/index.php</code><br><a href="tenders/index.php">tenders/index.php</a></td><td>Тендеры: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/tenders/create.php</code><br><a href="tenders/create.php">tenders/create.php</a></td><td>Тендеры: Новая запись или черновик</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/tenders/edit.php?id=…</code><br><a href="tenders/edit.php">tenders/edit.php</a></td><td>Тендеры: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/tenders/card.php?id=…</code><br><a href="tenders/card.php">tenders/card.php</a></td><td>Тендеры: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/tenders/card_print.php?id=…</code><br><a href="tenders/card_print.php">tenders/card_print.php</a></td><td>Тендеры: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/customers/index.php</code><br><a href="customers/index.php">customers/index.php</a></td><td>Заказчики: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/customers/create.php</code><br><a href="customers/create.php">customers/create.php</a></td><td>Заказчики: Новая запись или черновик</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/customers/edit.php?id=…</code><br><a href="customers/edit.php">customers/edit.php</a></td><td>Заказчики: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/customers/card.php?id=…</code><br><a href="customers/card.php">customers/card.php</a></td><td>Заказчики: Полная карточка, история и доступные действия</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/customers/card_print.php?id=…</code><br><a href="customers/card_print.php">customers/card_print.php</a></td><td>Заказчики: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/responsible_persons/index.php</code><br><a href="responsible_persons/index.php">responsible_persons/index.php</a></td><td>Ответственные: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/responsible_persons/create.php</code><br><a href="responsible_persons/create.php">responsible_persons/create.php</a></td><td>Ответственные: Новая запись или черновик</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/responsible_persons/edit.php?id=…</code><br><a href="responsible_persons/edit.php">responsible_persons/edit.php</a></td><td>Ответственные: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/responsible_persons/card.php?id=…</code><br><a href="responsible_persons/card.php">responsible_persons/card.php</a></td><td>Ответственные: Полная карточка, история и доступные действия</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/responsible_persons/card_print.php?id=…</code><br><a href="responsible_persons/card_print.php">responsible_persons/card_print.php</a></td><td>Ответственные: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/executors/index.php</code><br><a href="executors/index.php">executors/index.php</a></td><td>Сотрудники: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/executors/create.php</code><br><a href="executors/create.php">executors/create.php</a></td><td>Сотрудники: Новая запись или черновик</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/executors/edit.php?id=…</code><br><a href="executors/edit.php">executors/edit.php</a></td><td>Сотрудники: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/executors/card.php?id=…</code><br><a href="executors/card.php">executors/card.php</a></td><td>Сотрудники: Полная карточка, история и доступные действия</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/executors/card_print.php?id=…</code><br><a href="executors/card_print.php">executors/card_print.php</a></td><td>Сотрудники: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/contracts/index.php</code><br><a href="contracts/index.php">contracts/index.php</a></td><td>Договоры: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/contracts/create.php</code><br><a href="contracts/create.php">contracts/create.php</a></td><td>Договоры: Новая запись или черновик</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/contracts/edit.php?id=…</code><br><a href="contracts/edit.php">contracts/edit.php</a></td><td>Договоры: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/contracts/card.php?id=…</code><br><a href="contracts/card.php">contracts/card.php</a></td><td>Договоры: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/contracts/card_print.php?id=…</code><br><a href="contracts/card_print.php">contracts/card_print.php</a></td><td>Договоры: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/bank_guarantees/index.php</code><br><a href="bank_guarantees/index.php">bank_guarantees/index.php</a></td><td>Банковские гарантии: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/bank_guarantees/create.php</code><br><a href="bank_guarantees/create.php">bank_guarantees/create.php</a></td><td>Банковские гарантии: Новая запись или черновик</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/bank_guarantees/edit.php?id=…</code><br><a href="bank_guarantees/edit.php">bank_guarantees/edit.php</a></td><td>Банковские гарантии: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/bank_guarantees/card.php?id=…</code><br><a href="bank_guarantees/card.php">bank_guarantees/card.php</a></td><td>Банковские гарантии: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/bank_guarantees/card_print.php?id=…</code><br><a href="bank_guarantees/card_print.php">bank_guarantees/card_print.php</a></td><td>Банковские гарантии: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/commercial_offers/index.php</code><br><a href="commercial_offers/index.php">commercial_offers/index.php</a></td><td>Коммерческие предложения: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/commercial_offers/create.php</code><br><a href="commercial_offers/create.php">commercial_offers/create.php</a></td><td>Коммерческие предложения: Новая запись или черновик</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/commercial_offers/edit.php?id=…</code><br><a href="commercial_offers/edit.php">commercial_offers/edit.php</a></td><td>Коммерческие предложения: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/commercial_offers/card.php?id=…</code><br><a href="commercial_offers/card.php">commercial_offers/card.php</a></td><td>Коммерческие предложения: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/commercial_offers/card_print.php?id=…</code><br><a href="commercial_offers/card_print.php">commercial_offers/card_print.php</a></td><td>Коммерческие предложения: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/users/add.php</code><br><a href="users/add.php">users/add.php</a></td><td>Добавление учётной записи</td><td>Администратор; в демонстрации — только просмотр</td></tr>
<tr><td><code>GET</code><br><code>/users/edit.php?id=…</code><br><a href="users/edit.php">users/edit.php</a></td><td>Редактирование учётной записи</td><td>Администратор; в демонстрации — только просмотр</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Сохранение и действия POST · 33 записи</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="400">Метод / адрес / исходник</th><th align="left" width="400">Результат</th><th align="left" width="200">Доступ</th></tr></thead>
<tbody>
<tr><td><code>POST /tenders/create.php</code><br><a href="tenders/create.php">tenders/create.php</a></td><td>Тендеры: Сохранить новую запись/черновик</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /tenders/edit.php</code><br><a href="tenders/edit.php">tenders/edit.php</a></td><td>Тендеры: Сохранить правку с _revision; конфликт 409</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /tenders/delete.php</code><br><a href="tenders/delete.php">tenders/delete.php</a></td><td>Тендеры: Перенести запись в архив, сохранить ID/документы/связи</td><td>Чтение и архивирование раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /customers/create.php</code><br><a href="customers/create.php">customers/create.php</a></td><td>Заказчики: Сохранить новую запись/черновик</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /customers/edit.php</code><br><a href="customers/edit.php">customers/edit.php</a></td><td>Заказчики: Сохранить правку с _revision; конфликт 409</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /customers/delete.php</code><br><a href="customers/delete.php">customers/delete.php</a></td><td>Заказчики: Перенести запись в архив, сохранить ID/документы/связи</td><td>Чтение и архивирование раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /responsible_persons/create.php</code><br><a href="responsible_persons/create.php">responsible_persons/create.php</a></td><td>Ответственные: Сохранить новую запись/черновик</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /responsible_persons/edit.php</code><br><a href="responsible_persons/edit.php">responsible_persons/edit.php</a></td><td>Ответственные: Сохранить правку с _revision; конфликт 409</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /responsible_persons/delete.php</code><br><a href="responsible_persons/delete.php">responsible_persons/delete.php</a></td><td>Ответственные: Перенести запись в архив, сохранить ID/документы/связи</td><td>Чтение и архивирование раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /executors/create.php</code><br><a href="executors/create.php">executors/create.php</a></td><td>Сотрудники: Сохранить новую запись/черновик</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /executors/edit.php</code><br><a href="executors/edit.php">executors/edit.php</a></td><td>Сотрудники: Сохранить правку с _revision; конфликт 409</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /executors/delete.php</code><br><a href="executors/delete.php">executors/delete.php</a></td><td>Сотрудники: Перенести запись в архив, сохранить ID/документы/связи</td><td>Чтение и архивирование раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /contracts/create.php</code><br><a href="contracts/create.php">contracts/create.php</a></td><td>Договоры: Сохранить новую запись/черновик</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /contracts/edit.php</code><br><a href="contracts/edit.php">contracts/edit.php</a></td><td>Договоры: Сохранить правку с _revision; конфликт 409</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /contracts/delete.php</code><br><a href="contracts/delete.php">contracts/delete.php</a></td><td>Договоры: Перенести запись в архив, сохранить ID/документы/связи</td><td>Чтение и архивирование раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /bank_guarantees/create.php</code><br><a href="bank_guarantees/create.php">bank_guarantees/create.php</a></td><td>Банковские гарантии: Сохранить новую запись/черновик</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /bank_guarantees/edit.php</code><br><a href="bank_guarantees/edit.php">bank_guarantees/edit.php</a></td><td>Банковские гарантии: Сохранить правку с _revision; конфликт 409</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /bank_guarantees/delete.php</code><br><a href="bank_guarantees/delete.php">bank_guarantees/delete.php</a></td><td>Банковские гарантии: Перенести запись в архив, сохранить ID/документы/связи</td><td>Чтение и архивирование раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /commercial_offers/create.php</code><br><a href="commercial_offers/create.php">commercial_offers/create.php</a></td><td>Коммерческие предложения: Сохранить новую запись/черновик</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /commercial_offers/edit.php</code><br><a href="commercial_offers/edit.php">commercial_offers/edit.php</a></td><td>Коммерческие предложения: Сохранить правку с _revision; конфликт 409</td><td>Чтение и изменение раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /commercial_offers/delete.php</code><br><a href="commercial_offers/delete.php">commercial_offers/delete.php</a></td><td>Коммерческие предложения: Перенести запись в архив, сохранить ID/документы/связи</td><td>Чтение и архивирование раздела; CSRF; запись запрещена в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /users/add.php</code><br><a href="users/add.php">users/add.php</a></td><td>Сохранить учётную запись и права; не создавать профиль автоматически</td><td>Администратор с правом записи; CSRF</td></tr>
<tr><td><code>POST /users/edit.php</code><br><a href="users/edit.php">users/edit.php</a></td><td>Сохранить учётную запись и права; не создавать профиль автоматически</td><td>Администратор с правом записи; CSRF</td></tr>
<tr><td><code>POST /</code><br><a href="index.php">index.php</a></td><td>Войти по логину и паролю</td><td>Публичный вход; CSRF-токен сессии; доступен в демонстрации</td></tr>
<tr><td><code>POST /login.php</code><br><a href="login.php">login.php</a></td><td>Совместимый обработчик входа</td><td>Публичный совместимый адрес входа; CSRF-токен сессии; доступен в демонстрации</td></tr>
<tr><td><code>POST /logout.php</code><br><a href="logout.php">logout.php</a></td><td>Завершить текущую сессию</td><td>Авторизованный пользователь; CSRF; доступен в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /profile.php</code><br><a href="profile.php">profile.php</a></td><td>Сменить собственный пароль, отозвать старые сессии</td><td>Собственный аккаунт, текущий пароль и CSRF; режим чтения разрешён, публичная демонстрация запрещает</td></tr>
<tr><td><code>POST /archive.php</code><br><a href="archive.php">archive.php</a></td><td>Перенести запись в архив или восстановить её с тем же ID</td><td>Право архива выбранного бизнес-раздела; CSRF и актуальная версия; запрещено в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /history.php</code><br><a href="history.php">history.php</a></td><td>Восстановить допустимую историческую версию как новую версию записи</td><td>Чтение и изменение выбранного бизнес-раздела; CSRF и актуальная версия; запрещено в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /users/toggle.php</code><br><a href="users/toggle.php">users/toggle.php</a></td><td>Активировать/заморозить доступ</td><td>Администратор с правом изменения настроек; CSRF и актуальная версия; запрещено в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /users/delete.php</code><br><a href="users/delete.php">users/delete.php</a></td><td>Удалить учётную запись; профиль сотрудника сохранить</td><td>Администратор с правом изменения настроек; CSRF и актуальная версия; запрещено в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /sync_executors.php</code><br><a href="sync_executors.php">sync_executors.php</a></td><td>Совместимый POST: сообщает об отдельной выдаче доступа и перенаправляет303на users/add.php; не создаёт аккаунты.</td><td>Администратор; CSRF; запрещено в режимах чтения и демонстрации</td></tr>
<tr><td><code>POST /settings.php</code><br><a href="settings.php">settings.php</a></td><td>Действия вкладок настроек</td><td>Администратор с правом изменения настроек; CSRF; запрещено в режимах чтения и демонстрации</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>📎 Файлы и служебные ответы · 3 записи</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="230">Метод / адрес</th><th align="left" width="390">Результат</th><th align="left" width="150">Доступ</th><th align="left" width="230">Исходник</th></tr></thead>
<tbody>
<tr><td><code>GET/HEAD /download.php</code></td><td>Скачать текущий либо точно связанный исторический документ</td><td>Чтение раздела + принадлежность записи/событию</td><td><a href="download.php">download.php</a></td></tr>
<tr><td><code>GET/HEAD /download_backup.php</code></td><td>Скачать приватную SQL-копию</td><td>Администратор</td><td><a href="download_backup.php">download_backup.php</a></td></tr>
<tr><td><code>GET/HEAD /favicon.php</code></td><td>Получить разрешённую иконку сайта</td><td>Публично</td><td><a href="favicon.php">favicon.php</a></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Конфигурация и рабочие данные · 6 групп</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Группа</th>
<th align="left" width="670">Размещение и назначение</th>
</tr></thead>
<tbody>
<tr><td><a href=".env.example">.env.example</a></td><td>Шаблон без рабочих реквизитов. Установленные параметры находятся во внешнем app.env либо защищённом environment.php, созданном мастером.</td></tr>
<tr><td>Установка</td><td>resources/install.lock и installed.json фиксируют состояние и указатель, не публикуют пароль базы.</td></tr>
<tr><td>База</td><td>16 таблиц для бизнес-сведений, справочников, пользователей, настроек и истории. Исходная schema.sql не содержит рабочих данных.</td></tr>
<tr><td>Документы</td><td>Приватное хранилище вне сайта либо проверенный защищённый режим. Прямые URL документов закрыты.</td></tr>
<tr><td>Сессии и диагностика</td><td>Приватные каталоги, недоступные из веба; рабочие журналы и временные файлы не входят в Git.</td></tr>
<tr><td>Резервные копии</td><td>SQL, файлы, конфигурация и код сохраняются оператором согласованно. Реквизиты и полные архивы не публикуются.</td></tr>
</tbody>
</table>

</details>

[Каталог всех внутренних компонентов и браузерных скриптов](docs/SCRIPTS.md) · [Полная классификация PHP-файлов](docs/ROUTES.md) · [Эксплуатация](docs/OPERATIONS.md).

<details>
<summary><strong>🛠️ Действия браузерного мастера · 7 операций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">POST install.php: action</th>
<th align="left" width="670">Проверка и результат</th>
</tr></thead>
<tbody>
<tr><td>begin</td><td>Начинает мастер и меняет идентификатор установочной сессии.</td></tr>
<tr><td>requirements</td><td>Повторяет проверку требований; переводит к базе только при готовой среде.</td></tr>
<tr><td>database</td><td>Проверяет подключение, пустоту базы, URL и приватное хранение; открывает шаг собственного администратора.</td></tr>
<tr><td>administrator</td><td>Проверяет логин и подтверждённый пароль, сохраняет хеш в установочной сессии и открывает подтверждение.</td></tr>
<tr><td>install</td><td>Только после предыдущих шагов создаёт схему и выбранное наполнение; результат блокирует повторную установку.</td></tr>
<tr><td>back_database</td><td>Возвращает к параметрам базы и сбрасывает ранее подтверждённый хеш администратора.</td></tr>
<tr><td>back_administrator</td><td>Возвращает с подтверждения к доступу администратора, требуя заново подтвердить пароль.</td></tr>
</tbody>
</table>

Каждое действие проверяет установочный CSRF и допустимое состояние. Мастер предназначен для новой установки в пустую базу.

</details>

<details>
<summary><strong>🔒 Внутренние файлы и запрещённая прямая выдача · 5 групп</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Группа</th>
<th align="left" width="670">Назначение и ограничение</th>
</tr></thead>
<tbody>
<tr><td>app/ и config.php</td><td>Внутренние компоненты и конфигурация подключаются приложением; не являются самостоятельными публичными страницами.</td></tr>
<tr><td>settings/tab_*.php, handlers.php, data_loader.php</td><td>Вкладки и подготовка данных работают через settings.php с проверкой администратора; прямые запросы закрыты.</td></tr>
<tr><td>bin/, tests/, deploy/, database/</td><td>CLI, проверки, образцы сервера и схема предназначены оператору и разработчику, не выдаются как веб-функции.</td></tr>
<tr><td>resources/ и скрытые файлы</td><td>Подпись, служебные указатели, .env и .git не доступны прямым HTTP-запросом. Публичная инструкция не открывает эти пути.</td></tr>
<tr><td>Закрытые документы и копии</td><td>Прямые старые uploads/dogovora/guarantees/docs и рабочее хранилище закрыты. Разрешённая выдача использует download.php либо download_backup.php с дополнительными ограничениями.</td></tr>
</tbody>
</table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="technologies"></a>

## 🧰 Технологии разработки

<p align="center"><a href="assets/docs/technologies.svg"><img src="assets/docs/technologies.svg" width="1000" alt="13 локальных логотипов технологий TenderCRM"></a></p>

Панель показывает основные технологии; таблицы перечисляют также обязательные расширения и закреплённые зависимости тестов. Приложению на хостинге не нужны Node.js, npm или Composer. Внешний CDN для графиков и стилей не используется.

<details>
<summary><strong>🧰 Технологии, версии и применение · 13 записей</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="250">Компонент</th><th align="left" width="450">Версия/требование</th><th align="left" width="300">Применение</th></tr></thead>
<tbody>
<tr><td>PHP</td><td>8.3+</td><td>Нативное серверное приложение, PHP-FPM/CLI; сторонний PHP framework и Composer зависимости отсутствуют</td></tr>
<tr><td>PDO / pdo_mysql</td><td>Расширение PHP</td><td>Подготовленные SQL-запросы, транзакции, MySQL/MariaDB</td></tr>
<tr><td>mbstring / fileinfo</td><td>Расширения PHP</td><td>Unicode, длина строк и проверка MIME</td></tr>
<tr><td>OpenSSL / DOM</td><td>Расширения PHP</td><td>Подписанный реестр файлов выпуска и проверка HTML атрибуции</td></tr>
<tr><td>session / json / hash / filter</td><td>Расширения PHP</td><td>Сессии, JSON, контрольные суммы и валидация</td></tr>
<tr><td>MySQL</td><td>8.0.16+</td><td>InnoDB, utf8mb4; чистая схема 16 таблиц</td></tr>
<tr><td>MariaDB</td><td>10.6+</td><td>Совместимая СУБД для хранения данных приложения</td></tr>
<tr><td>HTML 5 / CSS3 / JavaScript</td><td>Без npm-зависимостей в рабочем приложении</td><td>Семантические формы, автономные темы, SVG-графики, прогрессивные улучшения</td></tr>
<tr><td>Nginx / Apache</td><td>По окружению</td><td>HTTPS, правила запрета доступа и передача только разрешённых PHP-обработчиков</td></tr>
<tr><td>Python</td><td>3, стандартная библиотека</td><td>Локальная программа наблюдения и часть проверочных сценариев; не требуется для обычных запросов приложения</td></tr>
<tr><td>Node.js</td><td>Для QA; 22.12+ согласно зависимости axe</td><td>npm ci, Playwright/axe; не требуется приложению на хостинге</td></tr>
<tr><td>Playwright</td><td>Из package-lock.json</td><td>Браузерные тесты; Edge локально или Chromium в CI</td></tr>
<tr><td>Git / GitHub Actions</td><td>Инструменты разработки</td><td>Управление версиями, проверка изменений и автоматические проверки</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>📚 Закреплённые npm-зависимости тестов · 5 пакетов</strong></summary>

Из package-lock.json, включая вложенные зависимости. В рабочий архив node_modules не включается.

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

</details>

Логотипы — [Devicon](https://github.com/devicons/devicon/tree/54cfe13ac10eaa1ef817a343ab0a9437eb3c2e08), MIT. [Источники и контрольные суммы](assets/docs/technology-logos/SOURCE.json) · [Лицензия](assets/docs/technology-logos/LICENSE).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="database"></a>

## 💾 ER-диаграмма проекта

<p align="center"><a href="assets/docs/er.svg"><img src="assets/docs/er.svg" width="1000" alt="Основные связи TenderCRM; полный каталог содержит 16 таблиц"></a></p>

Обзор показывает основные деловые связи; схема содержит **16 таблиц и 224 столбца**. Текстовые исторические значения справочников и полиморфные ссылки журнала отмечены отдельно от внешних ключей.

<details>
<summary><strong>💾 Все 16 таблиц базы данных</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="280">Таблица</th><th align="left" width="110">Столбцов</th><th align="left" width="610">Назначение</th></tr></thead>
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

</details>

[Все 224 столбца, определения и ограничения](docs/DATABASE.md) · [Исходная чистая схема](database/schema.sql) · [Машинный каталог](docs/SCHEMA_CATALOG.json). Рабочие пользователи, секреты и документы в schema.sql не входят.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>

## 🕘 История изменений

Основные этапы развития TenderCRM.

<details>
<summary><strong>📦 0.4.0 · 31.10.2026</strong></summary>

- Мастер установки через браузер: проверка хостинга, подключение пустой базы, создание администратора и выбор начального наполнения.
- Три варианта хранения документов: автоматический выбор, внешний путь и защищённая папка сайта с проверкой доступа.
- Учебный пример: 273 записи в семи бизнес-разделах, 284 вложения и дополнительные ролевые аккаунты со случайными паролями.
- Блокировка повторной установки и сохранение состояния при ошибке создания таблиц.
- Отдельные архивы для хостинга и разработки.
- Три публичных демонстрационных аккаунта для просмотра форм, карточек и настроек без изменения данных.

</details>

<details>
<summary><strong>📦 0.3.0 · 31.10.2026</strong></summary>

- Версии записей и защита от одновременной перезаписи: устаревшая форма показывает конфликт, сохраняя введённый текст.
- История с автором и различиями полей, архивирование с сохранением ID и восстановление допустимой версии.
- Постоянные пути вложений, защищённое скачивание и сохранение документов для истории.
- Связи между предложением, тендером, договором и гарантией; создание записи из доступной исходной карточки.
- Виды гарантий, итоговая цена, победитель и фактическая дата итогов тендера.
- Черновики во всех семи реестрах и отображение неизвестных значений без фиктивных нулей и дат.
- Проверка российских реквизитов и отдельные режимы иностранных или пока неизвестных реквизитов.
- Разделение профиля сотрудника и аккаунта, явная выдача доступа и личная смена пароля с отзывом старых сессий.
- Раздельные права чтения, изменения и архива, индивидуальный режим чтения и общий запрет изменений в публичной демонстрации.
- Исторические значения справочников, фильтры и подтверждённый перенос ответственного к другому заказчику.
- Ближайшие и прошедшие сроки, переходы из месячных графиков в реестры и последние изменения на главной.
- Полные карточки и печать всех семи разделов, сворачиваемые фильтры, списки по 10 или 25 записей и мобильные карточки со всеми полями.
- Журнал действий в настройках, состояние сервера и блокировка конкурирующих SQL-копий.
- Локальный монитор HTTPS, служб, диска и резервных копий с расписанием раз в пять минут.

</details>

<details>
<summary><strong>📦 0.2.0 · 29.10.2026</strong></summary>

- Усилены серверная проверка данных и защита файловых операций.

</details>

[История изменений](CHANGELOG.md) · [Сведения о выпуске](docs/RELEASE-0.4.0.md) · [Проверки каждого коммита](https://github.com/pynikov/tendercrm-prod/actions).

Программа поставляется по [WDSR Attribution License](LICENSE) с обязательным сохранением видимых сведений разработчика. [NOTICE](NOTICE) сохраняет полный первоначальный текст MIT. [Атрибуция](docs/ATTRIBUTION.md) · [Безопасность](SECURITY.md) · [Индекс документации](docs/INDEX.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

[Публичный вход и индексация](docs/PUBLIC_ENTRY.md)

<!-- wdsr-attribution:start -->

<hr>

<p align="center">
  <strong><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a></strong><br>
  © 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»<br>
  <strong>ИНН</strong> 5043091883 &nbsp;·&nbsp; <strong>КПП</strong> 504301001 &nbsp;·&nbsp; <strong>ОГРН</strong> 1255000092995
</p>

<p align="center">
  Разработчик<br>
  <strong>Пыников Дмитрий Дмитриевич</strong> &nbsp;·&nbsp; <a href="https://t.me/pynikovdd">@pynikovdd</a>
</p>

<p align="center">
  <a href="https://vk.com/pynikovdd"><img src="docs/assets/wdsr/vk.svg" width="112" height="32" alt="ВКонтакте — @pynikovdd"></a>
  <a href="https://dzen.ru/pynikovdd"><img src="docs/assets/wdsr/dzen.svg" width="112" height="32" alt="Дзен — @pynikovdd"></a>
  <a href="https://t.me/pynikovdd"><img src="docs/assets/wdsr/telegram.svg" width="112" height="32" alt="Telegram — @pynikovdd"></a>
  <a href="https://max.ru/pynikovdd"><img src="docs/assets/wdsr/max.svg" width="112" height="32" alt="MAX — @pynikovdd"></a>
  <a href="https://x.com/pynikovdd"><img src="docs/assets/wdsr/x.svg" width="112" height="32" alt="X — @pynikovdd"></a>
  <a href="https://www.youtube.com/@pynikovdd"><img src="docs/assets/wdsr/youtube.svg" width="112" height="32" alt="YouTube — @pynikovdd"></a>
  <a href="https://rutube.ru/u/pynikovdd/"><img src="docs/assets/wdsr/rutube.svg" width="112" height="32" alt="RUTUBE — @pynikovdd"></a>
</p>

<p align="center"><a href="NOTICE">Сведения о правообладателе</a></p>

<!-- wdsr-attribution:end -->
