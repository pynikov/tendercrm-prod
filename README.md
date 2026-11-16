<p align="center"><img src="assets/docs/tendercrm-mark.svg" width="112" alt="TenderCRM — молоток закупок"></p>
<h1 align="center">TenderCRM</h1>
<p align="center">Помогает командам закупок вести предложения, договоры и гарантии по каждой сделке.</p>
<p align="center"><strong>Веб-приложение для команды закупок · Версия 0.4.0</strong></p>
<p align="center"><a href="https://github.com/pynikov/tendercrm-prod/releases/latest"><strong>📦 Скачать</strong></a> &nbsp;·&nbsp; <a href="https://tendercrm.wdsr.ru/"><strong>🔑 Демонстрация</strong></a> &nbsp;·&nbsp; <a href="#install"><strong>🛠️ Установка</strong></a> &nbsp;·&nbsp; <a href="docs/INDEX.md"><strong>📚 Документация</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr>
<td align="center" width="25%"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" alt="📌 Обзор"></picture></a></td>
<td align="center" width="25%"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" alt="🔑 Демо"></picture></a></td>
<td align="center" width="25%"><a href="#install"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" alt="🛠️ Установка"></picture></a></td>
<td align="center" width="25%"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" alt="💻 Экраны"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" alt="🧭 Архитектура"></picture></a></td>
<td align="center" width="25%"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" alt="📂 Структура"></picture></a></td>
<td align="center" width="25%"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" alt="🌐 Публичная часть"></picture></a></td>
<td align="center" width="25%"><a href="#accounts"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" alt="👥 Кабинеты"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#admin"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" alt="🔐 Управление"></picture></a></td>
<td align="center" width="25%"><a href="#components"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" alt="🔧 Компоненты"></picture></a></td>
<td align="center" width="25%"><a href="#stack"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" alt="🧰 Технологии"></picture></a></td>
<td align="center" width="25%"><a href="#data"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" alt="💾 Данные"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/13-mobile.svg"><img src="docs/assets/menu/13.svg" width="160" alt="🕘 История"></picture></a></td>
<td align="center" width="25%"><a href="#docs"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/14-mobile.svg"><img src="docs/assets/menu/14.svg" width="160" alt="📚 Документация"></picture></a></td>
</tr>
</table>

---

<a id="overview"></a>
<a id="-описание-приложения"></a>

## 📌 Обзор

**TenderCRM** — система для ручного ведения закупок, заказчиков и связанных сделок. Команда хранит сведения о процедурах, предложениях, договорах и гарантиях, прикладывает документы и видит историю изменений в одном рабочем пространстве.

Пользователь заводит заказчика и контактных лиц, выбирает сотрудника, заполняет предложение или тендер. Из доступной карточки можно перейти к договору и обеспечению, проверить сроки и скачать документы. Неизвестные сведения разрешено сохранить в черновике и дополнить позже; рабочая запись проходит проверку полноты.

**Рабочий путь:** заказчик и ответственные → предложение или тендер → договор → гарантия → исполнение и архив.
<table width="100%">
<thead><tr>
<th width="330" align="left">Направление</th>
<th width="670" align="left">Что делает пользователь</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Закупки и предло&shy;жения</td><td align="left" valign="top" width="67%">Ведёт номер, предмет, суммы, сроки, площадку, статус заявки и резу&shy;льтат; связы&shy;вает предло&shy;жение с тендером, если такая связь известна.</td></tr>
<tr><td align="left" valign="top" width="33%">Зака&shy;зчики и контакты</td><td align="left" valign="top" width="67%">Сохра&shy;няет российские, ино&shy;стра&shy;нные или пока неизве&shy;стные рекви&shy;зиты органи&shy;зации, её конта&shy;ктных лиц и приме&shy;чания.</td></tr>
<tr><td align="left" valign="top" width="33%">Договоры и обеспе&shy;чение</td><td align="left" valign="top" width="67%">Учиты&shy;вает период действия, стои&shy;мость и авто&shy;продле&shy;ние договора, банк, вид гарантии и связа&shy;нные проце&shy;дуры.</td></tr>
<tr><td align="left" valign="top" width="33%">Докуме&shy;нты</td><td align="left" valign="top" width="67%">Прикла&shy;дывает разре&shy;шённые файлы; скачи&shy;вает текущие вложения и досту&shy;пные версии из истории после проверки прав.</td></tr>
<tr><td align="left" valign="top" width="33%">Совме&shy;стная работа</td><td align="left" valign="top" width="67%">Видит автора и различия версий; при конфли&shy;кте получает сохра&shy;нённый ввод и возмо&shy;жность открыть актуа&shy;льную запись.</td></tr>
<tr><td align="left" valign="top" width="33%">Контроль и порядок</td><td align="left" valign="top" width="67%">Смотрит бли&shy;жайшие сроки и месячные графики, ищет записи, архиви&shy;рует их с сохра&shy;нением ID и восста&shy;навли&shy;вает допу&shy;стимую версию.</td></tr>
</tbody>
</table>

<details>
<summary><strong>👥 Роли и доступ · 3 роли</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Роль</th>
<th width="250" align="left">Код</th>
<th width="500" align="left">Рабочее пространство</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор</td><td align="left" valign="top" width="25%"><code>Администратор</code></td><td align="left" valign="top" width="50%">Все семь бизнес-реестров, аккаунты, права, справо&shy;чники и восемь вкладок настроек. Нельзя лишить систему после&shy;днего упра&shy;вляю&shy;щего админи&shy;стра&shy;тора.</td></tr>
<tr><td align="left" valign="top" width="25%">Руково&shy;дитель</td><td align="left" valign="top" width="25%"><code>Руководитель</code></td><td align="left" valign="top" width="50%">Бизнес-разделы, карточки, докуме&shy;нты, история и разре&shy;шённые операции без админи&shy;страти&shy;вных настроек.</td></tr>
<tr><td align="left" valign="top" width="25%">Пользо&shy;ватель</td><td align="left" valign="top" width="25%"><code>Пользователь</code></td><td align="left" valign="top" width="50%">Только назна&shy;ченные разделы с отде&shy;льными правами чтения, измене&shy;ния и архива; отве&shy;тстве&shy;нные насле&shy;дуют доступ к зака&shy;зчикам.</td></tr>
</tbody>
</table>

Профиль сотрудника сам по себе не создаёт доступ. Учётную запись выдаёт администратор отдельно. Режим «Только чтение» ограничивает изменения даже у администратора; вне общей демонстрации пользователь может сменить свой пароль. В публичной демонстрации запрещена и смена пароля.

Одна установка объединяет команду с общей базой заказчиков и сделок. Права назначаются на раздел целиком; ограничений по владельцу отдельной записи нет.

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация-и-доступы"></a>

## 🔑 Демонстрация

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
<tr><td align="left" valign="top">Админи&shy;стратор</td><td align="left" valign="top">Все бизнес-разделы и настройки; без сохра&shy;нения и SQL-экспорта.</td><td align="left" valign="top"><code>demo.admin</code></td><td align="left" valign="top"><code>Demo-ReadOnly-2026!</code></td></tr>
<tr><td align="left" valign="top">Руково&shy;дитель</td><td align="left" valign="top">Бизнес-разделы и их докуме&shy;нты, без админи&shy;страти&shy;вных настроек.</td><td align="left" valign="top"><code>demo.manager</code></td><td align="left" valign="top"><code>Demo-ReadOnly-2026!</code></td></tr>
<tr><td align="left" valign="top">Пользо&shy;ватель — пример сотру&shy;дника</td><td align="left" valign="top">Тендеры, зака&shy;зчики и отве&shy;тстве&shy;нные, комме&shy;рческие предло&shy;жения.</td><td align="left" valign="top"><code>demo.user</code></td><td align="left" valign="top"><code>Demo-ReadOnly-2026!</code></td></tr>
</tbody>
</table>

</details>

### Учебные данные в собственной установке

Вариант «Учебный пример» создаёт **273 бизнес-записи и 284 вложения**: 37 заказчиков, 31 сотрудника, 43 ответственных, 61 тендер, 38 предложений, 34 договора и 29 гарантий. Три группы документов тендеров представлены 183 ZIP-архивами; остальные разделы — 101 PDF-файлом. В каждом реестре больше 25 записей, поэтому можно проверить следующую страницу.

Тендеры распределены по 24 месяцам текущего и следующего года. Будущие предложения, договоры и гарантии сохранены черновиками. Даты добавления заказчиков и сотрудников распределены по последним 12 месяцам.

