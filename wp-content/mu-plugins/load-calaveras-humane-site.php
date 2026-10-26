<?php
/**
 * Plugin Name: Calaveras Humane Society Site (loader)
 * Description: Loads the site plugin from its folder. Must-use plugins in subfolders don't load on their own.
 *
 * @package CalaverasHumaneSite
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/calaveras-humane-site/calaveras-humane-site.php';
