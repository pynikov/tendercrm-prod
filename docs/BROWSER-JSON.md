# JSON для браузерного интерфейса

Это внутренние обработчики форм TenderCRM, а не публичный REST/Mobile API или обещание стабильного SDK. Запрос использует текущую сессию и право раздела. Для изменяющего JSON нужен `X-CSRF-Token` с токеном сессии. Внешнего API ЕИС нет.

<table width="100%"><thead><tr><th align="left">Метод / обработчик</th><th align="left">Вход</th><th align="left">Успешный ответ</th></tr></thead><tbody>
<tr><td><a href="../tenders/search_customers.php">GET tenders/search_customers.php</a></td><td>q: строка 2–100 символов, поиск по ИНН/названию; только неархивные.</td><td>Массив максимум 20 объектов: id, inn, name.</td></tr>
<tr><td><a href="../tenders/search_platforms.php">GET tenders/search_platforms.php</a></td><td>q: строка 2–100 символов; только активные площадки.</td><td>Массив максимум 20: id, name.</td></tr>
<tr><td><a href="../contracts/customer_search.php">GET contracts/customer_search.php</a></td><td>query: строка 2–100 символов, поиск заказчика.</td><td>Массив максимум 20: id, inn, polnoe_naimenovanie.</td></tr>
<tr><td><a href="../commercial_offers/customer_search.php">GET commercial_offers/customer_search.php</a></td><td>query: строка 2–100 символов, поиск заказчика.</td><td>Массив максимум 20: id, inn, polnoe_naimenovanie.</td></tr>
<tr><td><a href="../bank_guarantees/customer_search.php">GET bank_guarantees/customer_search.php</a></td><td>query: строка 2–100; type=customer либо tender; для tender нужен положительный customer_id.</td><td>Заказчики: id/inn/polnoe_naimenovanie; тендеры: id/nomer_procedury, только выбранного заказчика.</td></tr>
<tr><td><a href="../settings/check_orphaned_files.php">GET settings/check_orphaned_files.php</a></td><td>Администратор, диагностический запрос без удаления.</td><td>success, orphanedFiles, totalFiles, usedFiles. Сканирование учитывает текущие и исторические ссылки.</td></tr>
<tr><td><a href="../settings/clean_orphaned_files.php">POST settings/clean_orphaned_files.php</a></td><td>JSON files: массив путей, максимум 1000; администратор с записью, CSRF.</td><td>success, deleted, errors. Принадлежность, возраст и ссылки повторно проверяются; режимы чтения и демонстрации запрещает.</td></tr>
<tr><td><a href="../settings/dict_handler.php">POST settings/dict_handler.php</a></td><td>JSON action=add/update/toggle/delete, table из пяти whitelist-справочников; id/name/sort_order/is_active и терминальный признак по операции.</td><td>JSON success либо error; созданный ID и данные по операции. Невалидная таблица/операция 400, поля 422, конфликт 409.</td></tr>
<tr><td><a href="../health.php">GET/HEAD health.php</a></td><td>Общий служебный контроль без сессии и раскрытия конфигурации.</td><td>status=ok либо unavailable; HTTP200/503. HEAD не содержит тела.</td></tr>
</tbody></table>

Короткий поисковый запрос возвращает пустой массив. Массив вместо scalar или превышение длины отклоняются 400. На ошибках авторизации/инфраструктуры клиент должен обрабатывать HTTP-статус и тип ответа, а не считать любой ответ массивом JSON. Внутренний limit20 подсказок отличается от пагинации основных реестров 10/25.

[Полные HTTP-действия](ROUTES.md) · [Сервер](BACKEND.md) · [Индекс](INDEX.md)
