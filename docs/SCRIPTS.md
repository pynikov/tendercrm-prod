# Полный каталог программных компонентов

Состав взят из текущего исходного дерева. Пути app/ — внутренние include, а не публичные endpoints. Подробные GET/POST операции даны в ROUTES.md.

## Внутренние PHP-компоненты

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Задача</th></tr></thead><tbody>
<tr><td><a href="../app/accounts.php"><code>app/accounts.php</code></a></td><td>Учётные записи, матрица прав, пароль и защита последнего администратора</td></tr>
<tr><td><a href="../app/attribution.php"><code>app/attribution.php</code></a></td><td>Подписанный manifest и обязательная атрибуция</td></tr>
<tr><td><a href="../app/audit.php"><code>app/audit.php</code></a></td><td>Журнал, версии и удаление секретов из снимков</td></tr>
<tr><td><a href="../app/bootstrap.php"><code>app/bootstrap.php</code></a></td><td>Инициализация, конфигурация, сессия и PDO</td></tr>
<tr><td><a href="../app/business_helpers.php"><code>app/business_helpers.php</code></a></td><td>Поля, валидация, документы и обратная связь форм</td></tr>
<tr><td><a href="../app/business_mutations.php"><code>app/business_mutations.php</code></a></td><td>Транзакционные операции с revision, историей и архивом</td></tr>
<tr><td><a href="../app/business_ui.php"><code>app/business_ui.php</code></a></td><td>Карточки, списки, точные значения, печать и безопасный контекст</td></tr>
<tr><td><a href="../app/business_workflow.php"><code>app/business_workflow.php</code></a></td><td>Черновики, полнота, связи, реквизиты и explicit account grant</td></tr>
<tr><td><a href="../app/dashboard.php"><code>app/dashboard.php</code></a></td><td>Агрегация показателей, сроков и истории</td></tr>
<tr><td><a href="../app/demo_seed.php"><code>app/demo_seed.php</code></a></td><td>Генерация вымышленных 273 записей/284 вложений и случайных ролевых доступов для новой учебной установки.</td></tr>
<tr><td><a href="../app/install_storage.php"><code>app/install_storage.php</code></a></td><td>Выбор private storage, HTTP-proof защищённого каталога, guard-файлы и безопасное чтение environment как данных.</td></tr>
<tr><td><a href="../app/installer.php"><code>app/installer.php</code></a></td><td>Состояния, проверки и создание новой установки</td></tr>
<tr><td><a href="../app/installer_view.php"><code>app/installer_view.php</code></a></td><td>Браузерные формы шести шагов мастера</td></tr>
<tr><td><a href="../app/maintenance.php"><code>app/maintenance.php</code></a></td><td>SQL-копии, операции с приватными файлами и блокировки</td></tr>
<tr><td><a href="../app/security.php"><code>app/security.php</code></a></td><td>Права, сессия, CSRF, режим только чтения, демонстрация и границы маршрутов</td></tr>
<tr><td><a href="../app/settings_services.php"><code>app/settings_services.php</code></a></td><td>Favicon, снимки целостности и экспорт SQL</td></tr>
<tr><td><a href="../app/ui_helpers.php"><code>app/ui_helpers.php</code></a></td><td>Общие SVG-иконки и версии assets</td></tr>
<tr><td><a href="../app/view_helpers.php"><code>app/view_helpers.php</code></a></td><td>Безопасные ссылки возврата и HTML-ошибки</td></tr>
</tbody></table>

