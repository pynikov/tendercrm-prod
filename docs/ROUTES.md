# 🌐 Все маршруты TenderCRM 0.4.0

Каталог построен по явным точкам входа и обработчикам. GET и сохранение формы — разные операции. `HEAD` выдаёт заголовки соответствующего GET, без тела. Права повторно проверяются сервером; скрытая кнопка не является защитой.

## 🌐 Страницы

<table width="100%">
<thead><tr><th align="left" width="230">Метод / адрес</th><th align="left" width="390">Результат</th><th align="left" width="150">Доступ</th><th align="left" width="230">Исходник</th></tr></thead>
<tbody>
<tr><td><code>GET /</code></td><td>Канонический вход для гостя; переход в рабочее пространство после входа</td><td>Гость</td><td><a href="../index.php">index.php</a></td></tr>
<tr><td><code>GET /login.php</code></td><td>Совместимый адрес входа; нормализация на канонический URL</td><td>Гость</td><td><a href="../login.php">login.php</a></td></tr>
<tr><td><code>GET /index.php</code></td><td>Показатели, сроки, последние изменения, шесть месячных графиков</td><td>По доступным разделам</td><td><a href="../index.php">index.php</a></td></tr>
<tr><td><code>GET /profile.php</code></td><td>Собственный аккаунт и штатная смена пароля</td><td>Авторизованный пользователь</td><td><a href="../profile.php">profile.php</a></td></tr>
<tr><td><code>GET /instruction.php</code></td><td>Руководство по работе с CRM</td><td>Авторизованный пользователь</td><td><a href="../instruction.php">instruction.php</a></td></tr>
<tr><td><code>GET /settings.php</code></td><td>Рабочее пространство настроек, восемь вкладок</td><td>Администратор</td><td><a href="../settings.php">settings.php</a></td></tr>
<tr><td><code>GET /history.php?section=…&amp;id=…</code></td><td>Версии записи, изменения, исторические документы</td><td>Чтение соответствующего раздела</td><td><a href="../history.php">history.php</a></td></tr>
<tr><td><code>GET /tenders/index.php</code></td><td>Тендеры: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../tenders/index.php">tenders/index.php</a></td></tr>
<tr><td><code>GET /tenders/create.php</code></td><td>Тендеры: Новая запись или черновик; необязательное создание из связанной карточки</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../tenders/create.php">tenders/create.php</a></td></tr>
<tr><td><code>GET /tenders/edit.php?id=…</code></td><td>Тендеры: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../tenders/edit.php">tenders/edit.php</a></td></tr>
<tr><td><code>GET /tenders/card.php?id=…</code></td><td>Тендеры: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../tenders/card.php">tenders/card.php</a></td></tr>
<tr><td><code>GET /tenders/card_print.php?id=…</code></td><td>Тендеры: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../tenders/card_print.php">tenders/card_print.php</a></td></tr>
<tr><td><code>GET /customers/index.php</code></td><td>Заказчики: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../customers/index.php">customers/index.php</a></td></tr>
<tr><td><code>GET /customers/create.php</code></td><td>Заказчики: Новая запись или черновик; необязательное создание из связанной карточки</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../customers/create.php">customers/create.php</a></td></tr>
<tr><td><code>GET /customers/edit.php?id=…</code></td><td>Заказчики: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../customers/edit.php">customers/edit.php</a></td></tr>
<tr><td><code>GET /customers/card.php?id=…</code></td><td>Заказчики: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../customers/card.php">customers/card.php</a></td></tr>
<tr><td><code>GET /customers/card_print.php?id=…</code></td><td>Заказчики: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../customers/card_print.php">customers/card_print.php</a></td></tr>
<tr><td><code>GET /responsible_persons/index.php</code></td><td>Ответственные: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../responsible_persons/index.php">responsible_persons/index.php</a></td></tr>
<tr><td><code>GET /responsible_persons/create.php</code></td><td>Ответственные: Новая запись или черновик; необязательное создание из связанной карточки</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../responsible_persons/create.php">responsible_persons/create.php</a></td></tr>
<tr><td><code>GET /responsible_persons/edit.php?id=…</code></td><td>Ответственные: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../responsible_persons/edit.php">responsible_persons/edit.php</a></td></tr>
<tr><td><code>GET /responsible_persons/card.php?id=…</code></td><td>Ответственные: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../responsible_persons/card.php">responsible_persons/card.php</a></td></tr>
<tr><td><code>GET /responsible_persons/card_print.php?id=…</code></td><td>Ответственные: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../responsible_persons/card_print.php">responsible_persons/card_print.php</a></td></tr>
<tr><td><code>GET /executors/index.php</code></td><td>Сотрудники: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../executors/index.php">executors/index.php</a></td></tr>
<tr><td><code>GET /executors/create.php</code></td><td>Сотрудники: Новая запись или черновик; необязательное создание из связанной карточки</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../executors/create.php">executors/create.php</a></td></tr>
<tr><td><code>GET /executors/edit.php?id=…</code></td><td>Сотрудники: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../executors/edit.php">executors/edit.php</a></td></tr>
<tr><td><code>GET /executors/card.php?id=…</code></td><td>Сотрудники: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../executors/card.php">executors/card.php</a></td></tr>
<tr><td><code>GET /executors/card_print.php?id=…</code></td><td>Сотрудники: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../executors/card_print.php">executors/card_print.php</a></td></tr>
<tr><td><code>GET /contracts/index.php</code></td><td>Договоры: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../contracts/index.php">contracts/index.php</a></td></tr>
<tr><td><code>GET /contracts/create.php</code></td><td>Договоры: Новая запись или черновик; необязательное создание из связанной карточки</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../contracts/create.php">contracts/create.php</a></td></tr>
<tr><td><code>GET /contracts/edit.php?id=…</code></td><td>Договоры: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../contracts/edit.php">contracts/edit.php</a></td></tr>
<tr><td><code>GET /contracts/card.php?id=…</code></td><td>Договоры: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../contracts/card.php">contracts/card.php</a></td></tr>
<tr><td><code>GET /contracts/card_print.php?id=…</code></td><td>Договоры: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../contracts/card_print.php">contracts/card_print.php</a></td></tr>
<tr><td><code>GET /bank_guarantees/index.php</code></td><td>Банковские гарантии: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../bank_guarantees/index.php">bank_guarantees/index.php</a></td></tr>
<tr><td><code>GET /bank_guarantees/create.php</code></td><td>Банковские гарантии: Новая запись или черновик; необязательное создание из связанной карточки</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../bank_guarantees/create.php">bank_guarantees/create.php</a></td></tr>
<tr><td><code>GET /bank_guarantees/edit.php?id=…</code></td><td>Банковские гарантии: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../bank_guarantees/edit.php">bank_guarantees/edit.php</a></td></tr>
<tr><td><code>GET /bank_guarantees/card.php?id=…</code></td><td>Банковские гарантии: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../bank_guarantees/card.php">bank_guarantees/card.php</a></td></tr>
<tr><td><code>GET /bank_guarantees/card_print.php?id=…</code></td><td>Банковские гарантии: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../bank_guarantees/card_print.php">bank_guarantees/card_print.php</a></td></tr>
<tr><td><code>GET /commercial_offers/index.php</code></td><td>Коммерческие предложения: Список, поиск, фильтры, сортировка, архив; по 10 или 25 записей</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../commercial_offers/index.php">commercial_offers/index.php</a></td></tr>
<tr><td><code>GET /commercial_offers/create.php</code></td><td>Коммерческие предложения: Новая запись или черновик; необязательное создание из связанной карточки</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../commercial_offers/create.php">commercial_offers/create.php</a></td></tr>
<tr><td><code>GET /commercial_offers/edit.php?id=…</code></td><td>Коммерческие предложения: Изменение доступной записи с проверкой версии</td><td>Право изменения раздела; публичное демо — только просмотр</td><td><a href="../commercial_offers/edit.php">commercial_offers/edit.php</a></td></tr>
<tr><td><code>GET /commercial_offers/card.php?id=…</code></td><td>Коммерческие предложения: Полная карточка, связи, документы, история и действия</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../commercial_offers/card.php">commercial_offers/card.php</a></td></tr>
<tr><td><code>GET /commercial_offers/card_print.php?id=…</code></td><td>Коммерческие предложения: Печатная версия всех сведений</td><td>Право чтения раздела; публичное демо — только просмотр</td><td><a href="../commercial_offers/card_print.php">commercial_offers/card_print.php</a></td></tr>
<tr><td><code>GET /users/add.php</code></td><td>Добавление учётной записи</td><td>Администратор; в демонстрации — только просмотр</td><td><a href="../users/add.php">users/add.php</a></td></tr>
<tr><td><code>GET /users/edit.php?id=…</code></td><td>Редактирование учётной записи</td><td>Администратор; в демонстрации — только просмотр</td><td><a href="../users/edit.php">users/edit.php</a></td></tr>
</tbody>
</table>

