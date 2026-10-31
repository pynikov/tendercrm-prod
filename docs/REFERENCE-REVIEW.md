# 📖 Разбор образца оформления

Локальная копия ветки `main` PropuskCRM 1.4.2 изучена без изменений (коммит `543353b462521ea7b2b05e8d69527a523c5a9f97`) и использована как образец структуры. Перенесены принципы: связное вступление, самостоятельные разделы, таблицы на всю доступную ширину и раскрываемые блоки для полных каталогов, отдельные схемы платформы/сервера/дерева/технологий/ER, реестры экранов и маршрутов, возврат к меню.

Не перенесены: шесть ролей, модель независимых компаний в одной установке, КПП, пропуска, уведомления, Bootstrap, количества таблиц/файлов, учётные записи и данные компаний образца. Общий пароль публичного режима просмотра намеренно одинаков в двух продуктах; три учётные записи TenderCRM созданы отдельно. Собственная учебная установка получает другие случайные пароли. В TenderCRM другое назначение, три роли, семь реестров, шестнадцать таблиц и отсутствуют внешние бизнес-интеграции. Подробности БД образца служат примером формата каталога, а не источником схемы TenderCRM.

<table width="100%">
<thead><tr><th align="left" width="250">Файл образца</th><th align="left" width="450">Разделы / тип материала</th><th align="left" width="300">SHA256</th></tr></thead>
<tbody>
<tr><td>README.md</td><td>Разделы / 📌 Описание приложения / 🔑 Демонстрация и доступы / Учебные данные в собственной установке / 🛠️ Установка / Установка через браузер на обычный хостинг / Где хранить файлы / 💻 Основные экраны / 🧭 Архитектура комплекса / 📂 Структура проекта / 🌐 Публичная часть / 👥 Кабинеты компаний и пользователей / 🔐 Административный раздел / 🔧 Серверная часть / 🧰 Технологии разработки / 💾 ER-диаграмма проекта / 🕘 История изменений</td><td><code>0aa8f60720146977b7f048eaa29dc0b11dea64314bde14283abd8a457a49b69e</code></td></tr>
<tr><td>docs/assets/readme-er.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>84e21b95a21c2ed383434137d2ce2dca19907772f4669a60f4ed27d989169eac</code></td></tr>
<tr><td>docs/assets/readme-platform-architecture.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>b451a7e0d88e1fce8025f8b53319f7be0aeff6664fc99407b631f0c2a3c8182c</code></td></tr>
<tr><td>docs/assets/readme-server-architecture.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>57c642e7ba7d4c755024f5b114356f20dc46d9a929d5914a17c15d4ff4bf660f</code></td></tr>
<tr><td>docs/assets/readme-structure.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>104b6f889f67f1afdc8af8011d59824c18e0e25c3ad590158c5d2d5aa2659d59</code></td></tr>
<tr><td>docs/assets/readme-technologies.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>8c6e456848354d1ac588d9cdd3912a689033fc4d468f25f027ce3d64b102641f</code></td></tr>
<tr><td>docs/assets/technology-logos/apache.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>843d8cb7cf9a54eb70e09669d2fadf0b1b59419f92526e94b4359d9366b40ece</code></td></tr>
<tr><td>docs/assets/technology-logos/bootstrap.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>016c324b3743e9be8dc2ca3a89bb5bd169d417f4f29fe5e731b16644abeb12cf</code></td></tr>
<tr><td>docs/assets/technology-logos/css3.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>36b7d94b657d571d3f94042acbf6a4c86a5301a222f83f4b4583ad2acf6e297d</code></td></tr>
<tr><td>docs/assets/technology-logos/git.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>717a57ea97bf7e86de721dab3e68afac66332a10676d5c9abce4ae6a5a9c9983</code></td></tr>
<tr><td>docs/assets/technology-logos/github.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>45262793de6292206a895ed63593cdb1eaed82074173f7f4b5bdb3e427ca805a</code></td></tr>
<tr><td>docs/assets/technology-logos/githubactions.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>3a2524052ccf301d1a239f20cfef98d655e060c51cc29c5e94c867913899a47e</code></td></tr>
<tr><td>docs/assets/technology-logos/html5.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>34826e5b3315daadf4fa15f723a3c1d5ba4a89277bfd94e22ac4d7d3d54338c5</code></td></tr>
<tr><td>docs/assets/technology-logos/javascript.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>0656ff65fc8eeacda5c78d7f9ffe91ec1eb919db64f56e0b7dcd460af4bbd36c</code></td></tr>
<tr><td>docs/assets/technology-logos/LICENSE</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>121194741d4a915b9f5890fdd6dd95121f9b1f816517c792358d72d7c838d664</code></td></tr>
<tr><td>docs/assets/technology-logos/linux.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>cf50ae4a263c6142963fad3561f7cb0311d0d41cc6189eadfb34f81a8a36acb0</code></td></tr>
<tr><td>docs/assets/technology-logos/mysql.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>f73fa5d6b9da33fbf540ff96f5360c24b6d29d883ecfe6fcaecf89a8d3456067</code></td></tr>
<tr><td>docs/assets/technology-logos/nginx.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>a28c7002fda6748bb018fa5f89ba3d38c622db720d65aa88668208a3cc839900</code></td></tr>
<tr><td>docs/assets/technology-logos/nodejs.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>3218687c5ea24a4d4c0a33dc5c287da38c33a72dcfe9382469d7ce4e0bf661fb</code></td></tr>
<tr><td>docs/assets/technology-logos/php.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>e111a2310eea247e8091065ed748e21886582a3e44d8dc2c2bbf3b413b1d88be</code></td></tr>
<tr><td>docs/assets/technology-logos/python.svg</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>71493b4a732f0532b3a03a7a95da3ee11a65766367c8303b901ffbe7bf91a3a2</code></td></tr>
<tr><td>docs/assets/technology-logos/исходного дерева.json</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>db3a5f51a2d054478cd88ee9ced9e5060c75c16fe1ebd41195a8203ca8bb6cc7</code></td></tr>
<tr><td>docs/ATTRIBUTION.md</td><td>Обязательная атрибуция и целостность сборки / Как проверяется / Восстановление / Граница технической защиты / Регрессия</td><td><code>7e0e6bbd890d37f620a8ef445c33fde2290fef7ccc0f2b9372a09b38d0d2191c</code></td></tr>
<tr><td>docs/BRANDING.md</td><td>Оформление Пропуск.CRM</td><td><code>b6a06a0e103d271dac4acf3a80466cd43cfdf6ace041ec7bfd5412db9fa05d6d</code></td></tr>
<tr><td>docs/DATABASE.md</td><td>База данных Пропуск.CRM 1.4.2</td><td><code>ea7e48f4337f77d79bb3ddbbef9c1a4c51f9662b031aabcc7a33a23c45d1eb53</code></td></tr>
<tr><td>docs/DEMO.md</td><td>Публичная демонстрация / Состав и роли / Создание / Реальный запрет изменений</td><td><code>813275d871f5c351f46f755a6a2fe485ea57c19f613a3fce20eb4c7424c8e87b</code></td></tr>
<tr><td>docs/DOCUMENT_REGISTER.json</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>863863a7797a00e4920028c3c4bd12e3e573f890c98d3fdf41c74d2f7645b9ff</code></td></tr>
<tr><td>docs/INDEX.md</td><td>Документация Пропуск.CRM</td><td><code>48235487afcfce88a1e2f6da4e446250276ea9dc58d773637ceb601e812b2c4a</code></td></tr>
<tr><td>docs/INSTALL.md</td><td>Установка Пропуск.CRM 1.4.2 / 1. Код и сервер / 2. Пустая БД и внешний environment-файл / 3. CLI-установка / 4. После установки / 5. Эксплуатация</td><td><code>d0532b4c5d3e75c4124dd910a5866919a0f125c76d90b78a32294d484bc5b148</code></td></tr>
<tr><td>docs/RELEASE-1.4.1.md</td><td>Пропуск.CRM 1.4.1 / Основные изменения / Установка / Требования</td><td><code>22cb9ec330c8c2fc7f3714ec02e0840954e3b92f4e632830195353a91b798947</code></td></tr>
<tr><td>docs/RELEASE-1.4.2.md</td><td>Пропуск.CRM 1.4.2 / Основные изменения / Установка / Требования</td><td><code>f457d036f355f7fdc06959bbb23e17d1757c06500e7259cec61d80f3cc27e065</code></td></tr>
<tr><td>docs/REPOSITORY_INVENTORY.json</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>42e92d29cde154a19b7f4d678b6fdf9a8fca7a53417afc443cd9b3692ecdd17d</code></td></tr>
<tr><td>docs/ROUTES.md</td><td>Все HTTP-маршруты Пропуск.CRM 1.4.2 / GET · 31 маршрутов / POST · 27 маршрутов / Дополнительные точки входа</td><td><code>0c76ca5b07146fcee554718d23c89172abebab3b21a050fa132845a356e4fd7b</code></td></tr>
<tr><td>docs/SCREENSHOTS.md</td><td>Скриншоты Пропуск.CRM / Установщик 1.4.2</td><td><code>a647c6c2f6e94579a9ab2877eb13999524a65c8cd945e51ed7fce90cc6243f73</code></td></tr>
<tr><td>docs/SHA256SUMS.txt</td><td>Графика, исходный материал и реестр контрольных сумм</td><td><code>6d3113b7a22c0f67681da6f68bb36426eea372ebdfd3dffae153e43b17b73a8a</code></td></tr>
<tr><td>docs/UI_MAP.md</td><td>Карта интерфейса Пропуск.CRM 1.4.2 / Вход и дашборд / Заявки / Согласование / Пропуска / Работа КПП / Журналы / Журнал ошибок / Уведомления / Получение вложений / Администрирование / Установка и руководства / Все представления</td><td><code>dd07fda9bb3fa92b9f69160d8b803bfdaf453cae1e6d706099aa600acc2f4d76</code></td></tr>
</tbody>
</table>

Статические признаки не заменяют реальный просмотр будущего README на GitHub.

[Полная матрица 113 пунктов](CHECKLIST.md) · [Индекс](INDEX.md)

## 📖 Что означает описание файла

Образец различает три вида текста: русское пояснение назначения в README/документации, заголовок последнего коммита рядом с файлом в GitHub и комментарий внутри исходного кода. Чек-лист требует понятных описаний каталогов, модулей, обработчиков и сценариев; он не требует переписывать комментарии каждого программного файла. Названия коммитов — история изменений, а не встроенная документация компонента.

В TenderCRM пояснения даны на русском, а пути, функции, SQL-поля, параметры команд и контрольные суммы сохранены точно. Подписанные программные файлы ради перевода не изменяются. Полный перечень файлов дополняется тематическим [каталогом компонентов](SCRIPTS.md) и [рабочим руководством](WORKFLOWS.md): количество строк реестра само по себе не подтверждает качество объяснений или проверку всех функций.
