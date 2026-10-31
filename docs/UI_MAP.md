# 💻 Карта интерфейса TenderCRM 0.4.0

В основной части приложения — 43 самостоятельных HTML-файла: 35 экранов семи реестров (список, создание, правка, карточка, печать), index/login/собственный профиль/instruction/settings/history и две формы пользователей. Восемь вкладок настроек — состояния одного settings.php, а не восемь независимых файлов. Канонические URL и физические точки входа различаются. Новый install.php добавляет одну точку входа и шесть последовательных состояний; ошибки показываются общим компонентом без отдельного адреса страницы.

<table width="100%">
<thead><tr><th align="left" width="220">Раздел</th><th align="left" width="156">Список</th><th align="left" width="156">Создание</th><th align="left" width="156">Правка</th><th align="left" width="156">Карточка</th><th align="left" width="156">Печать</th></tr></thead>
<tbody>
<tr><td>Тендеры</td><td><a href="../tenders/index.php">Список</a></td><td><a href="../tenders/create.php">Новая запись</a></td><td><a href="../tenders/edit.php">Изменить</a></td><td><a href="../tenders/card.php">Карточка</a></td><td><a href="../tenders/card_print.php">Печать</a></td></tr>
<tr><td>Заказчики</td><td><a href="../customers/index.php">Список</a></td><td><a href="../customers/create.php">Новая запись</a></td><td><a href="../customers/edit.php">Изменить</a></td><td><a href="../customers/card.php">Карточка</a></td><td><a href="../customers/card_print.php">Печать</a></td></tr>
<tr><td>Ответственные</td><td><a href="../responsible_persons/index.php">Список</a></td><td><a href="../responsible_persons/create.php">Новая запись</a></td><td><a href="../responsible_persons/edit.php">Изменить</a></td><td><a href="../responsible_persons/card.php">Карточка</a></td><td><a href="../responsible_persons/card_print.php">Печать</a></td></tr>
<tr><td>Сотрудники</td><td><a href="../executors/index.php">Список</a></td><td><a href="../executors/create.php">Новая запись</a></td><td><a href="../executors/edit.php">Изменить</a></td><td><a href="../executors/card.php">Карточка</a></td><td><a href="../executors/card_print.php">Печать</a></td></tr>
<tr><td>Договоры</td><td><a href="../contracts/index.php">Список</a></td><td><a href="../contracts/create.php">Новая запись</a></td><td><a href="../contracts/edit.php">Изменить</a></td><td><a href="../contracts/card.php">Карточка</a></td><td><a href="../contracts/card_print.php">Печать</a></td></tr>
<tr><td>Банковские гарантии</td><td><a href="../bank_guarantees/index.php">Список</a></td><td><a href="../bank_guarantees/create.php">Новая запись</a></td><td><a href="../bank_guarantees/edit.php">Изменить</a></td><td><a href="../bank_guarantees/card.php">Карточка</a></td><td><a href="../bank_guarantees/card_print.php">Печать</a></td></tr>
<tr><td>Коммерческие предложения</td><td><a href="../commercial_offers/index.php">Список</a></td><td><a href="../commercial_offers/create.php">Новая запись</a></td><td><a href="../commercial_offers/edit.php">Изменить</a></td><td><a href="../commercial_offers/card.php">Карточка</a></td><td><a href="../commercial_offers/card_print.php">Печать</a></td></tr>
</tbody>
</table>

Подробное объяснение действий и связей между разделами дано в [руководстве по рабочим сценариям](WORKFLOWS.md). Ниже перечислены именно экраны и состояния, а не только пункты меню.

## 💻 Основные сценарии

<table width="100%">
<thead><tr><th align="left" width="330">Сценарий</th><th align="left" width="670">Что видно и что проверяет сервер</th></tr></thead>
<tbody>
<tr><td>Запись → черновик → рабочая</td><td>Минимальное поле идентификации, сохранение неизвестных значений как NULL, строгая полнота при публикации</td></tr>
<tr><td>Предложение → тендер → договор → гарантия</td><td>Необязательные согласованные связи, общий заказчик; создание из карточки передаёт только разрешённые данные</td></tr>
<tr><td>Форма → конфликт 409</td><td>Введённый текст сохранён, версия не подменяется; выбранный файл нужно выбрать заново</td></tr>
<tr><td>Реестр → карточка → возврат</td><td>Безопасный return_to сохраняет фильтры/страницу; несохранённые изменения требуют подтверждения ухода</td></tr>
<tr><td>Запись → архив → восстановление</td><td>Тот же ID, сохранённые файлы и исторические связи; новые связи на архив запрещены</td></tr>
<tr><td>История → версия → восстановление</td><td>Сверка полей и актуальных ограничений, новая revision вместо незаметной перезаписи</td></tr>
<tr><td>Сотрудник → отдельный аккаунт</td><td>Профиль без доступа допустим; выдача аккаунта только явно администратором</td></tr>
<tr><td>Документ → скачивание</td><td>Точный путь и принадлежность текущей/исторической версии; прямой доступ к storage закрыт</td></tr>
</tbody>
</table>

