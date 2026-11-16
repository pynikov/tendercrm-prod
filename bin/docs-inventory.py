#!/usr/bin/env python3
"""Rebuild the public source-tree documentation inventory. No network or database access."""
import argparse,datetime,hashlib,json,subprocess,re,importlib.util
from pathlib import Path
from html import escape, unescape
from urllib.parse import quote, unquote
import math

def git_identity(root, public_files):
    """Name HEAD only when every public path and raw byte equals that commit."""
    branch=None
    def git(*args, input=None):
        return subprocess.run(['git',*args],cwd=root,input=input,capture_output=True,check=True,timeout=30).stdout
    try:
        if Path(git('rev-parse','--show-toplevel').decode().strip()).resolve()!=root.resolve():return None,None
        branch=git('branch','--show-current').decode().strip() or None
        commit=git('rev-parse','HEAD').decode().strip()
        names=set(git('ls-tree','-r','--name-only','-z','HEAD').decode('utf-8').split('\0'))-{''}
        if names!=set(public_files):return branch,None
        output=git('cat-file','--batch',input=''.join('HEAD:'+name+'\n' for name in public_files).encode('utf-8'))
        offset=0
        for name,data in public_files.items():
            end=output.index(b'\n',offset);header=output[offset:end].split()
            if len(header)!=3 or header[1]!=b'blob':return branch,None
            size=int(header[2]);offset=end+1
            if output[offset:offset+size]!=data:return branch,None
            offset+=size
            if output[offset:offset+1]!=b'\n':return branch,None
            offset+=1
        return (branch,commit) if offset==len(output) else (branch,None)
    except (OSError,ValueError,subprocess.CalledProcessError,subprocess.TimeoutExpired):return branch,None


MODULE_LABELS={'tenders':'Тендеры','customers':'Заказчики','executors':'Сотрудники','responsible_persons':'Ответственные заказчиков','contracts':'Договоры','bank_guarantees':'Банковские гарантии','commercial_offers':'Коммерческие предложения'}

def pairs(value):
    return dict(line.split('|',1) for line in value.strip().splitlines())

DIRECTORIES=pairs('''
.|Корневые страницы, общая настройка, установка и документы выпуска.
.github|Автоматические проверки репозитория на GitHub.
.github/workflows|Сценарии CI: PHP, базы данных, браузер, документация и сборка.
app|Общие компоненты приложения: доступ, данные, история, установка и представление.
assets|Локальные стили и браузерные сценарии приложения.
assets/docs|Векторные схемы и фирменный знак для документации.
assets/docs/technology-logos|Оригинальные логотипы технологий, лицензия и источники.
bin|Инструменты установки, миграции, инвентаризации и сборки выпуска.
database|Начальная структура базы данных без рабочих записей.
database/migrations|Контролируемое обновление структуры существующей базы.
deploy|Примеры веб-сервера, PHP-FPM и эксплуатационного монитора.
docs|Руководства пользователя и сопровождающего, каталоги файлов и устройства приложения.
resources|Открытый ключ и данные проверки подписи приложения.
screenshots|Снимки реального интерфейса, сгруппированные по версии.
settings|Содержимое восьми вкладок настроек и их обработчики.
tests|Проверки безопасности, бизнес-правил, установки, интерфейса и выпуска.
tests/e2e|Браузерные проверки HTTP-операций на изолированном стенде.
themes|Два варианта оформления рабочих страниц.
themes/default|Классическая тема: стили общих страниц и отдельных реестров.
themes/minimal|Минимальная тема: стили общих страниц и отдельных реестров.
users|Формы и операции управления учётными записями.
''')
for key,label in MODULE_LABELS.items():DIRECTORIES[key]=f'Раздел «{label}»: реестр, формы, карточка, печать и архивирование.'

