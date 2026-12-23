# Migration

One-time scripts that move content from the old site into the new structure. Not needed on the live server. Don't deploy this folder.

## Animals

Turns old animal posts into Dogs and Cats. It reads a separate copy of the old site's database, so the new site's own content, menus and settings stay put.

**1. Load the latest export of the old site** (this only replaces the `legacy` copy)

```bash
ddev import-db --database=legacy --file=your-export.sql.zip
```

If the export is newer than your local `uploads` folder, copy the newer photos over from the live site too.

**2. See what would happen.** Nothing is changed.

```bash
ddev wp --require=migration/animals.php chs migrate-animals --report=docs/animals-report.csv
```

**3. Run it**

```bash
ddev snapshot
ddev wp --require=migration/animals.php chs migrate-animals --run --report=docs/animals-report.csv
```

### Running it again

- **New** animals are added.
- **Changed** animals are updated, for example from Available to Adopted.
- Animals **edited on the new site** are never overwritten. If the old post changed too, it's reported as a conflict.
- Animals in the trash on the new site stay there.
- Animals removed from the old site are reported, not deleted.

After changing the script itself, add `--refresh` to rebuild animals that haven't been edited by hand.

### Posts it can't work out

Anything without a clear species or status is reported as "needs a decision" and skipped. Add the answer to `overrides.php` and run it again.

Drafts on the old site aren't migrated.

## News

Converts news posts to blocks. Addresses, dates, categories and main photos stay the same. Like the animals, it reads the `legacy` copy, so load the latest export first (step 1 above).

```bash
ddev wp --require=migration/news.php chs migrate-news
ddev snapshot
ddev wp --require=migration/news.php chs migrate-news --run
```

The first command only reports. Running it again adds new posts and updates changed ones, and never overwrites posts edited on the new site. After changing the script, add `--refresh`.

The old Elementor templates for news posts ("News Single Post", "News Post With Video", "Gratitude Post") are set to draft. The theme's `single.html` replaces them.

## Pages

Each converted page has a file in `pages/`. To draft one from an Elementor page, using its path:

```bash
ddev wp --require=migration/convert-page.php chs convert-page services/pets-veterans
```

That only writes the file and lists what to check by hand. Adjust the layout, then put the page on the site:

```bash
ddev wp --require=migration/pages.php chs build-page home
```

It won't replace a page someone has edited since the last build, unless you add `--force`. The old Elementor layout stays in the page's `_elementor_data`.

## Titles and descriptions for Google

Fills in Yoast for the main pages, Dogs, Cats and Recent Adoptions, and sets the pattern for single animals and news posts. Run it once. After that, edit them in WordPress, because running it again replaces them.

```bash
ddev wp --require=migration/seo.php chs set-seo
ddev wp yoast index --reindex --skip-confirmation
```

To hide category, tag, author and image attachment pages from Google, plus the Available and Pending lists:

```bash
ddev wp --require=migration/seo.php chs hide-from-google
```
