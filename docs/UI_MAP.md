# 💻 Карта интерфейса TenderCRM 0.4.0

В основной части приложения — 43 самостоятельных HTML-файла: 35 экранов семи реестров (список, создание, правка, карточка, печать), index/login/собственный профиль/instruction/settings/history и две формы пользователей. Восемь вкладок настроек — состояния одного settings.php, а не восемь независимых файлов. Канонические URL и физические точки входа различаются. Новый install.php добавляет одну точку входа и шесть последовательных состояний; ошибки показываются общим компонентом без отдельного адреса страницы.

<table width="100%">
<thead><tr><th align="left" width="220">Раздел</th><th align="left" width="156">Список</th><th align="left" width="156">Создание</th><th align="left" width="156">Правка</th><th align="left" width="156">Карточка</th><th align="left" width="156">Печать</th></tr></thead>
<tbody>
<tr><td align="left" valign="top">Тендеры</td><td align="left" valign="top"><a href="../tenders/index.php">Список</a></td><td align="left" valign="top"><a href="../tenders/create.php">Новая запись</a></td><td align="left" valign="top"><a href="../tenders/edit.php">Изменить</a></td><td align="left" valign="top"><a href="../tenders/card.php">Карточка</a></td><td align="left" valign="top"><a href="../tenders/card_print.php">Печать</a></td></tr>
<tr><td align="left" valign="top">Заказ&shy;чики</td><td align="left" valign="top"><a href="../customers/index.php">Список</a></td><td align="left" valign="top"><a href="../customers/create.php">Новая запись</a></td><td align="left" valign="top"><a href="../customers/edit.php">Изменить</a></td><td align="left" valign="top"><a href="../customers/card.php">Карточка</a></td><td align="left" valign="top"><a href="../customers/card_print.php">Печать</a></td></tr>
<tr><td align="left" valign="top">Ответ&shy;ствен&shy;ные</td><td align="left" valign="top"><a href="../responsible_persons/index.php">Список</a></td><td align="left" valign="top"><a href="../responsible_persons/create.php">Новая запись</a></td><td align="left" valign="top"><a href="../responsible_persons/edit.php">Изменить</a></td><td align="left" valign="top"><a href="../responsible_persons/card.php">Карточка</a></td><td align="left" valign="top"><a href="../responsible_persons/card_print.php">Печать</a></td></tr>
<tr><td align="left" valign="top">Сотруд&shy;ники</td><td align="left" valign="top"><a href="../executors/index.php">Список</a></td><td align="left" valign="top"><a href="../executors/create.php">Новая запись</a></td><td align="left" valign="top"><a href="../executors/edit.php">Изменить</a></td><td align="left" valign="top"><a href="../executors/card.php">Карточка</a></td><td align="left" valign="top"><a href="../executors/card_print.php">Печать</a></td></tr>
<tr><td align="left" valign="top">Договоры</td><td align="left" valign="top"><a href="../contracts/index.php">Список</a></td><td align="left" valign="top"><a href="../contracts/create.php">Новая запись</a></td><td align="left" valign="top"><a href="../contracts/edit.php">Изменить</a></td><td align="left" valign="top"><a href="../contracts/card.php">Карточка</a></td><td align="left" valign="top"><a href="../contracts/card_print.php">Печать</a></td></tr>
<tr><td align="left" valign="top">Банков&shy;ские гарантии</td><td align="left" valign="top"><a href="../bank_guarantees/index.php">Список</a></td><td align="left" valign="top"><a href="../bank_guarantees/create.php">Новая запись</a></td><td align="left" valign="top"><a href="../bank_guarantees/edit.php">Изменить</a></td><td align="left" valign="top"><a href="../bank_guarantees/card.php">Карточка</a></td><td align="left" valign="top"><a href="../bank_guarantees/card_print.php">Печать</a></td></tr>
<tr><td align="left" valign="top">Коммер&shy;ческие предло&shy;жения</td><td align="left" valign="top"><a href="../commercial_offers/index.php">Список</a></td><td align="left" valign="top"><a href="../commercial_offers/create.php">Новая запись</a></td><td align="left" valign="top"><a href="../commercial_offers/edit.php">Изменить</a></td><td align="left" valign="top"><a href="../commercial_offers/card.php">Карточка</a></td><td align="left" valign="top"><a href="../commercial_offers/card_print.php">Печать</a></td></tr>
</tbody>
</table>