## Браузерные JS-файлы

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Задача</th></tr></thead><tbody>
<tr><td><a href="../assets/accessible-lookups.js"><code>assets/accessible-lookups.js</code></a></td><td>Клавиатурный контроллер подсказок и ARIA</td></tr>
<tr><td><a href="../assets/app.js"><code>assets/app.js</code></a></td><td>Навигация, общие компоненты и адаптивная модель таблиц</td></tr>
<tr><td><a href="../assets/attribution.js"><code>assets/attribution.js</code></a></td><td>Локальная проверка видимости и содержания атрибуции</td></tr>
<tr><td><a href="../assets/business-forms.js"><code>assets/business-forms.js</code></a></td><td>Workflow-required, безопасные переходы и guard несохранённого ввода</td></tr>
<tr><td><a href="../assets/contact-form.js"><code>assets/contact-form.js</code></a></td><td>Проверка формы ответственного и сохранение/перенос без перехвата других форм</td></tr>
<tr><td><a href="../assets/demo-preview.js"><code>assets/demo-preview.js</code></a></td><td>Отключение изменяющих полей публичного демо при сохранении просмотра реальной формы; серверная защита выполняется отдельно.</td></tr>
<tr><td><a href="../assets/filters.js"><code>assets/filters.js</code></a></td><td>Показ/сворачивание GET-фильтров, активный счётчик и клавиатура</td></tr>
<tr><td><a href="../assets/installer.js"><code>assets/installer.js</code></a></td><td>Прогрессивное улучшение форм мастера и выбора storage</td></tr>
<tr><td><a href="../assets/settings-dictionaries.js"><code>assets/settings-dictionaries.js</code></a></td><td>Add/edit/cancel справочников, ожидает проверки и сообщения ошибок</td></tr>
<tr><td><a href="../assets/settings.js"><code>assets/settings.js</code></a></td><td>Предупреждение потери несохранённых настроек</td></tr>
<tr><td><a href="../assets/tender-lookups.js"><code>assets/tender-lookups.js</code></a></td><td>Поиск заказчиков и площадок для тендера</td></tr>
</tbody></table>

<details><summary><strong>Все скрипты проверок и fixtures</strong></summary>