ROOT_PURPOSES=pairs('''
help.html|Публичное пользовательское руководство с содержанием и поиском.
assets/help.css|Общее адаптивное оформление публичного руководства CRM.
assets/help.js|Поиск по разделам и навигация публичного руководства CRM.
.env.example|Шаблон переменных окружения без действующих паролей и подключений.
.gitattributes|Правила Git для языков, окончаний строк и сохранения подписанных байтов.
.gitignore|Исключает секреты, рабочие данные, зависимости и результаты проверок из Git.
.htaccess|Правила Apache: маршруты и запрет прямого доступа к служебным файлам.
.user.ini|Локальные параметры PHP для каталогов приложения на совместимом хостинге.
LICENSE|Полный текст лицензии на использование и распространение исходников.
NOTICE|Авторство WDSR и обязательные уведомления при распространении.
VERSION|Точная версия продукта, используемая сборщиком выпуска.
README.md|Обзор продукта, ссылки на установку, разделы, схемы и галерею экранов.
SECURITY.md|Поддерживаемые версии и порядок сообщения об уязвимости.
CHANGELOG.md|Изменения продукта по выпускам.
INSTALL.html|Самостоятельная пошаговая инструкция для готового архива хостинга.
help.html|Открытая пользовательская справка, если включена в состав выпуска.
THIRD_PARTY_NOTICES.md|Уведомления и лицензии включённых сторонних компонентов.
robots.txt|Правила индексации служебного приложения поисковыми роботами.
sitemap.xml|Публичные адреса, перечисленные для поисковых систем.
favicon.png|Стандартный значок сайта, используемый без загруженного брендинга.
package.json|Команды разработки и тестирования, а также версии npm-зависимостей.
package-lock.json|Точные версии npm-зависимостей для воспроизводимой установки тестов.
playwright.config.js|Настройка браузера, последовательного запуска и безопасности E2E-стенда.
ЛИЦЕНЗИЯ.md|Русское пояснение условий использования и сохранения авторства.
ОПИСАНИЕ.md|Краткое русское описание назначения и состава системы.
RELEASE-MANIFEST.json|Состав исходного выпуска и контрольные суммы SHA-256 файлов.
index.php|Главная страница с показателями, сроками, историей и шестью месячными графиками.
install.php|Браузерный мастер новой пустой установки; после завершения закрывается.
config.php|Подключает общий запуск приложения и внешнюю конфигурацию.
archive.php|Просмотр архивных записей и разрешённое возвращение из архива.
download.php|Выдаёт доступное пользователю вложение по безопасной ссылке.
download_backup.php|Выдаёт SQL-копию только при разрешённом административном доступе.
favicon.php|Возвращает разрешённый значок сайта из приватного хранилища.
footer.php|Общий низ страницы, подключение сценариев и обязательное авторство.
header.php|Общая шапка, навигация, оформление и контекст текущего раздела.
health.php|Минимальный безопасный ответ для разрешённой проверки работоспособности.
history.php|Сравнение изменений и восстановление разрешённой исторической версии записи.
instruction.php|Пользовательское руководство внутри рабочего пространства.
login.php|Совместимый адрес входа и форма авторизации с ограничением попыток.
logout.php|Выход с завершением сессии по подтверждённому POST-запросу.
pagination.php|Общая пагинация: 10 или 25 записей, параметры списка и границы страниц.
profile.php|Собственный аккаунт и смена пароля с проверкой текущего секрета.
settings.php|Общий контейнер восьми административных вкладок настроек.
setup.php|Закрытый совместимый адрес старого установщика, не запускающий настройку БД.
fix-permissions.php|Закрытый старый служебный адрес, не меняющий права сервера.
sync_executors.php|Совместимый переход к явному созданию аккаунта без массовой синхронизации.
theme_config.php|Загрузка доступных тем и выбор активного оформления.
''')
OTHER_PURPOSES=pairs('''
.github/workflows/ci.yml|Пять сочетаний PHP и MySQL/MariaDB: чистая установка, проверки и браузерные сценарии.
.github/workflows/documentation.yml|Проверка ссылок, каталогов, Nginx, подписи и воспроизводимости архивов.
bin/build-release.py|Собирает отдельные source/hosting ZIP, проверяет подпись, состав и SHA-256.
bin/docs-inventory.py|Создаёт точные каталоги файлов и папок, русские описания и схему структуры.
bin/install.php|Командная установка пустой базы через общий механизм браузерного мастера.
bin/migrate.php|Проверка и применение обновлений схемы с аудитом данных и повторным запуском.
database/schema.sql|Начальная схема 16 таблиц, индексов и связей; рабочих записей не содержит.
database/migrations/20261031_workflow.php|Миграция версий записей, истории, архива, прав и связей рабочих сделок.
deploy/nginx.conf.example|Пример разрешённых маршрутов Nginx и закрытых внутренних каталогов.
deploy/php-fpm.conf.example|Пример PHP-FPM: внешняя конфигурация, лимиты загрузки и журнал ошибок.
deploy/router.php|Локальный роутер PHP для разработки с закрытием приватных путей.
deploy/attribution-prepend.php.example|Пример доверенного серверного запуска проверки подписи до приложения.
deploy/monitor.py|Проверяет HTTPS, службы, диск, ошибки и свежесть копии; пишет локальный результат.
deploy/monitor-config.example.json|Шаблон параметров локального эксплуатационного монитора.
deploy/tendercrm-monitor.service|Пример службы systemd для одного запуска монитора.
deploy/tendercrm-monitor.timer|Пример таймера systemd, периодически запускающего монитор.
resources/attribution-public.pem|Открытый RSA-ключ; не даёт возможности подписать изменённое приложение.
resources/attribution.json|Подписанный перечень защищённых файлов и данных авторства.
resources/attribution.sig|RSA-подпись перечня защищённых файлов.
resources/attribution.template.json|Исходный шаблон перечня авторства для подготовки владельцем нового выпуска.
assets/app.css|Общие размеры, таблицы, карточки, формы и навигация приложения.
assets/dashboard.css|Оформление показателей, сроков и графиков главной страницы.
assets/attribution.css|Вид обязательной подписи разработчика и экрана нарушения целостности.
assets/installer.css|Единое оформление шагов, форм и итогов браузерной установки.
assets/print.css|Предпросмотр и печать карточек с сохранением всех доступных полей.
assets/settings.css|Оформление вкладок, таблиц, форм и служебных состояний настроек.
assets/tendercrm-mark.svg|Фирменный знак на странице входа; точная копия векторного знака документации.
assets/docs/platform.svg|Схема ролей, рабочих разделов, операций и данных команды.
assets/docs/server.svg|Схема HTTPS, веб-сервера, PHP, БД, хранилища и сопровождения.
assets/docs/structure.svg|Графическая карта всех корневых каталогов с рекурсивными количествами.
assets/docs/technologies.svg|Панель 13 подлинных логотипов технологий в общих карточках.
assets/docs/er.svg|Основные связи девяти рабочих таблиц и перечень остальных семи.
assets/docs/tendercrm-mark.svg|Векторный знак продукта: молоток закупок и документ.
assets/docs/technology-logos/LICENSE|Лицензия MIT для включённых логотипов Devicon.
assets/docs/technology-logos/SOURCE.json|Проверяемые источники и SHA-256 оригинальных 13 логотипов.
settings/data_loader.php|Загружает данные вкладок, количества и независимые страницы списков настроек.
settings/handlers.php|Принимает разрешённые операции настроек с проверкой CSRF и прав.
settings/dict_handler.php|Добавляет, изменяет и удаляет элементы только разрешённых справочников.
settings/check_orphaned_files.php|Находит старые приватные файлы без текущих и исторических ссылок.
settings/clean_orphaned_files.php|Повторно проверяет выбранные кандидаты и безопасно удаляет только сироты.
settings/tab_users.php|Список аккаунтов с отдельными правами, состоянием и действиями администратора.
settings/tab_dictionaries.php|Таблицы пяти справочников и встроенные формы добавления и изменения.
settings/tab_history.php|Общий журнал аудита с фильтрами и переходами к истории записи.
settings/tab_platform.php|Название организации и загрузка значка рабочего пространства.
settings/tab_permissions.php|Состояние PHP и хранилища, проверка и очистка неиспользуемых файлов.
settings/tab_seo.php|Формы заголовков и описаний страниц с контролем доступных ключей.
settings/tab_templates.php|Выбор и предпросмотр тем оформления рабочего пространства.
settings/tab_backup.php|Создание и список SQL-копий, восстановление и проверка целостности файлов.
settings/tab_support.php|Сохранённый отключённый фрагмент прежней вкладки помощи; в меню не выводится.
users/add.php|Явное создание аккаунта и назначение отдельных прав администратором.
users/edit.php|Изменение аккаунта с проверкой версии, полей и последнего администратора.
users/delete.php|Удаление разрешённого аккаунта с защитой последнего администратора.
users/toggle.php|Изменение активности аккаунта с проверкой прав и допустимого состояния.
''')
DOC_PURPOSES=pairs('''
ATTRIBUTION.md|Авторство WDSR, подпись файлов и порядок подготовки изменённого выпуска.
BACKEND.md|Компоненты серверной обработки, транзакции и движение данных.
BRANDING.md|Правила знака продукта и источники графических материалов.
BROWSER-JSON.md|JSON-обработчики встроенных форм, их параметры, права доступа и ответы.
DATABASE.md|Назначение 16 таблиц и связи; переход к полному машинному каталогу схемы.
DEMO.md|Вымышленные данные демонстрации, публичные роли и запрет изменений.
DOCUMENTATION-VALIDATION.md|Порядок проверки ссылок, схем, изображений и каталогов при обновлении документации.
HOSTING-README.md|Самостоятельная инструкция README, помещаемая в корень архива хостинга.
INDEX.md|Навигация по полному комплекту документации проекта.
INSTALL.md|Пошаговая установка, требования хостинга и безопасное размещение хранилища.
OPERATIONS.md|Эксплуатация, резервирование, восстановление, обновление и мониторинг.
QUALITY-GATES.md|Обязательные границы проверок перед выпуском и условия их запуска.
RELEASE-0.4.0.md|Изменения, состав, требования и ссылки на установку выпуска 0.4.0.
REPOSITORY_INVENTORY.json|Файлы репозитория: пути, размеры, SHA-256 и прямые и рекурсивные количества.
ROUTES.md|Понятное описание доступных HTTP-маршрутов и проверок доступа.
ROUTE_CATALOG.json|Машинный каталог маршрутов, методов, PHP-файлов и их назначения.
SCHEMA_CATALOG.json|Полный каталог колонок, индексов, внешних ключей и ограничений БД.
SCREENSHOTS.md|Полная галерея экранов с ролями, состояниями и происхождением снимков.
SCRIPTS.md|Назначение внутренних PHP/JS-компонентов, тестов и вспомогательных инструментов.
SECURITY-ARCHITECTURE.md|Границы доверия, права, CSRF, сессии, загрузки и приватные документы.
STRUCTURE.md|Все каталоги, их назначение и прямые количества файлов и подкаталогов.
TECHNOLOGIES.md|Используемые технологии, зависимости, лицензии и точные ограничения совместимости.
TESTING.md|Подготовка изолированного стенда и команды запуска проверок.
UI_MAP.md|Карта пользовательских экранов, форм, карточек и действий.
UI_SCREENS.json|Машинный перечень физических экранов и дополнительных состояний интерфейса.
WORKFLOWS.md|Последовательные сценарии семи реестров, связей, документов, истории и настроек.
FILE_CATALOG.md|Полный русскоязычный каталог поставляемых файлов со ссылками и описаниями назначения.
FILE_CATALOG.json|Машинная версия полного каталога путей и русских описаний файлов.
''')

