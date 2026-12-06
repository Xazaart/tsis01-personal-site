import re, sys, pathlib, os
root = pathlib.Path(sys.argv[1]); d = root / 'docs'
NF = '**[НЕ ЗАПОЛНЕНО]**'

def read(name): return (d / name).read_text(encoding='utf-8')

def relink(text):
    # targets relative to docs/ -> relative to repo root
    def fix(m):
        t = m.group(1)
        if re.match(r'^(https?:|mailto:|#)', t): return m.group(0)
        if t.startswith('../'): t = t[3:]
        elif not t.startswith(('site/', 'tests/', 'tools/', 'docs/')): t = 'docs/' + t
        return '](' + t + ')'
    return re.sub(r'\]\(([^)\s]+)\)', fix, text)

def body(text, shift=1):
    """drop the '# Title' line, demote headings outside code fences"""
    out, fence = [], False
    lines = text.splitlines()
    if lines and lines[0].startswith('# '): lines = lines[1:]
    for ln in lines:
        if ln.startswith('```'): fence = not fence
        if not fence and re.match(r'^#{1,5} ', ln): ln = '#' * shift + ln
        out.append(ln)
    return relink('\n'.join(out).strip()) + '\n'

def split_sections(text):
    """split on '## ' (outside fences) -> dict title->chunk, plus preamble"""
    parts, cur, fence = {'_pre': []}, '_pre', False
    for ln in text.splitlines():
        if ln.startswith('```'): fence = not fence
        if not fence and ln.startswith('## '):
            cur = ln; parts[cur] = []
        parts[cur].append(ln)
    return {k: '\n'.join(v) for k, v in parts.items()}

design = split_sections(read('design.md'))
keys = list(design)
k_arch = [k for k in keys if k.startswith('## 3.')][0]
k_lic = [k for k in keys if k.startswith('## 5.')][0]
arch = design[k_arch]
i33 = arch.index('### 3.3'); i34 = arch.index('### 3.4')
lang_switch = arch[i33:i34]
design[k_arch] = arch[:i33] + arch[i34:]
design_main = '\n'.join(design[k] for k in keys if k != k_lic)

diagrams = []
for name, title in [('sitemap', 'Sitemap'), ('usecase', 'Use case: language switching (sequence diagram)'), ('components', 'Component diagram')]:
    src = (d / 'diagrams' / f'{name}.mmd').read_text(encoding='utf-8').strip()
    diagrams.append(f'#### {title} — `docs/diagrams/{name}.mmd`\n\n![{title}](docs/diagrams/{name}.png)\n\n```mermaid\n{src}\n```\n')

refl = d / 'reflection.md'
reflection = body(refl.read_text(encoding='utf-8')) if refl.exists() else NF + ' — файл `docs/reflection.md` отсутствует.\n'

R = []
R.append(f"""# TSIS #01 — Personal multilingual website

| | |
|---|---|
| ФИО | Arsen Abilmazhin |
| ID | {os.environ.get('REPORT_STUDENT_ID') or 'указан только в PDF-версии для сдачи (не публикуется в репозитории)'} |
| Курс | Software Engineering — TSIS #01; KBTU, School of Information Technology and Engineering, Information Systems, 3rd year |
| Дата | 06.12.2026 |
| Платформа vibe coding | Claude Code |
| Модель | Claude Opus 5.5 |

<div style="page-break-after: always"></div>

## Содержание
1. Требования и бэклог (T1)
2. Контент, приватность и этика (T2)
3. Дизайн, UML, решения (T3)
4. Реализация и AI-workflow (T4, T7)
5. Мультиязычность (T5)
6. Тестирование и трассируемость (T6)
7. Агентное ревью (T7)
8. Запуск (T8)
9. Рефлексия
- Приложение: лицензии
""")
R.append('## 1. Требования и бэклог (T1)\n\n*Источник: `docs/requirements.md`*\n\n' + body(read('requirements.md')))
R.append('## 2. Контент, приватность и этика (T2)\n\n*Источник: `docs/privacy.md`*\n\n' + body(read('privacy.md')))
R.append('## 3. Дизайн, UML, решения (T3)\n\n*Источник: `docs/design.md` (§3.3 → раздел 5, §5 → Приложение), `docs/diagrams/*.mmd`*\n\n'
         + body(design_main) + '\n### UML-диаграммы\n\n' + '\n'.join(diagrams))
agents = split_sections((root / 'AGENTS.md').read_text(encoding='utf-8'))
impl = '\n'.join(v for k, v in agents.items() if k.startswith(('## Repository structure', '## Commands', '## Conventions')))
ai_log = d / 'ai-log.md'
R.append('## 4. Реализация и AI-workflow (T4, T7)\n\n### 4.1 Реализация\n\n*Источник: `AGENTS.md` (структура, команды, соглашения); архитектура — раздел 3*\n\n'
         + body('# x\n' + impl, shift=2)
         + '\n### 4.2 AI-workflow\n\n*Источник: `docs/ai-log.md`*\n\n'
         + (body(ai_log.read_text(encoding='utf-8'), shift=2) if ai_log.exists() else NF + '\n'))
R.append('## 5. Мультиязычность (T5)\n\n*Источник: `docs/design.md` §3.3*\n\n' + body('# x\n' + lang_switch, shift=0))
R.append('## 6. Тестирование и трассируемость (T6)\n\n*Источник: `docs/tests.md`*\n\n' + body(read('tests.md')))
R.append('## 7. Агентное ревью (T7)\n\n*Источник: `docs/review.md`*\n\n' + body(read('review.md')))
dep = d / 'deployment.md'
R.append('## 8. Запуск (T8)\n\n*Источник: `docs/deployment.md`*\n\n'
         + (body(dep.read_text(encoding='utf-8')) if dep.exists() else NF + '\n'))
R.append('## 9. Рефлексия\n\n' + reflection)
R.append('## Приложение: лицензии\n\n*Источник: `docs/design.md` §5*\n\n' + body('# x\n' + design[k_lic]))
(root / os.environ.get('REPORT_OUT', '01_Report.md')).write_text('\n\n'.join(R), encoding='utf-8')
print('ok')