## 🌐 Действия

<table width="100%">
<thead><tr><th align="left" width="230">Метод / адрес</th><th align="left" width="390">Результат</th><th align="left" width="150">Доступ</th><th align="left" width="230">Исходник</th></tr></thead>
<tbody>
<tr><td><code>POST /tenders/create.php</code></td><td>Тендеры: Сохранить новую запись/черновик</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../tenders/create.php">tenders/create.php</a></td></tr>
<tr><td><code>POST /tenders/edit.php</code></td><td>Тендеры: Сохранить правку с _revision; конфликт 409</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../tenders/edit.php">tenders/edit.php</a></td></tr>
<tr><td><code>POST /tenders/delete.php</code></td><td>Тендеры: Перенести запись в архив, сохранить ID/документы/связи</td><td>Право архива соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../tenders/delete.php">tenders/delete.php</a></td></tr>
<tr><td><code>POST /customers/create.php</code></td><td>Заказчики: Сохранить новую запись/черновик</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../customers/create.php">customers/create.php</a></td></tr>
<tr><td><code>POST /customers/edit.php</code></td><td>Заказчики: Сохранить правку с _revision; конфликт 409</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../customers/edit.php">customers/edit.php</a></td></tr>
<tr><td><code>POST /customers/delete.php</code></td><td>Заказчики: Перенести запись в архив, сохранить ID/документы/связи</td><td>Право архива соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../customers/delete.php">customers/delete.php</a></td></tr>
<tr><td><code>POST /responsible_persons/create.php</code></td><td>Ответственные: Сохранить новую запись/черновик</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../responsible_persons/create.php">responsible_persons/create.php</a></td></tr>
<tr><td><code>POST /responsible_persons/edit.php</code></td><td>Ответственные: Сохранить правку с _revision; конфликт 409</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../responsible_persons/edit.php">responsible_persons/edit.php</a></td></tr>
<tr><td><code>POST /responsible_persons/delete.php</code></td><td>Ответственные: Перенести запись в архив, сохранить ID/документы/связи</td><td>Право архива соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../responsible_persons/delete.php">responsible_persons/delete.php</a></td></tr>
<tr><td><code>POST /executors/create.php</code></td><td>Сотрудники: Сохранить новую запись/черновик</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../executors/create.php">executors/create.php</a></td></tr>
<tr><td><code>POST /executors/edit.php</code></td><td>Сотрудники: Сохранить правку с _revision; конфликт 409</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../executors/edit.php">executors/edit.php</a></td></tr>
<tr><td><code>POST /executors/delete.php</code></td><td>Сотрудники: Перенести запись в архив, сохранить ID/документы/связи</td><td>Право архива соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../executors/delete.php">executors/delete.php</a></td></tr>
<tr><td><code>POST /contracts/create.php</code></td><td>Договоры: Сохранить новую запись/черновик</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../contracts/create.php">contracts/create.php</a></td></tr>
<tr><td><code>POST /contracts/edit.php</code></td><td>Договоры: Сохранить правку с _revision; конфликт 409</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../contracts/edit.php">contracts/edit.php</a></td></tr>
<tr><td><code>POST /contracts/delete.php</code></td><td>Договоры: Перенести запись в архив, сохранить ID/документы/связи</td><td>Право архива соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../contracts/delete.php">contracts/delete.php</a></td></tr>
<tr><td><code>POST /bank_guarantees/create.php</code></td><td>Банковские гарантии: Сохранить новую запись/черновик</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../bank_guarantees/create.php">bank_guarantees/create.php</a></td></tr>
<tr><td><code>POST /bank_guarantees/edit.php</code></td><td>Банковские гарантии: Сохранить правку с _revision; конфликт 409</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../bank_guarantees/edit.php">bank_guarantees/edit.php</a></td></tr>
<tr><td><code>POST /bank_guarantees/delete.php</code></td><td>Банковские гарантии: Перенести запись в архив, сохранить ID/документы/связи</td><td>Право архива соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../bank_guarantees/delete.php">bank_guarantees/delete.php</a></td></tr>
<tr><td><code>POST /commercial_offers/create.php</code></td><td>Коммерческие предложения: Сохранить новую запись/черновик</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../commercial_offers/create.php">commercial_offers/create.php</a></td></tr>
<tr><td><code>POST /commercial_offers/edit.php</code></td><td>Коммерческие предложения: Сохранить правку с _revision; конфликт 409</td><td>Право изменения соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../commercial_offers/edit.php">commercial_offers/edit.php</a></td></tr>
<tr><td><code>POST /commercial_offers/delete.php</code></td><td>Коммерческие предложения: Перенести запись в архив, сохранить ID/документы/связи</td><td>Право архива соответствующего раздела; CSRF; режим «Только чтение» запрещает</td><td><a href="../commercial_offers/delete.php">commercial_offers/delete.php</a></td></tr>
<tr><td><code>POST /users/add.php</code></td><td>Сохранить учётную запись и права; не создавать профиль автоматически</td><td>Администратор с правом записи; CSRF</td><td><a href="../users/add.php">users/add.php</a></td></tr>
<tr><td><code>POST /users/edit.php</code></td><td>Сохранить учётную запись и права; не создавать профиль автоматически</td><td>Администратор с правом записи; CSRF</td><td><a href="../users/edit.php">users/edit.php</a></td></tr>
<tr><td><code>POST /</code></td><td>Войти по логину и паролю</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../index.php">index.php</a></td></tr>
<tr><td><code>POST /login.php</code></td><td>Совместимый обработчик входа</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../login.php">login.php</a></td></tr>
<tr><td><code>POST /logout.php</code></td><td>Завершить текущую сессию</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../logout.php">logout.php</a></td></tr>
<tr><td><code>POST /profile.php</code></td><td>Сменить собственный пароль, отозвать старые сессии</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../profile.php">profile.php</a></td></tr>
<tr><td><code>POST /archive.php</code></td><td>Восстановить запись из архива с тем же ID</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../archive.php">archive.php</a></td></tr>
<tr><td><code>POST /history.php</code></td><td>Восстановить допустимую историческую версию как новую revision</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../history.php">history.php</a></td></tr>
<tr><td><code>POST /users/toggle.php</code></td><td>Активировать/заморозить доступ</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../users/toggle.php">users/toggle.php</a></td></tr>
<tr><td><code>POST /users/delete.php</code></td><td>Удалить учётную запись; профиль сотрудника сохранить</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../users/delete.php">users/delete.php</a></td></tr>
<tr><td><code>POST /sync_executors.php</code></td><td>Совместимый POST: переход 303 к users/add.php; новых аккаунтов не создаёт</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../sync_executors.php">sync_executors.php</a></td></tr>
<tr><td><code>POST /settings.php</code></td><td>Действия вкладок настроек</td><td>Сессия/право действия/CSRF; вход — публичный, демонстрация запрещает изменения</td><td><a href="../settings.php">settings.php</a></td></tr>
</tbody>
</table>

