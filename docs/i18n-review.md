# Translation review (kk / ru / en)

Generated with `php tools/check_i18n.php --markdown`; notes added during the review on 06.12.2026.

## Script result

```
Reference: en.php, 154 keys

== kk.php: 154 keys ==
  missing (0): —
  extra   (0): —
  same as English (0): —
  empty / TODO (0): —

== ru.php: 154 keys ==
  missing (0): —
  extra   (0): —
  same as English (0): —
  empty / TODO (0): —
RESULT: OK — all languages complete
```

No key was missing in kk.php or ru.php, so nothing had to be added. During the review
terminology was unified and three strings were corrected (marked *Changed in this review*).

## Terminology

| EN | RU | KK |
|---|---|---|
| Home | Главная | Басты бет |
| Education | Образование | Білім |
| Subjects | Предметы | Пәндер |
| Hobbies & achievements | Хобби и достижения | Хобби мен жетістіктер |
| Projects (& skills) | Проекты (и навыки) | Жобалар (мен дағдылар) |
| Plans | Планы | Жоспарлар |
| Contact | Контакты | Байланыс |
| E-mail | Эл. почта | Эл. пошта |
| Major | Специальность | Мамандық |
| Privacy | Конфиденциальность | Құпиялылық |
| Backend developer | бэкенд-разработчик | бэкенд-әзірлеуші |
| OOP | ООП | ОБП |

Rows that were marked **⚠ CHECK** were confirmed by the owner (native Kazakh speaker) on 06.12.2026 without changes.

## All strings