Собственная учебная установка **позволяет изменения**. Выбранные вами логин и пароль администратора сохраняются; три дополнительных ролевых аккаунта получают разные случайные пароли, показанные один раз. Общий пароль публичной демонстрации в такую установку не переносится. Для рабочей базы выберите «Чистая система». [Подробнее о демонстрации](docs/DEMO.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="install"></a>
<a id="installation"></a>
<a id="-установка"></a>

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
<th width="330" align="left">Вариант</th>
<th width="670" align="left">Что выбирает пользователь</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Автома&shy;тиче&shy;ский выбор</td><td align="left" valign="top" width="67%">Мастер сначала ищет досту&shy;пное место вне каталога сайта. Если хостинг ограни&shy;чивает путь, прове&shy;ряет защищё&shy;нную папку внутри сайта.</td></tr>
<tr><td align="left" valign="top" width="33%">Внешний путь вручную</td><td align="left" valign="top" width="67%">Новая пустая папка вне публи&shy;чного каталога. Мастер прове&shy;ряет путь и права; симво&shy;личе&shy;ские ссылки и переходы через .. не допу&shy;скаются.</td></tr>
<tr><td align="left" valign="top" width="33%">Защищё&shy;нная папка сайта</td><td align="left" valign="top" width="67%">Для ограни&shy;ченного хостинга. До записи секретов мастер прове&shy;ряет по HTTP реальный запрет доступа к папке и прива&shy;тным форматам. Если защита не подтве&shy;рждена, устано&shy;вка не продо&shy;лжается.</td></tr>
</tbody>
</table>

Не задавайте права 777. Защитные файлы и маркеры созданного хранилища должны сохраняться. Правила `.htaccess` относятся к Apache; для Nginx нужны соответствующие правила веб-сервера. После переноса сайта закрытость папки проверяют заново.

<details>
<summary><strong>🛠️ Требования хостинга и библиотеки · 6 групп</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Требование</th>
<th width="670" align="left">Что проверяется</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">PHP 8.3+</td><td align="left" valign="top" width="67%">Сессии, безопа&shy;сная слу&shy;чайность, хеширо&shy;вание паролей, необхо&shy;димые функции и запись служе&shy;бных файлов.</td></tr>
<tr><td align="left" valign="top" width="33%">Расши&shy;рения PHP</td><td align="left" valign="top" width="67%">PDO/pdo_mysql, mbstring, fileinfo, OpenSSL, DOM, JSON, session, hash и filter.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL 8.0.16+ / MariaDB 10.6+</td><td align="left" valign="top" width="67%">Пустая база, InnoDB, utf8mb4, создание таблиц и ключей.</td></tr>
<tr><td align="left" valign="top" width="33%">Загрузка файлов</td><td align="left" valign="top" width="67%">Включё&shy;нные file_uploads и подхо&shy;дящие лимиты PHP. Прило&shy;жение прове&shy;ряет тип и размер каждого вложения.</td></tr>
<tr><td align="left" valign="top" width="33%">HTTPS и храни&shy;лище</td><td align="left" valign="top" width="67%">HTTPS для внешнего сайта, досту&shy;пные прива&shy;тные сессии и време&shy;нные папки. Обычный HTTP допу&shy;скается на лока&shy;льном стенде.</td></tr>
<tr><td align="left" valign="top" width="33%">Веб-сервер</td><td align="left" valign="top" width="67%">Nginx с PHP-FPM либо Apache с PHP и запретом доступа к служе&shy;бным катало&shy;гам. npm и Composer для запуска CRM не нужны.</td></tr>
</tbody>
</table>

</details>

**После установки:** проверьте название компании, справочники, профили сотрудников и права аккаунтов. Добавьте заказчика и тестовую запись, проверьте скачивание документа и полный цикл резервного восстановления на копии. Учётные записи не появляются автоматически от добавления профиля.

Полные исходники, тесты и документация находятся в **TenderCRM-0.4.0-source.zip**. [Подробная инструкция и CLI-вариант](docs/INSTALL.md) · [Руководство по CRM](https://tendercrm.wdsr.ru/instruction.php) · [Требования безопасности](SECURITY.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>
<a id="-основные-экраны"></a>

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
<a id="-архитектура-комплекса"></a>

## 🧭 Архитектура

PHP связывает формы реестров с хранилищем закупок. Права пользователя определяют доступ к каждой операции.

<p align="center"><a href="assets/docs/platform.svg"><img src="assets/docs/platform.svg" width="1000" alt="Архитектура TenderCRM: роли, рабочие разделы, данные и документы"></a></p>

<details>
<summary><strong>🧩 Компоненты платформы · 6 компонентов</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Компонент</th>
<th width="670" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Роли и права</td><td align="left" valign="top" width="67%">Опреде&shy;ляют доступ к разделам и отдельно к чтению, измене&shy;нию и архиви&shy;рованию; режим только чтения ограни&shy;чивает все роли.</td></tr>
<tr><td align="left" valign="top" width="33%">Браузе&shy;рные кабинеты</td><td align="left" valign="top" width="67%">Показы&shy;вают главную, формы, полные карточки, таблицы и свора&shy;чивае&shy;мые фильтры в двух темах.</td></tr>
<tr><td align="left" valign="top" width="33%">Бизнес-цепочка</td><td align="left" valign="top" width="67%">Связы&shy;вает зака&shy;зчика, отве&shy;тстве&shy;нное лицо, предло&shy;жение, тендер, договор и обеспе&shy;чение.</td></tr>
<tr><td align="left" valign="top" width="33%">Совме&shy;стная работа</td><td align="left" valign="top" width="67%">Версии записей и транза&shy;кции сохра&shy;няют измене&shy;ния; конфликт не затирает правку другого пользо&shy;вателя.</td></tr>
<tr><td align="left" valign="top" width="33%">Админи&shy;стриро&shy;вание</td><td align="left" valign="top" width="67%">Отде&shy;льные аккаунты, восемь вкладок настроек, справо&shy;чники, диагно&shy;стика и резе&shy;рвные SQL-копии.</td></tr>
<tr><td align="left" valign="top" width="33%">Данные и докуме&shy;нты</td><td align="left" valign="top" width="67%">16 таблиц MySQL/MariaDB и закрытое файловое храни&shy;лище; скачи&shy;вание через автори&shy;зова&shy;нный обрабо&shy;тчик.</td></tr>
</tbody>
</table>

</details>

<p align="center"><a href="assets/docs/server.svg"><img src="assets/docs/server.svg" width="1000" alt="Сервер TenderCRM: HTTPS, веб-сервер, PHP, SQL и приватное хранилище"></a></p>

<details>
<summary><strong>🔧 Потоки серверной части · 8 потоков</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Поток</th>
<th width="670" align="left">Результат</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Браузер → веб-сервер</td><td align="left" valign="top" width="67%">HTTPS доста&shy;вляет страницы и разре&shy;шённые ресурсы; служе&shy;бные каталоги и прямые докуме&shy;нты закрыты.</td></tr>
<tr><td align="left" valign="top" width="33%">Веб-сервер → PHP</td><td align="left" valign="top" width="67%">Разре&shy;шённый обрабо&shy;тчик запу&shy;скает проверку подписи, конфи&shy;гурации, сессии и доступа.</td></tr>
<tr><td align="left" valign="top" width="33%">Форма → проверка → транза&shy;кция</td><td align="left" valign="top" width="67%">Сервер прове&shy;ряет поля, связи и версию; запись и журнал сохра&shy;няются совме&shy;стно.</td></tr>
<tr><td align="left" valign="top" width="33%">Форма → прива&shy;тное храни&shy;лище</td><td align="left" valign="top" width="67%">Тип, размер и прина&shy;дле&shy;жность вложения прове&shy;ряются перед сохра&shy;нением; публи&shy;чного пути к файлу нет.</td></tr>
<tr><td align="left" valign="top" width="33%">Карточка → скачи&shy;вание</td><td align="left" valign="top" width="67%">Повторно прове&shy;ряются права раздела и связь текущего или истори&shy;ческого докуме&shy;нта с записью.</td></tr>
<tr><td align="left" valign="top" width="33%">Главная → реестр</td><td align="left" valign="top" width="67%">Нажатие месяца или срока откры&shy;вает реестр с соотве&shy;тствую&shy;щим фильтром.</td></tr>
<tr><td align="left" valign="top" width="33%">Таймер → монитор</td><td align="left" valign="top" width="67%">Лока&shy;льные проверки HTTPS, служб, диска и копий записы&shy;вают статус для админи&shy;стра&shy;тора; внешних рассылок нет.</td></tr>
<tr><td align="left" valign="top" width="33%">Оператор → полная копия</td><td align="left" valign="top" width="67%">Согла&shy;сова&shy;нный снимок объеди&shy;няет SQL, докуме&shy;нты, конфи&shy;гурацию и код; SQL-кнопка не заменяет его.</td></tr>
</tbody>
</table>

</details>

Схемы описывают поставляемое приложение и варианты установки. Правила для Nginx/PHP-FPM находятся в [deploy](deploy); Apache использует [.htaccess](.htaccess).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-проекта"></a>

## 📂 Структура проекта

Репозиторий TenderCRM 0.4.0 содержит **436 файлов** и **35 каталогов** без корня. Полный состав приведён в [реестре файлов](docs/REPOSITORY_INVENTORY.json). Рабочие настройки, хранилище, журналы, сессии и установленные зависимости хранятся отдельно.

<p align="center"><a href="assets/docs/structure.svg"><img src="assets/docs/structure.svg" width="1000" alt="Структура TenderCRM: 436 файлов и 35 каталогов"></a></p>

<!-- inventory-summary:start -->
<p><strong>Файлы: 436 · Каталоги: 35.</strong> Корень учтён отдельно. <a href="docs/FILE_CATALOG.md">Назначение каждого файла</a> · <a href="docs/STRUCTURE.md">Все каталоги</a>.</p>
<!-- inventory-summary:end -->

В таблице количества **прямые**: файлы и подкаталоги непосредственно внутри указанной папки. В полном реестре также сохранены рекурсивные количества. Корень — отдельная строка, не дополнительный каталог.

<details>
<summary><strong>📂 35 каталогов и корень</strong></summary>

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

</details>

Архив для хостинга имеет собственный состав и реестр: тесты, документационные иллюстрации и исходная галерея в него не входят. [Подробная структура](docs/STRUCTURE.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>
<a id="-публичная-часть"></a>

## 🌐 Публичная часть

Посетитель может открыть форму входа и начальную установку. Рабочий аккаунт создаёт администратор; самостоятельной регистрации нет. В публичной демонстрации доступны специально опубликованные роли без права изменений.

<details>
<summary><strong>🌐 Страницы и ресурсы без рабочего кабинета · 6 записей</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Назначение</th>
<th width="500" align="left">Исходник</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/</code></td><td align="left" valign="top" width="25%">Канони&shy;ческий вход гостя; после входа пользо&shy;ватель видит рабочую главную.</td><td align="left" valign="top" width="50%"><a href="index.php">index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/login.php</code></td><td align="left" valign="top" width="25%">Совме&shy;стимый адрес входа, норма&shy;лизуе&shy;мый к канони&shy;ческому; не реги&shy;страция.</td><td align="left" valign="top" width="50%"><a href="login.php">login.php</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/install.php</code></td><td align="left" valign="top" width="25%">Мастер новой устано&shy;вки; не очищает непустую базу, после успеха закрыт ответом 410.</td><td align="left" valign="top" width="50%"><a href="install.php">install.php</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/INSTALL.html</code></td><td align="left" valign="top" width="25%">Стати&shy;ческая инстру&shy;кция из архива: распа&shy;ковка, шесть шагов и хранение докуме&shy;нтов.</td><td align="left" valign="top" width="50%"><a href="INSTALL.html">INSTALL.html</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/favicon.php</code></td><td align="left" valign="top" width="25%">Выдача разре&shy;шённой иконки без прямого доступа к закры&shy;тому храни&shy;лищу.</td><td align="left" valign="top" width="50%"><a href="favicon.php">favicon.php</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/health.php</code></td><td align="left" valign="top" width="25%">Минима&shy;льный статус HTTP 200/503 без сессии, версии пакетов, путей и рекви&shy;зитов базы.</td><td align="left" valign="top" width="50%"><a href="health.php">health.php</a></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>⚖️ Условия и сопроводительные документы · 4 материала</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Материал</th>
<th width="670" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="LICENSE">LICENSE</a></td><td align="left" valign="top" width="67%">Условия WDSR Attribution License и сохра&shy;нение видимых сведений разра&shy;ботчика.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="NOTICE">NOTICE</a></td><td align="left" valign="top" width="67%">Полное перво&shy;нача&shy;льное разре&shy;шение MIT и уведо&shy;мление о перво&shy;нача&shy;льных правах.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="SECURITY.md">SECURITY.md</a></td><td align="left" valign="top" width="67%">Порядок сообще&shy;ния о проблеме и требо&shy;вания безопа&shy;сного развё&shy;ртыва&shy;ния.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="docs/INDEX.md">docs/INDEX.md</a></td><td align="left" valign="top" width="67%">Индекс докуме&shy;нтации полного архива исхо&shy;дников.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🧭 Совместимость и устаревшие инструменты · 3 адреса</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Адрес</th>
<th width="670" align="left">Текущее поведение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>/setup.php</code></td><td align="left" valign="top" width="67%">Старая веб-устано&shy;вка недо&shy;ступна; для CLI испо&shy;льзуе&shy;тся bin/install.php.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>/fix-permissions.php</code></td><td align="left" valign="top" width="67%">Старая веб-утилита измене&shy;ния прав отклю&shy;чена; настройку выпо&shy;лняет админи&shy;стратор сервера.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>/sync_executors.php</code></td><td align="left" valign="top" width="67%">Совме&shy;стимый POST перена&shy;пра&shy;вляет к созданию аккаунта. Автома&shy;тически не создаёт логины и пароли из профилей сотру&shy;дников.</td></tr>
</tbody>
</table>

</details>

Публичного поиска компаний или закупок, маркетплейса, мобильного API и веб-регистрации в TenderCRM нет. Открытые руководства не дают доступа к рабочей базе или документам.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspaces"></a>
<a id="-кабинеты-и-рабочие-разделы"></a>

## 👥 Кабинеты пользователей

Администратор и руководитель работают с бизнес-разделами; пользователь видит только назначенные ему права. Ограничение относится к разделу, а не к отдельной «своей» записи. Карточка сотрудника и аккаунт для входа управляются отдельно.

В списках доступны **10 или 25 записей, максимум 25**. Поиск, фильтры, сортировка, страница и возврат из формы сохраняют рабочий контекст. На узком экране таблица становится карточками с подписями всех полей: колонки не исчезают, внутренней горизонтальной прокрутки нет.

<details>
<summary><strong>👥 Общие инструменты кабинетов · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Главная</td><td align="left" valign="top" width="25%">Счётчики разре&shy;шённых разделов, шесть месячных графиков при полном доступе, сроки заявок/догово&shy;ров/гарантий и после&shy;дние измене&shy;ния. Месяц и срок откры&shy;вают реестр с соотве&shy;тствую&shy;щими фильтрами.</td><td align="left" valign="top" width="50%"><code>/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Мой профиль</td><td align="left" valign="top" width="25%">Сведения собственного аккаунта и смена пароля с прове&shy;ркой текущего. После смены прежние сессии отзы&shy;ваются; публи&shy;чная демо&shy;нстра&shy;ция запре&shy;щает сохра&shy;нение.</td><td align="left" valign="top" width="50%"><code>/profile.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Инстру&shy;кция</td><td align="left" valign="top" width="25%">Сценарии работы с рее&shy;страми, формами, связями, докуме&shy;нтами, историей и архивом.</td><td align="left" valign="top" width="50%"><code>/instruction.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">История записи</td><td align="left" valign="top" width="25%">Автор, действия, версия, значения до/после и досту&shy;пные истори&shy;ческие вложения. Восста&shy;новле&shy;ние создаёт новую версию после текущей проверки.</td><td align="left" valign="top" width="50%"><code>/history.php?section=…&amp;id=…</code></td></tr>
<tr><td align="left" valign="top" width="25%">Архив</td><td align="left" valign="top" width="25%">Запись остаётся с тем же ID и докуме&shy;нтами; доступен просмотр архи&shy;вного списка и разре&shy;шённое восста&shy;новле&shy;ние.</td><td align="left" valign="top" width="50%"><code>/archive.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Тендеры · 8 функций</strong></summary>

Ведёт процедуру закупки от известных исходных сведений до результата; автоматическая загрузка ЕИС не выполняется.

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск и фильтры по данным проце&shy;дуры, зака&shy;зчику, испо&shy;лнителю, площадке, типу, статусу и резу&shy;льтату; выбор периода и просмотр архива.</td><td align="left" valign="top" width="50%"><code>/tenders/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Новая запись</td><td align="left" valign="top" width="25%">Номер, объект, нача&shy;льная цена, заказчик, испо&shy;лнитель, вид закупки, площадка и ссылка на источник. Для начала черно&shy;вика доста&shy;точно объекта закупки.</td><td align="left" valign="top" width="50%"><code>/tenders/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Плановые сроки</td><td align="left" valign="top" width="25%">Дата и время оконча&shy;ния подачи, плановые дата проце&shy;дуры и дата итогов. Вариант «Без торгов» не подме&shy;няется фикти&shy;вной датой.</td><td align="left" valign="top" width="50%"><code>/tenders/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Факти&shy;ческий резу&shy;льтат</td><td align="left" valign="top" width="25%">Итоговая цена, победи&shy;тель и факти&shy;ческая дата итогов хранятся отдельно от плановых полей и справо&shy;чного резу&shy;льтата.</td><td align="left" valign="top" width="50%"><code>/tenders/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Обеспе&shy;чение</td><td align="left" valign="top" width="25%">Размеры обеспе&shy;чения заявки и договора с точным отобра&shy;жением денежных сумм.</td><td align="left" valign="top" width="50%"><code>/tenders/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Три группы докуме&shy;нтов</td><td align="left" valign="top" width="25%">Техни&shy;ческая докуме&shy;нтация, докуме&shy;нты подачи и прото&shy;колы итогов доба&shy;вляются и просма&shy;триваю&shy;тся отдельно.</td><td align="left" valign="top" width="50%"><code>/tenders/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка и связи</td><td align="left" valign="top" width="25%">Полные сведения и докуме&shy;нты; переходы к связа&shy;нным предло&shy;жениям, догово&shy;рам и гара&shy;нтиям. Создание предло&shy;жения или договора из досту&shy;пного тендера.</td><td align="left" valign="top" width="50%"><code>/tenders/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Печать</td><td align="left" valign="top" width="25%">Отде&shy;льное пре&shy;дста&shy;вление полной записи для печати; сведения и досту&shy;пные докуме&shy;нты не скры&shy;ваются за моби&shy;льной компо&shy;новкой.</td><td align="left" valign="top" width="50%"><code>/tenders/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Заказчики · 7 функций</strong></summary>

Хранит организацию, реквизиты и контактный контекст для связанных сделок.

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск по сведе&shy;ниям органи&shy;зации, контакты и список отве&shy;тстве&shy;нных; фильтры состоя&shy;ния, периода и архива.</td><td align="left" valign="top" width="50%"><code>/customers/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Новый заказчик</td><td align="left" valign="top" width="25%">Полное наиме&shy;нование — минима&shy;льное поле черно&shy;вика. Российские рекви&shy;зиты прове&shy;ряются при запо&shy;лнении новой или изменё&shy;нной рабочей записи.</td><td align="left" valign="top" width="50%"><code>/customers/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Режим рекви&shy;зитов</td><td align="left" valign="top" width="25%">Для российской органи&shy;зации указы&shy;ваются ИНН и ОГРН, для ино&shy;стра&shy;нной — код страны и реги&shy;стра&shy;ционный номер. Пока неизве&shy;стные рекви&shy;зиты можно запо&shy;лнить позже.</td><td align="left" valign="top" width="50%"><code>/customers/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Контакты органи&shy;зации</td><td align="left" valign="top" width="25%">Юриди&shy;ческий адрес, руково&shy;дитель, должность, телефон, email и приме&shy;чание. Неизве&shy;стные значения показы&shy;ваются как неука&shy;занные.</td><td align="left" valign="top" width="50%"><code>/customers/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные</td><td align="left" valign="top" width="25%">Карточка содержит ссылку на отфи&shy;льтро&shy;ванный список отве&shy;тстве&shy;нных этой компании. Сам список, создание и правка конта&shy;ктов откры&shy;ваются в разделе отве&shy;тстве&shy;нных.</td><td align="left" valign="top" width="50%"><code>/customers/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка</td><td align="left" valign="top" width="25%">Полные рекви&shy;зиты, контакты органи&shy;зации и состоя&shy;ние записи; переходы к истории измене&shy;ний и списку отве&shy;тстве&shy;нных.</td><td align="left" valign="top" width="50%"><code>/customers/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Печать</td><td align="left" valign="top" width="25%">Печатное пре&shy;дста&shy;вление рекви&shy;зитов и собственных конта&shy;ктных сведений органи&shy;зации.</td><td align="left" valign="top" width="50%"><code>/customers/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Ответственные · 7 функций</strong></summary>

Контактные лица заказчика; права чтения, изменения и архива наследуются от раздела заказчиков.

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Общий список</td><td align="left" valign="top" width="25%">Поиск ФИО, должно&shy;сти и конта&shy;ктов; выбор органи&shy;зации, состоя&shy;ние записи и архив.</td><td align="left" valign="top" width="50%"><code>/responsible_persons/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Создание</td><td align="left" valign="top" width="25%">ФИО — минима&shy;льное поле черно&shy;вика. Для рабочей записи обяза&shy;тельны ФИО, должность и заказчик; телефон и email необя&shy;зате&shy;льны.</td><td align="left" valign="top" width="50%"><code>/responsible_persons/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Работа у зака&shy;зчика</td><td align="left" valign="top" width="25%">Создание и список могут откры&shy;ваться в конте&shy;ксте выбра&shy;нного зака&shy;зчика, сохраняя ссылку возврата.</td><td align="left" valign="top" width="50%"><code>/responsible_persons/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Реда&shy;ктиро&shy;вание контакта</td><td align="left" valign="top" width="25%">Должность, телефон, email, приме&shy;чание и текущая органи&shy;зация доступны в одной форме.</td><td align="left" valign="top" width="50%"><code>/responsible_persons/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Перенос</td><td align="left" valign="top" width="25%">Измене&shy;ние органи&shy;зации требует явного подтве&shy;рждения переноса; слу&shy;чайный выбор другого зака&shy;зчика не сохра&shy;няется молча.</td><td align="left" valign="top" width="50%"><code>/responsible_persons/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка</td><td align="left" valign="top" width="25%">Полные данные конта&shy;ктного лица и переход к зака&shy;зчику при наличии доступа.</td><td align="left" valign="top" width="50%"><code>/responsible_persons/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Печать</td><td align="left" valign="top" width="25%">Отде&shy;льная печатная карточка контакта.</td><td align="left" valign="top" width="50%"><code>/responsible_persons/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Сотрудники · 7 функций</strong></summary>

Профили участников работы; наличие профиля само по себе не даёт права входа.

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск сотру&shy;дника, должно&shy;сти и конта&shy;ктов; состоя&shy;ние профиля, период доба&shy;вления и архив.</td><td align="left" valign="top" width="50%"><code>/executors/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Профиль</td><td align="left" valign="top" width="25%">ФИО — минима&shy;льное поле черно&shy;вика; должность, телефон, email, рабочий статус и приме&shy;чание допо&shy;лняются отдельно.</td><td align="left" valign="top" width="50%"><code>/executors/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Явная выдача доступа</td><td align="left" valign="top" width="25%">Админи&shy;стратор может включить создание связа&shy;нного аккаунта, задать логин и пароль с подтве&shy;ржде&shy;нием. Обычное сохра&shy;нение профиля не создаёт пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><code>/executors/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Измене&shy;ние</td><td align="left" valign="top" width="25%">Рабочие сведения реда&shy;ктирую&shy;тся незави&shy;симо от админи&shy;страти&shy;вного упра&shy;вления ролью и правами аккаунта.</td><td align="left" valign="top" width="50%"><code>/executors/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Статус и архив</td><td align="left" valign="top" width="25%">Нерабо&shy;тающий или архивный профиль ограни&shy;чивает связа&shy;нный вход; восста&shy;новле&shy;ние профиля не включает аккаунт автома&shy;тически.</td><td align="left" valign="top" width="50%"><code>/executors/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка</td><td align="left" valign="top" width="25%">Контакты, состоя&shy;ние профиля, рабочие сведения и переход к истории измене&shy;ний.</td><td align="left" valign="top" width="50%"><code>/executors/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Печать</td><td align="left" valign="top" width="25%">Полная карточка сотру&shy;дника для печати без раскры&shy;тия паролей и хешей.</td><td align="left" valign="top" width="50%"><code>/executors/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Договоры · 7 функций</strong></summary>

Учитывает предмет, сроки и стоимость. Договор можно вести самостоятельно или связать с тендером.

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск и фильтры сведений договора, зака&shy;зчика, периода, состоя&shy;ния и архива; отбор по связа&shy;нной сделке.</td><td align="left" valign="top" width="50%"><code>/contracts/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Создание</td><td align="left" valign="top" width="25%">Предмет — минима&shy;льное поле черно&shy;вика; номер, заказчик, стои&shy;мость и плановые даты запо&shy;лняются по изве&shy;стным данным.</td><td align="left" valign="top" width="50%"><code>/contracts/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Связи</td><td align="left" valign="top" width="25%">Необя&shy;зате&shy;льные тендер и комме&shy;рческое предло&shy;жение должны относи&shy;ться к согла&shy;сова&shy;нному зака&shy;зчику. Договор можно начать из досту&shy;пной исходной карточки.</td><td align="left" valign="top" width="50%"><code>/contracts/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Срок и авто&shy;продле&shy;ние</td><td align="left" valign="top" width="25%">Плановые начало и оконча&shy;ние, явный выбор авто&shy;продле&shy;ния; неизве&shy;стное значение черно&shy;вика не подста&shy;вляется как «Да».</td><td align="left" valign="top" width="50%"><code>/contracts/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Докуме&shy;нты</td><td align="left" valign="top" width="25%">Догово&shy;рные докуме&shy;нты загру&shy;жаются в закрытое храни&shy;лище и скачи&shy;ваются после проверки прав.</td><td align="left" valign="top" width="50%"><code>/contracts/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка и обеспе&shy;чение</td><td align="left" valign="top" width="25%">Полные сведения и связа&shy;нные гарантии; из договора можно создать гарантию с перено&shy;сом разре&shy;шённого конте&shy;кста.</td><td align="left" valign="top" width="50%"><code>/contracts/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Печать</td><td align="left" valign="top" width="25%">Отде&shy;льная печатная карточка договора с периодом, суммой, связями и докуме&shy;нтами.</td><td align="left" valign="top" width="50%"><code>/contracts/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Банковские гарантии · 8 функций</strong></summary>

Ведёт банк, размер и стоимость обеспечения, сроки и связь с тендером или договором.

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск номера и банка, заказчик, периоды выдачи/оконча&shy;ния, состоя&shy;ние и архив.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Новая гарантия</td><td align="left" valign="top" width="25%">Банк-гарант — минима&shy;льное поле черно&shy;вика; рее&shy;стровый номер, размеры, стои&shy;мость и даты допо&shy;лняются отдельно.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Вид обеспе&shy;чения</td><td align="left" valign="top" width="25%">Вид обеспе&shy;чения выби&shy;рается в форме: заявка, испо&shy;лнение договора, гара&shy;нтийные обяза&shy;тельства или иная гарантия.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Обяза&shy;тельные связи</td><td align="left" valign="top" width="25%">Рабочая гарантия относи&shy;тся к зака&shy;зчику. Для обеспе&shy;чения заявки нужен тендер; для оста&shy;льных видов — тендер либо договор.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Создание из договора</td><td align="left" valign="top" width="25%">Досту&shy;пный исходный договор передаёт согла&shy;сова&shy;нные сведения; недо&shy;ступная или архивная связь не копи&shy;руется.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Докуме&shy;нты</td><td align="left" valign="top" width="25%">Файлы гарантии хранятся закрыто, исклю&shy;чённая текущая ссылка остаётся досту&shy;пной через разре&shy;шённую историю.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка</td><td align="left" valign="top" width="25%">Полные сроки, суммы, вид обеспе&shy;чения, заказчик и исходная сделка.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Печать</td><td align="left" valign="top" width="25%">Отде&shy;льная печатная карточка гарантии со всеми осно&shy;вными сведе&shy;ниями и докуме&shy;нтами.</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Коммерческие предложения · 7 функций</strong></summary>

Фиксирует тему, тип, отправку и ответ по предложению, результат и документы.

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск по предло&shy;жению и зака&shy;зчику, фильтры периода и резу&shy;льтата, рабочие записи, черно&shy;вики и архив.</td><td align="left" valign="top" width="50%"><code>/commercial_offers/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Создание</td><td align="left" valign="top" width="25%">Тема — минима&shy;льное поле черно&shy;вика; тип, заказчик и изве&shy;стные сроки запо&shy;лняются без фикти&shy;вных значений.</td><td align="left" valign="top" width="50%"><code>/commercial_offers/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Сроки и ответ</td><td align="left" valign="top" width="25%">Плановые даты отправки и ответа, резу&shy;льтат и приме&shy;чание хранятся в одной форме.</td><td align="left" valign="top" width="50%"><code>/commercial_offers/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Связь с тендером</td><td align="left" valign="top" width="25%">Необя&shy;зате&shy;льная связь; создание из досту&shy;пного тендера перено&shy;сит разре&shy;шённые сведения и согла&shy;сова&shy;нного зака&shy;зчика.</td><td align="left" valign="top" width="50%"><code>/commercial_offers/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Докуме&shy;нты</td><td align="left" valign="top" width="25%">Файлы предло&shy;жения доступны из карточки и разре&shy;шённых истори&shy;ческих версий.</td><td align="left" valign="top" width="50%"><code>/commercial_offers/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка и договор</td><td align="left" valign="top" width="25%">Полные сведения и связа&shy;нные договоры; можно создать договор из предло&shy;жения с сохра&shy;нением конте&shy;кста.</td><td align="left" valign="top" width="50%"><code>/commercial_offers/card.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Печать</td><td align="left" valign="top" width="25%">Отде&shy;льная печатная карточка предло&shy;жения.</td><td align="left" valign="top" width="50%"><code>/commercial_offers/card_print.php</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🗂️ Общие действия записей · 6 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Действие</th>
<th width="250" align="left">Что происходит</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Черновик и рабочая запись</td><td align="left" valign="top" width="25%">Черно&shy;вику доста&shy;точно поля иденти&shy;фикации раздела; публи&shy;кация требует текущей проверки полноты и связей.</td><td align="left" valign="top" width="50%"><code>*/create.php · */edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Несо&shy;хранё&shy;нный ввод</td><td align="left" valign="top" width="25%">Уход из изменё&shy;нной формы требует подтве&shy;рждения. После серве&shy;рной ошибки текст восста&shy;навли&shy;вается; файл выбирают заново.</td><td align="left" valign="top" width="50%"><code>*/create.php · */edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Конфликт версий</td><td align="left" valign="top" width="25%">Устаре&shy;вшая форма получает 409; её повто&shy;рная отправка не затирает более новую запись.</td><td align="left" valign="top" width="50%"><code>*/edit.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Архив и возврат</td><td align="left" valign="top" width="25%">Архиви&shy;рование требует отде&shy;льного права и версии; ID, связи и файлы сохра&shy;няются. Возврат не восста&shy;навли&shy;вает доступ аккаунта автома&shy;тически.</td><td align="left" valign="top" width="50%"><code>*/delete.php · /archive.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">История и версия</td><td align="left" valign="top" width="25%">Автор, измене&shy;ния и вложения. Восста&shy;новле&shy;ние допу&shy;стимой версии проходит актуа&shy;льные проверки и создаёт новое событие.</td><td align="left" valign="top" width="50%"><code>/history.php</code></td></tr>
<tr><td align="left" valign="top" width="25%">Скачи&shy;вание</td><td align="left" valign="top" width="25%">Прове&shy;ряется право раздела и точная прина&shy;дле&shy;жность файла текущей записи или событию истории.</td><td align="left" valign="top" width="50%"><code>/download.php</code></td></tr>
</tbody>
</table>

</details>

[Карта 43 основных HTML-файлов и дополнительных состояний](docs/UI_MAP.md) · [Полный каталог HTTP-действий](docs/ROUTES.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="admin"></a>
<a id="administration"></a>
<a id="-административный-раздел"></a>

## 🔐 Администрирование

Настройки доступны только администратору. Руководитель и пользователь не получают административный доступ через известный URL. Режим чтения и публичная демонстрация сохраняют возможность изучить формы, но сервер отклоняет изменения.

<details>
<summary><strong>🔐 Учётные записи · 4 возможности</strong></summary>

Вкладка <code>/settings.php?tab=users</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Список</td><td align="left" valign="top" width="67%">Постра&shy;ничный список аккау&shy;нтов; роль, акти&shy;вность, связа&shy;нный сотру&shy;дник и режим чтения.</td></tr>
<tr><td align="left" valign="top" width="33%">Создание и правка</td><td align="left" valign="top" width="67%">Отде&shy;льные формы users/add.php и users/edit.php для логина, роли, связи с профилем и пароля.</td></tr>
<tr><td align="left" valign="top" width="33%">Права действий</td><td align="left" valign="top" width="67%">Для пользо&shy;вателя отдельно задаются чтение, измене&shy;ние и архив шести групп; отве&shy;тстве&shy;нные насле&shy;дуют зака&shy;зчиков.</td></tr>
<tr><td align="left" valign="top" width="33%">Упра&shy;вление доступом</td><td align="left" valign="top" width="67%">Включе&shy;ние/отклю&shy;чение и удаление аккаунта не уничто&shy;жают профиль сотру&shy;дника. После&shy;дний упра&shy;вляющий админи&shy;стратор защищён.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Файлы и хранилище · 4 возможности</strong></summary>

Вкладка <code>/settings.php?tab=permissions</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Диагно&shy;стика</td><td align="left" valign="top" width="67%">Храни&shy;лище, права доступа, параме&shy;тры PHP, расши&shy;рения, лимиты и техни&shy;ческие сведения пре&shy;дста&shy;влены отде&shy;льными табли&shy;цами.</td></tr>
<tr><td align="left" valign="top" width="33%">Контро&shy;льные снимки</td><td align="left" valign="top" width="67%">Создание, проверка и удаление снимков цело&shy;стности файлов прило&shy;жения; это не резе&shy;рвная копия пользо&shy;вате&shy;льских данных.</td></tr>
<tr><td align="left" valign="top" width="33%">Бесхо&shy;зные файлы</td><td align="left" valign="top" width="67%">Отде&shy;льное скани&shy;рование без удаления; очистка требует подтве&shy;рждения и учиты&shy;вает текущие, архивные и истори&shy;ческие ссылки.</td></tr>
<tr><td align="left" valign="top" width="33%">Состоя&shy;ние сервера</td><td align="left" valign="top" width="67%">Сводка состоя&shy;ния HTTPS, служб, диска и резе&shy;рвных копий. Монитор настраивает админи&shy;стратор сервера.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Справочники · 4 возможности</strong></summary>

Вкладка <code>/settings.php?tab=dictionaries</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Пять списков</td><td align="left" valign="top" width="67%">Тип закупки, статус заявки, резу&shy;льтат, способ опреде&shy;ления победи&shy;теля и торговые площадки.</td></tr>
<tr><td align="left" valign="top" width="33%">Измене&shy;ние</td><td align="left" valign="top" width="67%">Название и порядок, акти&shy;вность, доба&shy;вление строки и правка на месте; отмена возвра&shy;щает прежний вид без сохра&shy;нения.</td></tr>
<tr><td align="left" valign="top" width="33%">Заве&shy;ршё&shy;нность</td><td align="left" valign="top" width="67%">Статусы и резу&shy;льтаты имеют устойчивый код и признак заве&shy;ршения; главная не опреде&shy;ляет оконча&shy;ние по прои&shy;зво&shy;льному тексту названия.</td></tr>
<tr><td align="left" valign="top" width="33%">Истори&shy;ческие значения</td><td align="left" valign="top" width="67%">Отклю&shy;чённое испо&shy;льзова&shy;нное значение сохра&shy;няется в старой записи; новые связи выби&shy;раются из действующих. Пагина&shy;ция максимум 25 отдельно для каждого списка.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Оформление · 2 возможности</strong></summary>

Вкладка <code>/settings.php?tab=templates</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Две темы</td><td align="left" valign="top" width="67%">default с янта&shy;рными акце&shy;нтами и minimal с тёмными; выбра&shy;нная тема обозна&shy;чена, повто&shy;рное приме&shy;нение забло&shy;киро&shy;вано.</td></tr>
<tr><td align="left" valign="top" width="33%">Общее офо&shy;рмление</td><td align="left" valign="top" width="67%">Пере&shy;ключе&shy;ние влияет на инте&shy;рфейс устано&shy;вки в целом; записи, права и докуме&shy;нты не меняются.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Метаданные страниц · 2 возможности</strong></summary>

Вкладка <code>/settings.php?tab=seo</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Поля страницы</td><td align="left" valign="top" width="67%">Title, description, keywords и H1 для разре&shy;шённых ключей страниц.</td></tr>
<tr><td align="left" valign="top" width="33%">Сохра&shy;нение</td><td align="left" valign="top" width="67%">Нативные формы сохра&shy;няют конкре&shy;тную запись настроек; неизве&shy;стный ключ не создаёт прои&shy;зво&shy;льный обрабо&shy;тчик или публи&shy;чный маршрут.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Платформа · 3 возможности</strong></summary>

Вкладка <code>/settings.php?tab=platform</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Компания</td><td align="left" valign="top" width="67%">Название органи&shy;зации в общих элеме&shy;нтах инте&shy;рфейса.</td></tr>
<tr><td align="left" valign="top" width="33%">Иконка</td><td align="left" valign="top" width="67%">PNG/JPEG/GIF до 1 МиБ и 2048 px; SVG/ICO не прини&shy;маются. Разре&shy;шённая иконка выдаётся через favicon.php.</td></tr>
<tr><td align="left" valign="top" width="33%">Сведения разра&shy;ботчика</td><td align="left" valign="top" width="67%">Видимая атрибу&shy;ция WDSR сохра&shy;няется незави&shy;симо от собственного названия компании.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Резервные копии · 3 возможности</strong></summary>

Вкладка <code>/settings.php?tab=backup</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">SQL-копия</td><td align="left" valign="top" width="67%">Ручное создание согла&shy;сова&shy;нного снимка базы с защитой от конку&shy;рирую&shy;щей переза&shy;писи имени.</td></tr>
<tr><td align="left" valign="top" width="33%">Список файлов</td><td align="left" valign="top" width="67%">Размер, дата, скачи&shy;вание и удаление прива&shy;тной копии; максимум 25 строк. В публи&shy;чной демо&shy;нстра&shy;ции экспорт запрещён.</td></tr>
<tr><td align="left" valign="top" width="33%">Границы</td><td align="left" valign="top" width="67%">Кнопка не копирует докуме&shy;нты, код и конфи&shy;гурацию. Полное восста&shy;новле&shy;ние выпо&shy;лняет оператор на прове&shy;ренной копии; веб-формы восста&shy;новле&shy;ния всей системы нет.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 История действий · 3 возможности</strong></summary>

Вкладка <code>/settings.php?tab=history</code>.

<table width="100%">
<thead><tr>
<th width="330" align="left">Инструмент</th>
<th width="670" align="left">Что делает администратор</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Журнал</td><td align="left" valign="top" width="67%">Фильтры по разделу, пользо&shy;вателю и датам; автор, действие и измене&shy;ния записи.</td></tr>
<tr><td align="left" valign="top" width="33%">Переход к записи</td><td align="left" valign="top" width="67%">Досту&shy;пная бизнес-карточка и разре&shy;шённые детали истории откры&shy;ваются в пределах текущих прав.</td></tr>
<tr><td align="left" valign="top" width="33%">Чувствительные настройки</td><td align="left" valign="top" width="67%">История аккау&shy;нтов и настроек доступна админи&shy;стра&shy;тору только для просмо&shy;тра; общая история не восста&shy;навли&shy;вает пароли и права.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Административные обработчики · 8 групп</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Операция</th>
<th width="670" align="left">Результат</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">POST users/add.php · users/edit.php</td><td align="left" valign="top" width="67%">Создание и правка аккаунта, роли, связи с сотру&shy;дником и прав действий.</td></tr>
<tr><td align="left" valign="top" width="33%">POST users/toggle.php · users/delete.php</td><td align="left" valign="top" width="67%">Измене&shy;ние акти&shy;вности или удаление аккаунта при сохра&shy;нении профиля и защите после&shy;днего админи&shy;стра&shy;тора.</td></tr>
<tr><td align="left" valign="top" width="33%">POST settings.php: change_theme</td><td align="left" valign="top" width="67%">Смена выбра&shy;нной темы всей устано&shy;вки.</td></tr>
<tr><td align="left" valign="top" width="33%">POST settings.php: update_seo · update_platform</td><td align="left" valign="top" width="67%">Метада&shy;нные разре&shy;шённых страниц, название компании и безопа&shy;сная иконка.</td></tr>
<tr><td align="left" valign="top" width="33%">POST settings.php: create_snapshot · verify_snapshot · delete_snapshot</td><td align="left" valign="top" width="67%">Упра&shy;вление снимками цело&shy;стности кода.</td></tr>
<tr><td align="left" valign="top" width="33%">POST settings.php: create_backup · delete_backup</td><td align="left" valign="top" width="67%">Создание и удаление прива&shy;тных SQL-копий.</td></tr>
<tr><td align="left" valign="top" width="33%">POST settings/dict_handler.php</td><td align="left" valign="top" width="67%">Доба&shy;вление, правка, пере&shy;ключе&shy;ние акти&shy;вности и удаление из пяти разре&shy;шённых справо&shy;чников.</td></tr>
<tr><td align="left" valign="top" width="33%">GET check_orphaned_files.php · POST clean_orphaned_files.php</td><td align="left" valign="top" width="67%">Скани&shy;рование и отде&shy;льная подтве&shy;рждё&shy;нная очистка с повто&shy;рной прове&shy;ркой прина&shy;длежно&shy;сти файлов.</td></tr>
</tbody>
</table>

</details>

Все изменяющие операции проверяют сессию, CSRF и разрешение. [Все маршруты](docs/ROUTES.md) · [Безопасность](docs/SECURITY-ARCHITECTURE.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="components"></a>
<a id="backend"></a>
<a id="-серверная-часть"></a>

## 🔧 Компоненты

Модули обслуживают реестры и связанные записи, формируют документы и проверяют доступ сотрудников.

<table width="100%">
<thead><tr><th width="250" align="left">Компонент</th><th width="250" align="left">Запуск</th><th width="500" align="left">Результат</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><a href="app/bootstrap.php">app/bootstrap.php</a></td><td align="left" valign="top" width="25%">Начало HTTP/CLI-запроса</td><td align="left" valign="top" width="50%">Подпись → конфи&shy;гурация → прива&shy;тное храни&shy;лище → сессия/заголо&shy;вки → PDO</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/security.php">app/security.php</a></td><td align="left" valign="top" width="25%">Каждый защищё&shy;нный запрос</td><td align="left" valign="top" width="50%">Сессия, роли/действия, CSRF, режимы чтения и демо&shy;нстра&shy;ции, разре&shy;шённые маршруты</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/business_mutations.php">business mutations.php</a></td><td align="left" valign="top" width="25%">Сохра&shy;нение/архив/восста&shy;новле&shy;ние</td><td align="left" valign="top" width="50%">Транза&shy;кции, версия записи, журнал измене&shy;ний и постоя&shy;нные пути вложений</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/business_workflow.php">business workflow.php</a></td><td align="left" valign="top" width="25%">Формы и серве&shy;рная проверка</td><td align="left" valign="top" width="50%">Черно&shy;вики, связа&shy;нные сделки, рекви&shy;зиты и аккаунт сотру&shy;дника</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/business_ui.php">app/business_ui.php</a></td><td align="left" valign="top" width="25%">Списки/карточки/печать</td><td align="left" valign="top" width="50%">Общие компо&shy;ненты, корре&shy;ктное отобра&shy;жение неизве&shy;стных значений, точные денежные строки</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/accounts.php">app/accounts.php</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор и профиль</td><td align="left" valign="top" width="50%">Роли, грану&shy;лярные права, пароли и защита после&shy;днего админи&shy;стра&shy;тора</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/audit.php">app/audit.php</a></td><td align="left" valign="top" width="25%">Внутри транза&shy;кции</td><td align="left" valign="top" width="50%">История версий и удаление секретов из данных журнала</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/maintenance.php">app/maintenance.php</a></td><td align="left" valign="top" width="25%">Настройки и копия</td><td align="left" valign="top" width="50%">Безопа&shy;сное обслу&shy;живание, SQL-снимок и блоки&shy;ровка операций</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="app/attribution.php">app/attribution.php</a></td><td align="left" valign="top" width="25%">До обраще&shy;ния к БД</td><td align="left" valign="top" width="50%">Лока&shy;льная подпись, обяза&shy;тельная атрибу&shy;ция и контроль ответа</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/install.php">bin/install.php</a></td><td align="left" valign="top" width="25%">Кома&shy;ндная строка, JSON через станда&shy;ртный ввод</td><td align="left" valign="top" width="50%">Чистая пустая БД → схема, справо&shy;чники и первый админи&shy;стратор</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/migrate.php">bin/migrate.php</a></td><td align="left" valign="top" width="25%">Кома&shy;ндная строка, вручную</td><td align="left" valign="top" width="50%">Аудит и повто&shy;ряемая стру&shy;ктурная миграция</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="deploy/monitor.py">deploy/monitor.py</a></td><td align="left" valign="top" width="25%">Кома&shy;ндная строка или systemd; конфи&shy;гурация JSON</td><td align="left" valign="top" width="50%">HTTPS/серти&shy;фикат/службы/диск/5xx/свежесть архива → лока&shy;льный статус и журнал</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="deploy/router.php">deploy/router.php</a></td><td align="left" valign="top" width="25%">Только лока&shy;льный сервер PHP</td><td align="left" valign="top" width="50%">Запреты доступа для файлов и служе&shy;бных катало&shy;гов</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="deploy/attribution-prepend.php.example">attribution prepend.php.example</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор PHP-FPM</td><td align="left" valign="top" width="50%">Внешняя проверка под контро&shy;лем админи&shy;стра&shy;тора сервера до запуска PHP-обрабо&shy;тчика; пример, не автома&shy;тиче&shy;ская устано&shy;вка</td></tr>
</tbody>
</table>

<details>
<summary><strong>🔧 CLI и инструменты выпуска · 5 сценариев</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Сценарий</th>
<th width="250" align="left">Кто и как запускает</th>
<th width="500" align="left">Вход и результат</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><a href="bin/install.php">bin/install.php</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор через PHP CLI</td><td align="left" valign="top" width="50%">Параме&shy;тры окруже&shy;ния и JSON первого админи&shy;стра&shy;тора через stdin; пустая база получает схему и нача&shy;льные справо&shy;чники.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/migrate.php">bin/migrate.php</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор при обно&shy;влении</td><td align="left" valign="top" width="50%">Текущая база и параме&shy;тры окруже&shy;ния; повто&shy;ряемая миграция. --audit-only прове&shy;ряет схему без прикла&shy;дного сохра&shy;нения.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/build-release.py"><code>build-release.py</code></a></td><td align="left" valign="top" width="25%">Сопро&shy;вождаю&shy;щий через Python</td><td align="left" valign="top" width="50%">Публи&shy;чные исхо&shy;дники и подпись → воспроизводимые hosting/source ZIP; --check прове&shy;ряет, --write-manifest обно&shy;вляет реестр. Не подпи&shy;сывает и не публи&shy;кует.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/docs-inventory.py"><code>docs-inventory.py</code></a></td><td align="left" valign="top" width="25%">Сопро&shy;вождаю&shy;щий после фиксации файлов</td><td align="left" valign="top" width="50%">Та же политика отбора сборщика → JSON файлов/катало&shy;гов, стру&shy;ктура README и рисунка. Без сети и базы.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="deploy/monitor.py">deploy/monitor.py</a></td><td align="left" valign="top" width="25%">Оператор или systemd timer</td><td align="left" valign="top" width="50%">Внешняя закрытая конфи&shy;гурация → лока&shy;льный статус HTTPS, служб, диска и резе&shy;рвных копий; без email/Telegram.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🕒 Расписание и резервирование · 3 записи</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="230">Механизм</th><th align="left" width="390">Время / выражение</th><th align="left" width="150">Задание</th><th align="left" width="230">Назначение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top">systemd timer</td><td align="left" valign="top">OnCalendar=*:0/5; RandomizedDelaySec=20; Persistent=true</td><td align="left" valign="top">tendercrm-monitor.service</td><td align="left" valign="top">Лока&shy;льный контроль каждые 5 минут с разбро&shy;сом до 20 секунд; пропу&shy;щенное событие дого&shy;няется при запуске</td></tr>
<tr><td align="left" valign="top">systemd service</td><td align="left" valign="top">Type=oneshot; TimeoutStartSec=60</td><td align="left" valign="top">python3 /usr/local/sbin/tendercrm-monitor --config /etc/tendercrm-monitor/config.json</td><td align="left" valign="top">Систе&shy;мные проверки и атома&shy;рная публи&shy;кация лока&shy;льного файла состоя&shy;ния JSON</td></tr>
<tr><td align="left" valign="top">Полное резе&shy;рвиро&shy;вание</td><td align="left" valign="top">Отде&shy;льная настройка владе&shy;льца</td><td align="left" valign="top">база SQL, код, закрытые докуме&shy;нты, секреты и серве&shy;рная конфи&shy;гурация</td><td align="left" valign="top">Распи&shy;сание настраивает админи&shy;стратор сервера; кнопка SQL-копии в CRM сохра&shy;няет только базу данных</td></tr>
</tbody>
</table>

Таймер монитора запускается каждые пять минут с разбросом до 20 секунд. `OnCalendar` использует часовой пояс сервера; часовой пояс приложения задаёт `TENDERCRM_TIMEZONE`, по умолчанию `Europe/Moscow`. Таймер включает администратор сервера.

Полное резервирование оператор настраивает отдельно и проверяет восстановление.

</details>

<details>
<summary><strong>🌐 Браузерные JSON-обработчики · 9 записей</strong></summary>

Это внутренние обработчики текущей сессии, не публичный Mobile/REST SDK. Для изменения нужен X-CSRF-Token; ошибки обрабатываются по HTTP-статусу. Поисковые подсказки ограничены 20 результатами, что отличается от пагинации реестров 10/25.

<table width="100%"><thead><tr><th width="250" align="left">Успешный ответ</th><th width="250" align="left">Вход</th><th width="500" align="left">Метод / обработчик</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Массив максимум 20 объектов: id, inn, name.</td><td align="left" valign="top" width="25%">q: строка 2–100 символов, поиск по ИНН/названию; только неархи&shy;вные.</td><td align="left" valign="top" width="50%"><a href="tenders/search_customers.php">GET · search_customers.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Массив максимум 20: id, name.</td><td align="left" valign="top" width="25%">q: строка 2–100 символов; только активные площадки.</td><td align="left" valign="top" width="50%"><a href="tenders/search_platforms.php">GET · search_platforms.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Массив максимум 20: id, inn, polnoe_naimenovanie.</td><td align="left" valign="top" width="25%">query: строка 2–100 символов, поиск зака&shy;зчика.</td><td align="left" valign="top" width="50%"><a href="contracts/customer_search.php">GET · customer_search.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Массив максимум 20: id, inn, polnoe_naimenovanie.</td><td align="left" valign="top" width="25%">query: строка 2–100 символов, поиск зака&shy;зчика.</td><td align="left" valign="top" width="50%"><a href="commercial_offers/customer_search.php">GET · customer_search.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Зака&shy;зчики: id/inn/polnoe_naimenovanie; тендеры: id/nomer_procedury, только выбра&shy;нного зака&shy;зчика.</td><td align="left" valign="top" width="25%">query: строка 2–100; type=customer либо tender; для tender нужен положи&shy;тельный customer_id.</td><td align="left" valign="top" width="50%"><a href="bank_guarantees/customer_search.php">GET · customer_search.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">success, orphanedFiles, totalFiles, usedFiles. Скани&shy;рование учиты&shy;вает текущие и истори&shy;ческие ссылки.</td><td align="left" valign="top" width="25%">Админи&shy;стратор, диагно&shy;стиче&shy;ский запрос без удаления.</td><td align="left" valign="top" width="50%"><a href="settings/check_orphaned_files.php">GET · check_orphaned_files.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">success, deleted, errors. Прина&shy;дле&shy;жность, возраст и ссылки повторно прове&shy;ряются; режимы чтения и демо&shy;нстра&shy;ции запре&shy;щают эту операцию.</td><td align="left" valign="top" width="25%">JSON files: массив путей, максимум 1000; админи&shy;стратор с записью, CSRF.</td><td align="left" valign="top" width="50%"><a href="settings/clean_orphaned_files.php">POST · clean_orphaned_files.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">JSON success либо error; созда&shy;нный ID и данные по операции. Невали&shy;дная таблица/операция 400, поля 422, конфликт 409.</td><td align="left" valign="top" width="25%">JSON action=add/update/toggle/delete, table из пяти whitelist-справо&shy;чников; id/name/sort_order/is_active и терми&shy;нальный признак по операции.</td><td align="left" valign="top" width="50%"><a href="settings/dict_handler.php">POST · dict_handler.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">status=ok либо unavailable; HTTP200/503. HEAD не содержит тела.</td><td align="left" valign="top" width="25%">Общий служе&shy;бный контроль без сессии и раскры&shy;тия конфи&shy;гурации.</td><td align="left" valign="top" width="50%"><a href="health.php">GET/HEAD health.php</a></td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🔧 HTML GET-маршруты · 44 записи</strong></summary>

<table width="100%">
<thead><tr><th width="250" align="left">Доступ</th><th width="250" align="left">Результат</th><th width="500" align="left">Метод / адрес и исходник</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Гость</td><td align="left" valign="top" width="25%">Канони&shy;ческий вход для гостя; переход в рабочее про&shy;стра&shy;нство после входа</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/</code><br><a href="index.php">index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Гость</td><td align="left" valign="top" width="25%">Совме&shy;стимый адрес входа; норма&shy;лизация на канони&shy;ческий URL</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/login.php</code><br><a href="login.php">login.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">По досту&shy;пным разделам</td><td align="left" valign="top" width="25%">Показа&shy;тели, сроки, после&shy;дние измене&shy;ния, шесть месячных графиков</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/index.php</code><br><a href="index.php">index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Автори&shy;зова&shy;нный пользо&shy;ватель</td><td align="left" valign="top" width="25%">Собственный аккаунт и штатная смена пароля</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/profile.php</code><br><a href="profile.php">profile.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Автори&shy;зова&shy;нный пользо&shy;ватель</td><td align="left" valign="top" width="25%">Руково&shy;дство по работе с CRM</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/instruction.php</code><br><a href="instruction.php">instruction.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор</td><td align="left" valign="top" width="25%">Рабочее про&shy;стра&shy;нство настроек, восемь вкладок</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/settings.php</code><br><a href="settings.php">settings.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение соотве&shy;тствую&shy;щего раздела</td><td align="left" valign="top" width="25%">Версии записи, измене&shy;ния, истори&shy;ческие докуме&shy;нты</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/history.php?section=…&amp;id=…</code><br><a href="history.php">history.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Тендеры: Список, поиск, фильтры, сорти&shy;ровка, архив; по 10 или 25 записей</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/tenders/index.php</code><br><a href="tenders/index.php">tenders/index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Тендеры: Новая запись или черновик</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/tenders/create.php</code><br><a href="tenders/create.php">tenders/create.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Тендеры: Измене&shy;ние досту&shy;пной записи с прове&shy;ркой версии</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/tenders/edit.php?id=…</code><br><a href="tenders/edit.php">tenders/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Тендеры: Полная карточка, связи, докуме&shy;нты, история и действия</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/tenders/card.php?id=…</code><br><a href="tenders/card.php">tenders/card.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Тендеры: Печатная версия всех сведений</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/tenders/card_print.php?id=…</code><br><a href="tenders/card_print.php"><code>card_print.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Список, поиск, фильтры, сорти&shy;ровка, архив; по 10 или 25 записей</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/customers/index.php</code><br><a href="customers/index.php">customers/index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Новая запись или черновик</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/customers/create.php</code><br><a href="customers/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Измене&shy;ние досту&shy;пной записи с прове&shy;ркой версии</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/customers/edit.php?id=…</code><br><a href="customers/edit.php">customers/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Полная карточка, история и досту&shy;пные действия</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/customers/card.php?id=…</code><br><a href="customers/card.php">customers/card.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Печатная версия всех сведений</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/customers/card_print.php?id=…</code><br><a href="customers/card_print.php"><code>card_print.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Список, поиск, фильтры, сорти&shy;ровка, архив; по 10 или 25 записей</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/responsible_persons/index.php</code><br><a href="responsible_persons/index.php"><code>index.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Новая запись или черновик</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/responsible_persons/create.php</code><br><a href="responsible_persons/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Измене&shy;ние досту&shy;пной записи с прове&shy;ркой версии</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/responsible_persons/edit.php?id=…</code><br><a href="responsible_persons/edit.php"><code>edit.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Полная карточка, история и досту&shy;пные действия</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/responsible_persons/card.php?id=…</code><br><a href="responsible_persons/card.php"><code>card.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Печатная версия всех сведений</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/responsible_persons/card_print.php?id=…</code><br><a href="responsible_persons/card_print.php"><code>card_print.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Список, поиск, фильтры, сорти&shy;ровка, архив; по 10 или 25 записей</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/executors/index.php</code><br><a href="executors/index.php">executors/index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Новая запись или черновик</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/executors/create.php</code><br><a href="executors/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Измене&shy;ние досту&shy;пной записи с прове&shy;ркой версии</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/executors/edit.php?id=…</code><br><a href="executors/edit.php">executors/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Полная карточка, история и досту&shy;пные действия</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/executors/card.php?id=…</code><br><a href="executors/card.php">executors/card.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Печатная версия всех сведений</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/executors/card_print.php?id=…</code><br><a href="executors/card_print.php"><code>card_print.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Договоры: Список, поиск, фильтры, сорти&shy;ровка, архив; по 10 или 25 записей</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/contracts/index.php</code><br><a href="contracts/index.php">contracts/index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Договоры: Новая запись или черновик</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/contracts/create.php</code><br><a href="contracts/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Договоры: Измене&shy;ние досту&shy;пной записи с прове&shy;ркой версии</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/contracts/edit.php?id=…</code><br><a href="contracts/edit.php">contracts/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Договоры: Полная карточка, связи, докуме&shy;нты, история и действия</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/contracts/card.php?id=…</code><br><a href="contracts/card.php">contracts/card.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Договоры: Печатная версия всех сведений</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/contracts/card_print.php?id=…</code><br><a href="contracts/card_print.php"><code>card_print.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Список, поиск, фильтры, сорти&shy;ровка, архив; по 10 или 25 записей</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/bank_guarantees/index.php</code><br><a href="bank_guarantees/index.php"><code>index.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Новая запись или черновик</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/bank_guarantees/create.php</code><br><a href="bank_guarantees/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Измене&shy;ние досту&shy;пной записи с прове&shy;ркой версии</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/bank_guarantees/edit.php?id=…</code><br><a href="bank_guarantees/edit.php"><code>edit.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Полная карточка, связи, докуме&shy;нты, история и действия</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/bank_guarantees/card.php?id=…</code><br><a href="bank_guarantees/card.php"><code>card.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Печатная версия всех сведений</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/bank_guarantees/card_print.php?id=…</code><br><a href="bank_guarantees/card_print.php"><code>card_print.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Список, поиск, фильтры, сорти&shy;ровка, архив; по 10 или 25 записей</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/commercial_offers/index.php</code><br><a href="commercial_offers/index.php"><code>index.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Новая запись или черновик</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/commercial_offers/create.php</code><br><a href="commercial_offers/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право измене&shy;ния раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Измене&shy;ние досту&shy;пной записи с прове&shy;ркой версии</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/commercial_offers/edit.php?id=…</code><br><a href="commercial_offers/edit.php"><code>edit.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Полная карточка, связи, докуме&shy;нты, история и действия</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/commercial_offers/card.php?id=…</code><br><a href="commercial_offers/card.php"><code>card.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Право чтения раздела; публи&shy;чное демо — только просмотр</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Печатная версия всех сведений</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/commercial_offers/card_print.php?id=…</code><br><a href="commercial_offers/card_print.php"><code>card_print.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор; в демо&shy;нстра&shy;ции — только просмотр</td><td align="left" valign="top" width="25%">Доба&shy;вление учётной записи</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/users/add.php</code><br><a href="users/add.php">users/add.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор; в демо&shy;нстра&shy;ции — только просмотр</td><td align="left" valign="top" width="25%">Реда&shy;ктиро&shy;вание учётной записи</td><td align="left" valign="top" width="50%"><code>GET</code><br><code>/users/edit.php?id=…</code><br><a href="users/edit.php">users/edit.php</a></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Сохранение и действия POST · 33 записи</strong></summary>

<table width="100%">
<thead><tr><th width="250" align="left">Доступ</th><th width="250" align="left">Результат</th><th width="500" align="left">Метод / адрес / исходник</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Тендеры: Сохра&shy;нить новую запись/черновик</td><td align="left" valign="top" width="50%"><code>POST /tenders/create.php</code><br><a href="tenders/create.php">tenders/create.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Тендеры: Сохра&shy;нить правку с _revision; конфликт 409</td><td align="left" valign="top" width="50%"><code>POST /tenders/edit.php</code><br><a href="tenders/edit.php">tenders/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и архиви&shy;рование раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Тендеры: Перене&shy;сти запись в архив, сохра&shy;нить ID/докуме&shy;нты/связи</td><td align="left" valign="top" width="50%"><code>POST /tenders/delete.php</code><br><a href="tenders/delete.php">tenders/delete.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Сохра&shy;нить новую запись/черновик</td><td align="left" valign="top" width="50%"><code>POST /customers/create.php</code><br><a href="customers/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Сохра&shy;нить правку с _revision; конфликт 409</td><td align="left" valign="top" width="50%"><code>POST /customers/edit.php</code><br><a href="customers/edit.php">customers/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и архиви&shy;рование раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Зака&shy;зчики: Перене&shy;сти запись в архив, сохра&shy;нить ID/докуме&shy;нты/связи</td><td align="left" valign="top" width="50%"><code>POST /customers/delete.php</code><br><a href="customers/delete.php"><code>delete.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Сохра&shy;нить новую запись/черновик</td><td align="left" valign="top" width="50%"><code>POST /responsible_persons/create.php</code><br><a href="responsible_persons/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Сохра&shy;нить правку с _revision; конфликт 409</td><td align="left" valign="top" width="50%"><code>POST /responsible_persons/edit.php</code><br><a href="responsible_persons/edit.php"><code>edit.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и архиви&shy;рование раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Отве&shy;тстве&shy;нные: Перене&shy;сти запись в архив, сохра&shy;нить ID/докуме&shy;нты/связи</td><td align="left" valign="top" width="50%"><code>POST /responsible_persons/delete.php</code><br><a href="responsible_persons/delete.php"><code>delete.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Сохра&shy;нить новую запись/черновик</td><td align="left" valign="top" width="50%"><code>POST /executors/create.php</code><br><a href="executors/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Сохра&shy;нить правку с _revision; конфликт 409</td><td align="left" valign="top" width="50%"><code>POST /executors/edit.php</code><br><a href="executors/edit.php">executors/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и архиви&shy;рование раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Сотру&shy;дники: Перене&shy;сти запись в архив, сохра&shy;нить ID/докуме&shy;нты/связи</td><td align="left" valign="top" width="50%"><code>POST /executors/delete.php</code><br><a href="executors/delete.php"><code>delete.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Договоры: Сохра&shy;нить новую запись/черновик</td><td align="left" valign="top" width="50%"><code>POST /contracts/create.php</code><br><a href="contracts/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Договоры: Сохра&shy;нить правку с _revision; конфликт 409</td><td align="left" valign="top" width="50%"><code>POST /contracts/edit.php</code><br><a href="contracts/edit.php">contracts/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и архиви&shy;рование раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Договоры: Перене&shy;сти запись в архив, сохра&shy;нить ID/докуме&shy;нты/связи</td><td align="left" valign="top" width="50%"><code>POST /contracts/delete.php</code><br><a href="contracts/delete.php"><code>delete.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Сохра&shy;нить новую запись/черновик</td><td align="left" valign="top" width="50%"><code>POST /bank_guarantees/create.php</code><br><a href="bank_guarantees/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Сохра&shy;нить правку с _revision; конфликт 409</td><td align="left" valign="top" width="50%"><code>POST /bank_guarantees/edit.php</code><br><a href="bank_guarantees/edit.php"><code>edit.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и архиви&shy;рование раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Банко&shy;вские гарантии: Перене&shy;сти запись в архив, сохра&shy;нить ID/докуме&shy;нты/связи</td><td align="left" valign="top" width="50%"><code>POST /bank_guarantees/delete.php</code><br><a href="bank_guarantees/delete.php"><code>delete.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Сохра&shy;нить новую запись/черновик</td><td align="left" valign="top" width="50%"><code>POST /commercial_offers/create.php</code><br><a href="commercial_offers/create.php"><code>create.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Сохра&shy;нить правку с _revision; конфликт 409</td><td align="left" valign="top" width="50%"><code>POST /commercial_offers/edit.php</code><br><a href="commercial_offers/edit.php"><code>edit.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и архиви&shy;рование раздела; CSRF; запись запре&shy;щена в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Комме&shy;рческие предло&shy;жения: Перене&shy;сти запись в архив, сохра&shy;нить ID/докуме&shy;нты/связи</td><td align="left" valign="top" width="50%"><code>POST /commercial_offers/delete.php</code><br><a href="commercial_offers/delete.php"><code>delete.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор с правом записи; CSRF</td><td align="left" valign="top" width="25%">Сохра&shy;нить учётную запись и права; не созда&shy;вать профиль автома&shy;тически</td><td align="left" valign="top" width="50%"><code>POST /users/add.php</code><br><a href="users/add.php">users/add.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор с правом записи; CSRF</td><td align="left" valign="top" width="25%">Сохра&shy;нить учётную запись и права; не созда&shy;вать профиль автома&shy;тически</td><td align="left" valign="top" width="50%"><code>POST /users/edit.php</code><br><a href="users/edit.php">users/edit.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Публи&shy;чный вход; CSRF-токен сессии; доступен в демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Войти по логину и паролю</td><td align="left" valign="top" width="50%"><code>POST /</code><br><a href="index.php">index.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Публи&shy;чный совме&shy;стимый адрес входа; CSRF-токен сессии; доступен в демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Совме&shy;стимый обрабо&shy;тчик входа</td><td align="left" valign="top" width="50%"><code>POST /login.php</code><br><a href="login.php">login.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Автори&shy;зова&shy;нный пользо&shy;ватель; CSRF; доступен в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Заве&shy;ршить текущую сессию</td><td align="left" valign="top" width="50%"><code>POST /logout.php</code><br><a href="logout.php">logout.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Собственный аккаунт, текущий пароль и CSRF; режим чтения разрешён, публи&shy;чная демо&shy;нстра&shy;ция запре&shy;щает</td><td align="left" valign="top" width="25%">Сменить собственный пароль, отозвать старые сессии</td><td align="left" valign="top" width="50%"><code>POST /profile.php</code><br><a href="profile.php">profile.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Право архива выбра&shy;нного бизнес-раздела; CSRF и актуа&shy;льная версия; запре&shy;щено в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Перене&shy;сти запись в архив или восста&shy;новить её с тем же ID</td><td align="left" valign="top" width="50%"><code>POST /archive.php</code><br><a href="archive.php">archive.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Чтение и измене&shy;ние выбра&shy;нного бизнес-раздела; CSRF и актуа&shy;льная версия; запре&shy;щено в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Восста&shy;новить допу&shy;стимую истори&shy;ческую версию как новую версию записи</td><td align="left" valign="top" width="50%"><code>POST /history.php</code><br><a href="history.php">history.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор с правом измене&shy;ния настроек; CSRF и актуа&shy;льная версия; запре&shy;щено в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Активи&shy;ровать/заморо&shy;зить доступ</td><td align="left" valign="top" width="50%"><code>POST /users/toggle.php</code><br><a href="users/toggle.php">users/toggle.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор с правом измене&shy;ния настроек; CSRF и актуа&shy;льная версия; запре&shy;щено в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Удалить учётную запись; профиль сотру&shy;дника сохра&shy;нить</td><td align="left" valign="top" width="50%"><code>POST /users/delete.php</code><br><a href="users/delete.php">users/delete.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор; CSRF; запре&shy;щено в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Совме&shy;стимый POST: сообщает об отде&shy;льной выдаче доступа и перена&shy;пра&shy;вляет303на users/add.php; не создаёт аккаунты.</td><td align="left" valign="top" width="50%"><code>POST /sync_executors.php</code><br><a href="sync_executors.php">sync_executors.php</a></td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор с правом измене&shy;ния настроек; CSRF; запре&shy;щено в режимах чтения и демо&shy;нстра&shy;ции</td><td align="left" valign="top" width="25%">Действия вкладок настроек</td><td align="left" valign="top" width="50%"><code>POST /settings.php</code><br><a href="settings.php">settings.php</a></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>📎 Файлы и служебные ответы · 3 записи</strong></summary>

<table width="100%">
<thead><tr><th align="left" width="230">Метод / адрес</th><th align="left" width="390">Результат</th><th align="left" width="150">Доступ</th><th align="left" width="230">Исходник</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>GET/HEAD /download.php</code></td><td align="left" valign="top">Скачать текущий либо точно связа&shy;нный истори&shy;ческий документ</td><td align="left" valign="top">Чтение раздела + прина&shy;дле&shy;жность записи/событию</td><td align="left" valign="top"><a href="download.php">download.php</a></td></tr>
<tr><td align="left" valign="top"><code>GET/HEAD /download_backup.php</code></td><td align="left" valign="top">Скачать прива&shy;тную SQL-копию</td><td align="left" valign="top">Админи&shy;стратор</td><td align="left" valign="top"><a href="download_backup.php">download backup.php</a></td></tr>
<tr><td align="left" valign="top"><code>GET/HEAD /favicon.php</code></td><td align="left" valign="top">Получить разре&shy;шённую иконку сайта</td><td align="left" valign="top">Публично</td><td align="left" valign="top"><a href="favicon.php">favicon.php</a></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Конфигурация и рабочие данные · 6 групп</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Группа</th>
<th width="670" align="left">Размещение и назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href=".env.example">.env.example</a></td><td align="left" valign="top" width="67%">Шаблон без рабочих рекви&shy;зитов. Устано&shy;вленные параме&shy;тры находя&shy;тся во внешнем app.env либо защищё&shy;нном environment.php, созда&shy;нном мастером.</td></tr>
<tr><td align="left" valign="top" width="33%">Устано&shy;вка</td><td align="left" valign="top" width="67%">resources/install.lock и installed.json фикси&shy;руют состоя&shy;ние и указа&shy;тель, не публи&shy;куют пароль базы.</td></tr>
<tr><td align="left" valign="top" width="33%">База</td><td align="left" valign="top" width="67%">16 таблиц для бизнес-сведений, справо&shy;чников, пользо&shy;вателей, настроек и истории. Исходная schema.sql не содержит рабочих данных.</td></tr>
<tr><td align="left" valign="top" width="33%">Докуме&shy;нты</td><td align="left" valign="top" width="67%">Прива&shy;тное храни&shy;лище вне сайта либо прове&shy;ренный защищё&shy;нный режим. Прямые URL докуме&shy;нтов закрыты.</td></tr>
<tr><td align="left" valign="top" width="33%">Сессии и диагно&shy;стика</td><td align="left" valign="top" width="67%">Прива&shy;тные каталоги, недо&shy;ступные из веба; рабочие журналы и време&shy;нные файлы не входят в Git.</td></tr>
<tr><td align="left" valign="top" width="33%">Резе&shy;рвные копии</td><td align="left" valign="top" width="67%">SQL, файлы, конфи&shy;гурация и код сохра&shy;няются опера&shy;тором согла&shy;сованно. Рекви&shy;зиты и полные архивы не публи&shy;куются.</td></tr>
</tbody>
</table>

</details>

[Каталог всех внутренних компонентов и браузерных скриптов](docs/SCRIPTS.md) · [Полная классификация PHP-файлов](docs/ROUTES.md) · [Эксплуатация](docs/OPERATIONS.md).

<details>
<summary><strong>🛠️ Действия браузерного мастера · 7 операций</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">POST install.php: action</th>
<th width="670" align="left">Проверка и результат</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">begin</td><td align="left" valign="top" width="67%">Начинает мастер и меняет иденти&shy;фикатор устано&shy;вочной сессии.</td></tr>
<tr><td align="left" valign="top" width="33%">requirements</td><td align="left" valign="top" width="67%">Повто&shy;ряет проверку требо&shy;ваний; перево&shy;дит к базе только при готовой среде.</td></tr>
<tr><td align="left" valign="top" width="33%">database</td><td align="left" valign="top" width="67%">Прове&shy;ряет подклю&shy;чение, пустоту базы, URL и прива&shy;тное хранение; откры&shy;вает шаг собственного админи&shy;стра&shy;тора.</td></tr>
<tr><td align="left" valign="top" width="33%">administrator</td><td align="left" valign="top" width="67%">Прове&shy;ряет логин и подтве&shy;рждё&shy;нный пароль, сохра&shy;няет хеш в устано&shy;вочной сессии и откры&shy;вает подтве&shy;рждение.</td></tr>
<tr><td align="left" valign="top" width="33%">install</td><td align="left" valign="top" width="67%">Только после преды&shy;дущих шагов создаёт схему и выбра&shy;нное напо&shy;лнение; резу&shy;льтат блоки&shy;рует повто&shy;рную устано&shy;вку.</td></tr>
<tr><td align="left" valign="top" width="33%">back_database</td><td align="left" valign="top" width="67%">Возвра&shy;щает к параме&shy;трам базы и сбрасы&shy;вает ранее подтве&shy;рждё&shy;нный хеш админи&shy;стра&shy;тора.</td></tr>
<tr><td align="left" valign="top" width="33%">back_administrator</td><td align="left" valign="top" width="67%">Возвра&shy;щает с подтве&shy;рждения к доступу админи&shy;стра&shy;тора, требуя заново подтве&shy;рдить пароль.</td></tr>
</tbody>
</table>

Каждое действие проверяет установочный CSRF и допустимое состояние. Мастер предназначен для новой установки в пустую базу.

</details>

<details>
<summary><strong>🔒 Внутренние файлы и запрещённая прямая выдача · 5 групп</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Группа</th>
<th width="670" align="left">Назначение и ограничение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">app/ и config.php</td><td align="left" valign="top" width="67%">Внутре&shy;нние компо&shy;ненты и конфи&shy;гурация подклю&shy;чаются прило&shy;жением; не являются само&shy;стояте&shy;льными публи&shy;чными страни&shy;цами.</td></tr>
<tr><td align="left" valign="top" width="33%">settings/tab_*.php, handlers.php, data_loader.php</td><td align="left" valign="top" width="67%">Вкладки и подго&shy;товка данных работают через settings.php с прове&shy;ркой админи&shy;стра&shy;тора; прямые запросы закрыты.</td></tr>
<tr><td align="left" valign="top" width="33%">bin/, tests/, deploy/, database/</td><td align="left" valign="top" width="67%">CLI, проверки, образцы сервера и схема предна&shy;значены опера&shy;тору и разра&shy;ботчику, не выдаются как веб-функции.</td></tr>
<tr><td align="left" valign="top" width="33%">resources/ и скрытые файлы</td><td align="left" valign="top" width="67%">Подпись, служе&shy;бные указа&shy;тели, .env и .git не доступны прямым HTTP-запросом. Публи&shy;чная инстру&shy;кция не откры&shy;вает эти пути.</td></tr>
<tr><td align="left" valign="top" width="33%">Закрытые докуме&shy;нты и копии</td><td align="left" valign="top" width="67%">Прямые старые uploads/dogovora/guarantees/docs и рабочее храни&shy;лище закрыты. Разре&shy;шённая выдача испо&shy;льзует download.php либо download_backup.php с допо&shy;лните&shy;льными ограни&shy;чениями.</td></tr>
</tbody>
</table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="stack"></a>
<a id="technologies"></a>
<a id="-технологии-разработки"></a>

## 🧰 Технологии

PHP обрабатывает сделки и права пользователей. MySQL или MariaDB хранит записи закупок, договоров и гарантий.

<p align="center"><picture>
  <source media="(max-width:600px)" srcset="docs/assets/technologies-mobile.svg">
  <img src="docs/assets/technologies.svg" width="1028" alt="Технологии проекта">
</picture></p>

<details>
<summary>Технология / Применение</summary>

<table width="100%">
<thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">PHP</td><td align="left" valign="top" width="67%">Обраба&shy;тывает HTTP-запросы и форми&shy;рует страницы прило&shy;жения.</td></tr>
<tr><td align="left" valign="top" width="33%">JavaScript</td><td align="left" valign="top" width="67%">Упра&shy;вляет интера&shy;кти&shy;вными элеме&shy;нтами в браузере.</td></tr>
<tr><td align="left" valign="top" width="33%">Python</td><td align="left" valign="top" width="67%">Запу&shy;скает сценарии проверки и обрабо&shy;тки данных проекта.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML5</td><td align="left" valign="top" width="67%">Задаёт стру&shy;ктуру страниц и полей форм.</td></tr>
<tr><td align="left" valign="top" width="33%">CSS3</td><td align="left" valign="top" width="67%">Офо&shy;рмляет страницы и адапти&shy;рует инте&shy;рфейс к ширине экрана.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL</td><td align="left" valign="top" width="67%">Хранит связа&shy;нные записи и выпо&shy;лняет SQL-запросы прило&shy;жения.</td></tr>
<tr><td align="left" valign="top" width="33%">Linux</td><td align="left" valign="top" width="67%">Предо&shy;ста&shy;вляет среду выпо&shy;лнения PHP и серве&shy;рных задач.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx</td><td align="left" valign="top" width="67%">Прини&shy;мает HTTP-запросы и обслу&shy;живает стати&shy;ческие ресурсы.</td></tr>
<tr><td align="left" valign="top" width="33%">Apache</td><td align="left" valign="top" width="67%">Приме&shy;няет правила веб-сервера при разме&shy;щении прило&shy;жения в Apache.</td></tr>
<tr><td align="left" valign="top" width="33%">Git</td><td align="left" valign="top" width="67%">Хранит исходный код и историю измене&shy;ний.</td></tr>
<tr><td align="left" valign="top" width="33%">GitHub</td><td align="left" valign="top" width="67%">Публи&shy;кует исхо&shy;дники и руково&shy;дства проекта.</td></tr>
<tr><td align="left" valign="top" width="33%">GitHub Actions</td><td align="left" valign="top" width="67%">Запу&shy;скает проверки исхо&shy;дников и докуме&shy;нтации.</td></tr>
<tr><td align="left" valign="top" width="33%">Node.js</td><td align="left" valign="top" width="67%">Выпо&shy;лняет инстру&shy;менты разра&shy;ботки и проверки браузе&shy;рного инте&shy;рфейса.</td></tr>
</tbody>
</table>

[Версии и зависимости](docs/TECHNOLOGIES.md).

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="data"></a>
<a id="database"></a>
<a id="-er-диаграмма-проекта"></a>

## 💾 Данные и хранение

Записи закупок связывают заказчиков с предложениями, договорами и гарантиями.

<p align="center"><a href="assets/docs/er.svg"><img src="assets/docs/er.svg" width="1000" alt="Основные связи TenderCRM; полный каталог содержит 16 таблиц"></a></p>

Обзор показывает основные деловые связи; схема содержит **16 таблиц и 224 столбца**. Текстовые исторические значения справочников и полиморфные ссылки журнала отмечены отдельно от внешних ключей.

<details>
<summary><strong>💾 Все 16 таблиц базы данных</strong></summary>

<table width="100%">
<thead><tr><th width="250" align="left">Таблица</th><th width="250" align="left">Столбцов</th><th width="500" align="left">Назначение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>app_settings</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Название, офо&shy;рмление и служе&shy;бные настройки устано&shy;вки</td></tr>
<tr><td align="left" valign="top" width="25%"><code>audit_events</code></td><td align="right" valign="top" width="25%">11</td><td align="left" valign="top" width="50%">История версий и действий; снимки до и после, автор и измене&shy;ния</td></tr>
<tr><td align="left" valign="top" width="25%"><code>bank_guarantees</code></td><td align="right" valign="top" width="25%">21</td><td align="left" valign="top" width="50%">Гарантии, вид обеспе&shy;чения, сроки, суммы, заказчик и связа&shy;нные сделки</td></tr>
<tr><td align="left" valign="top" width="25%"><code>commercial_offers</code></td><td align="right" valign="top" width="25%">18</td><td align="left" valign="top" width="50%">Предло&shy;жения, сроки, резу&shy;льтат, докуме&shy;нты и необя&shy;зате&shy;льный тендер</td></tr>
<tr><td align="left" valign="top" width="25%"><code>contracts</code></td><td align="right" valign="top" width="25%">20</td><td align="left" valign="top" width="50%">Договоры, период действия, стои&shy;мость, заказчик, предло&shy;жение и тендер</td></tr>
<tr><td align="left" valign="top" width="25%"><code>customers</code></td><td align="right" valign="top" width="25%">21</td><td align="left" valign="top" width="50%">Органи&shy;зации и российские/ино&shy;стра&shy;нные/неизве&shy;стные рекви&shy;зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_rezultat</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Резу&shy;льтаты, устойчивые коды и признак заве&shy;ршения</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_sposob_opredeleniya</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Способы опреде&shy;ления победи&shy;теля</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_status_zayavki</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Статусы заявки, устойчивые коды и признак заве&shy;ршения</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dict_tip_zakupki</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Виды закупок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>executors</code></td><td align="right" valign="top" width="25%">17</td><td align="left" valign="top" width="50%">Профили сотру&shy;дников; отдельны от учётных записей</td></tr>
<tr><td align="left" valign="top" width="25%"><code>responsible_persons</code></td><td align="right" valign="top" width="25%">15</td><td align="left" valign="top" width="50%">Конта&shy;ктные лица и связь с органи&shy;зацией</td></tr>
<tr><td align="left" valign="top" width="25%"><code>seo_settings</code></td><td align="right" valign="top" width="25%">8</td><td align="left" valign="top" width="50%">Заголо&shy;вки и метада&shy;нные страниц</td></tr>
<tr><td align="left" valign="top" width="25%"><code>tenders</code></td><td align="right" valign="top" width="25%">32</td><td align="left" valign="top" width="50%">Проце&shy;дуры закупок, сроки, резу&shy;льтаты и три группы докуме&shy;нтов</td></tr>
<tr><td align="left" valign="top" width="25%"><code>trade_platforms</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Справо&shy;чник торговых площадок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>users</code></td><td align="right" valign="top" width="25%">28</td><td align="left" valign="top" width="50%">Учётные записи, хеши паролей, роли и права действий</td></tr>
</tbody>
</table>

</details>

[Все 224 столбца, определения и ограничения](docs/DATABASE.md) · [Исходная чистая схема](database/schema.sql) · [Машинный каталог](docs/SCHEMA_CATALOG.json). Рабочие пользователи, секреты и документы в schema.sql не входят.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>
<a id="-история-изменений"></a>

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

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="docs"></a>

## 📚 Документация

Выберите руководство для настройки, работы с сайтом или сопровождения исходников.

[Оглавление руководств](docs/INDEX.md) · [Руководство по работе с CRM](https://tendercrm.wdsr.ru/instruction.php)

<p align="right"><a href="#sections">↑ К разделам</a></p>
