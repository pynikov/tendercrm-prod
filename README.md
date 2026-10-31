<p align="center"><a href="assets/docs/tendercrm-mark.svg"><img src="assets/docs/tendercrm-mark.svg" width="112" alt="TenderCRM — знак молотка, документальная векторная версия"></a></p>
<h1 align="center">TenderCRM</h1>
<p align="center"><strong>Закупки · Заказчики · Документы · Сделки</strong></p>
<p align="center"><strong>Версия 0.4.0</strong> · Веб-приложение для команды закупок</p>
<p align="center"><a href="https://github.com/pynikov/tendercrm-prod/releases/tag/v0.4.0">Скачать выпуск</a> · <a href="https://tendercrm.wdsr.ru/">Открыть демонстрацию</a> · <a href="docs/INSTALL.md">Установить на свой сервер</a> · <a href="docs/INDEX.md">Документация</a></p>

<a id="sections"></a>

### Разделы

<table width="100%"><tr><td align="center" width="25%"><a href="#overview">Обзор</a></td><td align="center" width="25%"><a href="#demo">Демо и доступы</a></td><td align="center" width="25%"><a href="#installation">Установка</a></td><td align="center" width="25%"><a href="#screens">Экраны</a></td></tr><tr><td align="center" width="25%"><a href="#architecture">Архитектура</a></td><td align="center" width="25%"><a href="#structure">Структура</a></td><td align="center" width="25%"><a href="#public">Публичная часть</a></td><td align="center" width="25%"><a href="#workspaces">Рабочие разделы</a></td></tr><tr><td align="center" width="25%"><a href="#administration">Настройки</a></td><td align="center" width="25%"><a href="#backend">Серверная часть</a></td><td align="center" width="25%"><a href="#technologies">Технологии</a></td><td align="center" width="25%"><a href="#database">База данных</a></td></tr><tr><td align="center" width="25%"><a href="#history">История</a></td><td align="center" width="25%"><a href="docs/INDEX.md">Все документы</a></td><td align="center" width="25%"><a href="docs/INSTALL.md">Архивы и установка</a></td><td align="center" width="25%"><a href="https://tendercrm.wdsr.ru/">Открыть демо</a></td></tr></table>

<a id="overview"></a>

## Описание приложения

**TenderCRM** помогает команде вручную вести закупки и связанные сделки: от карточки заказчика и ответственного сотрудника до предложения, тендера, договора и гарантии. У каждой записи есть сведения, документы, история и понятный следующий шаг.

**Рабочий путь:** заказчик и ответственные → предложение/тендер → договор → обеспечение → исполнение и архив. Связи необязательны: самостоятельный договор тоже допустим. Черновик позволяет начать с известного минимума, а рабочая запись проходит проверку полноты.

Это одна общая CRM, а не платформа независимых компаний. Нет автоматического поиска ЕИС, юридического формирования документов, email/Telegram рассылок или отдельного мобильного приложения.
<table width="100%">
<thead><tr><th align="left">Задача</th><th align="left">Что делает пользователь</th></tr></thead>
<tbody>
<tr><td>Реестры</td><td>Ищет и фильтрует записи, открывает полную карточку, редактирует или сохраняет черновик.</td></tr>
<tr><td>Связанные сделки</td><td>Переходит между заказчиком, предложением, тендером, договором и гарантией; создаёт запись из исходной карточки.</td></tr>
<tr><td>Документы</td><td>Добавляет разрешённые вложения, скачивает текущие и доступные исторические документы.</td></tr>
<tr><td>Совместная работа</td><td>Видит автора/версию, сравнивает изменения, получает предупреждение об устаревшей форме вместо потери чужой правки.</td></tr>
<tr><td>Порядок в данных</td><td>Архивирует с сохранением ID, возвращает запись и допустимую историческую версию.</td></tr>
<tr><td>Контроль</td><td>Смотрит ближайшие сроки, последние изменения и месячные выборки доступных графиков (до шести, по правам роли).</td></tr>
</tbody>
</table>
<details>
<summary><strong>Три роли и режимы доступа</strong></summary>

