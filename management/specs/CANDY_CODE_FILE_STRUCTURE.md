# CANDY Code and Asset Structure

Updated: 2027-01-02

## 1. Responsibility

This is the canonical document for stable HP code and public-asset structure, dependencies, and change impact. The full file inventory and current counts are separated into `generated/CANDY_CODE_ASSET_INVENTORY.md`.

## 2. PHP and Source HTML

### 2.1 Primary Route

```text
HP/<page>.php
  → includes `/group/candy/includefile/dataset_base.php` on the server
  → selects `source/<page>.html` from SCRIPT_FILENAME
  → loads the matching `includefile/dataset_<page>.php`
  → applies runtime data through `class.hpgcoder2.php` and `funcs.php`
  → emits HTML
```

The local counterparts are under `HP/includefile/`. Public rendering wrappers use the production `/group/candy/` include path; `/group_test/candy/` is reserved for the separate test environment. Compare the ledger and actual files when adding or changing a page.

### 2.2 Primary Files

| File | Responsibility | Primary dependencies and cautions |
|---|---|---|
| `HP/*.php` | Thin entry point for a public URL | Most only include `dataset_base.php`. Some special entry points have no source file |
| `HP/source/*.html` | Static body, metadata, headings, links, images, JSON-LD, and placeholders | Normally shares a stem with public PHP. A template is not a public page |
| `HP/includefile/dataset_base.php` | Common entry point for source selection, external configuration loading, page-specific dataset routing, HTML link transformation, and final output | A change may affect every page. It requires external session and database settings |
| `HP/includefile/dataset_*.php` | Page-specific or feature-specific data acquisition and replacement | Pairing is not uniform. Check both cases and link transformations |
| `HP/includefile/class.hpgcoder2.php` | Extracts `rep...eot` placeholders and assigns each token to a function | Shared conversion logic; request-specific public debug output is prohibited |
| `HP/includefile/funcs.php` | Common functions for HTML generation from database results, file or external acquisition, headers, and redirects | May affect external communication, databases, and responses |

`dataset_base.php` requires external session and database settings on the production server. Do not copy those values into management documents. Actual database, session, and external-include targets are unverified by local static inspection.

### 2.3 HTTP Access Boundary

- Public PHP directly under `HP` is the formal page route. `HP/source/*.html` remains readable by server-side PHP as generation input but MUST return HTTP `404` when requested directly.
- `HP/includefile/**` remains readable through server-side filesystem includes but MUST return HTTP `403` when requested directly.
- `HP/source/style.css` is a public stylesheet used by formal pages and MUST remain directly retrievable with HTTP `200`.
- The HTTP restriction MUST NOT rename, move, delete, or change the contents of source HTML, include PHP, or the public stylesheet.
- Asset URLs inside source HTML are resolved from the rendered public root. Asset URLs inside CSS, including `HP/source/style.css`, are resolved from the CSS file's own directory. Generated missing-reference checks MUST preserve this distinction.

### 2.4 Placeholders and Runtime Dependencies

- `rep...eot` in source HTML is subject to transformation.
- The switch in `class.hpgcoder2.php` is the implementation for mapping tokens to replacement functions.
- A dataset combines source loading, database results, and common HTML fragments.
- `dataset_base.php` and common classes and functions depend on `$_SERVER`, GET, Cookie, session, databases, and file loading.
- JavaScript also depends on GET, Cookie, localStorage, AJAX, and fetch.
- Management audits MUST NOT read secret values or raw `log/` contents. Record only the existence and location of dependencies.

### 2.5 Special Entry Points

- The former `create.php` web generator and its `dataset_create.php`,
  `dataset_test.php`, `create.html`, and shared-routing anchors are retired and
  MUST remain absent. Normal generation uses the Codex-managed category workflow
  or an explicitly reviewed complete file bundle.
- Do not automatically classify a public PHP file without source or dataset as missing. Mark its structure `SPECIAL`, then use the generated special classification.
- `SPECIAL` is a structural description, not a defect. `INTENTIONAL` with `issues=NONE` MUST NOT be included in problem, deletion, or missing-file reports. Only `UNREVIEWED` or a non-`NONE` issue requires investigation.
- The canonical intended roles for the current intentional special entries belong to `CANDY_OTHER_PAGES_MANAGEMENT.md`; do not create a second page-role list here.

## 3. CSS

### 3.1 Responsibility and Loading

- `css/default.css` is the center of common layout, utilities, and desktop/mobile display.
- `css/girls.css`, `girls_list.css`, `schedule.css`, `news.css`, `movie.css`, `mypage.css`, `system.css`, and related files supplement feature- and page-type styles.
- `source/style.css` contains article styles referenced from area, hotel, and blog source files.
- Treat `colorbox.css`, `jquery.fs.boxer.css`, and related files as pairs with their JavaScript plugins.
- The `<link>` elements in source HTML are the canonical source for actual load order and load origins. Use the generated inventory for current state.

### 3.2 Responsive Rules, Variables, and Overrides

- The primary breakpoints are `max-width: 768px` and `min-width: 769px`.
- Desktop/mobile-specific classes and responsive rules that share the same DOM coexist. Validate both widths after a change.
- CSS variables are limited to some layout values and do not centrally control the entire theme. Verify the declaration source and fallback in actual files.
- Existing CSS contains many `!important` declarations. Do not suppress conflicts with more overrides; verify existing specificity and load order.
- A common-CSS change requires desktop/mobile impact checks on top, each index, representative area/hotel/blog details, girls, and system pages.

## 4. JavaScript