| Key | KK | RU | EN | Note |
|---|---|---|---|---|
| `lang.locale` | kk_KZ | ru_RU | en_US |  |
| `lang.names.kk` | Қазақша | Қазақша | Қазақша | Same in all languages (endonyms) — intended |
| `lang.names.ru` | Русский | Русский | Русский | Same in all languages — intended |
| `lang.names.en` | English | English | English | Same in all languages — intended |
| `lang.short.kk` | ҚАЗ | ҚАЗ | ҚАЗ | Same in all languages — intended |
| `lang.short.ru` | РУС | РУС | РУС | Same in all languages — intended |
| `lang.short.en` | ENG | ENG | ENG | Same in all languages — intended |
| `site.name` | Арсен Әбілмәжін | Арсен Абилмажин | Arsen Abilmazhin | KK uses Kazakh spelling Әбілмәжін (confirmed by owner); RU/EN: Абилмажин / Abilmazhin |
| `site.role` | ҚБТУ студенті, «Ақпараттық жүйелер» | Студент КБТУ, «Информационные системы» | Information Systems student, KBTU |  |
| `site.avatar_alt` | Арсен Әбілмәжіннің портреті | Портрет Арсена Абилмажина | Portrait of Arsen Abilmazhin |  |
| `a11y.skip` | Мазмұнға өту | Перейти к содержимому | Skip to content |  |
| `a11y.menu` | Мәзір | Меню | Menu |  |
| `a11y.lang_label` | Тіл | Язык | Language |  |
| `a11y.main_nav` | Негізгі навигация | Основная навигация | Main navigation | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): «Негізгі навигация» — alternative «Негізгі мәзір» |
| `a11y.social` | Профильдер | Профили | Profiles |  |
| `a11y.new_tab` | жаңа қойындыда ашылады | открывается в новой вкладке | opens in a new tab |  |
| `nav.home` | Басты бет | Главная | Home |  |
| `nav.education` | Білім | Образование | Education |  |
| `nav.subjects` | Пәндер | Предметы | Subjects |  |
| `nav.activities` | Хобби мен жетістіктер | Хобби и достижения | Hobbies & achievements | Changed in this review: unified term Хобби мен жетістіктер / Хобби и достижения / Hobbies & achievements |
| `nav.projects` | Жобалар | Проекты | Projects |  |
| `nav.plans` | Жоспарлар | Планы | Plans |  |
| `nav.contact` | Байланыс | Контакты | Contact |  |
| `footer.updated` | Соңғы жаңарту: | Последнее обновление: | Last updated: |  |
| `footer.updated_date` | 2026 жылғы 6 желтоқсан | 6 декабря 2026 | 6 December 2026 |  |
| `footer.privacy` | Құпиялылық | Конфиденциальность | Privacy |  |
| `footer.built` | PHP-мен жасалған, бақылау құралдарынсыз. | Сделано на PHP, без трекеров. | Built with PHP, no trackers. | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): KK «бақылау құралдарынсыз» for “no trackers” |
| `pages.home.title` | Арсен Әбілмәжін — ҚБТУ студенті, «Ақпараттық жүйелер» | Арсен Абилмажин — студент КБТУ, «Информационные системы» | Arsen Abilmazhin — Information Systems student at KBTU |  |
| `pages.home.description` | ҚБТУ-дың «Ақпараттық жүйелер» мамандығының 3-курс студенті Арсен Әбілмәжіннің жеке сайты: білімі, қызығушылықтары, дағдылары мен жоспарлары. | Личный сайт Арсена Абилмажина, студента 3 курса КБТУ по специальности «Информационные системы»: образование, интересы, навыки и планы. | Personal website of Arsen Abilmazhin, a third-year Information Systems student at KBTU: education, interests, skills and plans. |  |
| `pages.education.title` | Білім — Арсен Әбілмәжін | Образование — Арсен Абилмажин | Education — Arsen Abilmazhin |  |
| `pages.education.description` | ҚБТУ, «Ақпараттық жүйелер» мамандығы, Алматыдағы №15 гимназия және өткен пәндер. | КБТУ, специальность «Информационные системы», гимназия №15 г. Алматы и пройденные предметы. | KBTU, Information Systems major, Gymnasium No. 15 in Almaty and completed subjects. |  |
| `pages.subjects.title` | Пәндер — Арсен Әбілмәжін | Предметы — Арсен Абилмажин | Subjects — Arsen Abilmazhin |  |
| `pages.subjects.description` | ҚБТУ-да өткен пәндер және олардан не үйренгенім: бағдарламалау, дерекқорлар, алгоритмдер, ОБП, желілер. | Пройденные в КБТУ предметы и чему я на них научился: программирование, базы данных, алгоритмы, ООП, сети. | Completed KBTU subjects and what I learned in each: programming, databases, algorithms, OOP, networks. |  |
| `pages.activities.title` | Хобби мен жетістіктер — Арсен Әбілмәжін | Хобби и достижения — Арсен Абилмажин | Hobbies & achievements — Arsen Abilmazhin | Changed in this review: unified term |
| `pages.activities.description` | Тамақ әзірлеу және пісіру, 2023 жылғы грант және сабақтан тыс іс-әрекет. | Готовка и выпечка, грант 2023 года и внеучебная деятельность. | Cooking and baking, the 2023 grant and extracurricular activities. |  |
| `pages.projects.title` | Жобалар мен дағдылар — Арсен Әбілмәжін | Проекты и навыки — Арсен Абилмажин | Projects & skills — Arsen Abilmazhin |  |
| `pages.projects.description` | Курстарда алған дағдыларым және GitHub профиліме сілтеме. | Навыки, полученные на курсах, и ссылка на мой профиль GitHub. | Skills gained in coursework and a link to my GitHub profile. |  |
| `pages.plans.title` | Жоспарлар — Арсен Әбілмәжін | Планы — Арсен Абилмажин | Plans — Arsen Abilmazhin |  |
| `pages.plans.description` | Оқу және мансап жоспарлары: Plata-да бэкенд-әзірлеуші болу. | Планы на учёбу и карьеру: стать бэкенд-разработчиком в Plata. | Study and career plans: becoming a backend developer at Plata. |  |
| `pages.contact.title` | Байланыс — Арсен Әбілмәжін | Контакты — Арсен Абилмажин | Contact — Arsen Abilmazhin |  |
| `pages.contact.description` | Арсен Әбілмәжінмен қалай байланысуға болады және сайттың құпиялылық туралы мәлімдемесі. | Как связаться с Арсеном Абилмажиным, и заявление о конфиденциальности сайта. | How to contact Arsen Abilmazhin, and the privacy statement of this website. |  |
| `pages.notfound.title` | Бет табылмады — Арсен Әбілмәжін | Страница не найдена — Арсен Абилмажин | Page not found — Arsen Abilmazhin |  |
| `pages.notfound.description` | Сұралған бет жоқ. | Запрошенная страница не существует. | The requested page does not exist. |  |
| `home.eyebrow` | Сәлеметсіз бе | Здравствуйте | Hello | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): greeting used twice (eyebrow + h1) in KK/RU; acceptable? |
| `home.title` | Сәлем, мен Арсенмін | Привет, я Арсен | Hi, I'm Arsen |  |
| `home.lead` | Мен Алматыдағы Қазақстан-Британ техникалық университетінің (ҚБТУ) «Ақпараттық жүйелер» мамандығының 3-курс студентімін. Оқу барысында Python, C++ және Java тілдерінде код жазуды, SQL дерекқорларымен жұмыс істеуді, күрделі есептерге шешім ойлап табуды үйрендім және компьютерлік желілердің қалай жұмыс істейтінін түсіндім. Қазіргі басты мақсатым — бэкенд-әзірлеуші болу. | Я студент 3 курса специальности «Информационные системы» в Казахстанско-Британском техническом университете (КБТУ) в Алматы. За время учёбы я научился писать код на Python, C++ и Java, работать с базами данных на SQL, придумывать решения для сложных задач и понимать, как работают компьютерные сети. Сейчас моя главная цель — стать бэкенд-разработчиком. | I'm a third-year Information Systems student at Kazakh-British Technical University (KBTU) in Almaty. During my studies I have learned to write code in Python, C++ and Java, to work with databases in SQL, to come up with solutions for complex problems and to understand how computer networks work. Right now my main goal is to become a backend developer. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.p2` | Бірақ өмір тек оқудан тұрмайды. Бос уақытымда тамақ әзірлеп, тәтті нан-тоқаш пісіремін: бұл — көңілді басқа нәрсеге аударып, өз қолыммен бір нәрсе жасаудың тәсілі. Бұл сайтқа мен туралы ең маңыздысын жинадым: білімім, өткен пәндерім, хоббиім, жетістігім және болашаққа жоспарларым. Сайт үш тілде — қазақ, орыс және ағылшын тілдерінде қолжетімді, сондықтан өзіңізге ыңғайлысын таңдаңыз. | Но жизнь — это не только учёба. В свободное время я готовлю и занимаюсь выпечкой: это способ переключиться и сделать что-то своими руками. На этом сайте я собрал самое важное обо мне — образование, пройденные предметы, хобби, достижение и планы на будущее. Сайт доступен на трёх языках — казахском, русском и английском, так что выбирайте тот, который вам удобнее. | But life is not only about studying. In my free time I cook and bake — it is a way to switch off and make something with my own hands. On this website I have gathered the most important things about me: my education, the subjects I have completed, my hobby, my achievement and my plans for the future. The site is available in three languages — Kazakh, Russian and English — so choose whichever is most comfortable for you. | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): KK «тәтті нан-тоқаш пісіремін» for “bake” — alternative «тоқаш, печенье пісіремін» ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.photo_alt` | Арсен ноутбукпен жұмыс істеп отыр | Арсен работает за ноутбуком | Arsen working on a laptop |  |
| `home.explore` | Сайтта не бар | Что есть на сайте | On this site |  |
| `home.cards.education` | Қазір қайда оқимын: ҚБТУ, мамандығым және университетке дейін бітірген мектебім | Где я учусь сейчас: КБТУ, моя специальность и школа, которую я окончил до университета | Where I study now: KBTU, my major and the school I finished before university | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.cards.subjects` | Университетте өткен пәндерім және әрқайсысы маған не үйреткені туралы қысқаша | Предметы, которые я уже прошёл в университете, и коротко о том, чему меня научил каждый из них | The subjects I have already completed at university and a short note on what each one taught me | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.cards.activities` | Бос уақытымда немен айналысамын, жетістігім және сабақтан тыс уақытым туралы бірер сөз | Чем я занимаюсь в свободное время, моё достижение и пара слов о занятиях вне учёбы | What I do in my free time, my achievement and a few words about activities outside class | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.cards.projects` | Курстарда алған дағдыларым және кодым сақталған GitHub профиліме сілтеме | Навыки, которые я получил на курсах, и ссылка на мой профиль GitHub с кодом | The skills I gained in my courses and a link to my GitHub profile with my code | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.cards.plans` | Әрі қарай қайда бет алғаным: оқу мен болашақ мансабыма қатысты жоспарларым | Куда я двигаюсь дальше: планы на учёбу и на будущую карьеру | Where I am heading next: my plans for my studies and my future career | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.cards.contact` | Менімен байланысудың барлық жолы, хабарлама формасы және сайт деректеріңізді қалай қолданатыны | Все способы со мной связаться, форма для сообщения и то, как сайт обращается с вашими данными | All the ways to reach me, a form for your message and how this site treats your data | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `home.cta` | Хабарласу | Связаться | Get in touch |  |
| `education.title` | Білім | Образование | Education |  |
| `education.lead` | Білім — менің барлық ісімнің негізі. Қазір ҚБТУ-да «Ақпараттық жүйелер» мамандығы бойынша 3-курста оқимын, ал университетке түскенге дейін Алматыдағы №15 гимназияны бітірдім, онда 2011 жылдан 2024 жылға дейін оқыдым. | Образование — основа всего, чем я занимаюсь. Сейчас я учусь на 3 курсе КБТУ по специальности «Информационные системы», а до поступления в университет окончил гимназию №15 в Алматы, где учился с 2011 по 2024 год. | Education is the foundation of everything I do. I am currently a third-year Information Systems student at KBTU, and before entering university I graduated from Gymnasium No. 15 in Almaty, where I studied from 2011 to 2024. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `education.university_h` | Университет | Университет | University |  |
| `education.kbtu_name` | Қазақстан-Британ техникалық университеті (ҚБТУ) | Казахстанско-Британский технический университет (КБТУ) | Kazakh-British Technical University (KBTU) |  |
| `education.kbtu_school` | Ақпараттық технологиялар және инженерия мектебі | Школа информационных технологий и инженерии | School of Information Technology and Engineering | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): official KK/RU name of KBTU School of IT and Engineering (SITE) |
| `education.major_label` | Мамандық | Специальность | Major |  |
| `education.major` | Ақпараттық жүйелер | Информационные системы | Information Systems |  |
| `education.kbtu_period` | 2024 — қазіргі уақыт | 2024 — настоящее время | 2024 — present |  |
| `education.kbtu_year` | 3-курс | 3 курс | 3rd year |  |
| `education.school_h` | Бұрынғы мектеп | Предыдущая школа | Previous school |  |
| `education.school_name` | №15 гимназия, Алматы | Гимназия №15, Алматы | Gymnasium No. 15, Almaty | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): official KK/RU name of the gymnasium |
| `education.school_period` | 2011 — 2024 | 2011 — 2024 | 2011 — 2024 | Same in all languages (years) — intended |
| `education.subjects_link` | Өткен пәндерді қарау | Посмотреть пройденные предметы | See completed subjects | RU changed in this review: «Посмотреть пройденные предметы» |
| `subjects.title` | Өткен пәндер | Пройденные предметы | Completed subjects |  |
| `subjects.lead` | ҚБТУ-да оқу барысында бағдарламалау мен IT саласындағы бірнеше негізгі пәнді өттім. Төменде — әрқайсысы және оның маған не үйреткені туралы қысқаша. | За время учёбы в КБТУ я прошёл несколько ключевых предметов по программированию и IT. Ниже — каждый из них и коротко о том, чему он меня научил. | During my studies at KBTU I have completed several key subjects in programming and IT. Below is each of them, with a short note on what it taught me. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `subjects.list.0.0` | Бағдарламалау принциптері 1 және 2 | Принципы программирования 1 и 2 | Programming Principles 1 & 2 | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): official KK/RU course titles at KBTU |
| `subjects.list.0.1` | Бұл курс екі бөлімнен тұрады. Онда мен бірден екі бағдарламалау тілінде — Python және C++ тілдерінде код жазуды үйрендім. | Этот курс состоит из двух частей. На них я научился писать код сразу на двух языках программирования — Python и C++. | This course has two parts. In them I learned to write code in two programming languages at once — Python and C++. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `subjects.list.1.0` | Дерекқорлар | Базы данных | Databases |  |
| `subjects.list.1.1` | Бұл пәнде SQL тілінде дерекқорларды қалай құруға болатынын түсіндім. Дерекқорлар кез келген дерлік қосымшаның негізінде жатыр, сондықтан бұл білім бэкенд-әзірлеуде маған әсіресе пайдалы болады. | На этом предмете я разобрался, как строить базы данных на языке SQL. Базы данных лежат в основе почти любого приложения, поэтому эти знания особенно пригодятся мне в бэкенд-разработке. | In this subject I figured out how to build databases using SQL. Databases are at the heart of almost every application, so this knowledge will be especially useful for me in backend development. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `subjects.list.2.0` | Алгоритмдер | Алгоритмы | Algorithms |  |
| `subjects.list.2.1` | Бұл пән маған күрделі есептерге шешім ойлап табуды үйретті: алдымен мәселені түсіну, содан кейін оны шешудің жолын табу. | Этот предмет научил меня придумывать решения для сложных задач: сначала разобраться в проблеме, а затем найти способ её решить. | This subject taught me to come up with solutions for complex problems: first understand the problem, then find a way to solve it. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `subjects.list.3.0` | Объектіге бағытталған бағдарламалау | Объектно-ориентированное программирование | Object-Oriented Programming | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): KK abbreviation ОБП (Объектіге бағытталған бағдарламалау) vs ООП |
| `subjects.list.3.1` | Объектіге бағытталған бағдарламалауды Java тілінде өттім. Бұл — менің білетін тілдерімнің тағы бірі, ал ОБП тәсілі көптеген заманауи жобаларда қолданылады. | Объектно-ориентированное программирование я прошёл на языке Java. Это ещё один язык в моём арсенале, а сам подход ООП используется во многих современных проектах. | I completed object-oriented programming in Java. It is one more language in my toolkit, and the OOP approach is used in many modern projects. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `subjects.list.4.0` | Компьютерлік желілер | Компьютерные сети | Computer Networks |  |
| `subjects.list.4.1` | Бұл пәнде компьютерлік желілердің қалай жұмыс істейтінін түсіндім — онсыз ешбір сайт пен қосымша, соның ішінде осы сайт та, жұмыс істей алмайды. | На этом предмете я понял, как работают компьютерные сети — то, без чего не обходится ни один сайт и ни одно приложение, включая этот. | In this subject I learned how computer networks work — something no website or app can do without, including this one. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `activities.title` | Хобби мен жетістіктер | Хобби и достижения | Hobbies & achievements | Changed in this review (was Қызығушылықтар / Интересы / Interests) |
| `activities.lead` | Уақытымның көп бөлігін оқу алады, бірақ барлығын емес. Мұнда — оқудан тыс өмірім туралы аздап: хоббиім, жетістігім және сабақтан тыс іс-әрекет. | Учёба занимает большую часть моего времени, но не всё. Здесь — немного о моей жизни вне учёбы: хобби, достижение и внеучебная деятельность. | Studying takes up most of my time, but not all of it. Here is a little about my life outside of studies: my hobby, my achievement and extracurricular activities. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `activities.hobby_h` | Хобби: тамақ әзірлеу және пісіру | Хобби: готовка и выпечка | Hobby: cooking and baking |  |
| `activities.hobby_p` | Бос уақытымда тамақ әзірлеп, пісіргенді ұнатамын. Маған процестің өзі ұнайды: рецепт таңдау, қамыр илеу және нәтижесін көру — мысалы, суреттегідей шоколад түйіршіктері қосылған печенье. Тамақ әзірлеу — экраннан демалып, өз қолыңмен бір нәрсе жасаудың жақсы тәсілі. | В свободное время я люблю готовить и печь. Мне нравится сам процесс: выбрать рецепт, замесить тесто и увидеть результат — например, печенье с шоколадной крошкой, как на фото. Готовка — хороший способ отдохнуть от экрана и сделать что-то своими руками. | In my free time I like to cook and bake. I enjoy the process itself: choosing a recipe, making the dough and seeing the result — for example, chocolate chip cookies like the ones in the photo. Cooking is a good way to take a break from the screen and make something with my own hands. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `activities.hobby_alt` | Ас үй үстелінде печенье қамыры салынған ыдыс, шоколад қосылған дайын печенье және пеш қолғаптары | Кухонный стол с миской теста для печенья, готовым печеньем с шоколадом и прихватками | A kitchen counter with a bowl of cookie dough, baked chocolate chip cookies and oven mitts |  |
| `activities.hobby_caption` | Шоколад түйіршіктері қосылған печенье пісіру | Выпекаю печенье с шоколадной крошкой | Baking chocolate chip cookies |  |
| `activities.ach_h` | Жетістік | Достижение | Achievement |  |
| `activities.ach_title` | Грант, 2023 | Грант, 2023 | Grant, 2023 |  |
| `activities.ach_p` | 2023 жылы грант ұтып алдым, бұл бағдарламалау дағдыларымның арқасында мүмкін болды. Мен үшін бұл — оқу мен тәжірибеге жұмсалған еңбектің нәтиже беретінінің дәлелі. | В 2023 году я выиграл грант, и это стало возможным благодаря моим навыкам программирования. Для меня это подтверждение того, что усилия, вложенные в учёбу и практику, приносят результат. | In 2023 I won a grant, and it became possible thanks to my programming skills. For me it is proof that the effort I put into studying and practice pays off. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `activities.ach_alt` | Мектеп ғимаратының алдында тұрған үш студент; ортадағысы жақтаудағы сертификатты ұстап тұр | Трое студентов стоят перед зданием школы; стоящий в центре держит сертификат в рамке | Three students standing in front of a school building; the one in the middle holds a framed certificate |  |
| `activities.ach_caption` | Достарыммен бірге — грант кезіндегі сурет (олардың келісімімен жарияланды) | С друзьями — фото с гранта (опубликовано с их согласия) | With friends — grant photo (published with their permission) | Shortened in pre-release review to match docs/content.md |
| `activities.extra_h` | Сабақтан тыс іс-әрекет | Внеучебная деятельность | Extracurricular activities |  |
| `activities.extra_p` | Қазір сабақтан тыс іс-шараларға қатыспаймын. Егер бұл өзгерсе, толығырақ ақпарат осы бөлімде пайда болады. | Сейчас я не участвую во внеучебной деятельности. Если это изменится, подробности появятся в этом разделе. | At the moment I do not take part in extracurricular activities. If that changes, you will find the details in this section. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `projects.title` | Жобалар мен дағдылар | Проекты и навыки | Projects & skills |  |
| `projects.lead` | Мұнда университет курстарында алған дағдыларым және кодым сақталған жерге сілтеме жинақталған. Әр дағды оны меңгерген пәніммен байланыстырылған. | Здесь собраны навыки, которые я получил на университетских курсах, и ссылка на место, где хранится мой код. Каждый навык связан с предметом, на котором я его освоил. | Here you will find the skills I gained in my university courses and a link to where my code is stored. Each skill is linked to the subject in which I learned it. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `projects.skills_h` | Дағдылар | Навыки | Skills |  |
| `projects.source` | Пән: | Предмет: | Course: |  |
| `projects.skills.0.0` | Python, C++ | Python, C++ | Python, C++ | Same in all languages (language names) — intended |
| `projects.skills.0.1` | Бағдарламалау принциптері 1 және 2 | Принципы программирования 1 и 2 | Programming Principles 1 & 2 |  |
| `projects.skills.1.0` | Java, ОБП | Java, ООП | Java, OOP | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): KK uses ОБП, RU ООП, EN OOP |
| `projects.skills.1.1` | Объектіге бағытталған бағдарламалау | Объектно-ориентированное программирование | Object-Oriented Programming |  |
| `projects.skills.2.0` | SQL, дерекқорларды жобалау | SQL, проектирование баз данных | SQL, database design |  |
| `projects.skills.2.1` | Дерекқорлар | Базы данных | Databases |  |
| `projects.skills.3.0` | Алгоритмдік ойлау | Алгоритмическое мышление | Algorithmic thinking |  |
| `projects.skills.3.1` | Алгоритмдер | Алгоритмы | Algorithms |  |
| `projects.skills.4.0` | Желілер негіздері | Основы сетей | Networking basics |  |
| `projects.skills.4.1` | Компьютерлік желілер | Компьютерные сети | Computer Networks |  |
| `projects.projects_h` | Жобалар | Проекты | Projects |  |
| `projects.projects_p` | Әзірге жария жобаларым жоқ. Кодым GitHub-та сақталады — төмендегі сілтеме арқылы профилімді аша аласыз. | Публичных проектов у меня пока нет. Мой код хранится на GitHub — по ссылке ниже можно открыть мой профиль. | I do not have public projects yet. My code is stored on GitHub — use the link below to open my profile. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `projects.github_link` | Менің GitHub профилім | Мой профиль на GitHub | My GitHub profile |  |
| `plans.title` | Жоспарлар | Планы | Plans |  |
| `plans.lead` | Мен үшін қайда бет алып бара жатқанымды түсіну маңызды. Мұнда — жақын болашаққа арналған жоспарларым: оқуда және болашақ мансабымда. | Мне важно понимать, куда я двигаюсь. Здесь — мои планы на ближайшее время: в учёбе и в будущей карьере. | It is important for me to know where I am heading. Here are my plans for the near future — in my studies and in my future career. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `plans.study_h` | Оқу | Учёба | Study |  |
| `plans.study_p` | Қазір ҚБТУ-да «Ақпараттық жүйелер» мамандығы бойынша оқуымды жалғастырып жатырмын. Курстарда үйреніп жүрген нәрселерім — бағдарламалау, дерекқорлар, алгоритмдер және желілер — болашақ жұмысымның іргетасы. | Сейчас я продолжаю учиться в КБТУ по специальности «Информационные системы». То, что я изучаю на курсах, — программирование, базы данных, алгоритмы и сети — это фундамент для моей будущей работы. | I am continuing my studies in Information Systems at KBTU. What I learn in my courses — programming, databases, algorithms and networks — is the foundation for my future work. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `plans.career_h` | Мансап | Карьера | Career |  |
| `plans.career_p` | Басты мансаптық мақсатым — Plata компаниясына бэкенд-әзірлеуші болып жұмысқа орналасу. | Моя главная карьерная цель — устроиться в Plata бэкенд-разработчиком. | My main career goal is to join Plata as a backend developer. | Shortened in pre-release review to match docs/content.md ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `contact.title` | Байланыс | Контакты | Contact |  |
| `contact.lead` | Хабарламаңызға қуанамын — оқу, ықтимал жұмыс туралы немесе жай ғана танысу үшін. Төменде өзіңізге ыңғайлы байланыс тәсілін таңдаңыз: әлеуметтік желілер, электрондық пошта немесе осы беттегі форма. | Буду рад вашему сообщению — по учёбе, по поводу возможной работы или просто чтобы познакомиться. Выберите удобный способ связи ниже: соцсети, электронную почту или форму на этой странице. | I will be glad to receive your message — about studies, a possible job or just to get acquainted. Choose a convenient way to contact me below: social networks, e-mail or the form on this page. | ✎ Expanded 06.12.2026 at owner request ("add more text"); no new facts; wording and personal opinions confirmed by owner 06.12.2026 |
| `contact.links_h` | Профильдер мен пошта | Профили и почта | Profiles and e-mail |  |
| `contact.labels.email` | Эл. пошта | Эл. почта | E-mail | Term: Эл. пошта / Эл. почта / E-mail — used consistently in form labels and errors |
| `contact.labels.github` | GitHub | GitHub | GitHub | Brand names — same in all languages, intended |
| `contact.labels.telegram` | Telegram | Telegram | Telegram | Same in all languages — intended |
| `contact.labels.instagram` | Instagram | Instagram | Instagram | Same in all languages — intended |
| `contact.form_h` | Маған жазу | Написать мне | Write to me |  |
| `contact.form_intro` | Форма хабарламаңызды тексеріп, содан кейін оны сіздің пошта қолданбаңызда дайын хат ретінде ашады. Сайттың өзі ештеңе сақтамайды және жібермейді. | Форма проверяет ваше сообщение, а затем открывает его как готовое письмо в вашем почтовом приложении. Сам сайт ничего не сохраняет и не отправляет. | The form checks your message and then opens it as a ready-made e-mail in your own e-mail app. The website itself does not store or send anything. |  |
| `contact.form.name` | Атыңыз | Ваше имя | Your name |  |
| `contact.form.email` | Эл. поштаңыз | Ваша эл. почта | Your e-mail |  |
| `contact.form.message` | Хабарлама | Сообщение | Message |  |
| `contact.form.required` | міндетті | обязательно | required |  |
| `contact.form.submit` | Тексеру және жалғастыру | Проверить и продолжить | Check and continue |  |
| `contact.form.hint_message` | 10–2000 таңба | 10–2000 символов | 10–2000 characters |  |
| `contact.errors.summary` | Мына қателерді түзетіңіз: | Пожалуйста, исправьте ошибки: | Please correct the following: |  |
| `contact.errors.name_required` | Атыңызды енгізіңіз. | Введите ваше имя. | Please enter your name. |  |
| `contact.errors.name_length` | Атыңыз 2–80 таңбадан тұруы керек. | Имя должно содержать от 2 до 80 символов. | The name must be 2–80 characters long. | KK changed in this review: «Аты» → «Атыңыз» to match the field label |
| `contact.errors.email_required` | Эл. поштаңызды енгізіңіз. | Введите вашу эл. почту. | Please enter your e-mail. |  |
| `contact.errors.email_invalid` | Дұрыс эл. пошта мекенжайын енгізіңіз, мысалы: name@example.com. | Введите корректный адрес эл. почты, например name@example.com. | Enter a valid e-mail address, for example name@example.com. |  |
| `contact.errors.message_required` | Хабарлама жазыңыз. | Напишите сообщение. | Please write a message. |  |
| `contact.errors.message_length` | Хабарлама 10–2000 таңбадан тұруы керек. | Сообщение должно содержать от 10 до 2000 символов. | The message must be 10–2000 characters long. |  |
| `contact.errors.csrf` | Форманың мерзімі өтіп кетті. Оны қайта жіберіңіз. | Срок действия формы истёк. Отправьте её ещё раз. | The form has expired. Please submit it again. |  |
| `contact.success_h` | Дерлік дайын! | Почти готово! | Almost done! | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): KK «Дерлік дайын!» — alternative «Аз қалды!» |
| `contact.success_p` | Хабарламаңыз дайын. Оны пошта қолданбаңызда ашып, жіберу үшін батырманы басыңыз. | Ваше сообщение готово. Нажмите кнопку, чтобы открыть его в почтовом приложении и отправить. | Your message is ready. Press the button to open it in your e-mail app and send it. |  |
| `contact.open_mail` | Хат нобайын ашу | Открыть черновик письма | Open e-mail draft | KK changed in this review: «Хат жобасын ашу» → «Хат нобайын ашу» (жоба = project, clashed with «Жобалар») |
| `contact.mail_subject` | Жеке сайттан хабарлама | Сообщение с личного сайта | Message from your personal website |  |
| `contact.mail_from` | Кімнен: | От: | From: | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): KK «Кімнен:» in the e-mail body |
| `contact.privacy_h` | Құпиялылық туралы мәлімдеме | Заявление о конфиденциальности | Privacy statement |  |
| `contact.privacy.0` | Бұл сайт аналитика, жарнама немесе бақылау құралдарын пайдаланбайды және үшінші тарап сервистерінен ештеңе жүктемейді. | Сайт не использует аналитику, рекламу и средства отслеживания и ничего не загружает со сторонних сервисов. | This website does not use analytics, advertising or tracking tools and does not load anything from third-party services. |  |
| `contact.privacy.1` | Сайт тек техникалық cookie файлдарын сақтайды: таңдаған тіліңізді (бір жылға) және байланыс формасын қорғайтын сессияны. | Сайт хранит только технические cookie: выбранный язык (на один год) и сессию, которая защищает форму обратной связи. | It stores only technical cookies: your language choice (for one year) and a session that protects the contact form. | ✔ Confirmed by owner 06.12.2026 (was ⚠ CHECK): KK «cookie файлдары» — loanword kept, alternative «cookie» |
| `contact.privacy.2` | Байланыс формасы деректеріңізді сақтамайды және жібермейді: ол тек мәтінді тексеріп, хатты сіздің пошта қолданбаңызда дайындайды. | Форма обратной связи не сохраняет и не отправляет ваши данные: она только проверяет текст и готовит письмо в вашем почтовом приложении. | The contact form does not save or send your data: it only checks the text and prepares an e-mail in your own e-mail app. |  |
| `contact.privacy.3` | InfinityFree хостинг-провайдері стандартты сервер журналдарын (IP мекенжайы, кіру уақыты) жүргізуі мүмкін. | Хостинг-провайдер InfinityFree может вести стандартные серверные журналы (IP-адрес, время посещения). | The hosting provider InfinityFree may keep standard server logs (IP address, time of visit). |  |
| `contact.privacy.4` | Мұнда телефон нөмірі, мекенжай, бағалар немесе құжаттар жарияланбайды. Фотосуреттердегі адамдар оларды жариялауға келісім берген. | Здесь не публикуются номер телефона, адрес, оценки и документы. Люди на фотографиях дали согласие на их публикацию. | No phone number, address, grades or documents are published here. People shown in photos have agreed to their publication. |  |
| `notfound.title` | Бет табылмады | Страница не найдена | Page not found |  |
| `notfound.p` | Сіз іздеген бет жоқ немесе басқа жерге көшірілген. | Страница, которую вы ищете, не существует или была перемещена. | The page you are looking for does not exist or has been moved. |  |
| `notfound.back` | Басты бетке өту | Перейти на главную | Go to the home page |  |

## Owner sign-off

| Language | Reviewed by | Date | Result |
|---|---|---|---|
| KK | Arsen Abilmazhin (owner, native speaker) | 06.12.2026 | All 12 ⚠ CHECK rows confirmed, no changes |
| RU | | | |
| EN | | | |
