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

Rows marked **⚠ CHECK** — the owner (native Kazakh speaker) must confirm.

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
| `a11y.main_nav` | Негізгі навигация | Основная навигация | Main navigation | ⚠ CHECK: «Негізгі навигация» — alternative «Негізгі мәзір» |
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
| `footer.built` | PHP-мен жасалған, бақылау құралдарынсыз. | Сделано на PHP, без трекеров. | Built with PHP, no trackers. | ⚠ CHECK: KK «бақылау құралдарынсыз» for “no trackers” |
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
| `home.eyebrow` | Сәлеметсіз бе | Здравствуйте | Hello | ⚠ CHECK: greeting used twice (eyebrow + h1) in KK/RU; acceptable? |
| `home.title` | Сәлем, мен Арсенмін | Привет, я Арсен | Hi, I'm Arsen |  |
| `home.lead` | Мен Алматыдағы Қазақстан-Британ техникалық университетінің (ҚБТУ) «Ақпараттық жүйелер» мамандығының 3-курс студентімін. Python, C++ және Java тілдерінде код жазамын, SQL дерекқорларымен жұмыс істеймін және бэкенд-әзірлеуші болғым келеді. | Я студент 3 курса специальности «Информационные системы» в Казахстанско-Британском техническом университете (КБТУ) в Алматы. Пишу код на Python, C++ и Java, работаю с базами данных на SQL и хочу стать бэкенд-разработчиком. | I'm a third-year Information Systems student at Kazakh-British Technical University (KBTU) in Almaty. I write code in Python, C++ and Java, work with SQL databases and want to become a backend developer. |  |
| `home.p2` | Бос уақытымда тамақ әзірлеп, тәтті нан-тоқаш пісіремін. Бұл сайтта менің білімім, қызығушылықтарым мен жоспарларым үш тілде жинақталған. | В свободное время готовлю и занимаюсь выпечкой. На этом сайте собраны моё образование, интересы и планы на трёх языках. | In my free time I cook and bake. This website brings together my education, interests and plans in three languages. | ⚠ CHECK: KK «тәтті нан-тоқаш пісіремін» for “bake” — alternative «тоқаш, печенье пісіремін» |
| `home.photo_alt` | Арсен ноутбукпен жұмыс істеп отыр | Арсен работает за ноутбуком | Arsen working on a laptop |  |
| `home.explore` | Сайтта не бар | Что есть на сайте | On this site |  |
| `home.cards.education` | ҚБТУ, мамандығым және бұрынғы мектебім | КБТУ, специальность и предыдущая школа | KBTU, my major and previous school |  |
| `home.cards.subjects` | Өткен пәндер және олардан не үйренгенім | Пройденные предметы и чему я на них научился | Completed subjects and what I learned in them |  |
| `home.cards.activities` | Хоббиім, жетістігім және сабақтан тыс уақытым | Моё хобби, достижение и занятия вне учёбы | My hobby, my achievement and activities outside classes |  |
| `home.cards.projects` | Курстардан алған дағдыларым және GitHub | Навыки с курсов и мой GitHub | Skills from my courses and my GitHub |  |
| `home.cards.plans` | Оқу мен мансаптағы жоспарларым | Мои планы на учёбу и карьеру | My plans for study and career |  |
| `home.cards.contact` | Менімен қалай байланысуға болады және сайт деректеріңізді қалай қолданады | Как со мной связаться и как сайт обращается с вашими данными | How to reach me and how this site treats your data |  |
| `home.cta` | Хабарласу | Связаться | Get in touch |  |
| `education.title` | Білім | Образование | Education |  |
| `education.lead` | Қазір ҚБТУ-да оқимын, ал оған дейін Алматыдағы №15 гимназияны бітірдім. | Сейчас я учусь в КБТУ, а до этого окончил гимназию №15 в Алматы. | I study at KBTU; before that I graduated from Gymnasium No. 15 in Almaty. |  |
| `education.university_h` | Университет | Университет | University |  |
| `education.kbtu_name` | Қазақстан-Британ техникалық университеті (ҚБТУ) | Казахстанско-Британский технический университет (КБТУ) | Kazakh-British Technical University (KBTU) |  |
| `education.kbtu_school` | Ақпараттық технологиялар және инженерия мектебі | Школа информационных технологий и инженерии | School of Information Technology and Engineering | ⚠ CHECK: official KK/RU name of KBTU School of IT and Engineering (SITE) |
| `education.major_label` | Мамандық | Специальность | Major |  |
| `education.major` | Ақпараттық жүйелер | Информационные системы | Information Systems |  |
| `education.kbtu_period` | 2024 — қазіргі уақыт | 2024 — настоящее время | 2024 — present |  |
| `education.kbtu_year` | 3-курс | 3 курс | 3rd year |  |
| `education.school_h` | Бұрынғы мектеп | Предыдущая школа | Previous school |  |
| `education.school_name` | №15 гимназия, Алматы | Гимназия №15, Алматы | Gymnasium No. 15, Almaty | ⚠ CHECK: official KK/RU name of the gymnasium |
| `education.school_period` | 2011 — 2024 | 2011 — 2024 | 2011 — 2024 | Same in all languages (years) — intended |
| `education.subjects_link` | Өткен пәндерді қарау | Посмотреть пройденные предметы | See completed subjects | RU changed in this review: «Посмотреть пройденные предметы» |
| `subjects.title` | Өткен пәндер | Пройденные предметы | Completed subjects |  |
| `subjects.lead` | ҚБТУ-да өткен пәндерім және әрқайсысынан не үйренгенім. | Предметы, которые я прошёл в КБТУ, и чему я на каждом из них научился. | Subjects I have completed at KBTU and what I learned in each of them. |  |
| `subjects.list.0.0` | Бағдарламалау принциптері 1 және 2 | Принципы программирования 1 и 2 | Programming Principles 1 & 2 | ⚠ CHECK: official KK/RU course titles at KBTU |
| `subjects.list.0.1` | Python және C++ тілдерінде код жазуды үйрендім — синтаксис негіздерінен бастап өз бетімше жұмыс істейтін бағдарлама жазуға дейін. | Научился писать код на Python и C++ — от основ синтаксиса до самостоятельного написания работающих программ. | I learned to write code in Python and C++ — from basic syntax to writing working programs on my own. |  |
| `subjects.list.1.0` | Дерекқорлар | Базы данных | Databases |  |
| `subjects.list.1.1` | Реляциялық дерекқорларды жобалауды және SQL тілінде сұраныстар жазуды үйрендім. | Научился проектировать реляционные базы данных и писать запросы на SQL. | I learned how to design relational databases and write queries in SQL. |  |
| `subjects.list.2.0` | Алгоритмдер | Алгоритмы | Algorithms |  |
| `subjects.list.2.1` | Күрделі есептерді талдап, оларға шешім ойлап табуды үйрендім. | Научился разбирать сложные задачи и придумывать для них решения. | I learned to break down complex problems and come up with solutions for them. |  |
| `subjects.list.3.0` | Объектіге бағытталған бағдарламалау | Объектно-ориентированное программирование | Object-Oriented Programming | ⚠ CHECK: KK abbreviation ОБП (Объектіге бағытталған бағдарламалау) vs ООП |
| `subjects.list.3.1` | Java тілінде ОБП-ны оқып, бағдарламаны кластар мен объектілерден құруды үйрендім. | Изучил ООП на Java и научился строить программы из классов и объектов. | I studied OOP in Java and learned to build programs out of classes and objects. |  |
| `subjects.list.4.0` | Компьютерлік желілер | Компьютерные сети | Computer Networks |  |
| `subjects.list.4.1` | Компьютерлік желілер қалай жұмыс істейтінін және құрылғылар деректерді қалай алмасатынын түсіндім. | Разобрался, как работают компьютерные сети и как устройства обмениваются данными. | I understood how computer networks work and how devices exchange data. |  |
| `activities.title` | Хобби мен жетістіктер | Хобби и достижения | Hobbies & achievements | Changed in this review (was Қызығушылықтар / Интересы / Interests) |
| `activities.lead` | Оқудан тыс өмірім туралы аздап. | Немного о моей жизни вне учёбы. | A little about my life outside of studies. |  |
| `activities.hobby_h` | Хобби: тамақ әзірлеу және пісіру | Хобби: готовка и выпечка | Hobby: cooking and baking |  |
| `activities.hobby_p` | Бос уақытымда тамақ әзірлеп, пісіргенді ұнатамын — мысалы, шоколад түйіршіктері қосылған печенье. | В свободное время люблю готовить и печь — например, печенье с шоколадной крошкой. | In my free time I like to cook and bake — for example, chocolate chip cookies. |  |
| `activities.hobby_alt` | Ас үй үстелінде печенье қамыры салынған ыдыс, шоколад қосылған дайын печенье және пеш қолғаптары | Кухонный стол с миской теста для печенья, готовым печеньем с шоколадом и прихватками | A kitchen counter with a bowl of cookie dough, baked chocolate chip cookies and oven mitts |  |
| `activities.hobby_caption` | Шоколад түйіршіктері қосылған печенье пісіру | Выпекаю печенье с шоколадной крошкой | Baking chocolate chip cookies |  |
| `activities.ach_h` | Жетістік | Достижение | Achievement |  |
| `activities.ach_title` | Грант, 2023 | Грант, 2023 | Grant, 2023 |  |
| `activities.ach_p` | Бағдарламалау дағдыларымның арқасында 2023 жылы грант ұтып алдым. | Благодаря навыкам программирования в 2023 году я выиграл грант. | Thanks to my programming skills, I won a grant in 2023. |  |
| `activities.ach_alt` | Мектеп ғимаратының алдында тұрған үш студент; ортадағысы жақтаудағы сертификатты ұстап тұр | Трое студентов стоят перед зданием школы; стоящий в центре держит сертификат в рамке | Three students standing in front of a school building; the one in the middle holds a framed certificate |  |
| `activities.ach_caption` | Марапаттау күні достарыммен бірге (олардың келісімімен жарияланды) | С друзьями в день награждения (опубликовано с их согласия) | With friends on the day of the award (published with their permission) |  |
| `activities.extra_h` | Сабақтан тыс іс-әрекет | Внеучебная деятельность | Extracurricular activities |  |
| `activities.extra_p` | Қазір студенттік клубтарға мүше емеспін және ұйымдастырылған сабақтан тыс іс-шараларға қатыспаймын. Оқудан тыс негізгі ісім — тамақ әзірлеу. | Сейчас я не состою в студенческих клубах и не участвую в организованной внеучебной деятельности. Моё основное занятие вне учёбы — готовка. | At the moment I am not a member of student clubs or organised extracurricular activities. My main activity outside classes is cooking. |  |
| `projects.title` | Жобалар мен дағдылар | Проекты и навыки | Projects & skills |  |
| `projects.lead` | Курстарда алған дағдыларым және кодымның қайда екені. | Навыки, которые я получил на курсах, и где лежит мой код. | Skills I gained in my courses and where my code lives. |  |
| `projects.skills_h` | Дағдылар | Навыки | Skills |  |
| `projects.source` | Пән: | Предмет: | Course: |  |
| `projects.skills.0.0` | Python, C++ | Python, C++ | Python, C++ | Same in all languages (language names) — intended |
| `projects.skills.0.1` | Бағдарламалау принциптері 1 және 2 | Принципы программирования 1 и 2 | Programming Principles 1 & 2 |  |
| `projects.skills.1.0` | Java, ОБП | Java, ООП | Java, OOP | ⚠ CHECK: KK uses ОБП, RU ООП, EN OOP |
| `projects.skills.1.1` | Объектіге бағытталған бағдарламалау | Объектно-ориентированное программирование | Object-Oriented Programming |  |
| `projects.skills.2.0` | SQL, дерекқорларды жобалау | SQL, проектирование баз данных | SQL, database design |  |
| `projects.skills.2.1` | Дерекқорлар | Базы данных | Databases |  |
| `projects.skills.3.0` | Алгоритмдік ойлау | Алгоритмическое мышление | Algorithmic thinking |  |
| `projects.skills.3.1` | Алгоритмдер | Алгоритмы | Algorithms |  |
| `projects.skills.4.0` | Желілер негіздері | Основы сетей | Networking basics |  |
| `projects.skills.4.1` | Компьютерлік желілер | Компьютерные сети | Computer Networks |  |
| `projects.projects_h` | Жобалар | Проекты | Projects |  |
| `projects.projects_p` | Әзірге жария жобаларым жоқ. Кодым мен болашақ жобаларым GitHub-та болады. | Публичных проектов у меня пока нет. Мой код и будущие проекты будут на GitHub. | I do not have public projects yet. My code and future projects will be on GitHub. |  |
| `projects.github_link` | Менің GitHub профилім | Мой профиль на GitHub | My GitHub profile |  |
| `plans.title` | Жоспарлар | Планы | Plans |  |
| `plans.lead` | Оқу мен мансапқа қатысты жоспарларым. | Мои планы на учёбу и карьеру. | My plans for study and career. |  |
| `plans.study_h` | Оқу | Учёба | Study |  |
| `plans.study_p` | ҚБТУ-да «Ақпараттық жүйелер» мамандығы бойынша оқуымды жалғастырып жатырмын. | Продолжаю учиться в КБТУ по специальности «Информационные системы». | I am continuing my studies in Information Systems at KBTU. |  |
| `plans.career_h` | Мансап | Карьера | Career |  |
| `plans.career_p` | Мақсатым — Plata компаниясына бэкенд-әзірлеуші болып жұмысқа орналасу. Дерекқорлар, алгоритмдер, ОБП және желілер бойынша өткен курстарым — бэкенд-әзірлеудің негізі. | Моя цель — устроиться в Plata бэкенд-разработчиком. Пройденные курсы по базам данных, алгоритмам, ООП и сетям — основа для бэкенд-разработки. | My goal is to join Plata as a backend developer. The courses I have completed in databases, algorithms, OOP and networks are the foundation for backend development. |  |
| `contact.title` | Байланыс | Контакты | Contact |  |
| `contact.lead` | Маған төмендегі кез келген арна арқылы хабарласа аласыз. | Со мной можно связаться любым из способов ниже. | You can reach me through any of the channels below. |  |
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
| `contact.success_h` | Дерлік дайын! | Почти готово! | Almost done! | ⚠ CHECK: KK «Дерлік дайын!» — alternative «Аз қалды!» |
| `contact.success_p` | Хабарламаңыз дайын. Оны пошта қолданбаңызда ашып, жіберу үшін батырманы басыңыз. | Ваше сообщение готово. Нажмите кнопку, чтобы открыть его в почтовом приложении и отправить. | Your message is ready. Press the button to open it in your e-mail app and send it. |  |
| `contact.open_mail` | Хат нобайын ашу | Открыть черновик письма | Open e-mail draft | KK changed in this review: «Хат жобасын ашу» → «Хат нобайын ашу» (жоба = project, clashed with «Жобалар») |
| `contact.mail_subject` | Жеке сайттан хабарлама | Сообщение с личного сайта | Message from your personal website |  |
| `contact.mail_from` | Кімнен: | От: | From: | ⚠ CHECK: KK «Кімнен:» in the e-mail body |
| `contact.privacy_h` | Құпиялылық туралы мәлімдеме | Заявление о конфиденциальности | Privacy statement |  |
| `contact.privacy.0` | Бұл сайт аналитика, жарнама немесе бақылау құралдарын пайдаланбайды және үшінші тарап сервистерінен ештеңе жүктемейді. | Сайт не использует аналитику, рекламу и средства отслеживания и ничего не загружает со сторонних сервисов. | This website does not use analytics, advertising or tracking tools and does not load anything from third-party services. |  |
| `contact.privacy.1` | Сайт тек техникалық cookie файлдарын сақтайды: таңдаған тіліңізді (бір жылға) және байланыс формасын қорғайтын сессияны. | Сайт хранит только технические cookie: выбранный язык (на один год) и сессию, которая защищает форму обратной связи. | It stores only technical cookies: your language choice (for one year) and a session that protects the contact form. | ⚠ CHECK: KK «cookie файлдары» — loanword kept, alternative «cookie» |
| `contact.privacy.2` | Байланыс формасы деректеріңізді сақтамайды және жібермейді: ол тек мәтінді тексеріп, хатты сіздің пошта қолданбаңызда дайындайды. | Форма обратной связи не сохраняет и не отправляет ваши данные: она только проверяет текст и готовит письмо в вашем почтовом приложении. | The contact form does not save or send your data: it only checks the text and prepares an e-mail in your own e-mail app. |  |
| `contact.privacy.3` | InfinityFree хостинг-провайдері стандартты сервер журналдарын (IP мекенжайы, кіру уақыты) жүргізуі мүмкін. | Хостинг-провайдер InfinityFree может вести стандартные серверные журналы (IP-адрес, время посещения). | The hosting provider InfinityFree may keep standard server logs (IP address, time of visit). |  |
| `contact.privacy.4` | Мұнда телефон нөмірі, мекенжай, бағалар немесе құжаттар жарияланбайды. Фотосуреттердегі адамдар оларды жариялауға келісім берген. | Здесь не публикуются номер телефона, адрес, оценки и документы. Люди на фотографиях дали согласие на их публикацию. | No phone number, address, grades or documents are published here. People shown in photos have agreed to their publication. |  |
| `notfound.title` | Бет табылмады | Страница не найдена | Page not found |  |
| `notfound.p` | Сіз іздеген бет жоқ немесе басқа жерге көшірілген. | Страница, которую вы ищете, не существует или была перемещена. | The page you are looking for does not exist or has been moved. |  |
| `notfound.back` | Басты бетке өту | Перейти на главную | Go to the home page |  |

## Owner sign-off

| Language | Reviewed by | Date | Result |
|---|---|---|---|
| KK | | | |
| RU | | | |
| EN | | | |
