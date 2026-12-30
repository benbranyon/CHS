# Calaveras Humane Society Site plugin

Holds the site's content structure, so it doesn't depend on the theme.

It's a **must-use plugin**, so it's always on and can't be deactivated from wp-admin. WordPress doesn't load must-use plugins from subfolders, so `mu-plugins/load-calaveras-humane-site.php` loads it. When deploying, copy both the folder and the loader file. The post types and taxonomy work on their own; the animal fields need ACF active.

## Post types and taxonomy

Registered in `inc/content-types.php`, not in the ACF admin. After changing a slug, URL or default status there, raise `CONTENT_TYPES_VERSION` so permalinks refresh.

## ACF field groups

Field groups are built in the ACF admin (**ACF → Field Groups**). ACF saves each one as a `.json` file in `acf-json/`. Commit those files.

- **Editing:** change fields in the ACF admin as usual. The JSON file updates on save.
- **On another environment** (staging, live): after deploying, ACF loads the fields from JSON. If it shows **Sync available**, click it to bring the database copy in line with the file.

## Content structure

| Thing | Slug | URL |
|---|---|---|
| Post type: Dogs | `dog` | `/dogs/` |
| Post type: Cats | `cat` | `/cats/` |
| Taxonomy: Status (Available, Pending, Adopted), on both | `animal_status` | `/adoptions/` |

New animals get the Available status unless another one is picked.

ACF field group: Animal Details, on both: `sex`, `age_group`, `birth_date`, `breed`, `coat`, `color`, `special_considerations`, `in_foster`, `adoption_date`.

Photos: the featured image is the main photo. Extra photos go in a Gallery block in the post content. No ACF Pro needed.

## `inc/`

Any `.php` file in `inc/` loads automatically.

| File | What it does |
|---|---|
| `content-types.php` | Dogs, Cats and the Status taxonomy |
| `animal-blocks.php` | Blocks that show an animal's status, summary, details and contact box, with share buttons (`assets/animal-contact.js`) |
| `animal-sharing.php` | Titles and descriptions for animals on Facebook and in Google, taken from the write-up |
| `animal-listings.php` | Keeps adopted animals off `/dogs/` and `/cats/`, and sorts Recent Adoptions by adoption date |
| `main-menu.php` | Sets up the header's Main Menu, edited in **Appearance → Editor → Navigation** |
| `news.php` | Takes categories off posts, so every published post shows in the news lists |
