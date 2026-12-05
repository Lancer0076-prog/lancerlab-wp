# Аудит и план улучшения сайта LancerLab (`http://lancer0076.keenetic.pro:8081/`)

Актуальный технический и продуктовый план развития сайта после первой итерации запуска, редизайна и внедрения мультиязычности.

---

## 🔍 Что выявил аудит (что мы упустили или нужно докрутить)

### 1. Неполная локализация (`UA / RU / EN`)
- **Заголовки `<h1>` и `<title>` вкладки браузера:** сейчас переводится контент страниц (`the_content`), но фильтр на `the_title`, `document_title_parts` и `blogdescription` ещё не подключён. В результате:
  - На `/?lang=uk` заголовок вкладки в браузере остаётся на русском (`Илья Дубовик — AI-автоматизация...`).
  - На `/projects/?lang=en` заголовок страницы `<h1>` остаётся `Проекты` вместо `Projects`.
  - На `/resume/?lang=en` заголовок `<h1>` остаётся `Резюме` вместо `Resume`.
  - На `/blog/?lang=uk` шаблон темы выводит дефолтный заголовок `Блог` вместо `Лабораторія`.
- **Статьи блога и блок «Свежее в Лаборатории»:** все 11 постов пока только на русском языке. Поэтому даже на украинской (`UA`) и английской (`EN`) версиях главной страницы карточки последних статей выводятся на русском.

### 2. Визуал, медиа и брендинг (`icon=False`, нет фото и диаграмм)
- **Отсутствует Favicon (`rel="icon"`) и `og:image`:** у вкладки в браузере стандартная пустая иконка, а при отправке ссылки в Telegram нет красивой картинки-превью.
- **Нет фото/аватара владельца:** для сайта-визитки и резюме живое фото в Hero или на `/resume/` сильно повышает доверие (можно аккуратно вырезать и оптимизировать портрет прямо из `Резюме_Ілля_Дубовик_AI_Automation.pdf`).
- **Нет скачивания готового PDF-файла резюме:** сейчас есть кнопка печати `window.print()`, но рекрутерам и заказчикам удобно также скачать готовый оригинальный PDF в один клик.
- **Нет визуальных схем и скриншотов в проектах и статьях:** статьи текстовые, хотя туда отлично впишутся встроенные SVG-схемы архитектуры (`Control Plane / Worker Plane`, пайплайн `n8n → Keenetic WoL → ComfyUI`) и реальные скриншоты из `projects/space_race_game`.

### 3. Конверсия и «живая демонстрация» инженерных навыков
- **Нет быстрой формы связи с вебхуком в `n8n`:** сейчас есть только ссылки на Telegram и Email. Компактная форма *«Быстрое сообщение в Telegram через n8n»* прямо на сайте позволит написать вам в 1 клик и одновременно покажет ваш `n8n` в действии.
- **Нет индикатора «Live Lab Status»:** для инженерной лаборатории круто смотрится компактный статус-виджет (`Ubuntu Control Plane: Online`, `GPU Node RTX 3090: Standby / Online`).
- **Нет кнопки копирования Email в 1 клик** с всплывающим уведомлением (`Скопировано!`).

### 4. Удобство блога «Лаборатория» (`/blog/`)
- **Нет фильтра по рубрикам** вверху `/blog/` (`Усі` / `Залізо та BIOS` / `AI та автоматизація` / `Gamedev` / `Сервер і мережі`) и поиска.
- **Внутри длинных статей (по 5000–6000 символов):**
  - нет автоматического **Оглавления (Table of Contents)** по `<h2>`/`<h3>`;
  - нет кнопки **«Copy»** в правом верхнем углу блоков кода `<pre><code>`;
  - нет блока **«Следующая статья / Читать также»** внизу поста.
- **Глубина остальных 5 статей:** 6 флагманских статей уже расширены до ~5000–6000 символов, а оставшиеся 5 (`godot4-space-race-headless-bots`, `local-llm-rtx3090-lmstudio-hybrid`, `esp32-lora-offline-messenger`, `bios-mod-recovery`, `lancerlab-home-server-launch`) ещё в коротком формате (~2500 символов).

---

## 🗺️ Пошаговый план улучшений (по приоритетам)

### Этап 1. Довести локализацию (`UA / RU / EN`) до 100% (Быстрый выигрыш)
1. Доработать `lancerlab-i18n.php`:
   - Переводить `<title>`, `blogdescription`, `<h1>` страниц (`/projects/`, `/resume/`, `/blog/`) и названия рубрик на `uk` и `en`.
   - Заменить дефолтный заголовок `Блог` в шаблоне `home.html` на локализованное `Лабораторія / Лаборатория / Lab` с подзаголовком и фильтром рубрик.
