# Calaveras Humane Society theme

Child theme of [Ollie](https://olliewp.com). Ollie itself is installed on the server and isn't in git.

## Where things go

| Folder / file | For |
|---|---|
| `theme.json` | Colors, fonts, spacing, block defaults. It merges with Ollie's, so only add overrides. |
| `patterns/` | Custom block patterns (`.php` files with a pattern header) |
| `templates/` | Block templates that override Ollie's, e.g. `single-dog.html`, `archive-cat.html` |
| `parts/` | Template parts, e.g. `header.html`, `footer.html` |
| `assets/css/` | Per-block CSS, named `{namespace}-{block}.css` (e.g. `core-button.css`). Each file only loads where that block is used. |
| `style.css` | Theme header and any global CSS theme.json can't handle |

Post types, taxonomies and ACF fields live in the site plugin, not here.

## Editing in the Site Editor

Changes made in Appearance → Editor are saved to the **database**, not to these files. To keep them, copy them into the theme. The Create Block Theme plugin can export Site Editor changes back to files.

## Current brand (from the old Elementor site)

A starting point. Revisit for the redesign.

| Role | Color |
|---|---|
| Primary (teal) | `#47ABBC` |
| Accent (dark teal) | `#299AA1` |
| Orange | `#E96F09` |
| Text | `#7A7A7A` |

Font: Montserrat (400 and 500).

Both teals are low-contrast against white, so white text on a teal button fails WCAG AA. The theme uses darker versions for buttons and labels: teal `#1C757B` and orange `#B85405`. All colors and the font are set in `theme.json`.

## Header and footer

They're in `patterns/header.php` and `patterns/footer.php`. The main menu is the list at the top of `header.php`. If someone edits either one in the Site Editor, WordPress uses that saved copy instead of the file.

Pages still built in Elementor keep the old header and footer until they're converted.

## Animal pages

| Page | Template |
|---|---|
| `/dogs/`, `/cats/` | `archive-dog.html`, `archive-cat.html` |
| One animal | `single-dog.html`, `single-cat.html`, both using `patterns/animal-single.php` |
| `/animal-status/adopted/` | `taxonomy-animal_status-adopted.html` |

Cards in every listing come from `patterns/animal-card.php`. The status, summary and details blocks and the rules for what each page lists are in the site plugin.

After adding a pattern file, raise `Version` in `style.css`. WordPress caches the list of patterns until the version changes.