Подробное объяснение действий и связей между разделами дано в [руководстве по рабочим сценариям](WORKFLOWS.md). Ниже перечислены именно экраны и состояния, а не только пункты меню.

## 💻 Основные сценарии

<table width="100%">
<thead><tr><th width="330" align="left">Сценарий</th><th width="670" align="left">Что видно и что проверяет сервер</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Запись → черновик → рабочая</td><td align="left" valign="top" width="67%">Мини&shy;мальное поле иденти&shy;фикации, сохра&shy;нение неиз&shy;вестных значений как NULL, строгая полнота при публи&shy;кации</td></tr>
<tr><td align="left" valign="top" width="33%">Предло&shy;жение → тендер → договор → гарантия</td><td align="left" valign="top" width="67%">Необя&shy;затель&shy;ные согла&shy;сован&shy;ные связи, общий заказчик; создание из карточки передаёт только раз&shy;решён&shy;ные данные</td></tr>
<tr><td align="left" valign="top" width="33%">Форма → конфликт 409</td><td align="left" valign="top" width="67%">Введён&shy;ный текст сохранён, версия не подме&shy;няется; выбран&shy;ный файл нужно выбрать заново</td></tr>
<tr><td align="left" valign="top" width="33%">Реестр → карточка → возврат</td><td align="left" valign="top" width="67%">Без&shy;опасный return_to сохра&shy;няет фильтры/страницу; несо&shy;хранён&shy;ные измене&shy;ния требуют под&shy;твер&shy;ждения ухода</td></tr>
<tr><td align="left" valign="top" width="33%">Запись → архив → восста&shy;новле&shy;ние</td><td align="left" valign="top" width="67%">Тот же ID, сохранённые файлы и истори&shy;ческие связи; новые связи на архив запре&shy;щены</td></tr>
<tr><td align="left" valign="top" width="33%">История → версия → восста&shy;новле&shy;ние</td><td align="left" valign="top" width="67%">Сверка полей и акту&shy;альных ограни&shy;чений, новая revision вместо неза&shy;метной переза&shy;писи</td></tr>
<tr><td align="left" valign="top" width="33%">Сотруд&shy;ник → отдель&shy;ный аккаунт</td><td align="left" valign="top" width="67%">Профиль без доступа допустим; выдача аккаунта только явно админи&shy;страто&shy;ром</td></tr>
<tr><td align="left" valign="top" width="33%">Документ → скачи&shy;вание</td><td align="left" valign="top" width="67%">Точный путь и принад&shy;леж&shy;ность текущей/истори&shy;ческой версии; прямой доступ к storage закрыт</td></tr>
</tbody>
</table>

## 💻 Восемь вкладок настроек

<table width="100%">
<thead><tr><th width="250" align="left">URL</th><th width="250" align="left">Назначение</th><th width="500" align="left">Представление</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=users</code></td><td align="left" valign="top" width="25%">Учётные записи</td><td align="left" valign="top" width="50%"><a href="../settings/tab_users.php"><code>tab_users.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=permissions</code></td><td align="left" valign="top" width="25%">Файлы и храни&shy;лище</td><td align="left" valign="top" width="50%"><a href="../settings/tab_permissions.php">tab permissions.php</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=dictionaries</code></td><td align="left" valign="top" width="25%">Спра&shy;вочники</td><td align="left" valign="top" width="50%"><a href="../settings/tab_dictionaries.php">tab dictionaries.php</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=templates</code></td><td align="left" valign="top" width="25%">Оформ&shy;ление</td><td align="left" valign="top" width="50%"><a href="../settings/tab_templates.php"><code>tab_templates.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=seo</code></td><td align="left" valign="top" width="25%">Мета&shy;данные страниц</td><td align="left" valign="top" width="50%"><a href="../settings/tab_seo.php"><code>tab_seo.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=platform</code></td><td align="left" valign="top" width="25%">Плат&shy;форма</td><td align="left" valign="top" width="50%"><a href="../settings/tab_platform.php"><code>tab_platform.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=backup</code></td><td align="left" valign="top" width="25%">Резерв&shy;ные копии</td><td align="left" valign="top" width="50%"><a href="../settings/tab_backup.php"><code>tab_backup.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/settings.php?tab=history</code></td><td align="left" valign="top" width="25%">История действий</td><td align="left" valign="top" width="50%"><a href="../settings/tab_history.php"><code>tab_history.php</code></a></td></tr>
</tbody>
</table>

