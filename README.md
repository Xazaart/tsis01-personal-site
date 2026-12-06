# Arsen Abilmazhin — personal website

Trilingual (Қазақша / Русский / English) personal portfolio of a KBTU
Information Systems student, built for **TSIS #01 — Software Engineering**
(vibe-coded personal website).

- **Stack:** PHP 8 (no framework, no database), HTML, CSS, vanilla JS
- **Hosting:** InfinityFree free subdomain over HTTPS
- **Public URL:** https://arsenabilmazhin.freedev.app/
- **Repository:** https://github.com/Xazaart/tsis01-personal-site
- **Design system:** [`DESIGN.md`](DESIGN.md)
- **Agent instructions:** [`AGENTS.md`](AGENTS.md)

## Run locally
```bash
php -S localhost:8000 -t site
# open http://localhost:8000
```

## Deploy (InfinityFree)
1. Hosting account → **File Manager** (or FTP).
2. Open `htdocs/`, delete the default `index2.html`.
3. Upload the **contents** of `site/` (not the folder itself), including `.htaccess`.
4. Enable the free SSL certificate for the subdomain and open the `https://` URL.

## Documentation
See [`docs/`](docs/): requirements, privacy & ethics, architecture, wireframes,
diagrams (Mermaid), testing & traceability, AI log, code review, reflection.

## Licences
- **Code:** MIT — see [`LICENSE`](LICENSE).
- **Personal content** (texts about the author and photographs in
  `site/assets/img/`): © Arsen Abilmazhin, all rights reserved — not covered by
  the MIT licence.
- **Inter typeface** by Rasmus Andersson — SIL Open Font License 1.1,
  self-hosted in `site/assets/fonts/`.

## Credits
- DESIGN.md adapted from [VoltAgent/awesome-design-md](https://github.com/VoltAgent/awesome-design-md) (MIT): v1 from the `notion` entry; v2 layout ideas from the `spotify` and `pinterest` entries (brand colours, logos and fonts not used)