def component_purposes(root):
    source=(root/'docs/SCRIPTS.md').read_text(encoding='utf-8')
    result={}
    for path,body in re.findall(r'<tr><td[^>]*><a href="\.\./([^"]+)">.*?</td><td[^>]*>(.*?)</td></tr>',source,re.S):
        path=unquote(unescape(path))
        purpose=unescape(re.sub('<[^>]+>','',body)).strip().split('. ')[0].rstrip('.')+'.'
        if path.startswith(('app/','assets/','tests/')) and (root/path).is_file():result[path]=purpose
    return result

def directory_purpose(path):
    if path=='tools':return 'Инструменты контроля оформления и безопасной публикации.'
    if path=='docs/assets/menu':return 'Локальные кнопки единого меню разделов README.'
    if path=='docs/assets':return 'Локальные ресурсы документации.'
    if path=='docs/assets/wdsr':return 'Значки социальных ссылок, источники и лицензия CC0.'
    if path in DIRECTORIES:return DIRECTORIES[path]
    if path.startswith('screenshots/'):
        if path.endswith('/application/catalog'):return 'Дополнительные экраны форм, карточек и печати рабочей демонстрации.'
        if path.endswith('/application'):return 'Снимки реального рабочего пространства и реестров демонстрации.'
        if path.endswith('/installer'):return 'Снимки шести шагов мастера установки на широком и узком экране.'
        return 'Галерея интерфейса для версии '+path.split('/')[1]+'.'
    raise RuntimeError('Не описано назначение каталога: '+path)