<table width="100%">
<thead><tr><th align="left">Роль</th><th align="left">Рабочее пространство</th></tr></thead>
<tbody>
<tr><td>Администратор</td><td>Все бизнес-разделы, аккаунты, справочники и настройки. Защищён последний управляющий администратор.</td></tr>
<tr><td>Руководитель</td><td>Бизнес-разделы без административных настроек.</td></tr>
<tr><td>Пользователь</td><td>Назначенные администратором права чтения, изменения и архива шести групп; ответственные относятся к заказчикам.</td></tr>
</tbody>
</table>

Профиль сотрудника сам по себе не даёт вход. Индивидуальное «Только чтение» запрещает изменения, но вне общего демонстрационного режима допускает смену собственного пароля. В публичной демонстрации сохранения и смена пароля запрещены всем ролям. Права действуют на раздел, а не на отдельного владельца строки.

</details>


<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>

## Демонстрация и доступы

[Открыть TenderCRM](https://tendercrm.wdsr.ru/). Демонстрация показывает синтетические организации, сделки, документы и разные роли. Это режим просмотра: можно изучать формы, карточки и историю; сохранение запрещено сервером.

Доступны отдельные публичные аккаунты: <code>demo.admin</code>, <code>demo.manager</code> и <code>demo.user</code>. Вход, доступные страницы и серверный запрет изменений проверены на версии 0.4.0.

<details><summary><strong>Публичные доступы и права · 3 аккаунта</strong></summary>

<table width="100%"><thead><tr><th>Логин</th><th>Просмотр</th></tr></thead><tbody><tr><td><code>demo.admin</code></td><td>Все страницы; SQL-экспорт закрыт.</td></tr><tr><td><code>demo.manager</code></td><td>Бизнес-разделы, без настроек.</td></tr><tr><td><code>demo.user</code></td><td>Тендеры, заказчики/ответственные и предложения.</td></tr></tbody></table>

Общий публичный пароль: <code>Demo-ReadOnly-2026!</code>. Сохранение, архивирование, смена пароля и другие изменения запрещены. Для своей установки задайте собственные секретные пароли. Учебные доступы установщика генерируются отдельно и не используют этот пароль.

</details>

[Текущий статус демонстрации](docs/DEMO.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="installation"></a>

## Установка

Скачайте [**TenderCRM-0.4.0-hosting.zip**](https://github.com/pynikov/tendercrm-prod/releases/download/v0.4.0/TenderCRM-0.4.0-hosting.zip), распакуйте в каталог сайта, создайте пустую БД и откройте сайт по HTTPS. Мастер проведёт через проверку требований, подключение базы, создание своего администратора и подтверждение. Полные исходники с тестами и документацией — [**TenderCRM-0.4.0-source.zip**](https://github.com/pynikov/tendercrm-prod/releases/download/v0.4.0/TenderCRM-0.4.0-source.zip).

[Контрольные суммы SHA256SUMS](https://github.com/pynikov/tendercrm-prod/releases/download/v0.4.0/TenderCRM-0.4.0-SHA256SUMS.txt) · [Страница выпуска 0.4.0](https://github.com/pynikov/tendercrm-prod/releases/tag/v0.4.0).

После успешной установки мастер закрывается; свои доступы сохраните отдельно. Для нового проекта не нужен npm или Composer. Требуются PHP 8.3+, MySQL 8.0+/MariaDB 10.5+ и приватное хранилище: предпочтительно вне сайта, либо защищённая папка, успешно проверенная мастером.


<details>
<summary><strong>Шесть шагов мастера и важные условия</strong></summary>

<table width="100%">
<thead><tr><th align="left">Шаг</th><th align="left">Результат</th></tr></thead>
<tbody>
<tr><td>Начало</td><td>Новая установка, выбор цели.</td></tr>
<tr><td>Проверка</td><td>Расширения PHP, HTTPS, доступность файлов и private storage.</td></tr>
<tr><td>База данных</td><td>Только пустая БД с отдельным пользователем.</td></tr>
<tr><td>Ваш доступ</td><td>Собственные логин и пароль; никаких общих встроенных доступов.</td></tr>
<tr><td>Подтверждение</td><td>Проверка параметров перед DDL, отдельный выбор учебного наполнения.</td></tr>
<tr><td>Готово</td><td>Однократный показ созданных доступов и блокировка повторной установки.</td></tr>
</tbody>
</table>

При DDL ошибке не повторяйте импорт поверх частичной БД. Для обновления работающей CRM нужен backup/restore и CLI миграция на копии. Изменённые серверные файлы должны соответствовать подписанному релизу.

</details>

[Полная инструкция](docs/INSTALL.md) · [Эксплуатация и обновление](docs/OPERATIONS.md)

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>

## Основные экраны

[Полный каталог снимков](docs/SCREENSHOTS.md) · [Карта всех экранов и состояний](docs/UI_MAP.md).

Реальные снимки публичной демонстрации **0.4.0**, Microsoft Edge, 31 октября 2026 года. Тема default, публичный администратор, режим просмотра. Нажмите изображение, чтобы открыть оригинал.

<details>
<summary><strong>Главная и сроки</strong></summary>

Шесть доступных графиков, ближайшие сроки и последние изменения.

<p align="center"><a href="screenshots/0.4.0/application/dashboard-1440.png"><img src="screenshots/0.4.0/application/dashboard-1440.png" width="1000" alt="Главная и сроки — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Мобильная главная</strong></summary>

Та же публичная демонстрация на экране шириной 390 px.

<p align="center"><a href="screenshots/0.4.0/application/dashboard-390.png"><img src="screenshots/0.4.0/application/dashboard-390.png" width="390" alt="Мобильная главная — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Тендеры</strong></summary>

Фильтры, суммы, сроки и постраничный список.

<p align="center"><a href="screenshots/0.4.0/application/tenders-1440.png"><img src="screenshots/0.4.0/application/tenders-1440.png" width="1000" alt="Тендеры — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Связанные рабочие разделы</strong></summary>

Семь реестров показывают разные звенья рабочего процесса.

<table width="100%"><thead><tr><th>Реестр</th><th>Реальный экран · 1440 px</th></tr></thead><tbody>
<tr><td>Тендеры</td><td><a href="screenshots/0.4.0/application/tenders-1440.png">Открыть PNG</a></td></tr>
<tr><td>Заказчики</td><td><a href="screenshots/0.4.0/application/customers-1440.png">Открыть PNG</a></td></tr>
<tr><td>Сотрудники</td><td><a href="screenshots/0.4.0/application/employees-1440.png">Открыть PNG</a></td></tr>
<tr><td>Ответственные</td><td><a href="screenshots/0.4.0/application/contacts-1440.png">Открыть PNG</a></td></tr>
<tr><td>Договоры</td><td><a href="screenshots/0.4.0/application/contracts-1440.png">Открыть PNG</a></td></tr>
<tr><td>Банковские гарантии</td><td><a href="screenshots/0.4.0/application/guarantees-1440.png">Открыть PNG</a></td></tr>
<tr><td>Коммерческие предложения</td><td><a href="screenshots/0.4.0/application/offers-1440.png">Открыть PNG</a></td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Создание тендера</strong></summary>

Полная форма доступна для изучения; сохранение в публичной демонстрации запрещено.

<p align="center"><a href="screenshots/0.4.0/application/tender-create-1440.png"><img src="screenshots/0.4.0/application/tender-create-1440.png" width="1000" alt="Создание тендера — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Справочники</strong></summary>

Административные справочники в одной панели.

<p align="center"><a href="screenshots/0.4.0/application/dictionaries-1440.png"><img src="screenshots/0.4.0/application/dictionaries-1440.png" width="1000" alt="Справочники — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Установка на свой сервер</strong></summary>

Шесть последовательных шагов мастера; примеры параметров подписаны отдельно.

<p align="center"><a href="screenshots/0.4.0/installer/installer-welcome-1440.png"><img src="screenshots/0.4.0/installer/installer-welcome-1440.png" width="1000" alt="Начало установки TenderCRM 0.4.0"></a></p>

Пример параметров, реальный интерфейс мастера 0.4.0. [Все шесть шагов на компьютере и телефоне](docs/SCREENSHOTS.md#установка-через-браузер).

</details>


<details>
<summary><strong>Вход и выбор роли</strong></summary>

Публичная демонстрация: быстрый вход в три роли без возможности изменять данные.

<p align="center"><a href="screenshots/0.4.0/application/catalog/login-1440.png"><img src="screenshots/0.4.0/application/catalog/login-1440.png" width="1000" alt="Вход и выбор роли — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Рабочее пространство руководителя</strong></summary>

Бизнес-разделы и показатели доступны без административных настроек.

<p align="center"><a href="screenshots/0.4.0/application/catalog/dashboard-manager-1440.png"><img src="screenshots/0.4.0/application/catalog/dashboard-manager-1440.png" width="1000" alt="Рабочее пространство руководителя — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Рабочее пространство пользователя</strong></summary>

На главной остаются только разрешённые этому аккаунту разделы.

<p align="center"><a href="screenshots/0.4.0/application/catalog/dashboard-user-1440.png"><img src="screenshots/0.4.0/application/catalog/dashboard-user-1440.png" width="1000" alt="Рабочее пространство пользователя — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Карточка и печать</strong></summary>

Полная запись, связанные сведения и документы; отдельное представление для печати.

<p align="center"><a href="screenshots/0.4.0/application/catalog/tenders-card-1440.png"><img src="screenshots/0.4.0/application/catalog/tenders-card-1440.png" width="1000" alt="Карточка и печать — TenderCRM 0.4.0"></a></p>

</details>

<details>
<summary><strong>Форма на телефоне</strong></summary>

Пример полной формы на экране 390 px. Изменение данных в демонстрации запрещено.

<p align="center"><a href="screenshots/0.4.0/application/catalog/tenders-create-390.png"><img src="screenshots/0.4.0/application/catalog/tenders-create-390.png" width="390" alt="Форма на телефоне — TenderCRM 0.4.0"></a></p>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="architecture"></a>

## Архитектура комплекса

<p align="center"><a href="assets/docs/platform.svg"><img src="assets/docs/platform.svg" width="1000" alt="Архитектура TenderCRM: три роли, бизнес-цепочка, данные и приватные документы"></a></p>
<details>
<summary><strong>Компоненты платформы</strong></summary>

<table width="100%">
<thead><tr><th align="left">Уровень</th><th align="left">Назначение</th></tr></thead>
<tbody>
<tr><td>Браузер</td><td>Единые формы и карточки, две темы, доступная клавиатурная навигация.</td></tr>
<tr><td>Рабочая цепочка</td><td>Семь реестров и согласованные необязательные связи.</td></tr>
<tr><td>Общие действия</td><td>История, черновики, архив, документы и печать.</td></tr>
<tr><td>Администрирование</td><td>Восемь вкладок настроек и отдельные аккаунты.</td></tr>
<tr><td>Данные</td><td>SQL транзакции, версии, 16 таблиц и закрытое файловое хранилище.</td></tr>
</tbody>
</table>

</details>
<p align="center"><a href="assets/docs/server.svg"><img src="assets/docs/server.svg" width="1000" alt="Сервер TenderCRM: HTTPS, Nginx или Apache, PHP, база и приватное хранилище"></a></p>
<details>
<summary><strong>Потоки и границы</strong></summary>

<table width="100%">
<thead><tr><th align="left">Поток</th><th align="left">Результат</th></tr></thead>
<tbody>
<tr><td>Браузер → HTTPS → сервер</td><td>Только разрешённые точки входа; private paths закрыты.</td></tr>
<tr><td>PHP → локальная подпись</td><td>Проверка целостности до подключения к БД.</td></tr>
<tr><td>Сессия → права → CSRF</td><td>Раздельный контроль чтения/изменения/архива.</td></tr>
<tr><td>Проверка → транзакция</td><td>Запись и audit фиксируются совместно, устаревший revision не перезаписывает данные.</td></tr>
<tr><td>SQL ↔ private files</td><td>Документы выдаются через авторизованный download, не прямой URL.</td></tr>
<tr><td>Monitor → локальный status</td><td>Эксплуатационные проверки; не пользовательские автоуведомления.</td></tr>
<tr><td>Backup владельца</td><td>Отдельный полный согласованный снимок; SQL кнопка не заменяет его.</td></tr>
</tbody>
</table>

</details>


<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>

## Структура проекта

<p align="center"><a href="assets/docs/structure.svg"><img src="assets/docs/structure.svg" width="1000" alt="Группы исходников TenderCRM; точные файлы и каталоги приведены в генерируемом реестре"></a></p><!-- inventory-summary:start -->
<p><strong>Файлы: 385 · Каталоги: 31.</strong> Корень учтён отдельно; границы подсчёта и SHA-256 приведены в реестре.</p>
<!-- inventory-summary:end -->

[Полный реестр каталогов и точные количества](docs/STRUCTURE.md) · [Машинный inventory](docs/REPOSITORY_INVENTORY.json).

Подсчёт выполняется после завершения документации и сборки. В нём отдельно определены файлы Git/публичного дерева, директории и корень; private storage, node_modules, отчёты и исходная старая Git история не считаются частью поставки. Hosting и source имеют разные составы и собственные manifests.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>

## Публичная часть

<table width="100%">
<thead><tr><th align="left">Адрес / материал</th><th align="left">Результат</th></tr></thead>
<tbody>
<tr><td><code>/</code></td><td>Каноническая форма входа для гостя; рабочая главная после авторизации.</td></tr>
<tr><td><code>/login.php</code></td><td>Совместимый адрес входа, не отдельная регистрация.</td></tr>
<tr><td><code>/install.php</code></td><td>Только первичная пустая установка до завершения мастера.</td></tr>
<tr><td><code>/favicon.php</code></td><td>Разрешённая иконка сайта без раскрытия storage.</td></tr>
<tr><td><code>/health.php</code></td><td>Минимальный общий статус, без конфигурации/секретов.</td></tr>
<tr><td>LICENSE / NOTICE</td><td>Условия использования и сохранённые первоначальные права.</td></tr>
</tbody>
</table>

Открытой регистрации, публичного поиска компаний/закупок, маркетплейса и мобильного API нет. README и документы доступны в исходном репозитории; веб-сервер не должен раздавать конфигурацию и закрытые исходники. [Все маршруты и совместимость](docs/ROUTES.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="workspaces"></a>

## Рабочие разделы

<table width="100%">
<thead><tr><th align="left">Раздел</th><th align="left">Сведения</th><th align="left">Папка</th></tr></thead>
<tbody>
<tr><td>Тендеры</td><td>Номер и объект, сроки, суммы, площадка, статусы/итог и три группы документов.</td><td><a href="tenders/index.php"><code>tenders</code></a></td></tr>
<tr><td>Заказчики</td><td>Организация, реквизиты, контакты, связанные ответственные и история.</td><td><a href="customers/index.php"><code>customers</code></a></td></tr>
<tr><td>Ответственные</td><td>ФИО, должность, телефон/email, организация и подтверждённый перенос.</td><td><a href="responsible_persons/index.php"><code>responsible_persons</code></a></td></tr>
<tr><td>Сотрудники</td><td>Профиль сотрудника, должность/контакты/состояние; доступ выдаётся отдельно.</td><td><a href="executors/index.php"><code>executors</code></a></td></tr>
<tr><td>Договоры</td><td>Предмет/номер, период, автопродление, стоимость, документы и связи сделки.</td><td><a href="contracts/index.php"><code>contracts</code></a></td></tr>
<tr><td>Банковские гарантии</td><td>Реестровый номер, банк, вид обеспечения, суммы/срок и тендер или договор.</td><td><a href="bank_guarantees/index.php"><code>bank_guarantees</code></a></td></tr>
<tr><td>Коммерческие предложения</td><td>Тема/тип, сроки отправки/ответа, результат, документы и необязательный тендер.</td><td><a href="commercial_offers/index.php"><code>commercial_offers</code></a></td></tr>
</tbody>
</table>
<details>
<summary><strong>Все действия семи реестров</strong></summary>

<table width="100%">
<thead><tr><th align="left">Действие</th><th align="left">Сценарий</th></tr></thead>
<tbody>
<tr><td>Список</td><td>Поиск, сортировка, раскрываемые фильтры, state/archive, верхняя и нижняя пагинация 10/25.</td></tr>
<tr><td>Создание / правка</td><td>Черновик, серверная полнота рабочей записи, безопасный возврат и предупреждение ухода.</td></tr>
<tr><td>Карточка / печать</td><td>Полные сведения, связи, файлы и доступные действия; неизвестное не превращается в 0.</td></tr>
<tr><td>История</td><td>Версии, автор и сравнение полей; скачивание связанного исторического документа.</td></tr>
<tr><td>Архив / восстановление</td><td>Сохранение ID/связей/документов, контроль версии и прав.</td></tr>
<tr><td>Восстановить версию</td><td>Новая revision после актуальной проверки данных, не откат базы целиком.</td></tr>
</tbody>
</table>

</details>

[Полная карта 43 базовых HTML-страницы и мастера](docs/UI_MAP.md) · [Все GET/POST/JSON](docs/ROUTES.md)

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="administration"></a>

## Административный раздел

<table width="100%">
<thead><tr><th align="left">Вкладка</th><th align="left">Возможности</th></tr></thead>
<tbody>
<tr><td>Учётные записи</td><td>Аккаунты, роль/статус, связь с сотрудником, режим только чтения и права действий.</td></tr>
<tr><td>Файлы и хранилище</td><td>Хранилище, параметры PHP, целостность файлов и безопасная диагностика.</td></tr>
<tr><td>Справочники</td><td>Пять справочников; имя/порядок/активность и терминальные статусы/результаты.</td></tr>
<tr><td>Оформление</td><td>Переключение default/minimal; активная тема обозначена.</td></tr>
<tr><td>Метаданные страниц</td><td>Title/description/keywords/H1 для разрешённых ключей страниц.</td></tr>
<tr><td>Платформа</td><td>Название своей компании и безопасный favicon.</td></tr>
<tr><td>Резервные копии</td><td>Создание, скачивание и удаление приватных SQL копий; не restore всейсистемы.</td></tr>
<tr><td>История действий</td><td>Журнал действий с разделом, пользователем и датами.</td></tr>
</tbody>
</table>
<details>
<summary><strong>Дополнительные формы и обработчики</strong></summary>

Отдельные users/add и users/edit, activate/deactivate/delete аккаунта. Настройки: change_theme, update_seo, update_platform, create/verify/delete_snapshot, create/delete_backup. JSON справочники: add/update/toggle/delete только пяти whitelist таблиц. Scan orphanfiles доступен отдельно от опасной cleanup операции; учитываются текущие и исторические ссылки. Все изменяющие действия требуют CSRF и разрешения; режимы чтения и демонстрации запрещают их.

</details>

[Исходники и все действия](docs/ROUTES.md) · [Защита и ограничения](docs/SECURITY-ARCHITECTURE.md)

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="backend"></a>

## Серверная часть


<details>
<summary><strong>Компоненты и инструменты</strong></summary>

<table width="100%">
<thead><tr><th align="left">Компонент</th><th align="left">Задача</th></tr></thead>
<tbody>
<tr><td><code>app/bootstrap.php</code></td><td>Подпись → конфигурация → приватное хранилище → сессия/заголовки → PDO</td></tr>
<tr><td><code>app/security.php</code></td><td>Сессия, роли/действия, CSRF, режимы чтения и демонстрации, разрешённые маршруты</td></tr>
<tr><td><code>app/business_mutations.php</code></td><td>Транзакции, версия записи, журнал изменений и постоянные пути вложений</td></tr>
<tr><td><code>app/business_workflow.php</code></td><td>Черновики, связанные сделки, реквизиты и аккаунт сотрудника</td></tr>
<tr><td><code>app/business_ui.php</code></td><td>Общие компоненты, NULL-safe значения, точные денежные строки</td></tr>
<tr><td><code>app/accounts.php</code></td><td>Роли, гранулярные права, пароли и защита последнего администратора</td></tr>
<tr><td><code>app/audit.php</code></td><td>История версий и удаление секретов из данных журнала</td></tr>
<tr><td><code>app/maintenance.php</code></td><td>Безопасное обслуживание, SQL-снимок и блокировка операций</td></tr>
<tr><td><code>app/attribution.php</code></td><td>Локальная подпись, обязательная атрибуция и контроль ответа</td></tr>
<tr><td><code>bin/install.php</code></td><td>Чистая пустая БД → схема, справочники и первый администратор</td></tr>
<tr><td><code>bin/migrate.php</code></td><td>Аудит и повторяемая структурная миграция</td></tr>
<tr><td><code>deploy/monitor.py</code></td><td>HTTPS/сертификат/службы/диск/5xx/свежесть архива → локальный статус и журнал</td></tr>
<tr><td><code>deploy/router.php</code></td><td>Deny правила для файлов и служебных каталогов</td></tr>
<tr><td><code>deploy/attribution-prepend.php.example</code></td><td>Внешняя проверка под контролем администратора сервера до запуска PHP-обработчика; пример, не автоматическая установка</td></tr>
</tbody>
</table>

</details>

[Полный CLI/сервисный каталог и расписание](docs/BACKEND.md) · [Все браузерные JSON endpoints](docs/ROUTES.md#json-обработчики)

В репозитории предлагается один systemd monitor каждые 5 минут с разбросом 20 секунд. Файл unit не подтверждает, что он запущен в вашей установке. Отдельных Mobile API, cron импорта ЕИС и внешних рассылок нет. Эксплуатационный backup и внешняя доставка не настраиваются автоматически.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="technologies"></a>

## Технологии разработки

<p align="center"><a href="assets/docs/technologies.svg"><img src="assets/docs/technologies.svg" width="1000" alt="Тринадцать локальных логотипов технологий приложения, серверной среды и разработки"></a></p>PHP 8.3+ и PDO/MySQL; автономные HTML/CSS/JavaScript без framework/CDN. Nginx/PHP-FPM либо Apache. Стандартная библиотека Python используется для мониторинга; Node.js, Playwright и axe — только для разработки и испытаний.

[Все версии, применение и закреплённые пакеты](docs/TECHNOLOGIES.md) · [Источники и лицензия логотипов](assets/docs/technology-logos/SOURCE.json). Логотипы иллюстрируют стек; полный перечень зависимостей приведён отдельно.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="database"></a>

## База данных и ER

<p align="center"><a href="assets/docs/er.svg"><img src="assets/docs/er.svg" width="1000" alt="Основные связи TenderCRM; все 16 таблиц подробно описаны в каталоге"></a></p>
<details>
<summary><strong>Все 16 таблиц чистой схемы</strong></summary>

<table width="100%">
<thead><tr><th align="left">Таблица</th><th align="left">Столбцов</th><th align="left">Назначение</th></tr></thead>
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

[Все 224 столбца, ключи и ограничения](docs/DATABASE.md) · [Исходный SQL](database/schema.sql). Обзор показывает основные связи; справочники текстовых исторических значений и полиморфный audit отмечены как логические, не фиктивные FK. Рабочие данные и хеши паролей в исходную схему не включаются.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>

## История изменений


<details>
<summary><strong>0.4.0 — новая установка и документация</strong></summary>

Добавлены браузерный мастер, учебное наполнение и отдельные архивы для хостинга и разработки. Подготовлены каталоги, схемы, чеклист и галерея. [Проверки выпуска 0.4.0](docs/RELEASE-0.4.0.md) · [Проверки каждого коммита](https://github.com/pynikov/tendercrm-prod/actions). Проверки предыдущей версии не подменяют результаты нового выпуска.

</details>

<details>
<summary><strong>Предыдущие версии 0.1.2–0.3.4</strong></summary>

Полная восстановленная хронология с источниками и честно отмеченными пробелами — [CHANGELOG.md](CHANGELOG.md). Функции семи реестров существовали до новой документации; они не объявляются новыми только из-за описания в README.

</details>

**Создание сайтов [WDSR.RU](https://wdsr.ru/).**

© 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус». ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995.

Условия: [WDSR Attribution License](LICENSE). [NOTICE](NOTICE) сохраняет первоначальный полный текст первоначального разрешения MIT. [Атрибуция](docs/ATTRIBUTION.md) · [Безопасность](SECURITY.md) · [Полный индекс](docs/INDEX.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---