2. Через локальную модель в **LM Studio** (`mistral-small-24b-instruct-2501`) сгенерировать украинские (`uk`) и английские (`en`) версии заголовков, анонсов (`excerpt`) и текстов для всех 11 статей блога — чтобы на украинской версии сайта **весь** контент (включая блог и карточки на главной) был на украинском языке.

### Этап 2. Визуальная упаковка, медиа и PDF
1. Извлечь портрет из `Резюме_Ілля_Дубовик_AI_Automation.pdf`, аккуратно встроить в Hero-блок и на страницу `/resume/`.
2. Загрузить на сайт актуальный PDF-файл резюме и добавить кнопку **«📥 Завантажити PDF-резюме»** рядом с кнопкой печати.
3. Сгенерировать фирменный SVG/PNG **Favicon (`LL`)** и карточку **`og:image` (1200×630)** для красивого превью в Telegram/LinkedIn.
4. Добавить наглядные inline-SVG диаграммы архитектуры в ключевые статьи и скриншоты интерфейса игры «Первый космический» в `/projects/` и пост про Godot 4.

### Этап 3. UX блога и интерактивные фишки
1. Добавить на `/blog/` панель быстрых фильтров по рубрикам и строку поиска.
2. Внутри статей автоматически генерировать компактное **Оглавление (TOC)** и кнопку **«Скопировать код»** на всех блоках `<pre><code>`.
3. Расширить оставшиеся 5 коротких статей до полноценного инженерного формата (~5000–6000 символов) с помощью локальной LLM.
4. Добавить кнопку быстрого копирования Email с toast-уведомлением и форму быстрой отправки сообщения через локальный вебхук `n8n` прямиком вам в Telegram.

### Этап 4. Домен, HTTPS и продакшен-инфраструктура
1. Подключить собственный домен через **Cloudflare** (или переключить KeenDNS в прямой режим без IPv6-прокси и выпустить сертификат Certbot).
2. Настроить редирект со старого порта `:8081` на `https://...`, включить Application Passwords по HTTPS и кэширование страниц.

---

### Этап 5. Multi-Skin система («Обложки») + Swarm Morph переход (`lancerlab-skins.php`) — Выполнено
1. Реализован расширяемый реестр из 8 обложек `ll_get_skins_registry()`: `01 Editorial` (базовая), `02 3D Ribbon` (Pinterest 3D-ленты `01–04`), `03 OKB-1 Retro` (космический пульт 1961), `04 Cyberpunk` (Night City HUD), `05 Japan Washi` (рисовая бумага + печать инкан), `06 80s Neon HK` (Китай 80-х / Коулун неон и лак), `07 Fallout Pip-Boy` (RobCo CRT зелёный фосфор) и `08 Bauhaus Poster` (швейцарский необрутализм).
2. В шапку рядом с переключателем темы `#ll-theme-toggle` добавлен заметный переключатель `#ll-skin-toggle` с 2-колоночным меню, первым приглашением `#ll-skin-nudge` и интеграцией в `⌘K` и терминал (`skin`, `morph`).
3. Реализован оригинальный двухактный движок перехода `#ll-swarm-stage` (Акт 1: разборка старого макета + нисходящие ноты → Акт 2: сборка нового дизайна с Figma-линейками, рамками `W × H` и кнопкой «Пропустить»), динамическая адаптация осциллограммы `#ll-wave-canvas` и синтезированная озвучка Web Audio API.
4. Добавлен генеративный `AmbientEngine` на Web Audio API со стереоревербератором (`2.1с`), отдельным саундскейпом для каждой из 7 стилизованных обложек (тишина на `Editorial`) и увеличенной 2-рядной карточкой-осциллографом `#ll-amb-pill` (крупная осциллограмма `#ll-amb-wave` от `AnalyserNode` сверху; название мелодии `#ll-amb-label` и локализованная кнопка отключения/включения `#ll-amb-pill-btn` снизу).
5. Добавлен встроенный PJAX-роутер `window.LLPjax` (плавная подмена `<main>`, синхронизация активного меню, стилей `<head>` и условных скриптов `data-ll-pjax`, хуки ре-инициализации `llInitStylesPage()` / `llInitWowPage()`), благодаря чему фоновый эмбиент `AmbientEngine` играет непрерывно без прерываний при переходах между страницами и по кнопке «Назад».

---

