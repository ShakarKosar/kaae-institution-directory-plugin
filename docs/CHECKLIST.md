# Test Checklist

Tested on a local XAMPP site: WordPress 7.1.5, PHP 8.5, Secure Custom Fields, Twenty Twenty-Five (child theme).
`WP_DEBUG`, `WP_DEBUG_LOG` and `SCRIPT_DEBUG` were on during all tests.

Test accounts: `test-editor` (Editor), `test-author` (Author), `test-subscriber` (Subscriber) and the site Administrator.

## Version 1.1.1 retest (second review)

The plugin code is the same as 1.1.0, apart from one small cache fix (see the README changelog), so this round re-checks everything on the local site.

**Setup**
- TranslatePress 3.4.2 with English + Kurdish.
  - **Arabic:** the free version allows two languages at a time, so I temporarily switched Kurdish to Arabic, ran the Arabic checks, then switched back.
  - **Not tested:** switching directly from Kurdish to Arabic, because the free version can't have both enabled at once.
- **Temporary test institutions:** password-protected (password `kaae-test`), private, draft, image-only description, video-only description, phase status removed with an old date still stored, and minimal fields. All were deleted afterwards.
- **Logins:** Editor, Author and Subscriber were tested with real logins. The Administrator was tested with a temporary local `test-admin` account (real login), deleted afterwards.
- **Results:** 54 automated checks + 13 Arabic checks + 9 Administrator checks: **all passed**. Clearing and restoring the status was tested by hand in the editor.

### 1. Language links when switching languages

| Check | English | Kurdish (`/ckb/`) | Arabic (`/ar/`) |
|---|---|---|---|
| "Back to the institution directory" link | `/institutions/` | `/ckb/institutions/` | `/ar/institutions/` |
| Visitors in different languages one after another (cold cache) | Never sent to another language's directory | ✅ | ✅ |
| TranslatePress switcher on a profile | Links to the same institution in Kurdish / Arabic | Links to the same institution in English | Links to the same institution in English |
| Directory card links | Stay in English | Stay under `/ckb/` | Stay under `/ar/` |

### 2. Password-protected profiles

| Check | English | Kurdish | Arabic |
|---|---|---|---|
| Before password: only the password form; no fields, description or history in the HTML | ✅ | ✅ | ✅ |
| Before password: directory card shows title + "This profile is password protected." only | ✅ | — | ✅ |
| After entering the password: ALO, email, history and description shown | ✅ | ✅ | ✅ |
| After entering the password: directory card shows its details | ✅ | — | — |

### 3. Access by role (real logins)

| Check | Administrator | Editor | Author | Subscriber | Visitor |
|---|---|---|---|---|---|
| Institutions list | 200 | 200 | 403 | 403 | — |
| Edit AUK | 200 | 200 | 403 | 403 | — |
| Add new institution | 200 | 200 | 403 | 403 | — |
| Institution Types screen | 200 | — | — | — | — |
| Update through the REST API | 200 | 200 | 403 | 403 | — |
| View a private institution | 200 | 200 | 404 | 404 | 404 |
| Preview a draft | 200 | — | — | — | 404 |

### 4. Clearing and restoring the accreditation status

Done in the real editor as the test Editor, on an institution with "Candidacy Status Granted" and the date June 1, 2026.

| Step | Database | English profile | Kurdish profile |
|---|---|---|---|
| Clear the status and save | status empty, **date 20260601 still stored** | No status row, no date row | No status row, no date row |
| Restore the status and save | status restored, same date | Status + "June 1, 2026" | Status + "حوزه‌یران 1, 2026" (month localized) |

- The directory card loses its status badge when the status is cleared, and gets it back when the status is restored.
- In Arabic, a record with the status removed shows no status or date row, and a record with a status shows both.

### 5. Descriptions with only an image or video

| Check | English | Arabic |
|---|---|---|
| Image-only description | `<img>` shown | `<img>` shown (image loads on mobile) |
| Video-only description | `<video>` shown | `<video>` shown |

### 6. SCF active and inactive

| Check | Result |
|---|---|
| Profile HTML for AUK, CUE, a status-removed record and an image-only record | **Identical** with SCF active and inactive |
| Directory HTML | **Identical** with SCF active and inactive |
| Password protection with SCF inactive | Still hides all fields |
| Admin notice with SCF inactive | "…needs Secure Custom Fields (SCF) or Advanced Custom Fields PRO…" |

### Layout

| Check | Result |
|---|---|
| Arabic directory and image-only profile at 375px, RTL | Page width 375px; no section or card overflows |

### Release ZIP

