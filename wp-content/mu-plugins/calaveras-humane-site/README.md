# Calaveras Humane Society Site plugin

Holds the site's content structure, so it doesn't depend on the theme.

It's a **must-use plugin**, so it's always on and can't be deactivated from wp-admin. WordPress doesn't load must-use plugins from subfolders, so `mu-plugins/load-calaveras-humane-site.php` loads it. When deploying, copy both the folder and the loader file. It needs ACF active. Nothing enforces that, so leave ACF on.

## ACF local JSON

Post types, taxonomies and field groups are built in the ACF admin (**ACF → Post Types / Taxonomies / Field Groups**). ACF saves each one as a `.json` file in `acf-json/`. Commit those files.

- **Editing:** change things in the ACF admin as usual. The JSON file updates on save.
- **On another environment** (staging, live): after deploying, ACF loads the definitions from JSON. If it shows **Sync available**, click it to bring the database copy in line with the file.

## Content structure

| Thing | Slug |
|---|---|
| Post type: Dogs | `dog` |
| Post type: Cats | `cat` |
| Taxonomy: Status (Available, Pending, Adopted), on both | `animal_status` |
| Field group: Animal Details, on both | fields below |

Animal Details fields: `sex`, `age_group`, `birth_date`, `breed`, `coat`, `color`, `special_considerations`, `in_foster`, `intake_id`, `sponsor`, `adoption_date`, `private_notes`.

Photos: the featured image is the main photo. Extra photos go in a Gallery block in the post content. No ACF Pro needed.

## `inc/`

Any `.php` file in `inc/` loads automatically, for small site code such as a Query Loop filter that lists dogs and cats together.
