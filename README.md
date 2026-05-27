# Prague has clowns — WordPress theme

Custom classic WP theme postavený podle V1B wireframů. **Block editor pro obsah, PHP šablony pro layout** — moderní hybrid: klient edituje obsah po blocích (vč. block patterns), ale custom CPT loops a layout sedí v PHP a fungují spolehlivě.

Brand: **Bungee Inline** chunky display · cream paper · chartreuse halftone · vermilion + electric purple.

## Status

Verze `0.1.0`. Připravený pro **WP Playground** a normální WP 6.5+ instalaci.

**Co je implementované:**
- Classic theme s block editorem pro post content
- `theme.json` s brand tokens (barvy, fonty, spacing) — funguje i v classic theme od WP 5.9+
- Custom post types: **Show**, **Course**, **Guest**
- Metaboxy pro datum, venue, ticket URL, kapacita kurzu, country host, atd.
- Šablony (PHP): `front-page.php`, `archive-phc_show.php`, `single-phc_show.php`, `archive-phc_course.php`, `single-phc_course.php`, `page.php`, `page-about.php`, `header.php`, `footer.php`, `index.php`
- Block patterns pro hero, CTA strip, manifesto, newsletter (klient může vložit do libovolného Page postu)
- Sticky header, twin-column SHOWS / KURZY layout, halftone hero
- Polylang ready (`pll_the_languages` call v headru)
- **Donate** sekce je vyznačená pomocí HTML komentářů `<!-- phc-donate-start ... phc-donate-end -->` — odkomentuj až bude implementace

**Co dělá developer dál:**
- Polylang setup (instalace, jazyky, string translations)
- ACF Pro pokud chce hezčí UI než vanilla meta boxes
- Donate integrace (Darujme.cz / GiveWP / Stripe)
- Newsletter form (Mailchimp / Brevo / vlastní)
- Self-host fonty (zatím Google Fonts CDN)
- Image optimizace + lazy loading
- Cookie consent (CZ povinný)
- SEO meta tags (Yoast / Rank Math)
- Bezpečnostní hardening

---

## Setup

### A) WP Playground (nejrychlejší test)

1. Otevři https://playground.wordpress.net
2. `Site → Upload theme` → nahraj zip
3. Aktivuj téma
4. **Vytvoř testovací obsah:**
   - **Shows → New show**: vyplň název, popis, datum (panel vpravo dole "Show details"), venue, ticket URL
   - **Courses → New course**: stejně, vyplň "Course details"
   - **Guests → New guest**: jméno, country, role
5. **Nastav homepage:**
   - Pages → New → název "Domů" → Publish
   - Settings → Reading → "A static page" → Homepage = "Domů"
   - `front-page.php` se použije automaticky
6. **About stránka:**
   - Pages → New → "About" → vpravo Page attributes → Template = "About · soubor · hosti" → Publish

### B) Lokální WP

Stáhni zip, rozbal do `wp-content/themes/prague-has-clowns/`, aktivuj v adminu.

### C) Polylang

1. Plugins → Add new → `Polylang`
2. Languages → Add Czech + English
3. Settings → Languages → URL: zvol `/cs/ /en/` nebo doménový mode
4. Settings → Languages → Custom post types: zaškrtni `Shows`, `Courses`, `Guests`
5. V postu uvidíš jazykový selector

---

## Struktura souborů

```
prague-has-clowns/
├── style.css                      ← theme header
├── theme.json                     ← brand tokens (colors, fonts, spacing)
├── functions.php                  ← theme bootstrap, asset enqueue
├── header.php
├── footer.php
├── index.php                      ← blog/fallback list
├── front-page.php                 ← homepage (V1B twin-column SHOWS / KURZY)
├── archive-phc_show.php           ← /shows
├── single-phc_show.php            ← /shows/[slug]
├── archive-phc_course.php         ← /courses
├── single-phc_course.php          ← /courses/[slug]
├── page.php                       ← generická stránka
├── page-about.php                 ← About · soubor · hosti (Page Template)
├── README.md
├── assets/
│   └── css/
│       └── theme.css              ← brand utility CSS (halftone, sticky CTA, atd.)
├── inc/
│   ├── cpt.php                    ← Show, Course, Guest registrace + metaboxy
│   └── patterns.php               ← block pattern kategorie
└── patterns/
    ├── hero-halftone.php          ← block patterns
    ├── cta-strip.php
    ├── manifesto.php
    └── newsletter.php
```

---

## Brand tokeny (theme.json → CSS vars)

| Token | CSS var | Hex |
|---|---|---|
| Ink | `--wp--preset--color--ink` | `#1a1814` |
| Paper | `--wp--preset--color--paper` | `#f4e8c4` |
| Vermilion (display) | `--wp--preset--color--accent` | `#e8451e` |
| Halftone green | `--wp--preset--color--green` | `#9dc340` |
| Electric purple | `--wp--preset--color--purple` | `#7841b8` |
| Display font | `--wp--preset--font-family--display` | Bungee Inline |
| Mono font | `--wp--preset--font-family--mono` | VT323 |
| Body font | `--wp--preset--font-family--body` | Patrick Hand |

---

## Donate (zatím zakomentované)

Hledej v souborech `phc-donate-start` a `phc-donate-end`:

```bash
grep -rn "phc-donate" prague-has-clowns/
```

Najdeš sekce v `header.php` a `front-page.php`. Odstraň HTML komentáře a doplň reálné odkazy / integraci.

---

## Test data (rychle do adminu)

**Show**
- Title: *Collection of stupidity #4* · Date: 2026-06-14 · Time: 20:00 · Venue: Alfred ve dvoře · Price: 250 Kč · Partner: GoOut · Ticket URL: https://goout.net/…

**Course**
- Title: *Začátečníci I.* · Start: září 2026 · Duration: 6 týdnů · Level: bez zkušeností · Capacity: 16 · Signed: 9 · Apply URL: mailto:info@clowns.cz

**Guest**
- Title: *Trygve Wakenshaw* · Country: NZ · Role: umělecký garant

---

Wireframy a designové předlohy: `Homepage Wireframes.html` → V1B "Halftone loud".