### Этап 6. Подготовка AI Двойника (`/twin/`, `lancerlab-twin.php`) к имитации собеседования — Выполнено
1. **Единое интервью-досье и STAR-опоры:** в системный промпт встроены точные даты, роли, метрики из резюме («Неополіс», НДБ КНУБА `-82.3%`, КНУБА / Академія Професій Майбутнього, КБ «ЕраНова» `30% → 3%`, от `$2,000`, КНУБА 2014–2018, английский Intermediate / Technical) и жёсткое разделение боевого продакшен-стека vs прототипов без галлюцинаций.
2. **Многошаговый чанкованный RAG + исправление `:8020/api/owner`:** `ll_twin_search_kb()` ищет по последним 3 репликам диалога с расширением синонимов и индексирует смысловые секции статей/страниц вместо обрезки первых 550 символов; `ll_twin_fetch_owner_extra()` подтягивает безопасные поля профиля с `:8020` без утечки `social_graph`.
3. **Адаптивный режим (`auto` / `interview` / `casual`) и UI рекрутера:** добавлены переключатель режимов `#ll-twin-modes` (`🧠 Авто-адаптація`, `💼 Співбесіда`, `💬 Живий чат`), 4 быстрых чипа вопросов `#ll-twin-chips`, бейджи контекста в ответах и встроенная форма приглашения Илье в Telegram (`#ll-twin-invite-panel` → `/wp-json/lancerlab/v1/contact`).

---

