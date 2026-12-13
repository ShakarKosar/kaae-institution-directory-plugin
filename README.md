# KAAE Institution Directory

A WordPress plugin prototype for managing KAAE institution records centrally. Institutions are entered once in the dashboard, and the directory and profile pages update automatically.

- Custom post type `kaae_institution` (title, description, normal publication statuses, revisions)
- Taxonomy `kaae_institution_type` ("Institution Type", for example *Private*, *Public (Non-Profit)*)
- "Institution Details" field group built with **Secure Custom Fields (SCF)** and shipped as JSON, including a **Repeater** for accreditation history
- `[kaae_institution_directory]` shortcode for the directory, and an automatic profile on each institution page
- Admin/Editor-only management through custom capabilities
- Translation-ready, with RTL-friendly CSS

## Screenshots

| Editing screen: General Information | Editing screen: Accreditation Information |
|---|---|
| [![Editing screen, General Information tab](https://raw.githubusercontent.com/ShakarKosar/kaae-institution-directory-plugin/main/docs/screenshots/1-editing-general.png)](https://github.com/ShakarKosar/kaae-institution-directory-plugin/blob/main/docs/screenshots/1-editing-general.png) | [![Editing screen, Accreditation Information tab](https://raw.githubusercontent.com/ShakarKosar/kaae-institution-directory-plugin/main/docs/screenshots/2-editing-accreditation.png)](https://github.com/ShakarKosar/kaae-institution-directory-plugin/blob/main/docs/screenshots/2-editing-accreditation.png) |

| Directory | Institution profile |
|---|---|
| [![Institution directory](https://raw.githubusercontent.com/ShakarKosar/kaae-institution-directory-plugin/main/docs/screenshots/3-directory.png)](https://github.com/ShakarKosar/kaae-institution-directory-plugin/blob/main/docs/screenshots/3-directory.png) | [![AUK profile](https://raw.githubusercontent.com/ShakarKosar/kaae-institution-directory-plugin/main/docs/screenshots/4-profile.png)](https://github.com/ShakarKosar/kaae-institution-directory-plugin/blob/main/docs/screenshots/4-profile.png) |

| Editing screen: Accreditation History (Repeater) | Directory card close-up |
|---|---|
| [![Editing screen, Accreditation History tab](https://raw.githubusercontent.com/ShakarKosar/kaae-institution-directory-plugin/main/docs/screenshots/6-editing-history.png)](https://github.com/ShakarKosar/kaae-institution-directory-plugin/blob/main/docs/screenshots/6-editing-history.png) | [![Directory card](https://raw.githubusercontent.com/ShakarKosar/kaae-institution-directory-plugin/main/docs/screenshots/5-directory-card.png)](https://github.com/ShakarKosar/kaae-institution-directory-plugin/blob/main/docs/screenshots/5-directory-card.png) |

Test results: [docs/CHECKLIST.md](https://github.com/ShakarKosar/kaae-institution-directory-plugin/blob/main/docs/CHECKLIST.md)

## Requirements

| | |
|---|---|
| WordPress | 6.5 or later (tested on 7.1.5) |
| PHP | 7.4 or later (tested on 8.5) |
| Custom fields plugin | **Secure Custom Fields (SCF)** 6.x from WordPress.org, **or Advanced Custom Fields PRO**. The **free version of ACF is not enough**: it has no Repeater field, which Accreditation History uses. |

### If SCF / ACF PRO is not active

The plugin still loads and keeps working:

- The post type, taxonomy, directory and profiles still work, and saved values are still shown. They are read straight from post meta, the same place SCF saves them.
- Administrators see a notice in the dashboard saying that SCF or ACF PRO is needed to edit the Institution Details fields.
- If the free version of ACF is active, administrators see a notice that Accreditation History needs the Repeater field from SCF or ACF PRO.
- Nothing produces a PHP error, because every SCF function call is guarded with `function_exists()`.

## Installation

1. Install and activate **Secure Custom Fields**: **Plugins → Add New Plugin**, search "Secure Custom Fields", then **Install Now** and **Activate**. (Or use **ACF PRO**. The free ACF plugin is not supported, because it has no Repeater field.)
2. Install this plugin: **Plugins → Add New Plugin → Upload Plugin**, choose the plugin ZIP from the latest [release](https://github.com/ShakarKosar/kaae-institution-directory-plugin/releases), then **Install Now** and **Activate**.
3. **That's all for the fields.** The "Institution Details" field group is in `acf-json/group_kaae_institution_details.json`, and SCF loads it automatically (Local JSON). It appears on every institution's edit screen without importing anything.
4. Create a page (for example "Institution Directory"), add a **Shortcode** block, and enter:
   ```
   [kaae_institution_directory]
   ```
   To show one type only: `[kaae_institution_directory type="private"]`.

### Optional: import the field group into the database

The field group only needs to be imported if you want it stored in the database instead of loaded from the plugin, for example to move it to another site without this plugin:
**SCF → Tools → Import Field Groups**, then choose `acf-json/group_kaae_institution_details.json`.

When the group is edited in **SCF → Field Groups**, the changes are saved back into the plugin's `acf-json` folder, so the JSON file in Git always matches the live fields.

### Sample content (local test sites only)

`sample-content/` is not part of the installable ZIP. It contains the sample records for AUK and CUE (`institutions.json`) and a command-line script that creates them, together with the "Institution Directory" page. From the WordPress root folder:

```
php wp-content/plugins/kaae-institution-directory/sample-content/import-sample-content.php
```

Running it again updates the same records instead of duplicating them. To add or remove a right-to-left test record with long Arabic and Kurdish text:

```
php wp-content/plugins/kaae-institution-directory/sample-content/import-sample-content.php rtl-test.json
php wp-content/plugins/kaae-institution-directory/sample-content/import-sample-content.php --remove rtl-test.json
```

The sample wording comes from the public KAAE institution pages ([AUK](https://kaae.org/institutions/american-university-of-kurdistan-auk/), [CUE](https://kaae.org/institutions/catholic-university-in-erbil-cue/)). Information KAAE does not publish (contact email, logo) is left empty.

## Plugin structure

```
kaae-institution-directory/
├── kaae-institution-directory.php   Plugin header, constants, loads includes, activation/deactivation
├── uninstall.php                    Removes custom capabilities on delete (content is kept)
├── includes/
│   ├── capabilities.php             Custom capabilities, granted to Administrator and Editor
│   ├── post-types.php               Registers kaae_institution and kaae_institution_type
│   ├── scf.php                      SCF Local JSON paths, acronym validation, "SCF missing" notice
│   ├── helpers.php                  Reading/formatting field values, template loader
│   └── display.php                  Shortcode, profile output, styles, block template
├── templates/
│   ├── directory.php                Directory markup (overridable by a theme)
│   ├── profile.php                  Profile markup (overridable by a theme)
│   └── single-kaae_institution.html Block-theme template for institution pages
├── assets/css/directory.css         Responsive, RTL-aware styles
├── acf-json/
│   └── group_kaae_institution_details.json   SCF field group definition
├── languages/
│   └── kaae-institution-directory.pot        Translation template
└── sample-content/                  Sample data and import script (not in the ZIP)
```

The main parts are kept separate:

- **Registration** (`post-types.php`, `capabilities.php`) only describes the data.
- **Field definitions** live in `acf-json/`.
- **Logic** (`helpers.php`, `display.php`) prepares the data.
- **Markup** (`templates/`) only prints it, and **styles** are in `assets/`.

A theme can override either template by copying it to `yourtheme/kaae-institution-directory/directory.php` or `profile.php`.

## Storage approach

| Data | Stored as | Why |
|---|---|---|
| Name | Post title (`wp_posts.post_title`) | Every institution has one; WordPress uses it for links, search and the admin list |
| Description | Post content (`wp_posts.post_content`) | Long formatted text; edited with the normal block editor |
| Draft / published / private | Post status | WordPress's built-in publication workflow and access rules apply automatically |
| Institution Type | Taxonomy terms (`wp_terms`, `wp_term_relationships`) | A small set of reusable values shared by many institutions; can be filtered and listed |
| Acronym, city, website, email, logo, ALO, phase, status, date | Post meta (`wp_postmeta`), via SCF | Single values that belong to one institution; SCF provides the editing screen and validation |

SCF saves each field as two meta rows: `institution_city = "Erbil"`, and `_institution_city = "field_kaae_institution_city"`, a reference that tells SCF which field definition the value belongs to. The logo is stored as an attachment ID, and the date as `Ymd` (for example `20260707`).

The accreditation history Repeater is stored as a row count plus one meta row per sub field:

```
accreditation_history                        = 2
accreditation_history_0_action_date          = 20260302
accreditation_history_0_action_title         = Virtual visit
accreditation_history_0_action_description   = To note the virtual visit on ...
accreditation_history_1_action_date          = 20260707
...
```

`kaae_id_get_history()` reads these rows directly from post meta, so the history keeps showing even if SCF is deactivated.

### Custom post type vs taxonomy vs custom field

- **Custom post type**: a new *kind of content*, with its own admin menu, URLs and permissions. Each institution is one record, like a post or a page.
- **Taxonomy**: a way to *group* records using shared terms. "Private" is one term used by many institutions, and renaming it updates all of them.
- **Custom field**: one *piece of data* about a single record, such as its city or ALO's name. Each value belongs to one institution only.

## Field group: Institution Details

The fields are split into three tabs:

| Tab | Field | Name | Type | Rules |
|---|---|---|---|---|
| General Information | Institution acronym | `institution_acronym` | Text | Required; 2–15 letters, numbers, `&` or `-` (custom validation) |
| | City | `institution_city` | Text | Required, max 60 characters |
| | Institution logo | `institution_logo` | Image | JPG/PNG/WebP/SVG, max 2 MB |
| Contact Details | Website | `institution_website` | URL | Must be a valid URL |
| | Contact email | `institution_contact_email` | Email | Must be a valid email |
| Accreditation Information | Accreditation Liaison Officer (ALO) | `alo_name` | Text | Max 120 characters |
| | Accreditation phase | `accreditation_phase` | Select | Required |
| | Phase status | `phase_status` | Select | Optional |
| | Relevant accreditation date | `accreditation_date` | Date Picker | Required **when shown** (see below) |
| Accreditation History | Accreditation history | `accreditation_history` | Repeater | Optional; any number of rows |
| | ↳ Date | `action_date` | Date Picker | Required in each row |
| | ↳ Action title | `action_title` | Text | Required in each row, max 150 characters |
| | ↳ Description | `action_description` | Text Area | Optional |

### Accreditation history (Repeater)

An institution goes through several accreditation actions over time, such as visits, Board decisions and status changes. The number of actions isn't fixed, so a fixed set of fields can't hold them. A Repeater lets editors add one row per action, with a date, a title and an optional description.

- **Order:** on the profile, rows are sorted newest first by date, so editors can add them in any order.
- **Display:** each row is shown in a timeline under **Accreditation History**.
- **Empty rows:** rows without a title are skipped, an empty description is not printed, and the whole section is hidden when there are no rows.
- **Collapsed view:** in the editor, collapsed rows show their title, which keeps long histories easy to scan.

### Conditional logic

The **Relevant accreditation date** field only appears when a **Phase status** has been selected.

The date records when a status was granted, so it only means something once there is a status. While a phase is still under review, the date field is hidden, and editors are never asked for a date that doesn't exist yet. As soon as a status is chosen, the date appears and becomes required. A granted status can't be saved without its date, and SCF skips validation for hidden fields, so the rule never blocks records that are still under review.

### Phase and status terminology

The choices use KAAE's published wording:

- **Phases:** Eligibility, Candidacy, Initial Accreditation. These are the phases named on the [KAAE institution pages](https://kaae.org/commissions/che/institutions/) and the [KAAE FAQ](https://kaae.org/faqs/).
- **Phase statuses:**
  - "Eligibility Status Granted" is the status currently published for AUK and CUE.
  - "Candidacy Status Granted" and "Initial Accreditation Granted" follow the same pattern. KAAE's accreditation actions refer to "the grant of Candidacy Status".

  The choice values are the published labels themselves, so they can be updated in the field group as KAAE adds new statuses.

## Permissions and publication behaviour

- The post type uses its own capabilities (`edit_kaae_institutions`, `publish_kaae_institutions`, `read_private_kaae_institutions`, ...) with `map_meta_cap`. When the plugin is activated, they are given to **Administrator** and **Editor** only.
  - **Authors, Contributors and Subscribers** can't see the Institutions menu, and they can't create, edit or delete records.
  - Institution types can be managed by roles with `manage_categories` (Administrator, Editor). Assigning a type requires `edit_kaae_institutions`.
- The directory only queries `post_status = publish`. Drafts, pending, scheduled and private records never appear there, even for logged-in administrators.
- Single profiles follow WordPress's normal rules:
  - Drafts can only be previewed by users who can edit them.
  - Private records are visible only to users with `read_private_kaae_institutions`. For everyone else they return a 404.
- **Password-protected** institutions:
  - On the profile, visitors see only WordPress's password form. The description, custom fields (contact details, ALO, accreditation information) and history are not output until the correct password is entered.
  - In the directory, the card shows only the title ("Protected: …") and a "This profile is password protected" note, with no logo, acronym, city, type, phase or status.
- To give another role access, filter `kaae_id_managing_roles` and re-activate the plugin.

## Security

- **Escaping on output.** Every value is escaped where it is printed: `esc_html`, `esc_url` and `esc_attr`. Logos are built with `wp_get_attachment_image()`.
- **Validation before output:**
  - Websites must pass `wp_http_validate_url()`, and emails must pass `is_email()`.
  - An invalid or deleted logo produces no `<img>` at all, so there are no broken images.
- **No custom save handlers.** All saving goes through WordPress and SCF, which handle nonces and capability checks. The plugin adds no forms, AJAX endpoints or REST routes of its own, so there is nothing extra to protect.
- **Blocked direct access.** Every PHP file exits if loaded outside WordPress, and the sample-content script only runs from the command line.
- **Debug check.** Tested with `WP_DEBUG`, `WP_DEBUG_LOG` and `SCRIPT_DEBUG` on. The plugin logged no notices, warnings or errors.

## Translation and right-to-left support

- **Translatable labels.** Every interface label uses WordPress translation functions with the `kaae-institution-directory` text domain, and `languages/kaae-institution-directory.pot` is the template for translators. To translate, create `kaae-institution-directory-ar.po` and `kaae-institution-directory-ckb.po` from it (Poedit or Loco Translate) and save the compiled `.mo` files in `languages/`.
- **RTL layout.** The CSS uses logical properties (`margin-block`, `padding-inline`, `text-align: start`) and grid/flex layouts, so the layout mirrors automatically when the page direction is RTL.
- **Mixed-direction text.** Names, descriptions and values are printed with `dir="auto"`, so Arabic or Kurdish text shows right-to-left correctly even inside an English (LTR) page.
- **Long text.** Long names and descriptions wrap (`overflow-wrap: anywhere`), and cards and detail rows grow with their content instead of overflowing.

### Working with TranslatePress

TranslatePress translates the page as it is rendered, so the plugin needs no special integration:

1. **Interface labels** ("Phase", "Contact Details", "View profile") can be translated in two ways: with the `.po`/`.mo` files above, which TranslatePress uses automatically when present, or directly in TranslatePress's visual editor.
2. **Content entered in SCF** (city, ALO name, description) is part of the rendered page, so translators click on it in the TranslatePress editor and translate it like any other text. One record per institution serves all languages.
3. **Phase and status choices** are fixed strings that repeat on every record, so each one only needs translating once.
4. **Direction.** When TranslatePress switches to Arabic or Kurdish, it sets the language and `dir="rtl"` on the page. The logical-property CSS then mirrors the layout without separate RTL stylesheets.
5. **Links.** Institution and directory URLs work with TranslatePress's language prefixes (`/ar/`, `/ckb/`). The "Back to the institution directory" link is built for each visitor in their current language. Only the directory page's ID is cached, never its URL, so an Arabic or English visitor is never sent to the Kurdish directory (or the other way round). With TranslatePress the language is added to the URL; with Polylang or WPML the translated copy of the directory page is used.

Fields that never need translating, such as the acronym, website and email, can be excluded in **TranslatePress → Advanced → Exclude strings** if needed.

## Building the release ZIP

The installable ZIP is built directly from a Git tag with `git archive`, so every file in it is byte-for-byte the same as the tagged source on GitHub. Uncommitted changes can never end up in a release.

```
git add -A
git commit -m "Version 1.1.1"
git tag v1.1.1
git push origin main v1.1.1
powershell -ExecutionPolicy Bypass -File build-zip.ps1 -Tag v1.1.1
```

The script refuses to build if the tag is missing, if the plugin version inside the tagged code doesn't match the tag name, or if the tag hasn't been pushed to GitHub yet.

The result is `dist/kaae-institution-directory-plugin.zip`, with a `kaae-institution-directory/` folder inside. Files marked `export-ignore` in `.gitattributes` are left out: `docs/`, `sample-content/` and the build script.

## Changelog

### 1.1.1
- **Release ZIP is built from the Git tag** (`git archive`), so the ZIP and the GitHub source match exactly. The 1.1.0 ZIP was built from the working folder before some code comments and blank lines were removed, so three files (`includes/display.php`, `includes/helpers.php`, `templates/directory.php`) differed from the tag in comments and blank lines only.
- **README links** to the screenshots and test checklist now point to their GitHub pages, because those files are not included in the ZIP.
- **Small fix:** permanently deleting the directory page now clears the cached page ID straight away. Before, the cache was only cleared when the page was saved or trashed, and otherwise expired within a day.

### 1.1.0
- **Password-protected institutions:** custom fields, description and history are hidden on the profile and in the directory until the password is entered.
- **Language-aware directory link:** "Back to the institution directory" keeps the visitor's current language (TranslatePress, Polylang, WPML). Version 1.0.0 cached the URL itself, so the first visitor's language was reused for everyone.
- **Accreditation date:** hidden when no phase status is selected, even if an old date is still stored.
- **Media-only descriptions:** a description that contains only an image, video, audio or embed is now shown.
- **Requirements:** SCF or ACF PRO is required, and the free ACF version is not supported. An admin notice appears if the free ACF is active.

### 1.0.0
- First version.

## Optional extension: included

The assignment's optional extension, an SCF **Repeater** for accreditation history with a date, action title and description, is included. See [Accreditation history (Repeater)](#accreditation-history-repeater) above.

The sample rows for AUK and CUE use the accreditation actions published on their KAAE pages: the virtual visit, and the July 7, 2026 decision granting Eligibility status. That wording now lives in the history instead of in each institution's description.
