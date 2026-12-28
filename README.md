# Calaveras Humane Society

The custom code behind [calaverashumane.org](https://calaverashumane.org), the website of a nonprofit animal shelter in Angels Camp, California.

It's a WordPress block theme site. Staff edit everything in the standard WordPress editor, with no page builder.

## What's in here

| Folder | What it is |
| --- | --- |
| [`wp-content/themes/calaveras-humane`](wp-content/themes/calaveras-humane) | Child theme of [Ollie](https://wordpress.org/themes/ollie/): colors, templates, patterns and block styles |
| [`wp-content/mu-plugins/calaveras-humane-site`](wp-content/mu-plugins/calaveras-humane-site) | Site plugin: Dogs and Cats, their status, fields, blocks and listings, plus redirects from old addresses |
| [`migration`](migration) | Scripts that moved content over from the old Elementor site. Only used locally |

Animals live in the site plugin, not the theme, so they stay put if the design changes.

WordPress itself, third-party plugins, the Ollie theme, uploads and the database are **not** in this repository.

## Requirements

- [DDEV](https://ddev.com/)
- WordPress 7.2 and PHP 8.2
- The Ollie theme (1.6.6)
- Advanced Custom Fields (the free version is enough)
- Contact Form 7, Yoast SEO, ACF: Better Search, Disable Comments and Disable XML-RPC
- A copy of the site's database and `wp-content/uploads`

## Local setup

1. Clone the repository, then run these inside it:

   ```bash
   ddev start
   ddev wp core download --version=7.2 --skip-content
   ```

2. Import a database export and switch its links to the local address:

   ```bash
   ddev import-db --file=your-export.sql.gz
   ddev wp search-replace '/calaverashumane.org' '/calaverashumane.ddev.site' --all-tables --precise
   ```

   The leading slash keeps email addresses from being changed.

3. Install the parent theme and plugins:

   ```bash
   ddev wp theme install ollie --version=1.6.6
   ddev wp plugin install advanced-custom-fields contact-form-7 wordpress-seo acf-better-search disable-comments disable-xml-rpc --activate
   ```

4. Copy `wp-content/uploads` from the live site.

5. Open <https://calaverashumane.ddev.site>.

## Making changes

- **Theme:** there's no build step. Block styles are in `assets/css`, one file per block, and load only on pages that use the block. Raise `Version` in `style.css` after changing styles or patterns, so visitors get the new files.
- **Animal fields:** edit them in ACF locally. Changes save to `acf-json` in the site plugin, so commit that file.
- **Page content:** edit it in WordPress. It's stored in the database, not here.

More detail: [theme](wp-content/themes/calaveras-humane/README.md), [site plugin](wp-content/mu-plugins/calaveras-humane-site/README.md) and [migration](migration/README.md).

## Deploying

Copy these to the live site's `wp-content`, and send the theme and site plugin **together**, because the theme uses blocks from the plugin:

- `themes/calaveras-humane`
- `mu-plugins/calaveras-humane-site`
- `mu-plugins/load-calaveras-humane-site.php`

Then clear the LiteSpeed and Cloudflare caches. Don't deploy `migration` or `.ddev`, and don't clone the repository into the public web folder.

Never import a local database over the live site once staff are posting there. It would erase their changes.
