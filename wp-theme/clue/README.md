# UF/IFAS CLUE — WordPress theme

A classic PHP theme built from the approved static CLUE site (`../../IFAS-CLUE/`). Pages are made of **ACF Pro flexible-content sections**. Faculty profiles and news stories are WordPress content.

## Requirements
- WordPress 6.x, PHP 7.4 or later
- **Advanced Custom Fields PRO**, installed as a plugin

## Install
1. Copy `clue/` into `wp-content/themes/` and activate **UF/IFAS CLUE**.
2. Activate ACF PRO.
3. Run **Tools → CLUE Setup → Import content**. This imports:
   - the photos
   - 7 pages with their sections
   - 12 faculty profiles
   - 3 news stories
   - the menus
   - Site Settings

   It also sets Home as the front page and permalinks to "Post name". It is safe to run again.

## Where things are edited
| What | Where |
|---|---|
| Page content | Pages → edit → **Sections** (19 layouts) |
| Faculty | **Faculty** in the admin menu. Each profile has a photo, title, summary and biography, research focus, publication links and contact box, and belongs to a **Faculty Group** (Faculty or Affiliated Faculty). A profile with a summary or biography gets its own page at `/faculty/name/`. Without one, the card's button emails the person. |
| Faculty Spotlight on Home | Home → Faculty Spotlight section → pick up to two people |
| News | Posts. The excerpt is the summary on the News Center, and tags show under each story. "Stick to the top" features a story on Home and in the News sidebar. |
| Footer contact, social links, county offices | **Site Settings** |
| Menus | Appearance → Menus: Main Menu, and Footer Columns (each top-level item is a column) |

The county picker on Contact reads **Site Settings → County Offices**. Add a row per county (coordinator, phone, fax, email and an optional map outline). Counties without a row show placeholders.

## Before launch
- Replace every `[Placeholder]`. These include two stories, the bylines, the affiliated faculty, M. Jennison Kipp's summary, the DEI statement link, Dr. Dukes' Scholar/Scopus/X links and the other counties.
- **The "CLUE Grants" video on Home is a YOOtheme demo video carried over from the original design.** Replace it with a CLUE video (Home → Video section).