The ZIP is built with `git archive` from the `v1.1.1` tag (`build-zip.ps1 -Tag v1.1.1`), so its files come straight from the tagged commit.
- **Before building**, the script checks that the plugin version in the tag matches the tag name, and that the tag is already on GitHub.
- **How it's checked:** download the ZIP from the GitHub release and compare every file byte for byte with `git show v1.1.1:<file>`.
- **Same method tested on 1.1.0:** a dry run on `v1.1.0` matched all 15 files exactly.

### Debug log

There were no notices, warnings or errors from the plugin. Other lines in the log come from WPForms (cron) and from my own test scripts.

### Not covered

- **Interface labels** (section titles, row labels, "Back to the institution directory") are still in English on the Kurdish and Arabic pages. No Kurdish or Arabic translation (`.po`/`.mo`, or TranslatePress string translations) has been added yet; the `.pot` template is ready for translators.

---

## Version 1.1.0 retest (after review)

Extra setup for this round:
- TranslatePress 3.4.2 with **English + Kurdish**.
- The free TranslatePress allows two languages at a time, so **English + Arabic** was tested by temporarily switching Kurdish to Arabic, then switching back.
- Permalinks set to "Post name", which TranslatePress needs for `/ckb/` and `/ar/` URLs.

Temporary test institutions were created for each case and deleted afterwards.

### Fixes

| # | Fix | Test | Result |
|---|---|---|---|
| 1 | Password-protected profiles | Visitor opens a password-protected profile | Only the password form; ALO, email, description and history are **not in the HTML** |
| 1 | | Same profile after entering the password | All fields, description and history shown |
| 1 | | Directory card for that institution | Title ("Protected: …") + "This profile is password protected." only; no acronym, city, type, phase or status |
| 2 | Directory link language | **Old v1.0.0 code, reproduced:** Kurdish visitor first, then English visitor | English visitor was sent to `/ckb/institutions/` (bug confirmed) |
| 2 | | **New code:** Kurdish → English → Kurdish → English visitors | `/ckb/institutions/` → `/institutions/` → `/ckb/institutions/` → `/institutions/` ✅ |
| 2 | | Arabic visitors (English + Arabic setup) | `/ar/institutions/` ✅; English stays `/institutions/` ✅ |
| 3 | Date after status removed | Status removed, old date still stored | No "Accreditation Date" row ✅ |
| 3 | | Status selected again / date changed / status removed again | Date shown / new date shown / hidden again ✅ |
| 4 | Media-only description | Description with only an image block | `<img>` shown ✅ |
| 4 | | Description with only a video block | `<video>` shown ✅ |
| 5 | Requirements | README, plugin header and admin notice | Say SCF or ACF PRO; free ACF triggers a notice about the missing Repeater |

### Languages and screens

| Language | Desktop | Mobile (375px) |
|---|---|---|
| English | ✅ | ✅ no horizontal scroll; password form only on protected profile |
| Kurdish (`/ckb/`, RTL) | ✅ grid mirrors | ✅ no horizontal scroll; cards and back link stay in `/ckb/` |
| Arabic (`/ar/`, RTL) | ✅ grid mirrors; protected card hidden | ✅ no horizontal scroll; long Arabic/Kurdish name, description and history row wrap; timeline mirrors |

RTL was checked with `dir="rtl"` on the page. On the live site, WordPress sets this automatically when the Arabic/Kurdish language packs are installed.

### Roles (Administrator, Editor, Author, Subscriber)

| Check | Admin | Editor | Author | Subscriber |
|---|---|---|---|---|
| Institutions menu / create | ✅ | ✅ | ❌ | ❌ |
| Edit / delete / publish | ✅ | ✅ | ❌ | ❌ |
| Read private / draft | ✅ | ✅ | ❌ | ❌ |
| Edit a password-protected institution | ✅ | ✅ | ❌ | ❌ |
| Manage Institution Types | ✅ | ✅ | ❌ | ❌ |

### Statuses

| Status | Directory (visitor) | Profile (visitor) |
|---|---|---|
| Public | Listed with all details | Full profile |
| Password protected | Title + note only | Password form only, full profile after password |
| Private | Not listed | 404 |
| Draft | Not listed | 404 |
| Published → Draft → Published | Disappears, then reappears | 404, then 200 |

### Empty fields, statuses, dates, history

| Check | Result |
|---|---|
| Minimal record (acronym, city, phase only) | Only those rows; no Contact Details section, no description block, no empty `<dd>`, no `<img>` |
| Add 2 history rows | Both shown, newest first |
| Remove 1 row | Only the remaining row shown; the removed row's data is deleted |
| Remove all rows | "Accreditation History" section not printed |

### SCF active and inactive

| Check | SCF active | SCF inactive |
|---|---|---|
| Directory cards | ✅ | ✅ same output (values read from post meta) |
| Profile rows and history | ✅ | ✅ all rows and both history rows shown |
| Date hidden without status / password protection | ✅ | ✅ |
| Admin notice | — | "…needs Secure Custom Fields (SCF) or Advanced Custom Fields PRO…" |