## 💻 Остальные экраны и состояния

<table width="100%">
<thead><tr><th width="330" align="left">Экран</th><th width="670" align="left">Состояния / элементы</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Вход /</td><td align="left" valign="top" width="67%">Пустая форма, неверные данные, ограни&shy;чение частоты, баннер публич&shy;ной демон&shy;страции и роли</td></tr>
<tr><td align="left" valign="top" width="33%">Главная /index.php</td><td align="left" valign="top" width="67%">Счётчики, сроки трёх групп, послед&shy;ние измене&shy;ния, до шести графиков и 72 месячных перехо&shy;дов при полном наборе прав</td></tr>
<tr><td align="left" valign="top" width="33%">Мой профиль /profile.php</td><td align="left" valign="top" width="67%">Данные соб&shy;ствен&shy;ного аккаунта и отдель&shy;ная смена пароля</td></tr>
<tr><td align="left" valign="top" width="33%">История /history.php</td><td align="left" valign="top" width="67%">Список событий, сравне&shy;ние полей, версии файлов, раз&shy;решён&shy;ное восста&shy;новле&shy;ние</td></tr>
<tr><td align="left" valign="top" width="33%">Пользо&shy;ватели /users/add.php и edit.php</td><td align="left" valign="top" width="67%">Роль, связь с сотруд&shy;ником, режим только чтения и матрица чтение/измене&shy;ние/архив</td></tr>
<tr><td align="left" valign="top" width="33%">Инструкция /instruction.php</td><td align="left" valign="top" width="67%">Сценарии работы и ограни&shy;чения</td></tr>
<tr><td align="left" valign="top" width="33%">Уста&shy;новщик /install.php</td><td align="left" valign="top" width="67%">Начало → Проверка → База данных → Ваш доступ → Под&shy;твер&shy;ждение → Готово</td></tr>
<tr><td align="left" valign="top" width="33%">Ошибки /app/view_helpers.php</td><td align="left" valign="top" width="67%">400/403/404/409/422/503 в зависи&shy;мости от запроса; HTML и JSON не смеши&shy;ваются</td></tr>
<tr><td align="left" valign="top" width="33%">Общие подклю&shy;чаемые компо&shy;ненты</td><td align="left" valign="top" width="67%">шапка и подвал страниц, пагина&shy;ция, связан&shy;ные поля, карточки, без&shy;опасные адреса возврата и ошибки; не само&shy;стоя&shy;тельные страницы</td></tr>
</tbody>
</table>

На мобильном экране таблица может стать карточками с подписями всех полей. Колонки не скрываются, вложенная горизонтальная прокрутка не используется. Все TH/TD центрируются; длинные значения переносятся. Пагинация — 10 или 25, максимум 25. Числа, даты и статусы не дробятся; многословный тип закупки переносится между целыми словами.