## 🌐 JSON обработчики

<table width="100%">
<thead><tr><th align="left" width="230">Метод / адрес</th><th align="left" width="390">Результат</th><th align="left" width="150">Доступ</th><th align="left" width="230">Исходник</th></tr></thead>
<tbody>
<tr><td><code>GET /tenders/search_customers.php</code></td><td>Поиск организаций для формы тендера</td><td>Сессия и право раздела; health — общий служебный статус</td><td><a href="../tenders/search_customers.php">tenders/search_customers.php</a></td></tr>
<tr><td><code>GET /tenders/search_platforms.php</code></td><td>Поиск активной торговой площадки</td><td>Сессия и право раздела; health — общий служебный статус</td><td><a href="../tenders/search_platforms.php">tenders/search_platforms.php</a></td></tr>
<tr><td><code>GET /contracts/customer_search.php</code></td><td>Поиск заказчика договора</td><td>Сессия и право раздела; health — общий служебный статус</td><td><a href="../contracts/customer_search.php">contracts/customer_search.php</a></td></tr>
<tr><td><code>GET /bank_guarantees/customer_search.php</code></td><td>Поиск заказчика/тендера гарантии</td><td>Сессия и право раздела; health — общий служебный статус</td><td><a href="../bank_guarantees/customer_search.php">bank_guarantees/customer_search.php</a></td></tr>
<tr><td><code>GET /commercial_offers/customer_search.php</code></td><td>Поиск заказчика предложения</td><td>Сессия и право раздела; health — общий служебный статус</td><td><a href="../commercial_offers/customer_search.php">commercial_offers/customer_search.php</a></td></tr>
<tr><td><code>GET /settings/check_orphaned_files.php</code></td><td>Диагностика файлов, не связанных с текущими и историческими записями</td><td>Сессия и право раздела; health — общий служебный статус</td><td><a href="../settings/check_orphaned_files.php">settings/check_orphaned_files.php</a></td></tr>
<tr><td><code>GET /health.php</code></td><td>Минимальный общий статус работоспособности, без секретов</td><td>Сессия и право раздела; health — общий служебный статус</td><td><a href="../health.php">health.php</a></td></tr>
<tr><td><code>POST /settings/dict_handler.php</code></td><td>JSON add/update/toggle/delete для пяти разрешённых справочников</td><td>Администратор; CSRF; режим «Только чтение» запрещает</td><td><a href="../settings/dict_handler.php">settings/dict_handler.php</a></td></tr>
<tr><td><code>POST /settings/clean_orphaned_files.php</code></td><td>Очистка подтверждённых ненужных файлов; повторная серверная проверка</td><td>Администратор; CSRF; режим «Только чтение» запрещает</td><td><a href="../settings/clean_orphaned_files.php">settings/clean_orphaned_files.php</a></td></tr>
</tbody>
</table>