## 💻 Восемь вкладок настроек

<table width="100%">
<thead><tr><th align="left" width="250">URL</th><th align="left" width="450">Назначение</th><th align="left" width="300">Представление</th></tr></thead>
<tbody>
<tr><td><code>/settings.php?tab=users</code></td><td>Учётные записи</td><td><a href="../settings/tab_users.php">settings/tab_users.php</a></td></tr>
<tr><td><code>/settings.php?tab=permissions</code></td><td>Файлы и хранилище</td><td><a href="../settings/tab_permissions.php">settings/tab_permissions.php</a></td></tr>
<tr><td><code>/settings.php?tab=dictionaries</code></td><td>Справочники</td><td><a href="../settings/tab_dictionaries.php">settings/tab_dictionaries.php</a></td></tr>
<tr><td><code>/settings.php?tab=templates</code></td><td>Оформление</td><td><a href="../settings/tab_templates.php">settings/tab_templates.php</a></td></tr>
<tr><td><code>/settings.php?tab=seo</code></td><td>Метаданные страниц</td><td><a href="../settings/tab_seo.php">settings/tab_seo.php</a></td></tr>
<tr><td><code>/settings.php?tab=platform</code></td><td>Платформа</td><td><a href="../settings/tab_platform.php">settings/tab_platform.php</a></td></tr>
<tr><td><code>/settings.php?tab=backup</code></td><td>Резервные копии</td><td><a href="../settings/tab_backup.php">settings/tab_backup.php</a></td></tr>
<tr><td><code>/settings.php?tab=history</code></td><td>История действий</td><td><a href="../settings/tab_history.php">settings/tab_history.php</a></td></tr>
</tbody>
</table>

## 💻 Остальные экраны и состояния

<table width="100%">
<thead><tr><th align="left" width="330">Экран</th><th align="left" width="670">Состояния / элементы</th></tr></thead>
<tbody>
<tr><td>Вход /</td><td>Пустая форма, неверные данные, ограничение частоты, баннер публичной демонстрации и роли</td></tr>
<tr><td>Главная /index.php</td><td>Счётчики, сроки трёх групп, последние изменения, до шести графиков и 72 месячных переходов при полном наборе прав</td></tr>
<tr><td>Мой профиль /profile.php</td><td>Данные собственного аккаунта и отдельная смена пароля</td></tr>
<tr><td>История /history.php</td><td>Список событий, сравнение полей, версии файлов, разрешённое восстановление</td></tr>
<tr><td>Пользователи /users/add.php и edit.php</td><td>Роль, связь с сотрудником, режим только чтения и матрица чтение/изменение/архив</td></tr>
<tr><td>Инструкция /instruction.php</td><td>Сценарии работы и ограничения</td></tr>
<tr><td>Установщик /install.php</td><td>Начало → Проверка → База данных → Ваш доступ → Подтверждение → Готово</td></tr>
<tr><td>Ошибки /app/view_helpers.php</td><td>400/403/404/409/422/503 в зависимости от запроса; HTML и JSON не смешиваются</td></tr>
<tr><td>Общие подключаемые компоненты</td><td>шапка и подвал страниц, пагинация, связанные поля, карточки, безопасные адреса возврата и ошибки; не самостоятельные страницы</td></tr>
</tbody>
</table>

На мобильном экране таблица может стать карточками с подписями всех полей. Колонки не скрываются, вложенная горизонтальная прокрутка не используется. Все TH/TD центрируются; длинные значения переносятся. Пагинация — 10 или 25, максимум 25. Числа, даты и статусы не дробятся; многословный тип закупки переносится между целыми словами.