### Debug log

No notices, warnings or errors from this plugin during the whole retest. The only log lines are from other plugins: WPForms cron messages, and TranslatePress's own tables before they were created for Arabic.

---

## Version 1.0.0 tests

## Permissions

| Check | Administrator | Editor | Author | Subscriber |
|---|---|---|---|---|
| Sees the **Institutions** menu | ✅ | ✅ | ❌ | ❌ |
| Creates a new institution | ✅ | ✅ | ❌ | ❌ |
| Edits a published institution | ✅ | ✅ | ❌ | ❌ |
| Publishes / deletes institutions | ✅ | ✅ | ❌ | ❌ |
| Reads private institutions | ✅ | ✅ | ❌ | ❌ |
| Manages Institution Types | ✅ | ✅ | ❌ | ❌ |
| Opening `edit.php?post_type=kaae_institution` | Allowed | Allowed | — | **403** "Sorry, you are not allowed to access this page." |
| Opening the AUK edit screen | Allowed | Allowed (saved successfully) | — | **403** "Sorry, you are not allowed to edit this item." |
| Updating AUK through the REST API | — | — | — | **403** `rest_cannot_edit` |

The ✅/❌ rows were checked with `user_can()` for each test account, and the 403 rows by logging in as `test-subscriber`. Anonymous REST create requests return **401**.

## Publication statuses

| Check | Result |
|---|---|
| Published records appear in the directory | ✅ AUK and CUE listed |
| Draft record appears in the directory | ❌ not listed (correct) |
| Private record appears in the directory | ❌ not listed, even for logged-in admins (correct) |
| Draft profile URL for a visitor | **404** |
| Private profile URL for a visitor | **404** |
| Private profile URL for a Subscriber | **404** |
| Public REST API (`/wp/v2/kaae_institution`) | Returns only the 2 published records |
| Editing a record in the dashboard updates the directory and profile | ✅ no code changes needed |

## Empty fields

| Check | Result |
|---|---|
| No contact email | The "Contact email" row is not printed |
| No website and no email | The whole "Contact Details" section is left out |
| No logo | No `<img>` printed, so no broken image |
| No phase status | The status badge and the date row are left out |
| Invalid website or email somehow stored | Not linked (validated with `wp_http_validate_url()` / `is_email()` before output) |
| Empty labels on the profile | 0 found |

## Validation and conditional logic

| Check | Result |
|---|---|
| Save without acronym, city or phase | Blocked; SCF shows "required" errors |
| Acronym `a u k!` | Blocked: "Use 2–15 characters: letters, numbers, "&" or "-", starting with a letter" |
| Contact email `not-an-email` | Blocked: "'not-an-email' is not a valid email address" |
| Website without `https://` | Blocked by the SCF URL field |
| Phase status empty | "Relevant accreditation date" hidden and not required |
| Phase status selected | Date field shown and required |
| Logo over 2 MB or wrong file type | Rejected by the image field |

## Accreditation history (Repeater)

| Check | Result |
|---|---|
| "Accreditation History" tab with the Repeater shows on the edit screen | ✅ (as test Editor) |
| Saving an empty row | Blocked: "Date value is required", "Action title value is required" |
| Adding a row (August 1, 2026, "Repeater test row") and saving | Shown on the public profile right away |
| Row order on the profile | Newest first (Aug 1 → Jul 7 → Mar 2), whatever order the rows were added in |
| Row with no description | Title and date shown; no empty description printed |
| Institution with no history rows | "Accreditation History" section not printed |
| Dates | Formatted with the site date format; `<time datetime="2026-07-07">` for machines |
| Kurdish/Arabic history row, RTL, 375px | Timeline line and dots move to the right side; no horizontal scroll |
| Re-running the sample import | Replaces the rows instead of adding duplicates (3 → 2 rows) |

## Responsive layout and right-to-left text

| Check | Result |
|---|---|
| Desktop (1400px) directory | Cards in a grid, several per row |
| Mobile (375px) directory | One card per row; page width 375px, no horizontal scroll |
| Mobile profile | Detail rows stack (label above value) |
| Long Arabic/Kurdish name and description (`rtl-test.json`) | Wraps cleanly; no overflow on mobile |
| Page switched to `dir="rtl"` | Layout mirrors (logical CSS properties); Arabic/Kurdish text right-aligned |
| Arabic/Kurdish text inside an English (LTR) page | Displays right-to-left thanks to `dir="auto"` |

## Debugging

| Check | Result |
|---|---|
| `wp-content/debug.log` after all tests | No notices, warnings or errors from this plugin |
| Plugin active without SCF | Directory and profiles still work; admin notice shown; no PHP errors |