## 🌐 Файлы и служебные ответы

<table width="100%">
<thead><tr><th align="left" width="230">Метод / адрес</th><th align="left" width="390">Результат</th><th align="left" width="150">Доступ</th><th align="left" width="230">Исходник</th></tr></thead>
<tbody>
<tr><td><code>GET/HEAD /download.php</code></td><td>Скачать текущий либо точно связанный исторический документ</td><td>Чтение раздела + принадлежность записи/событию</td><td><a href="../download.php">download.php</a></td></tr>
<tr><td><code>GET/HEAD /download_backup.php</code></td><td>Скачать приватную SQL-копию</td><td>Администратор</td><td><a href="../download_backup.php">download_backup.php</a></td></tr>
<tr><td><code>GET/HEAD /favicon.php</code></td><td>Получить разрешённую иконку сайта</td><td>Публично</td><td><a href="../favicon.php">favicon.php</a></td></tr>
</tbody>
</table>

## 🌐 Установка и совместимость

<table width="100%">
<thead><tr><th align="left" width="230">Метод / адрес</th><th align="left" width="390">Результат</th><th align="left" width="150">Доступ</th><th align="left" width="230">Исходник</th></tr></thead>
<tbody>
<tr><td><code>GET/POST /install.php</code></td><td>Шестишаговый браузерный мастер новой пустой установки</td><td>До завершения установки; после успеха 410</td><td><a href="../install.php">install.php</a></td></tr>
<tr><td><code>WEB /setup.php</code></td><td>Устаревшая установка: через веб недоступна</td><td>Установка из командной строки — bin/install.php</td><td><a href="../setup.php">setup.php</a></td></tr>
<tr><td><code>WEB /fix-permissions.php</code></td><td>Устаревшая утилита: через веб недоступна</td><td>Администратор сервера настраивает права отдельно</td><td><a href="../fix-permissions.php">fix-permissions.php</a></td></tr>
</tbody>
</table>