def file_purpose(root,name,components):
    if name in {'docs/assets/technologies.svg','docs/assets/technologies-mobile.svg'}:return 'Локальная панель карточек технологий для соответствующей ширины экрана.'
    if name.startswith('docs/assets/menu/'):return 'Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.'
    additional={'.editorconfig': 'Единые кодировка, окончания строк и пробелы.',  '.github/workflows/publication.yml': 'Проверка всей доступной истории и публикуемых файлов на секреты.', '.github/workflows/repository-style.yml': 'Проверка ширины таблиц, ссылок и языка нового коммита.', 'tools/check_publication.py': 'Проверка Gitleaks с подтверждением публичных хешей вместо исключения каталогов.',  'tools/security_public_values.json': 'Проверенные открытые отпечатки и идентификаторы; данные авторизации отсутствуют.'}
    if name in additional:return additional[name]
    path=Path(name);parts=path.parts
    if name.startswith('docs/assets/wdsr/'):
        return 'Лицензия CC0 значков.' if name.endswith('.txt') else ('Источники значков социальных сетей.' if name.endswith('.json') else 'Значок социальной сети '+path.stem+'.')
    if name in ROOT_PURPOSES:return ROOT_PURPOSES[name]
    if name in OTHER_PURPOSES:return OTHER_PURPOSES[name]
    if name in components:return components[name]
    if parts[0]=='docs' and path.name in DOC_PURPOSES:return DOC_PURPOSES[path.name]
    if parts[0] in MODULE_LABELS:
        title=MODULE_LABELS[parts[0]]
        descriptions={'index.php':'реестр с фильтрами и серверными страницами до 25 записей.','create.php':'форма новой записи или черновика и проверка сохранения.','edit.php':'редактирование с сохранением введённых полей и контролем версии.','delete.php':'архивирование записи после проверки права и версии.','card.php':'полная карточка со связями, документами и доступными действиями.','card_print.php':'полный печатный вид карточки в пределах прав пользователя.','config.php':'подключение общего запуска из каталога раздела.','search_customers.php':'поиск заказчиков для формы.','customer_search.php':'поиск заказчиков для формы.','search_platforms.php':'поиск торговых площадок для формы.'}
        if path.name in descriptions:return title+': '+descriptions[path.name]
        if path.name.startswith(('search_','customer_search')):return title+': поиск доступных связанных заказчиков или площадок для формы.'
    if parts[0]=='themes':
        theme={'default':'Классическая','minimal':'Минимальная'}[parts[1]]
        if path.name=='theme_info.json':return 'Название, версия и описание темы «'+theme+'».'
        label={**MODULE_LABELS,'charts':'месячных графиков','filters':'фильтров реестра','home':'главной страницы','instruction':'пользовательского руководства','login':'формы входа','main':'общей навигации и страниц','pagination':'навигации по страницам','settings':'настроек'}[path.stem]
        return 'Стили раздела «'+label+'» для темы «'+theme+'».'
    if name.startswith('assets/docs/technology-logos/'):
        labels={'php':'PHP','mysql':'MySQL','javascript':'JavaScript','html5':'HTML5','css3':'CSS3','nginx':'Nginx','apache':'Apache','linux':'Linux','git':'Git','github':'GitHub','githubactions':'GitHub Actions','python':'Python','nodejs':'Node.js'}
        return 'Оригинальный векторный логотип '+labels[path.stem]+' из Devicon; источник и SHA-256 указаны в SOURCE.json.'
    if parts[0]=='screenshots':
        if path.suffix=='.json':return 'Состав галереи и происхождение снимков '+('мастера установки.'if'/installer/'in name else'рабочего приложения.')
        width=path.stem.rsplit('-',1)[-1];stem=path.stem[:-(len(width)+1)]
        if '/installer/' in name:
            stage={'welcome':'начало','requirements':'проверка требований','database':'параметры базы','administrator':'доступ администратора','review':'подтверждение','success':'готовая установка'}[stem.removeprefix('installer-')]
            return 'Мастер установки: '+stage+', ширина '+width+' px.'
        labels={**MODULE_LABELS,'dashboard':'Главная','contacts':'Ответственные заказчиков','employees':'Сотрудники','guarantees':'Банковские гарантии','offers':'Коммерческие предложения','dictionaries':'Справочники','tender':'Тендеры','login':'Вход'}
        action='реестр';module=stem
        for suffix,value in [('card','карточка'),('create','форма создания'),('print','печатная карточка'),('manager','роль «Руководитель»'),('user','роль «Пользователь»')]:
            if stem.endswith('-'+suffix):module=stem[:-(len(suffix)+1)];action=value;break
        if module in ['dashboard','login','dictionaries'] and action=='реестр':action='экран'
        return 'Раздел «'+labels[module]+'»: '+action+', ширина '+width+' px.'
    if parts[0]=='docs' and path.suffix=='.md':
        title=(root/name).read_text(encoding='utf-8').splitlines()[0].lstrip('# ').strip()
        return 'Руководство «'+title+'».'
    raise RuntimeError('Не описано назначение файла: '+name)

