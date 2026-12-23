<?php
/**
 * Reading the old site's database and matching its photos to this site's.
 * Shared by the animal and news migrations.
 */

namespace CalaverasHumaneMigration;

trait Old_Site {

	private $old;
	private $files = array(); // Uploaded file => attachment ID on this site.
	private $notes = array(); // Heading => things to check, for the report.

	private function connect( $source ) {
		if ( DB_NAME === $source ) {
			\WP_CLI::error( "--source-db must be a separate copy of the old site, not this site's own database." );
		}
		$this->old = new \wpdb( DB_USER, DB_PASSWORD, $source, DB_HOST );
		$this->old->set_prefix( 'wp_' );
		if ( ! $this->old->get_var( 'SELECT COUNT(*) FROM wp_posts' ) ) {
			\WP_CLI::error( "Can't read posts from the '$source' database." );
		}

		global $wpdb;
		// Match photos by file, not ID: IDs on the two sites drift apart over time.
		$this->files = array_column(
			$wpdb->get_results( "SELECT meta_value, post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file'", ARRAY_A ),
			'post_id',
			'meta_value'
		);
	}

	private function old_meta( $id ) {
		$rows = $this->old->get_results( $this->old->prepare( 'SELECT meta_key, meta_value FROM wp_postmeta WHERE post_id = %d ORDER BY meta_id', $id ) );
		return array_column( $rows, 'meta_value', 'meta_key' );
	}

	/**
	 * Look up a photo on the old site and find its file here.
	 */
	private function photo( $old_id, $post_id, $label ) {
		if ( ! $old_id ) {
			return null;
		}
		$meta = $this->old_meta( $old_id );
		$file = $meta['_wp_attached_file'] ?? '';
		if ( ! $file ) {
			$this->notes['Photo was deleted from the old media library, skipped'][] = $label;
			return null;
		}
		if ( ! isset( $this->files[ $file ] ) ) {
			if ( ! file_exists( wp_get_upload_dir()['basedir'] . '/' . $file ) ) {
				$this->notes['Photo file missing: copy newer uploads from the live site, then run again'][] = "$label: $file";
				return null;
			}
			$this->notes['Photo to add to the media library'][ $file ] = "$label: $file";
		}
		return array(
			'old_id' => $old_id,
			'file'   => $file,
			'meta'   => $meta,
		);
	}

	/**
	 * This site's attachment ID for a photo, adding it to the media library if needed.
	 */
	private function attachment_id( $photo ) {
		if ( ! $photo ) {
			return 0;
		}
		if ( isset( $this->files[ $photo['file'] ] ) ) {
			return (int) $this->files[ $photo['file'] ];
		}
		$old = $this->old->get_row( $this->old->prepare( 'SELECT * FROM wp_posts WHERE ID = %d', $photo['old_id'] ) );
		$id  = wp_insert_attachment(
			wp_slash(
				array(
					'post_title'     => $old->post_title,
					'post_name'      => $old->post_name,
					'post_excerpt'   => $old->post_excerpt,
					'post_content'   => $old->post_content,
					'post_mime_type' => $old->post_mime_type,
					'post_date'      => $old->post_date,
				)
			),
			$photo['file']
		);
		if ( ! $id ) {
			return 0;
		}
		if ( ! empty( $photo['meta']['_wp_attachment_metadata'] ) ) {
			wp_update_attachment_metadata( $id, maybe_unserialize( $photo['meta']['_wp_attachment_metadata'] ) );
		}
		if ( ! empty( $photo['meta']['_wp_attachment_image_alt'] ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $photo['meta']['_wp_attachment_image_alt'] ) );
		}
		$this->files[ $photo['file'] ] = $id;
		return $id;
	}
}