<details>
<summary><strong>🌐 Все PHP-файлы: веб-обработчики, общие компоненты и инструменты</strong></summary>

<table width="100%"><thead><tr><th align="left" width="330">Файл</th><th align="left" width="670">Классификация</th></tr></thead><tbody>
<tr><td><a href="../app/accounts.php">app/accounts.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/attribution.php">app/attribution.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/audit.php">app/audit.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/bootstrap.php">app/bootstrap.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/business_helpers.php">app/business_helpers.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/business_mutations.php">app/business_mutations.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/business_ui.php">app/business_ui.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/business_workflow.php">app/business_workflow.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/dashboard.php">app/dashboard.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/demo_seed.php">app/demo_seed.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/install_storage.php">app/install_storage.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/installer.php">app/installer.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/installer_view.php">app/installer_view.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/maintenance.php">app/maintenance.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/security.php">app/security.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/settings_services.php">app/settings_services.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/ui_helpers.php">app/ui_helpers.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../app/view_helpers.php">app/view_helpers.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../archive.php">archive.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bank_guarantees/card.php">bank_guarantees/card.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bank_guarantees/card_print.php">bank_guarantees/card_print.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bank_guarantees/config.php">bank_guarantees/config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../bank_guarantees/create.php">bank_guarantees/create.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bank_guarantees/customer_search.php">bank_guarantees/customer_search.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bank_guarantees/delete.php">bank_guarantees/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bank_guarantees/edit.php">bank_guarantees/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bank_guarantees/index.php">bank_guarantees/index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../bin/install.php">bin/install.php</a></td><td>Командная строка</td></tr>
<tr><td><a href="../bin/migrate.php">bin/migrate.php</a></td><td>Командная строка</td></tr>
<tr><td><a href="../commercial_offers/card.php">commercial_offers/card.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../commercial_offers/card_print.php">commercial_offers/card_print.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../commercial_offers/config.php">commercial_offers/config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../commercial_offers/create.php">commercial_offers/create.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../commercial_offers/customer_search.php">commercial_offers/customer_search.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../commercial_offers/delete.php">commercial_offers/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../commercial_offers/edit.php">commercial_offers/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../commercial_offers/index.php">commercial_offers/index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../config.php">config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../contracts/card.php">contracts/card.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../contracts/card_print.php">contracts/card_print.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../contracts/config.php">contracts/config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../contracts/create.php">contracts/create.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../contracts/customer_search.php">contracts/customer_search.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../contracts/delete.php">contracts/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../contracts/edit.php">contracts/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../contracts/index.php">contracts/index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../customers/card.php">customers/card.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../customers/card_print.php">customers/card_print.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../customers/config.php">customers/config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../customers/create.php">customers/create.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../customers/delete.php">customers/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../customers/edit.php">customers/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../customers/index.php">customers/index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../database/migrations/20261031_workflow.php">database/migrations/20261031_workflow.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../deploy/router.php">deploy/router.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../download.php">download.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../download_backup.php">download_backup.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../executors/card.php">executors/card.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../executors/card_print.php">executors/card_print.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../executors/config.php">executors/config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../executors/create.php">executors/create.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../executors/delete.php">executors/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../executors/edit.php">executors/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../executors/index.php">executors/index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../favicon.php">favicon.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../fix-permissions.php">fix-permissions.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../footer.php">footer.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../header.php">header.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../health.php">health.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../history.php">history.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../index.php">index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../install.php">install.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../instruction.php">instruction.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../login.php">login.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../logout.php">logout.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../pagination.php">pagination.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../profile.php">profile.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../responsible_persons/card.php">responsible_persons/card.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../responsible_persons/card_print.php">responsible_persons/card_print.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../responsible_persons/config.php">responsible_persons/config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../responsible_persons/create.php">responsible_persons/create.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../responsible_persons/delete.php">responsible_persons/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../responsible_persons/edit.php">responsible_persons/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../responsible_persons/index.php">responsible_persons/index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../settings.php">settings.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../settings/check_orphaned_files.php">settings/check_orphaned_files.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../settings/clean_orphaned_files.php">settings/clean_orphaned_files.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../settings/data_loader.php">settings/data_loader.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/dict_handler.php">settings/dict_handler.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../settings/handlers.php">settings/handlers.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_backup.php">settings/tab_backup.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_dictionaries.php">settings/tab_dictionaries.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_history.php">settings/tab_history.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_permissions.php">settings/tab_permissions.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_platform.php">settings/tab_platform.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_seo.php">settings/tab_seo.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_support.php">settings/tab_support.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_templates.php">settings/tab_templates.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../settings/tab_users.php">settings/tab_users.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../setup.php">setup.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../sync_executors.php">sync_executors.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/card.php">tenders/card.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/card_print.php">tenders/card_print.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/config.php">tenders/config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../tenders/create.php">tenders/create.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/delete.php">tenders/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/edit.php">tenders/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/index.php">tenders/index.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/search_customers.php">tenders/search_customers.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tenders/search_platforms.php">tenders/search_platforms.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../tests/business_validation.php">tests/business_validation.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/business_workflow.php">tests/business_workflow.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/dashboard_state.php">tests/dashboard_state.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/db.php">tests/db.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/foundation_security.php">tests/foundation_security.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/foundation_transactions.php">tests/foundation_transactions.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/installer-db.php">tests/installer-db.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/installer-router.php">tests/installer-router.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/installer.php">tests/installer.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/pagination.php">tests/pagination.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/public-demo.php">tests/public-demo.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/qa-environment.php">tests/qa-environment.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/qa_guard.php">tests/qa_guard.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/restore.php">tests/restore.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/security_helpers.php">tests/security_helpers.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/seed.php">tests/seed.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/seo-visual-fixture.php">tests/seo-visual-fixture.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../tests/ui_assets.php">tests/ui_assets.php</a></td><td>Проверочный сценарий</td></tr>
<tr><td><a href="../theme_config.php">theme_config.php</a></td><td>Подключаемый компонент</td></tr>
<tr><td><a href="../users/add.php">users/add.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../users/delete.php">users/delete.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../users/edit.php">users/edit.php</a></td><td>HTTP-обработчик</td></tr>
<tr><td><a href="../users/toggle.php">users/toggle.php</a></td><td>HTTP-обработчик</td></tr>
</tbody></table>

</details>

В `settings.php` разрешены только восемь ключей вкладок. `tab=support`, массив или неизвестное значение возвращают безопасную вкладку пользователей; файл `tab_support.php` не является доступным экраном. Файлы `app/*`, `settings/tab_*`, loaders/handlers и module `config.php` — внутренние include, не прямые маршруты. Новая установка добавляет отдельный мастер; его состояние проверяется отдельно.

[Карта интерфейса](UI_MAP.md) · [К README](../README.md#backend)