[Полные HTTP действия](ROUTES.md) · [Реестр снимков](SCREENSHOTS.md) · [К README](../README.md#screens)


<details><summary><strong>💻 Все 43 физических HTML-точки входа</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Исходник</th><th width="250" align="left">Экран</th><th width="500" align="left">URL / состояние</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><a href="../tenders/index.php"><code>tenders/index.php</code></a></td><td align="left" valign="top" width="25%">Тендеры · Реестр</td><td align="left" valign="top" width="50%"><code>/tenders/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../tenders/create.php"><code>tenders/create.php</code></a></td><td align="left" valign="top" width="25%">Тендеры · Создание</td><td align="left" valign="top" width="50%"><code>/tenders/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../tenders/edit.php"><code>tenders/edit.php</code></a></td><td align="left" valign="top" width="25%">Тендеры · Редак&shy;тирова&shy;ние</td><td align="left" valign="top" width="50%"><code>/tenders/edit.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../tenders/card.php"><code>tenders/card.php</code></a></td><td align="left" valign="top" width="25%">Тендеры · Карточка</td><td align="left" valign="top" width="50%"><code>/tenders/card.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../tenders/card_print.php"><code>card_print.php</code></a></td><td align="left" valign="top" width="25%">Тендеры · Печать</td><td align="left" valign="top" width="50%"><code>/tenders/card_print.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../customers/index.php"><code>customers/index.php</code></a></td><td align="left" valign="top" width="25%">Заказ&shy;чики · Реестр</td><td align="left" valign="top" width="50%"><code>/customers/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../customers/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="25%">Заказ&shy;чики · Создание</td><td align="left" valign="top" width="50%"><code>/customers/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../customers/edit.php"><code>customers/edit.php</code></a></td><td align="left" valign="top" width="25%">Заказ&shy;чики · Редак&shy;тирова&shy;ние</td><td align="left" valign="top" width="50%"><code>/customers/edit.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../customers/card.php"><code>customers/card.php</code></a></td><td align="left" valign="top" width="25%">Заказ&shy;чики · Карточка</td><td align="left" valign="top" width="50%"><code>/customers/card.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../customers/card_print.php"><code>card_print.php</code></a></td><td align="left" valign="top" width="25%">Заказ&shy;чики · Печать</td><td align="left" valign="top" width="50%"><code>/customers/card_print.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../responsible_persons/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="25%">Ответ&shy;ствен&shy;ные · Реестр</td><td align="left" valign="top" width="50%"><code>/responsible_persons/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../responsible_persons/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="25%">Ответ&shy;ствен&shy;ные · Создание</td><td align="left" valign="top" width="50%"><code>/responsible_persons/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../responsible_persons/edit.php"><code>edit.php</code></a></td><td align="left" valign="top" width="25%">Ответ&shy;ствен&shy;ные · Редак&shy;тирова&shy;ние</td><td align="left" valign="top" width="50%"><code>/responsible_persons/edit.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../responsible_persons/card.php"><code>card.php</code></a></td><td align="left" valign="top" width="25%">Ответ&shy;ствен&shy;ные · Карточка</td><td align="left" valign="top" width="50%"><code>/responsible_persons/card.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../responsible_persons/card_print.php"><code>card_print.php</code></a></td><td align="left" valign="top" width="25%">Ответ&shy;ствен&shy;ные · Печать</td><td align="left" valign="top" width="50%"><code>/responsible_persons/card_print.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../executors/index.php"><code>executors/index.php</code></a></td><td align="left" valign="top" width="25%">Сотруд&shy;ники · Реестр</td><td align="left" valign="top" width="50%"><code>/executors/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../executors/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="25%">Сотруд&shy;ники · Создание</td><td align="left" valign="top" width="50%"><code>/executors/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../executors/edit.php"><code>executors/edit.php</code></a></td><td align="left" valign="top" width="25%">Сотруд&shy;ники · Редак&shy;тирова&shy;ние</td><td align="left" valign="top" width="50%"><code>/executors/edit.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../executors/card.php"><code>executors/card.php</code></a></td><td align="left" valign="top" width="25%">Сотруд&shy;ники · Карточка</td><td align="left" valign="top" width="50%"><code>/executors/card.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../executors/card_print.php"><code>card_print.php</code></a></td><td align="left" valign="top" width="25%">Сотруд&shy;ники · Печать</td><td align="left" valign="top" width="50%"><code>/executors/card_print.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../contracts/index.php"><code>contracts/index.php</code></a></td><td align="left" valign="top" width="25%">Договоры · Реестр</td><td align="left" valign="top" width="50%"><code>/contracts/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../contracts/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="25%">Договоры · Создание</td><td align="left" valign="top" width="50%"><code>/contracts/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../contracts/edit.php"><code>contracts/edit.php</code></a></td><td align="left" valign="top" width="25%">Договоры · Редак&shy;тирова&shy;ние</td><td align="left" valign="top" width="50%"><code>/contracts/edit.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../contracts/card.php"><code>contracts/card.php</code></a></td><td align="left" valign="top" width="25%">Договоры · Карточка</td><td align="left" valign="top" width="50%"><code>/contracts/card.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../contracts/card_print.php"><code>card_print.php</code></a></td><td align="left" valign="top" width="25%">Договоры · Печать</td><td align="left" valign="top" width="50%"><code>/contracts/card_print.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../bank_guarantees/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="25%">Гарантии · Реестр</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../bank_guarantees/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="25%">Гарантии · Создание</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../bank_guarantees/edit.php"><code>edit.php</code></a></td><td align="left" valign="top" width="25%">Гарантии · Редак&shy;тирова&shy;ние</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/edit.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../bank_guarantees/card.php"><code>card.php</code></a></td><td align="left" valign="top" width="25%">Гарантии · Карточка</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/card.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../bank_guarantees/card_print.php"><code>card_print.php</code></a></td><td align="left" valign="top" width="25%">Гарантии · Печать</td><td align="left" valign="top" width="50%"><code>/bank_guarantees/card_print.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../commercial_offers/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="25%">Предло&shy;жения · Реестр</td><td align="left" valign="top" width="50%"><code>/commercial_offers/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../commercial_offers/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="25%">Предло&shy;жения · Создание</td><td align="left" valign="top" width="50%"><code>/commercial_offers/create.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../commercial_offers/edit.php"><code>edit.php</code></a></td><td align="left" valign="top" width="25%">Предло&shy;жения · Редак&shy;тирова&shy;ние</td><td align="left" valign="top" width="50%"><code>/commercial_offers/edit.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../commercial_offers/card.php"><code>card.php</code></a></td><td align="left" valign="top" width="25%">Предло&shy;жения · Карточка</td><td align="left" valign="top" width="50%"><code>/commercial_offers/card.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../commercial_offers/card_print.php"><code>card_print.php</code></a></td><td align="left" valign="top" width="25%">Предло&shy;жения · Печать</td><td align="left" valign="top" width="50%"><code>/commercial_offers/card_print.php?id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../index.php"><code>index.php</code></a></td><td align="left" valign="top" width="25%">Главная</td><td align="left" valign="top" width="50%"><code>/index.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../login.php"><code>login.php</code></a></td><td align="left" valign="top" width="25%">Вход</td><td align="left" valign="top" width="50%"><code>/login.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../profile.php"><code>profile.php</code></a></td><td align="left" valign="top" width="25%">Мой профиль</td><td align="left" valign="top" width="50%"><code>/profile.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../instruction.php"><code>instruction.php</code></a></td><td align="left" valign="top" width="25%">Инструкция</td><td align="left" valign="top" width="50%"><code>/instruction.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../settings.php"><code>settings.php</code></a></td><td align="left" valign="top" width="25%">Настройки</td><td align="left" valign="top" width="50%"><code>/settings.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../history.php"><code>history.php</code></a></td><td align="left" valign="top" width="25%">История записи</td><td align="left" valign="top" width="50%"><code>/history.php?section={section}&amp;id={id}</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../users/add.php"><code>users/add.php</code></a></td><td align="left" valign="top" width="25%">Новый аккаунт</td><td align="left" valign="top" width="50%"><code>/users/add.php</code></td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../users/edit.php"><code>users/edit.php</code></a></td><td align="left" valign="top" width="25%">Измене&shy;ние аккаунта</td><td align="left" valign="top" width="50%"><code>/users/edit.php?id={id}</code></td></tr>
</tbody></table>

</details>

[Машинная карта 43 файлов и дополнительных состояний](UI_SCREENS.json). Общие компоненты, JSON-ответы, изменяющие действия и команды отдельно классифицированы в ROUTE_CATALOG.json; каталог позволяет различать страницы, служебные компоненты и действия.