### Этап 7. Усиление безопасности сервера, Nginx и REST API — Выполнено
1. **Ротация секрета и очистка Git-истории:** `LL_INTERNAL_SECRET` вынесен из кода `lancerlab-lab.php` в `/var/www/wordpress/wp-config.php` (с правами `640` и проверкой `hash_equals`), включён `DISALLOW_FILE_EDIT`, история публичного репозитория пересобрана чистым коммитом без старого секрета.
2. **Усиление Nginx (`/etc/nginx/nginx.conf` и `conf.d/wordpress.conf`):** скрыта версия (`server_tokens off`), включён gzip для CSS/JS/JSON, добавлены заголовки безопасности (`HSTS`, `X-Content-Type-Options`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy`), заблокированы `/xmlrpc.php`, `/readme.html`, `/license.txt`, `/wp-config.php`, скрытые файлы (кроме `.well-known`) и прямой запуск `.php` в `uploads`, `mu-plugins` и `wflogs`; настроены лимиты `limit_req` (`ll_login`, `ll_api`, `ll_general`).
3. **Защита REST API (`lancerlab-twin.php`, `lancerlab-lab.php`, `lancerlab-contact.php`):** добавлены per-IP и глобальные лимиты (в т. ч. на `/twin/tts` и защиту RTX 3090), проверка `Origin`/`User-Agent`, защита от промпт-инъекций в системном промпте и фильтр спам-ссылок в `/contact`.
4. **Уровень ОС (`wplanc`):** активирован `UFW` (`22/tcp`, `80/tcp`, `443/tcp`, `8081/tcp`, `192.168.1.0/24`) и установлен `Fail2ban` с активными джейлами `sshd`, `nginx-limit-req` и `ll-wp-probes` (с `ignoreip` для локальной подсети `192.168.1.0/24`).

---

### Этап 8. Интеграция архитектуры `Cloud ↔ Local AI Orchestration & Guardrails` (по `PROJECTS_HANDOFF.md`) — Выполнено
1. **Главная (`/`), «Проекты» (`/projects/`) и «Резюме» (`/resume/`) на 3 языках (`UA / RU / EN`):**
   - На главной сетка избранных проектов расширена до 6 карточек (`// HYBRID_AI_ORCHESTRATION` и `// BLACKOUT_RESILIENCE`), обновлён первый блок фокуса (`Cloud ↔ Local AI`, `Mistral 24B / Qwen 32B`, `Guardrails`).
   - На `/projects/` детализированы карточки `AI Telegram Twin & Commander` (`Node.js GramJS`, `FastAPI F5-TTS :8020`, `SQLite memory.db`, `Electron UI`) и `Antigravity Hub — Двухуровневая оркестрация Cloud ↔ Local AI (24B–32B) и инженерные Guardrails` (`<4,000` токенов, `SRP`, батчи `≤15`, обход REPL, скиллы `starsector-translator`, `starsector-db-query`, `log-summarizer`).
   - В `lancerlab-lab.php` добавлена **вторая интерактивная схема** на `/projects/`: `1. Cloud Architect → 2. CLI Guardrails (<4k / SRP) → 3. RTX 3090 (24B–32B) → 4. Local Skills & MCP → 5. Validation & Fallback`.
   - На `/resume/` (`UA / RU / EN`) добавлены навыки оркестрации `Cloud ↔ Local AI`, `Qwen 2.5 Coder 32B`, `Open Interpreter`, `GramJS`, `F5-TTS :8020` и кнопка скачивания PDF на английской версии.
2. **Статья блога `/local-llm-rtx3090-lmstudio-hybrid/` (`ID 29`) и досье AI-Двойника (`lancerlab-twin.php`):**
   - Статья `#29` расширена на `RU / UK / EN` полным разбором 3 паттернов взаимодействия `Cloud ↔ Local AI`, матрицы делегирования, 5 инженерных Guardrails для моделей 24B–32B и боевых локальных скиллов.
   - В системное досье и синонимы RAG `lancerlab-twin.php` вшиты все детали из `PROJECTS_HANDOFF.md`.
3. **Микро-оптимизации (`RU / UK / EN`):**
   - В статью `#29` (`/local-llm-rtx3090-lmstudio-hybrid/`) встроена адаптивная SVG-схема архитектуры (`<figure class="ll-card ll-arch-svg-wrap">`) под Light/Dark и все 8 скинов: `Telegram / n8n → Cloud AI Architect → Guardrails (<4k, SRP, ≤15) → Local RTX 3090 (LM Studio 24B / Ollama 32B) → Python Post-Validation → Result (-90% Tokens Cost)` + ветка `Blackout / 429 Fallback`.
   - В карточку `// HYBRID_AI_ORCHESTRATION` на `/` и проект `#5` (`Antigravity Hub`) на `/projects/` добавлен тег и акцент `Tokens Cost -90%`.
   - Карточка `// BLACKOUT_RESILIENCE` на `/` переформулирована под бизнес-кейс (`Business Continuity`): построение отказоустойчивой локальной AI и серверной инфраструктуры для малого бизнеса (12V DC-UPS, Wake-on-LAN, EcoFlow + Cloud Fallback).

### Этап 9. Публикация кейсов `RimWorldLancAIMod` и `Unity/Mono C# Hot-Reload` (`reports/2026-11-18`) — Выполнено
1. **Две новые статьи на 3 языках (`RU / UK / EN`):**
   - `/rimworld-local-llm-24b-rtx3090-agent/` (`ID 71`, рубрики `ai-automation`, `gamedev`): 3-уровневая архитектура (`ReflexSafetySystem` → `BaseArchitect` + 22 семантических сокета → `mistral-small-24b` на RTX 3090 в одной 24 ГБ VRAM с RimWorld 1.6), реальные баги прогонов (`364` дерева, `13` костров, `Steel=3195` vs `0`, `BuildRoof`/`NoRoof`, `Collection was modified`) и эволюция от 2-го дня к 7-му с переходом на макроуправление (`PlaceBlueprintForBuild`, `WorkGiver`, `StoragePriority`), дополнено адаптивной SVG-схемой.
   - `/unity-mono-csharp-hot-reload-assembly-load/` (`ID 72`, рубрики `gamedev`, `ai-automation`): бесшовный C# Hot-Reload в запущенной Unity/Mono-игре через `File.ReadAllBytes` + `Assembly.Load(byte[])` и 4-секундный `live_briefing.txt` (15 живых патчей `v1`–`v15` без единого рестарта), с адаптивной SVG-схемой и кодом `CheckAndRunHotPatch`.
2. **Обновление досье AI-Двойника (`lancerlab-twin.php`):**
   - В системное досье добавлены факты по `RimWorldLancAIMod` (6 589 строк C#, 22 сокета, 15 hot-patch на лету) и `AIVideoBot` (Google Flow MCP + ASS + FFmpeg).
3. **Редизайн страницы «Лаборатория» (`/blog/` и `/category/*`, `RU / UK / EN`):**
   - В `lancerlab-i18n.php` и `lancerlab-styles.php` стандартный вывод полных текстов Twenty Twenty-Four (`core/query`) заменён на адаптивную Bento-сетку (`.ll-lab-grid`, `.ll-lab-card`): шапка с подзаголовком `// LAB_ARCHIVE`, локализованные фильтры рубрик, выделенная верхняя карточка последнего кейса (`// LATEST_CASE`), 2-колоночная сетка карточек с категориями, датой, временем чтения, чистым вырезанным тизером (без утечки SVG/кода) и ссылкой «Читать разбор →».

### Этап 10. Страница `/architect/` (3-этапный RAG/NotebookLM) и кейс КНУБА AI Search + Events Sync — Выполнено
1. **Отдельная страница `/architect/` (`ID 75`, `RU / UK / EN`) и 3-этапный пайплайн (`lancerlab-lab.php`):**
   - Подключён прогрессивный 3-этапный пайплайн (`Mistral 24B` на RTX 3090 + `ll_arch_playbook` из NotebookLM `Deep Research` + стек RAG / векторных БД `Qdrant / pgvector / SQLite-vec`), расширено окно вывода `#ll-arch-out` до `1120 px`.
2. **Статья `/knuba-library-notebooklm-search-and-events-ai/` (`ID 78`, `RU / UK / EN`, рубрики `ai-automation`, `infra`):**
   - Разбор двух продакшен-пайплайнов для `library.knuba.edu.ua`: семантический поиск по сайту через `n8n` + `NotebookLM` (6 веб-источников без ручного вектора) и автокалендарь вебинаров (`Clarivate`, `Elsevier`, `ДНТБ`) через `Keenetic WoL → RTX 3090 (Mistral 24B) → lms unload --all` и WordPress `draft/publish`. Черновики и переводы делегированы локальной `24B` с последующим ревью.
3. **Витрина пайплайнов `/workflows/` (`ID 79`, `lancerlab-workflows.php`, `RU / UK / EN`):**
   - Широкая 2-колоночная сетка `.ll-wf-grid` с фильтрами (`Все`, `AI & RAG`, `RTX 3090 / WoL`, `WordPress / API`), SVG-графами нод (готовые слоты под будущие скриншоты), триггерами/фолбеками и раскрываемой цепочкой нод из реальных JSON-воркфлоу. Переводы карточек делегированы локальной `24B`.

### Этап 11. Актуализация портфолио, резюме и публикация кейса `VectoSound Studio v0.2.0` (`RU / UK / EN`) — Выполнено
1. **Новая статья `/vectosound-studio-local-ai-music-rtx3090/` (`ID 82`, `RU / UK / EN`, рубрики `ai-automation`, `gamedev`):**
   - Полный разбор `VectoSound Studio v0.2.0` (43 012 строк кода: Python FastAPI/PyTorch CUDA + React/TS Tauri v2 + Rust Steamworks, AppID `5670740`, 6-стем Demucs, Beat This!, BTC-170, LUFS DSP, REAPER `.rpp` экспорт, AudioBrick ACE-Step 1.5/CLAP, `8.1 МБ` VRAM в простое, 19 IP-чистых библиотек) с однострочной адаптивной SVG-схемой архитектуры (`p_in_fig == 0`).
2. **Обновление Главной (`/` ID 11), «Проекты» (`/projects/` ID 13) и «Резюме» (`/resume/` ID 14) на `RU / UK / EN`:**
   - На `/` расширена сетка до 8 избранных проектов (`VectoSound Studio`, `RimWorldLancAIMod & C# Hot-Reload`, обновлённый кейс `КНУБА AI Search + Events Sync + DSpace 10`), добавлены прямые CTA-ссылки на `/workflows/` и `/architect/`, обновлён счётчик статей (`15`).
   - На `/projects/` добавлены проекты `#6` (`VectoSound Studio v0.2.0`), `#7` (`RimWorldLancAIMod & Unity/Mono C# Hot-Reload`), `#8` (`Deye Inverter Local Telemetry & Web UI`), обновлены `#1` (`AIVideoBot — Vance & Hart Editorial`) и `#3` (`КНУБА AI Search / Events Sync / 39 журналов / DSpace 10 ДСТУ 8302:2015`).
   - На `/resume/` обновлены навыки (`Tauri v2 / Rust`, `ACE-Step 1.5 / Demucs / CLAP`, `C# / Unity Mono Hot-Reload`, `NotebookLM + n8n`, `Steamworks`, `Deye Solarman V5 / Modbus`), добавлен блок продуктовых R&D-достижений 2025–2026 и ссылки на `/workflows/` и `/architect/`.
3. **AI Двойник (`lancerlab-twin.php`) и фикс i18n (`lancerlab-i18n.php`):**
   - В системное досье Двойника добавлены `VectoSound Studio v0.2.0`, `КНУБА AI Search / Events Sync / DSpace 10`, `AIVideoBot (Vance & Hart)`, `Deye Custom UI`, `/workflows/` и `/architect/`; исправлена украинская опечатка (`блекаути`).
   - В `lancerlab-i18n.php` добавлена локализация `<title>` и `<h1>` для страниц `55` (`/twin/`), `75` (`/architect/`) и `79` (`/workflows/`).