[Полные HTTP действия](ROUTES.md) · [Реестр снимков](SCREENSHOTS.md) · [К README](../README.md#screens)


<details><summary><strong>💻 Все 43 физических HTML-точки входа</strong></summary>

<table width="100%"><thead><tr><th align="left" width="250">Исходник</th><th align="left" width="450">Экран</th><th align="left" width="300">URL / состояние</th></tr></thead><tbody>
<tr><td><a href="../tenders/index.php"><code>tenders/index.php</code></a></td><td>Тендеры · Реестр</td><td><code>/tenders/index.php</code></td></tr>
<tr><td><a href="../tenders/create.php"><code>tenders/create.php</code></a></td><td>Тендеры · Создание</td><td><code>/tenders/create.php</code></td></tr>
<tr><td><a href="../tenders/edit.php"><code>tenders/edit.php</code></a></td><td>Тендеры · Редактирование</td><td><code>/tenders/edit.php?id={id}</code></td></tr>
<tr><td><a href="../tenders/card.php"><code>tenders/card.php</code></a></td><td>Тендеры · Карточка</td><td><code>/tenders/card.php?id={id}</code></td></tr>
<tr><td><a href="../tenders/card_print.php"><code>tenders/card_print.php</code></a></td><td>Тендеры · Печать</td><td><code>/tenders/card_print.php?id={id}</code></td></tr>
<tr><td><a href="../customers/index.php"><code>customers/index.php</code></a></td><td>Заказчики · Реестр</td><td><code>/customers/index.php</code></td></tr>
<tr><td><a href="../customers/create.php"><code>customers/create.php</code></a></td><td>Заказчики · Создание</td><td><code>/customers/create.php</code></td></tr>
<tr><td><a href="../customers/edit.php"><code>customers/edit.php</code></a></td><td>Заказчики · Редактирование</td><td><code>/customers/edit.php?id={id}</code></td></tr>
<tr><td><a href="../customers/card.php"><code>customers/card.php</code></a></td><td>Заказчики · Карточка</td><td><code>/customers/card.php?id={id}</code></td></tr>
<tr><td><a href="../customers/card_print.php"><code>customers/card_print.php</code></a></td><td>Заказчики · Печать</td><td><code>/customers/card_print.php?id={id}</code></td></tr>
<tr><td><a href="../responsible_persons/index.php"><code>responsible_persons/index.php</code></a></td><td>Ответственные · Реестр</td><td><code>/responsible_persons/index.php</code></td></tr>
<tr><td><a href="../responsible_persons/create.php"><code>responsible_persons/create.php</code></a></td><td>Ответственные · Создание</td><td><code>/responsible_persons/create.php</code></td></tr>
<tr><td><a href="../responsible_persons/edit.php"><code>responsible_persons/edit.php</code></a></td><td>Ответственные · Редактирование</td><td><code>/responsible_persons/edit.php?id={id}</code></td></tr>
<tr><td><a href="../responsible_persons/card.php"><code>responsible_persons/card.php</code></a></td><td>Ответственные · Карточка</td><td><code>/responsible_persons/card.php?id={id}</code></td></tr>
<tr><td><a href="../responsible_persons/card_print.php"><code>responsible_persons/card_print.php</code></a></td><td>Ответственные · Печать</td><td><code>/responsible_persons/card_print.php?id={id}</code></td></tr>
<tr><td><a href="../executors/index.php"><code>executors/index.php</code></a></td><td>Сотрудники · Реестр</td><td><code>/executors/index.php</code></td></tr>
<tr><td><a href="../executors/create.php"><code>executors/create.php</code></a></td><td>Сотрудники · Создание</td><td><code>/executors/create.php</code></td></tr>
<tr><td><a href="../executors/edit.php"><code>executors/edit.php</code></a></td><td>Сотрудники · Редактирование</td><td><code>/executors/edit.php?id={id}</code></td></tr>
<tr><td><a href="../executors/card.php"><code>executors/card.php</code></a></td><td>Сотрудники · Карточка</td><td><code>/executors/card.php?id={id}</code></td></tr>
<tr><td><a href="../executors/card_print.php"><code>executors/card_print.php</code></a></td><td>Сотрудники · Печать</td><td><code>/executors/card_print.php?id={id}</code></td></tr>
<tr><td><a href="../contracts/index.php"><code>contracts/index.php</code></a></td><td>Договоры · Реестр</td><td><code>/contracts/index.php</code></td></tr>
<tr><td><a href="../contracts/create.php"><code>contracts/create.php</code></a></td><td>Договоры · Создание</td><td><code>/contracts/create.php</code></td></tr>
<tr><td><a href="../contracts/edit.php"><code>contracts/edit.php</code></a></td><td>Договоры · Редактирование</td><td><code>/contracts/edit.php?id={id}</code></td></tr>
<tr><td><a href="../contracts/card.php"><code>contracts/card.php</code></a></td><td>Договоры · Карточка</td><td><code>/contracts/card.php?id={id}</code></td></tr>
<tr><td><a href="../contracts/card_print.php"><code>contracts/card_print.php</code></a></td><td>Договоры · Печать</td><td><code>/contracts/card_print.php?id={id}</code></td></tr>
<tr><td><a href="../bank_guarantees/index.php"><code>bank_guarantees/index.php</code></a></td><td>Гарантии · Реестр</td><td><code>/bank_guarantees/index.php</code></td></tr>
<tr><td><a href="../bank_guarantees/create.php"><code>bank_guarantees/create.php</code></a></td><td>Гарантии · Создание</td><td><code>/bank_guarantees/create.php</code></td></tr>
<tr><td><a href="../bank_guarantees/edit.php"><code>bank_guarantees/edit.php</code></a></td><td>Гарантии · Редактирование</td><td><code>/bank_guarantees/edit.php?id={id}</code></td></tr>
<tr><td><a href="../bank_guarantees/card.php"><code>bank_guarantees/card.php</code></a></td><td>Гарантии · Карточка</td><td><code>/bank_guarantees/card.php?id={id}</code></td></tr>
<tr><td><a href="../bank_guarantees/card_print.php"><code>bank_guarantees/card_print.php</code></a></td><td>Гарантии · Печать</td><td><code>/bank_guarantees/card_print.php?id={id}</code></td></tr>
<tr><td><a href="../commercial_offers/index.php"><code>commercial_offers/index.php</code></a></td><td>Предложения · Реестр</td><td><code>/commercial_offers/index.php</code></td></tr>
<tr><td><a href="../commercial_offers/create.php"><code>commercial_offers/create.php</code></a></td><td>Предложения · Создание</td><td><code>/commercial_offers/create.php</code></td></tr>
<tr><td><a href="../commercial_offers/edit.php"><code>commercial_offers/edit.php</code></a></td><td>Предложения · Редактирование</td><td><code>/commercial_offers/edit.php?id={id}</code></td></tr>
<tr><td><a href="../commercial_offers/card.php"><code>commercial_offers/card.php</code></a></td><td>Предложения · Карточка</td><td><code>/commercial_offers/card.php?id={id}</code></td></tr>
<tr><td><a href="../commercial_offers/card_print.php"><code>commercial_offers/card_print.php</code></a></td><td>Предложения · Печать</td><td><code>/commercial_offers/card_print.php?id={id}</code></td></tr>
<tr><td><a href="../index.php"><code>index.php</code></a></td><td>Главная</td><td><code>/index.php</code></td></tr>
<tr><td><a href="../login.php"><code>login.php</code></a></td><td>Вход</td><td><code>/login.php</code></td></tr>
<tr><td><a href="../profile.php"><code>profile.php</code></a></td><td>Мой профиль</td><td><code>/profile.php</code></td></tr>
<tr><td><a href="../instruction.php"><code>instruction.php</code></a></td><td>Инструкция</td><td><code>/instruction.php</code></td></tr>
<tr><td><a href="../settings.php"><code>settings.php</code></a></td><td>Настройки</td><td><code>/settings.php</code></td></tr>
<tr><td><a href="../history.php"><code>history.php</code></a></td><td>История записи</td><td><code>/history.php?section={section}&amp;id={id}</code></td></tr>
<tr><td><a href="../users/add.php"><code>users/add.php</code></a></td><td>Новый аккаунт</td><td><code>/users/add.php</code></td></tr>
<tr><td><a href="../users/edit.php"><code>users/edit.php</code></a></td><td>Изменение аккаунта</td><td><code>/users/edit.php?id={id}</code></td></tr>
</tbody></table>

</details>

[Машинная карта 43 файлов и дополнительных состояний](UI_SCREENS.json). Общие компоненты, JSON-ответы, изменяющие действия и команды отдельно классифицированы в ROUTE_CATALOG.json; каталог позволяет различать страницы, служебные компоненты и действия.