Эти файлы не являются production-маршрутами или задачами cron. Работающие с БД сценарии требуют testing/_qa_/loopback и отдельного storage; их не запускают на демонстрационном или рабочем сайте. Конкретные команды и порядок — TESTING.md.

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Классификация</th></tr></thead><tbody>
<tr><td><a href="../tests/business_http_smoke.py"><code>tests/business_http_smoke.py</code></a></td><td>Изолированный QA / fixture / test: business_http_smoke</td></tr>
<tr><td><a href="../tests/business_validation.php"><code>tests/business_validation.php</code></a></td><td>Изолированный QA / fixture / test: business_validation</td></tr>
<tr><td><a href="../tests/business_workflow.php"><code>tests/business_workflow.php</code></a></td><td>Изолированный QA / fixture / test: business_workflow</td></tr>
<tr><td><a href="../tests/create_baseline.js"><code>tests/create_baseline.js</code></a></td><td>Изолированный QA / fixture / test: create_baseline</td></tr>
<tr><td><a href="../tests/dashboard-pressed-contrast.cjs"><code>tests/dashboard-pressed-contrast.cjs</code></a></td><td>Изолированный QA / fixture / test: dashboard-pressed-contrast</td></tr>
<tr><td><a href="../tests/dashboard-stat-states.cjs"><code>tests/dashboard-stat-states.cjs</code></a></td><td>Изолированный QA / fixture / test: dashboard-stat-states</td></tr>
<tr><td><a href="../tests/dashboard_state.php"><code>tests/dashboard_state.php</code></a></td><td>Изолированный QA / fixture / test: dashboard_state</td></tr>
<tr><td><a href="../tests/db.php"><code>tests/db.php</code></a></td><td>Изолированный QA / fixture / test: db</td></tr>
<tr><td><a href="../tests/deploy_routes.py"><code>tests/deploy_routes.py</code></a></td><td>Изолированный QA / fixture / test: deploy_routes</td></tr>
<tr><td><a href="../tests/documentation-consistency.py"><code>tests/documentation-consistency.py</code></a></td><td>Изолированный QA / fixture / test: documentation-consistency</td></tr>
<tr><td><a href="../tests/e2e/accounts-v3.spec.js"><code>tests/e2e/accounts-v3.spec.js</code></a></td><td>Изолированный QA / fixture / test: accounts-v3.spec</td></tr>
<tr><td><a href="../tests/e2e/attachment-labels.spec.js"><code>tests/e2e/attachment-labels.spec.js</code></a></td><td>Изолированный QA / fixture / test: attachment-labels.spec</td></tr>
<tr><td><a href="../tests/e2e/browser.spec.js"><code>tests/e2e/browser.spec.js</code></a></td><td>Изолированный QA / fixture / test: browser.spec</td></tr>
<tr><td><a href="../tests/e2e/business.spec.js"><code>tests/e2e/business.spec.js</code></a></td><td>Изолированный QA / fixture / test: business.spec</td></tr>
<tr><td><a href="../tests/e2e/contact-browser.spec.js"><code>tests/e2e/contact-browser.spec.js</code></a></td><td>Изолированный QA / fixture / test: contact-browser.spec</td></tr>
<tr><td><a href="../tests/e2e/deadline-boundary.spec.js"><code>tests/e2e/deadline-boundary.spec.js</code></a></td><td>Изолированный QA / fixture / test: deadline-boundary.spec</td></tr>
<tr><td><a href="../tests/e2e/fixtures.js"><code>tests/e2e/fixtures.js</code></a></td><td>Изолированный QA / fixture / test: fixtures</td></tr>
<tr><td><a href="../tests/e2e/form-state.spec.js"><code>tests/e2e/form-state.spec.js</code></a></td><td>Изолированный QA / fixture / test: form-state.spec</td></tr>
<tr><td><a href="../tests/e2e/form-ui.spec.js"><code>tests/e2e/form-ui.spec.js</code></a></td><td>Изолированный QA / fixture / test: form-ui.spec</td></tr>
<tr><td><a href="../tests/e2e/foundation.spec.js"><code>tests/e2e/foundation.spec.js</code></a></td><td>Изолированный QA / fixture / test: foundation.spec</td></tr>
<tr><td><a href="../tests/e2e/helpers.js"><code>tests/e2e/helpers.js</code></a></td><td>Изолированный QA / fixture / test: helpers</td></tr>
<tr><td><a href="../tests/e2e/lookup-keyboard.spec.js"><code>tests/e2e/lookup-keyboard.spec.js</code></a></td><td>Изолированный QA / fixture / test: lookup-keyboard.spec</td></tr>
<tr><td><a href="../tests/e2e/maintenance.spec.js"><code>tests/e2e/maintenance.spec.js</code></a></td><td>Изолированный QA / fixture / test: maintenance.spec</td></tr>
<tr><td><a href="../tests/e2e/native-filters.spec.js"><code>tests/e2e/native-filters.spec.js</code></a></td><td>Изолированный QA / fixture / test: native-filters.spec</td></tr>
<tr><td><a href="../tests/e2e/platform-v3.spec.js"><code>tests/e2e/platform-v3.spec.js</code></a></td><td>Изолированный QA / fixture / test: platform-v3.spec</td></tr>
<tr><td><a href="../tests/e2e/product-ux.spec.js"><code>tests/e2e/product-ux.spec.js</code></a></td><td>Изолированный QA / fixture / test: product-ux.spec</td></tr>
<tr><td><a href="../tests/e2e/profile-v3.spec.js"><code>tests/e2e/profile-v3.spec.js</code></a></td><td>Изолированный QA / fixture / test: profile-v3.spec</td></tr>
<tr><td><a href="../tests/e2e/relations.spec.js"><code>tests/e2e/relations.spec.js</code></a></td><td>Изолированный QA / fixture / test: relations.spec</td></tr>
<tr><td><a href="../tests/e2e/security-extra.spec.js"><code>tests/e2e/security-extra.spec.js</code></a></td><td>Изолированный QA / fixture / test: security-extra.spec</td></tr>
<tr><td><a href="../tests/e2e/security.spec.js"><code>tests/e2e/security.spec.js</code></a></td><td>Изолированный QA / fixture / test: security.spec</td></tr>
<tr><td><a href="../tests/e2e/seo.spec.js"><code>tests/e2e/seo.spec.js</code></a></td><td>Изолированный QA / fixture / test: seo.spec</td></tr>
<tr><td><a href="../tests/e2e/settings-extra.spec.js"><code>tests/e2e/settings-extra.spec.js</code></a></td><td>Изолированный QA / fixture / test: settings-extra.spec</td></tr>
<tr><td><a href="../tests/e2e/settings.spec.js"><code>tests/e2e/settings.spec.js</code></a></td><td>Изолированный QA / fixture / test: settings.spec</td></tr>
<tr><td><a href="../tests/e2e/uploads.spec.js"><code>tests/e2e/uploads.spec.js</code></a></td><td>Изолированный QA / fixture / test: uploads.spec</td></tr>
<tr><td><a href="../tests/e2e/users.spec.js"><code>tests/e2e/users.spec.js</code></a></td><td>Изолированный QA / fixture / test: users.spec</td></tr>
<tr><td><a href="../tests/filters-dom.cjs"><code>tests/filters-dom.cjs</code></a></td><td>Изолированный QA / fixture / test: filters-dom</td></tr>
<tr><td><a href="../tests/foundation_security.php"><code>tests/foundation_security.php</code></a></td><td>Изолированный QA / fixture / test: foundation_security</td></tr>
<tr><td><a href="../tests/foundation_transactions.php"><code>tests/foundation_transactions.php</code></a></td><td>Изолированный QA / fixture / test: foundation_transactions</td></tr>
<tr><td><a href="../tests/hosting-package.py"><code>tests/hosting-package.py</code></a></td><td>Изолированный QA / fixture / test: hosting-package</td></tr>
<tr><td><a href="../tests/installer-browser.cjs"><code>tests/installer-browser.cjs</code></a></td><td>Изолированный QA / fixture / test: installer-browser</td></tr>
<tr><td><a href="../tests/installer-db.php"><code>tests/installer-db.php</code></a></td><td>Изолированный QA / fixture / test: installer-db</td></tr>
<tr><td><a href="../tests/installer-router.php"><code>tests/installer-router.php</code></a></td><td>Изолированный QA / fixture / test: installer-router</td></tr>
<tr><td><a href="../tests/installer.php"><code>tests/installer.php</code></a></td><td>Изолированный QA / fixture / test: installer</td></tr>
<tr><td><a href="../tests/layout-five-fixes.cjs"><code>tests/layout-five-fixes.cjs</code></a></td><td>Изолированный QA / fixture / test: layout-five-fixes</td></tr>
<tr><td><a href="../tests/monitor.py"><code>tests/monitor.py</code></a></td><td>Изолированный QA / fixture / test: monitor</td></tr>
<tr><td><a href="../tests/pagination-browser.cjs"><code>tests/pagination-browser.cjs</code></a></td><td>Изолированный QA / fixture / test: pagination-browser</td></tr>
<tr><td><a href="../tests/pagination-qa.cjs"><code>tests/pagination-qa.cjs</code></a></td><td>Изолированный QA / fixture / test: pagination-qa</td></tr>
<tr><td><a href="../tests/pagination.php"><code>tests/pagination.php</code></a></td><td>Изолированный QA / fixture / test: pagination</td></tr>
<tr><td><a href="../tests/release-build.py"><code>tests/release-build.py</code></a></td><td>Изолированный QA / fixture / test: release-build</td></tr>
<tr><td><a href="../tests/restore.php"><code>tests/restore.php</code></a></td><td>Изолированный QA / fixture / test: restore</td></tr>
<tr><td><a href="../tests/run-quality.cjs"><code>tests/run-quality.cjs</code></a></td><td>Изолированный QA / fixture / test: run-quality</td></tr>
<tr><td><a href="../tests/security_helpers.php"><code>tests/security_helpers.php</code></a></td><td>Изолированный QA / fixture / test: security_helpers</td></tr>
<tr><td><a href="../tests/seed.php"><code>tests/seed.php</code></a></td><td>Изолированный QA / fixture / test: seed</td></tr>
<tr><td><a href="../tests/seo-visual-fixture.php"><code>tests/seo-visual-fixture.php</code></a></td><td>Изолированный QA / fixture / test: seo-visual-fixture</td></tr>
<tr><td><a href="../tests/ui-refresh-focused.cjs"><code>tests/ui-refresh-focused.cjs</code></a></td><td>Изолированный QA / fixture / test: ui-refresh-focused</td></tr>
<tr><td><a href="../tests/ui_assets.php"><code>tests/ui_assets.php</code></a></td><td>Изолированный QA / fixture / test: ui_assets</td></tr>
<tr><td><a href="../tests/ux-audit.cjs"><code>tests/ux-audit.cjs</code></a></td><td>Изолированный QA / fixture / test: ux-audit</td></tr>
<tr><td><a href="../tests/ux-engines.cjs"><code>tests/ux-engines.cjs</code></a></td><td>Изолированный QA / fixture / test: ux-engines</td></tr>
<tr><td><a href="../tests/ux-fixtures.cjs"><code>tests/ux-fixtures.cjs</code></a></td><td>Изолированный QA / fixture / test: ux-fixtures</td></tr>
<tr><td><a href="../tests/ux-interactions.cjs"><code>tests/ux-interactions.cjs</code></a></td><td>Изолированный QA / fixture / test: ux-interactions</td></tr>
<tr><td><a href="../tests/ux-login-audit.cjs"><code>tests/ux-login-audit.cjs</code></a></td><td>Изолированный QA / fixture / test: ux-login-audit</td></tr>
<tr><td><a href="../tests/ux-print-audit.cjs"><code>tests/ux-print-audit.cjs</code></a></td><td>Изолированный QA / fixture / test: ux-print-audit</td></tr>
<tr><td><a href="../tests/visual-accessibility.cjs"><code>tests/visual-accessibility.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-accessibility</td></tr>
<tr><td><a href="../tests/visual-baseline.cjs"><code>tests/visual-baseline.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-baseline</td></tr>
<tr><td><a href="../tests/visual-contact-gallery.cjs"><code>tests/visual-contact-gallery.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-contact-gallery</td></tr>
<tr><td><a href="../tests/visual-fixtures.cjs"><code>tests/visual-fixtures.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-fixtures</td></tr>
<tr><td><a href="../tests/visual-geometry-selftest.cjs"><code>tests/visual-geometry-selftest.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-geometry-selftest</td></tr>
<tr><td><a href="../tests/visual-geometry.cjs"><code>tests/visual-geometry.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-geometry</td></tr>
<tr><td><a href="../tests/visual-matrix.cjs"><code>tests/visual-matrix.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-matrix</td></tr>
<tr><td><a href="../tests/visual-print-inspect.py"><code>tests/visual-print-inspect.py</code></a></td><td>Изолированный QA / fixture / test: visual-print-inspect</td></tr>
<tr><td><a href="../tests/visual-print.cjs"><code>tests/visual-print.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-print</td></tr>
<tr><td><a href="../tests/visual-status.cjs"><code>tests/visual-status.cjs</code></a></td><td>Изолированный QA / fixture / test: visual-status</td></tr>
<tr><td><a href="../tests/workflow-http.cjs"><code>tests/workflow-http.cjs</code></a></td><td>Изолированный QA / fixture / test: workflow-http</td></tr>
</tbody></table>

</details>

## Документационный CLI

<table width="100%"><thead><tr><th align="left">Команда</th><th align="left">Вход / результат</th></tr></thead><tbody>
<tr><td><a href="../bin/docs-inventory.py"><code>bin/docs-inventory.py</code></a></td><td>python bin/docs-inventory.py --root PATH: public tree → REPOSITORY_INVENTORY.json и STRUCTURE.md. Только файловые чтения/документы, без БД или сети.</td></tr>
<tr><td><a href="../bin/build-release.py"><code>bin/build-release.py</code></a></td><td>python bin/build-release.py --root PATH --output PATH: воспроизводимые hosting/архив исходников. --check только проверяет; --write-manifest обновляет корневой manifest; отдельные --verify-repository-manifest и --verify-git-index проверяют полную сверку. Не подписывает, не развёртывает и не публикует.</td></tr></tbody></table>

[Сервер и расписание](BACKEND.md) · [Все HTTP endpoints](ROUTES.md) · [Тестирование](TESTING.md) · [Индекс](INDEX.md)
