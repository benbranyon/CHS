<?php
/**
 * Decisions for old animal posts the migration can't work out by itself.
 *
 * Old post ID => any of:
 *   'species' => 'dog' or 'cat'
 *   'status'  => 'available', 'pending' or 'adopted'
 *   'skip'    => 'reason' (don't migrate this post)
 */

return array(
	// No details on the old post. Species taken from the photo.
	66944 => array( 'species' => 'dog' ), // Daisy Duck.
	67255 => array( 'species' => 'dog' ), // Buzz.
	67318 => array( 'species' => 'dog' ), // Maggie.
	67321 => array( 'species' => 'dog' ), // Misty.
	67393 => array( 'species' => 'dog' ), // Felix.
	67263 => array( 'species' => 'cat' ), // Jingle, Brooke, and Bentley.
	67352 => array( 'species' => 'cat' ), // Jangle.
	67404 => array( 'species' => 'cat' ), // Solstice.
	67408 => array( 'species' => 'cat' ), // Zoey and Kloey.
	67424 => array( 'species' => 'cat' ), // Basil and Parsley.
	67463 => array( 'species' => 'cat' ), // Fergie.
	67466 => array( 'species' => 'cat' ), // Wisteria.
	67650 => array( 'species' => 'cat' ), // Scout.

	// Uncategorized, but the photo is an adoption photo.
	68139 => array( 'status' => 'adopted' ), // Firefly.

	// Uncategorized puppy from May 2026, no longer listed.
	67890 => array( 'status' => 'adopted' ), // Plum.

	// Still in the Dog Directory category, but the text says "JUST ADOPTED!".
	62715 => array( 'status' => 'adopted' ), // Emma.

	// No post type for small animals.
	66653 => array( 'skip' => 'hamster' ), // Hamilton.
);