| Family | Responsibility | Dependencies |
|---|---|---|
| `common.js` / `commonLite.js` | Common UI and responsive DOM operations | `window.matchMedia`, DOM IDs/classes, load, and scroll |
| `amadareWebApp2.6.js` / `mdrwbpp2.4.js` | Image deferral, DOM helpers, and communication/storage/cookie helpers | XMLHttpRequest, DOM, localStorage, and Cookie |
| `js/amadare_webapp2.4.php` | PHP delivery entry point loaded as JavaScript from source | Verify the response after PHP execution and server dependencies in the actual environment |
| `amadareAccess.1.0.js` | Reload when a page is restored by back/forward navigation; `amadareAcRec` is kept as an empty function for telephone-button `onClick` calls | `pageshow` event and location. No measurement, Cookie, or external communication |
| `love2.js` | Favorites and related operations | jQuery AJAX, iframe, and DOM |
| `candyTile.js` | Tile placement and resizing | DOM dimensions, resize, and dynamic elements |
| `jquery.*` plugins | Modals, galleries, and related features | jQuery and matching CSS |

The `<script>` elements in source HTML are the canonical loading source. Before changing common JavaScript, verify the target DOM, GET parameters, Cookie names, storage, communication endpoints, and failure behavior. Changes to external endpoints or submitted fields require a separate task and MUST NOT be made automatically from static management documents.

## 5. Images, Movies, and Fonts

| Area | Responsibility |
|---|---|
| `HP/imgHtml/` | Public images referenced from HTML. Category assets are stored under locations such as `new_202601/area`, `hotel`, and `blog` |
| `HP/imgCss/` and images adjacent to CSS | Assets referenced by CSS, including backgrounds |
| `HP/movie/` | Public movies and related assets. Deletion or replacement belongs to the applicable asset and safety routes selected from `codex/WORK_ROUTING.md` Section 5.2 |
| `HP/font/` and related locations | Fonts referenced from CSS |
| `Text_area_data/画像データ/` | Git-managed accepted or candidate source assets before production. Do not treat them as public assets; public HTML uses the copied files under `HP/imgHtml/new_202601/area/` |
| `Text_girl_data/画像データ/` | Git-managed woman images retained locally in `LOCAL_ONLY` state. They are absent from HP and production until an authorized current public reference changes them to `PUBLIC` |
| `Text_hotel_data/画像データ/` | Git-managed accepted hotel-image source pairs. Public HTML never references this folder; local/public page assets use matching copies under `HP/imgHtml/new_202601/hotel/` |

For detail-page images, use the category specification's naming and required count, then synchronize source, OGP, JSON-LD, and alt values. The generated inventory separates required same-content path groups from duplicate candidates. Every required-group path is actively referenced for a distinct desktop or mobile role and MUST NOT be included in problem or deletion-candidate reports. If a required path loses all confirmed references or an unregistered same-hash group appears, the generator moves it to duplicate candidates for review. Machine evaluation alone MUST NOT trigger deletion or replacement.

Explicit `aaaaaaaa...` asset names in category template HTML are generation placeholders, not current missing public assets. The generated inventory MUST list them separately from missing references. The seven source-attached member technical Markdown files and required public `HP/robots.txt` are intentional publication classifications; they MUST remain outside unreviewed publication-candidate reports while their canonical roles remain unchanged.

Hotel-image acceptance and public installation use `CANDY_HOTEL_IMAGE_ASSET_MANAGEMENT.md`. Accepted and local-public same-name files have separate storage responsibilities and MUST have identical SHA-256 values after first installation. A public hotel pair without an accepted-source counterpart remains `LEGACY_PUBLIC_ONLY` and MUST NOT be backfilled or replaced automatically.

Before deletion or replacement, verify HTML, CSS, dynamic PHP/JavaScript references, database references, desktop/mobile display, OGP/JSON-LD, and recovery methods.

Woman records and public/local-only image placement use `CANDY_GIRL_INFORMATION_MANAGEMENT.md`. `codex/data/CANDY_GIRL_INFORMATION.json` is the local structured ledger; `HP/source/template_girls.html` is not a current source and MUST NOT be recreated.

Existing public area-image replacements also pass `.github/scripts/candy_area_image_replacement_guard.py`. The guard compares the Git base and target, checks the accepted/public pair and hash-based content-version references, and is called automatically by the protected production deployment before its FTP plan.

`codex/scripts/candy_area_image_replace.py`, routed through `codex\scripts\candy-area.cmd replace-images`, is the canonical one-command editor for an approved existing area-image pair. It updates the accepted pair, public pair, and every controlled hash-version reference as one rollback-capable transaction, then invokes the replacement guard.

## 6. Current State and Validation

Hotel Text preparation tools:

| Tool | Responsibility |
|---|---|
| `codex/scripts/candy_hotel_text_migration.py` | Detect legacy hotel Text formats, normalize only explicit source values, reject ambiguity or shortage, and validate the result with the current hotel parser before creating or replacing a Text |
| `codex/scripts/candy_hotel_target_gate.py` | Classify current and legacy hotel inputs, aggregate blockers, and allow only eligible new-page targets into production |
| `codex/scripts/candy_hotel_image.py` | Plan one confirmed hotel-image target, render the two deterministic external candidates from clean Earth and Maps captures, record numeric renderer evidence, and recheck candidate files without accepting, installing, or publishing them |

```powershell
codex\scripts\candy-site-state.cmd audit
codex\scripts\candy-site-state.cmd check --target "<slug>"
```

Use `generated/CANDY_CODE_ASSET_INVENTORY.md` for current PHP/source/dataset pairings, dataset_base registrations, CSS/JavaScript load origins, asset counts, missing references, and unreferenced or duplicate candidates.