def file_kind(name):
    suffix=Path(name).suffix.lower()
    return {'.php':'PHP','.py':'Python','.js':'JavaScript','.cjs':'JavaScript','.css':'CSS','.svg':'SVG','.png':'PNG','.json':'JSON','.md':'Документ','.html':'HTML','.sql':'SQL','.yml':'CI / YAML','.pem':'Открытый ключ','.sig':'Подпись','.xml':'XML','.service':'Служба','.timer':'Таймер'}.get(suffix,'Настройка / документ')

def render_structure_svg(rows,count,branch):
    top=[r for r in rows if r['path']=='.' or '/'not in r['path']]
    height=125+math.ceil(len(top)/3)*130+45
    ns='http://www.w3.org/2000/svg';title='TenderCRM · структура репозитория'
    subtitle=f'Файлы: {count} · Каталоги: {len(rows)-1} без корня'+(f' · Ветка: {branch}'if branch else'')
    s=[f'<svg xmlns="{ns}" width="1200" height="{height}" viewBox="0 0 1200 {height}" role="img" aria-labelledby="title desc">',f'<title id="title">{title}</title><desc id="desc">{escape(subtitle)}</desc>',f'<rect width="1200" height="{height}" rx="22" fill="#F4F8FC"/>','<g font-family="Segoe UI,Arial,sans-serif" fill="#073365">',f'<text x="40" y="53" font-size="32" font-weight="700">{title}</text>',f'<text id="inventory-counts" x="40" y="86" font-size="17" fill="#456277">{escape(subtitle)}</text>']
    for i,row in enumerate(top):
        x=40+(i%3)*390;y=125+(i//3)*130;label='Корень /'if row['path']=='.'else row['path']+'/'
        s.extend([f'<rect x="{x}" y="{y}" width="360" height="105" rx="14" fill="white" stroke="#C5DAE5" stroke-width="1.5"/>',f'<text x="{x+18}" y="{y+33}" font-size="21" font-weight="700">{escape(label)}</text>',f'<text x="{x+18}" y="{y+61}" font-size="17" fill="#385B70">Файлы в поддереве: {row["files_recursive"]}</text>',f'<text x="{x+18}" y="{y+84}" font-size="17" fill="#385B70">Вложенные каталоги: {row["subdirectories_recursive"]}</text>'])
    s+=['</g></svg>',''];return '\n'.join(s)

def number_label(count,one,few,many):
    form=many if 11<=count%100<=14 else one if count%10==1 else few if 2<=count%10<=4 else many
    return str(count)+' '+form

def readme_structure(text,count,directories,table):
    anchor=re.search(r'^## 📂 Структура проекта$',text,re.M)
    if not anchor:raise RuntimeError('Раздел структуры README не найден')
    following=re.search(r'<a (?:name|id)="[^"]+"></a>',text[anchor.end():])
    end=anchor.end()+following.start() if following else len(text)
    section=text[anchor.start():end]
    section=re.sub(r'(Репозиторий TenderCRM [\d.]+ содержит )\*\*\d+ [^*]+\*\* и \*\*\d+ [^*]+\*\* без корня\.',lambda m:m[1]+'**'+number_label(count,'файл','файла','файлов')+'** и **'+number_label(directories,'каталог','каталога','каталогов')+'** без корня.',section,count=1)
    section=re.sub(r'(alt="Структура TenderCRM: )[^\"]+(\")',lambda m:m[1]+number_label(count,'файл','файла','файлов')+' и '+number_label(directories,'каталог','каталога','каталогов')+m[2],section,count=1)
    section=re.sub(r'<summary><strong>📂.*?</strong></summary>','<summary><strong>📂 '+number_label(directories,'каталог','каталога','каталогов')+' и корень</strong></summary>',section,count=1)
    section=re.sub(r'<table\b.*?</table>',table,section,count=1,flags=re.S)
    summary=f'<!-- inventory-summary:start -->\n<p><strong>Файлы: {count} · Каталоги: {directories}.</strong> Корень учтён отдельно. <a href="docs/FILE_CATALOG.md">Назначение каждого файла</a> · <a href="docs/STRUCTURE.md">Все каталоги</a>.</p>\n<!-- inventory-summary:end -->'
    section=re.sub(r'<!-- inventory-summary:start -->.*?<!-- inventory-summary:end -->',summary,section,flags=re.S)
    return text[:anchor.start()]+section+text[end:]

def table_grid(markup):
    """Сохраняет пропорции справочных таблиц и позволяет переносить длинные пути."""
    def wrap_cell(content):
        content = content.replace('<wbr>', '')
        def plain_words(part):
            """Дискреционные переносы обычных русских слов; код и атрибуты сохраняются."""
            def hyphenate(m):
                word=m[0]
                vowels='аеёиоуыэюяАЕЁИОУЫЭЮЯ'
                chunks=[];start=0
                while len(word)-start>7:
                    points=[i for i in range(start+3,min(start+7,len(word)-2))
                            if word[i-1] in vowels and word[i] not in vowels+'йьъЙЬЪ'
                            and any(c in vowels for c in word[i:])]
                    if not points:break
                    i=points[-1];chunks.append(word[start:i]);start=i
                return '&shy;'.join(chunks+[word[start:]])
            return re.sub(r'[А-ЯЁа-яё]{9,}',hyphenate,part.replace('&shy;', ''))
        def readable_link(match):
            opening, body = match.groups()
            label = re.sub('<[^>]+>', '', body)
            if len(label) < 20 or '/' not in label or re.search(r'\s', label):
                return match[0]
            parts = label.rstrip('/').split('/')
            if not parts[-1] or len(parts) < 2:
                return match[0]
            # Полный путь доступен по ссылке; в ячейке достаточно имени файла.
            return opening + '<code>' + parts[-1] + '</code></a>'
        content=re.sub(r'(<a\b[^>]*href="[^"]+"[^>]*>)(.*?)</a>',readable_link,content,flags=re.S)
        def request_link(m):
            opening, method, path = m.groups()
            return opening+method+' · '+path.rsplit('/',1)[-1]+'</a>'
        content=re.sub(r'(<a\b[^>]*>)(GET|POST) ([\w./-]+)</a>',request_link,content)
        content=re.sub(r'(<a href="https://[^"]+">[^<]+</a>)<br><code>(RU|EN) · /[^<]*</code>',r'\1 · \2',content)
        def short_file(match):
            label=match[2]
            if len(label)<19 or not re.fullmatch(r'[\w.-]+',label,re.ASCII) or not re.search('[-_]',label):return match[0]
            return match[1]+re.sub(r'[_-]+',' ',label)+'</a>'
        content=re.sub(r'(<a\b[^>]*>)(?:<code>)?([^<>]+?)(?:</code>)?</a>',short_file,content)
        content=re.sub(r'(\b(?:decimal|numeric)\(\d+,)(?=\d+\))',r'\1 ',content,flags=re.I)
        parts=re.split(r'(<code\b[^>]*>.*?</code>|<pre\b[^>]*>.*?</pre>|<[^>]+>)',content,flags=re.S)
        return ''.join(part if i%2 else plain_words(part) for i,part in enumerate(parts))

    def grid(match):
        table = match.group()
        header = re.search(r'<thead\b[^>]*>(.*?)</thead>', table, re.S)
        if not header:
            return table
        weights = [int(value) for value in re.findall(r'<th\b[^>]*\bwidth="(\d+)"', header[1])]
        widths = [str(w // 10)+'%' for w in weights] if len(weights) in (2, 3) and sum(weights) == 1000 else []
        def row(match_row):
            cells = list(re.finditer(r'(<td\b[^>]*>)(.*?)</td>', match_row[0], re.S))
            if not cells:
                return match_row[0]
            n = iter(range(len(cells)))
            def cell(match_cell):
                i = next(n)
                tag, content = match_cell.groups()
                if len(cells) == len(widths):
                    tag = re.sub(r'\s+width="[^"]*"', '', tag)[:-1]+' width="'+widths[i]+'">'
                return tag+wrap_cell(content)+'</td>'
            return re.sub(r'(<td\b[^>]*>)(.*?)</td>', cell, match_row[0], flags=re.S)
        table=re.sub(r'<tr\b[^>]*>.*?</tr>', row, table, flags=re.S)
        return re.sub(r'(<th\b[^>]*>)(.*?)</th>',lambda h:h[1]+h[2].replace('<wbr>', '').replace('Файлов напрямую', 'Файлы').replace('Подкаталогов напрямую', 'Подкаталоги')+'</th>',table,flags=re.S)
    return re.sub(r'<table\b[^>]*>(?:(?!<table\b).)*?</table>', grid, markup, flags=re.S)


def inventory(root,update_readme=True):
    self_excluded=['docs/REPOSITORY_INVENTORY.json','RELEASE-MANIFEST.json']
    generated=['docs/REPOSITORY_INVENTORY.json','docs/STRUCTURE.md','docs/FILE_CATALOG.md','docs/FILE_CATALOG.json']
    spec=importlib.util.spec_from_file_location('tender_release_policy',root/'bin/build-release.py')
    if not spec or not spec.loader:raise RuntimeError('Правила состава выпуска недоступны')
    builder=importlib.util.module_from_spec(spec);spec.loader.exec_module(builder)
    public_files,excluded=builder.inventory(root);names=set(public_files)|set(generated)
    if (root/'RELEASE-MANIFEST.json').is_file():names.add('RELEASE-MANIFEST.json')
    paths=[root/name for name in sorted(names)];directories=sorted({d for p in paths for d in p.relative_to(root).parents if str(d)!='.'},key=str)
    components=component_purposes(root)
    files=[{'path':p.relative_to(root).as_posix(),'kind':file_kind(p.name),'purpose':file_purpose(root,p.relative_to(root).as_posix(),components)}for p in paths]
    rows=[]
    for d in [Path('.'),*directories]:
        rows.append({'path':d.as_posix(),'purpose':directory_purpose(d.as_posix()),'files_direct':sum(p.relative_to(root).parent==d for p in paths),'subdirectories_direct':sum(x.parent==d for x in directories),'files_recursive':sum(d==Path('.')or d in p.relative_to(root).parents for p in paths),'subdirectories_recursive':sum(d==Path('.')or d in x.parents for x in directories)})
    branch,commit=git_identity(root,{p.relative_to(root).as_posix():p.read_bytes()if p.is_file()else b''for p in paths});version=(root/'VERSION').read_text(encoding='utf-8').strip()
    catalog={'version':version,'source_branch':branch,'count_scope':'Файлы репозитория, включаемые в архив исходников; рабочие данные, установленные зависимости и секреты исключены.','files_count':len(files),'files':files}
    (root/'docs/FILE_CATALOG.json').write_bytes((json.dumps(catalog,ensure_ascii=False,indent=2)+'\n').encode('utf-8'))
    catalog_text=['# Полный каталог файлов TenderCRM '+version,'',f'**Файлы: {len(files)}.** Здесь перечислены файлы репозитория, их назначение и тип. Каждый путь приведён один раз; рабочие данные и установленные зависимости в каталог не входят.','','[Все каталоги](STRUCTURE.md) · [Машинная версия](FILE_CATALOG.json)','']
    for group in ['.',*sorted({Path(f['path']).parts[0]for f in files if len(Path(f['path']).parts)>1})]:
        selected=[f for f in files if ('.'if'/'not in f['path']else f['path'].split('/')[0])==group]
        catalog_text+=['## '+('Корневые файлы'if group=='.'else group+'/'),'','<table width="100%"><thead><tr><th width="250" align="left">Путь</th><th width="250" align="left">Назначение</th><th width="500" align="left">Тип</th></tr></thead><tbody>']
        for f in selected:catalog_text.append('<tr><td align="left" valign="top"><a href="../'+quote(f['path'],safe='/._-')+'"><code>'+escape(f['path'])+'</code></a></td><td align="left" valign="top">'+escape(f['purpose'])+'</td><td align="left" valign="top">'+escape(f['kind'])+'</td></tr>')
        catalog_text+=['</tbody></table>','']
    (root/'docs/FILE_CATALOG.md').write_bytes(table_grid('\n'.join(catalog_text)+'\n').encode('utf-8'))
    source_note=f'Версия {version} · Ветка `{branch}`.'if branch else f'Версия {version}.'
    if commit:source_note+=f' Коммит: `{commit}`.'
    table=['<table width="100%"><thead><tr><th align="left" width="300">Каталог</th><th align="left" width="560">Назначение</th><th align="left" width="80">Файлы напрямую</th><th align="left" width="80">Папки напрямую</th></tr></thead><tbody>']
    for row in rows:table.append('<tr><td align="left" valign="top"><code>'+escape(row['path']+('/'if row['path']!='.'else''))+'</code></td><td align="left" valign="top">'+escape(row['purpose'])+'</td><td align="right" valign="top">'+str(row['files_direct'])+'</td><td align="right" valign="top">'+str(row['subdirectories_direct'])+'</td></tr>')
    table+=['</tbody></table>']
    html=['# Структура TenderCRM '+version,'','В таблице перечислены все каталоги репозитория и корень. Прямые количества учитывают только файлы и папки непосредственно в указанном каталоге. На схеме и в машинном реестре приведены рекурсивные количества по всему поддереву.','',f'<p><strong>Файлы: {len(files)} · Каталоги: {len(directories)} · Строки с корнем: {len(rows)}.</strong></p>','',source_note,'','[Назначение каждого файла](FILE_CATALOG.md) · [Полный машинный реестр](REPOSITORY_INVENTORY.json) · [К README](../README.md#structure)','',*table,'','Рабочая БД, конфигурация с паролями, закрытый ключ подписи, пользовательские документы, резервные копии, логи, кеши и установленные зависимости в репозиторий не входят. Архив для хостинга содержит только файлы, необходимые для установки и работы приложения.','','SHA-256 и размер самих REPOSITORY_INVENTORY.json и RELEASE-MANIFEST.json равны null: эти два файла входят в количества, но исключены из самоссылочных контрольных сумм.','']
    (root/'docs/STRUCTURE.md').write_bytes(table_grid('\n'.join(html)).encode('utf-8'))
    if update_readme and (root/'README.md').exists():
        readme=root/'README.md';text=readme_structure(readme.read_text(encoding='utf-8'),len(files),len(directories),'\n'.join(table));readme.write_bytes(table_grid(text).encode('utf-8'))
    (root/'assets/docs/structure.svg').write_bytes(render_structure_svg(rows,len(files),branch).encode('utf-8'))
    for f in files:
        data=(root/f['path']).read_bytes();f['bytes']=None if f['path']in self_excluded else len(data);f['sha256']=None if f['path']in self_excluded else hashlib.sha256(data).hexdigest()
    data={'version':version,'source_branch':branch,'source_commit':commit,'count_scope':'Файлы репозитория, включаемые в архив исходников по правилам bin/build-release.py, включая RELEASE-MANIFEST.json. Тесты, документация и снимки включены; рабочие данные, установленные зависимости и секреты исключены. Корень указан отдельной строкой и не увеличивает количество каталогов.','excluded_directories':sorted(builder.SKIP_DIRS),'excluded_filenames':sorted(builder.PRIVATE_PATHS),'self_excluded_paths':self_excluded,'files_count':len(files),'directories_count':len(directories),'files':files,'directories':rows}
    (root/'docs/REPOSITORY_INVENTORY.json').write_bytes((json.dumps(data,ensure_ascii=False,indent=2)+'\n').encode('utf-8'))
    return data

if __name__=='__main__':
    parser=argparse.ArgumentParser();parser.add_argument('--root',type=Path,default=Path(__file__).resolve().parents[1]);parser.add_argument('--no-readme',action='store_true',help='Не обновлять блок количеств в README');args=parser.parse_args();result=inventory(args.root.resolve(),not args.no_readme);print(json.dumps({k:result[k]for k in ['version','files_count','directories_count','source_commit']},ensure_ascii=False))
