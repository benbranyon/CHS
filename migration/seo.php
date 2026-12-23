<?php
/**
 * WP-CLI command that fills in Yoast titles and descriptions.
 *
 * Run it once. After that, edit them in WordPress: running it again
 * replaces whatever is there.
 *
 * ddev wp --require=migration/seo.php chs set-seo
 *
 * @package CalaverasHumaneSite
 */

WP_CLI::add_command(
	'chs set-seo',
	function () {
		$end = ' %%page%% %%sep%% %%sitename%%';

		// Page path => title, description. The site name is added to every title but the home page's.
		$pages = array(
			''                                   => array( 'Calaveras Humane Society | Pet Adoption in Angels Camp, CA', 'Calaveras Humane Society is a nonprofit, no-kill animal shelter in Angels Camp, California. Adopt a dog or cat, donate, volunteer or get help with a pet.' ),
			'animals'                            => array( 'Adopt a Pet', 'Adopt a dog or cat from our shelter in Angels Camp, California. See who is available, how adoption works, what it costs and what comes with your new pet.' ),
			'animals/surrender'                  => array( 'Surrender a Pet', 'If you can no longer keep your pet, we may be able to help find a new home. Learn how to request an appointment, what to expect and what it costs.' ),
			'services'                           => array( 'Pet Services in Calaveras County', 'See how we help pets and their people in Calaveras County, including the Pet Guardian Program and special adoption offers for veterans and seniors.' ),
			'services/pet-guardian-program'      => array( 'Pet Guardian Program', 'Plan ahead for your dog or cat. If something happens to you, we will take in your enrolled pets and work to place them in just the right home.' ),
			'services/pets-veterans'             => array( 'Free Pets for Veterans', 'Thank you for your service. United States veterans can adopt a pet from Calaveras Humane Society for free. See who qualifies and how to adopt.' ),
			'services/seniors-for-seniors'       => array( 'Seniors for Seniors', 'People 65 and older can adopt a pet aged 3 or older from Calaveras Humane Society for half the regular adoption fee. Here is how it works.' ),
			'help-the-animals'                   => array( 'Ways to Give', 'Help dogs and cats in Calaveras County. Give once or monthly, donate a car, sponsor a foster pet, send supplies or support us while you shop.' ),
			'help-the-animals/make-a-donation'   => array( 'Make a Donation', 'We take in and place about 500 dogs and cats a year, with no tax funding. Your tax-deductible gift to Calaveras Humane Society makes that possible.' ),
			'help-the-animals/give-monthly'      => array( 'Become a Monthly Donor', 'A monthly gift helps vaccinate, feed and spay or neuter shelter pets all year. Join the monthly donors who support Calaveras Humane Society.' ),
			'help-the-animals/donate-via-mail'   => array( 'Donate by Mail', 'Prefer to send a check? Print our donation form and mail it with your gift to Calaveras Humane Society, PO Box 528, Altaville, CA 95221.' ),
			'help-the-animals/car-donation'      => array( 'Donate a Car', 'Donate a car to help homeless animals in Calaveras County. Pickup is free, and your donation is tax deductible. Give by phone or online.' ),
			'help-the-animals/sponsor-a-foster-cat' => array( 'Sponsor a Foster Pet', 'Sponsor a dog or cat in need for $300. Your gift helps pay for food, supplies and veterinary care while they wait for a permanent home.' ),
			'help-the-animals/small-blankets'    => array( 'Donate Small Blankets', 'Do you knit, crochet or sew? We send adopted cats and kittens home with a small blanket. See what size to make and how to donate yours.' ),
			'help-the-animals/wish-list'         => array( 'Amazon Wish List', 'Our animals always need supplies. Choose something from our Amazon Wish List and have it shipped straight to Calaveras Humane Society.' ),
			'help-the-animals/donate-at-no-cost-while-shopping' => array( 'Shop to Support Us', 'Support Calaveras Humane Society at no cost to you. Shop with these partners and they will make a small donation to help our animals.' ),
			'help-the-animals/chs-wooftrax'      => array( 'Walk Your Dog With WoofTrax', 'Use the free WoofTrax app when you walk your dog to help raise money for Calaveras Humane Society. No dog? You can still take part.' ),
			'help-the-animals/thrift-stores'     => array( 'Arnold Thrift Store (Closed)', 'Our thrift store in Arnold, California closed in December 2023. We have no plans to open another one at this time.' ),
			'volunteer-to-help'                  => array( 'Volunteer With Animals', 'Volunteer with Calaveras Humane Society in Angels Camp. Help care for shelter pets or open your home as a foster family. See how to get started.' ),
			'where-why'                          => array( 'About Us and Contact', 'Find Calaveras Humane Society at 1209 Highway 49 in Angels Camp, California. Learn about our mission and board, get in touch or join our newsletter.' ),
			'thank-you'                          => array( 'Thank You to Our Supporters', 'Thank you to the donors, foster families, volunteers, staff and grant makers who help Calaveras Humane Society care for local pets.' ),
			'news-events'                        => array( 'News and Events', 'Get the latest news from Calaveras Humane Society: special events, adoption promotions, fundraisers, new programs, and kitten and puppy pics.' ),
			'calaveras-humane-society-site-map'  => array( 'Site Map', 'Find every main page on the Calaveras Humane Society website, including animals, services, donations and news.' ),
			'thank-you-for-your-car-donation'    => array( 'Thank You for Your Car Donation', 'Thank you for donating a vehicle to Calaveras Humane Society. Our vehicle donation partner will contact you soon.' ),
		);
		foreach ( $pages as $path => list( $title, $description ) ) {
			$page = '' === $path ? get_post( get_option( 'page_on_front' ) ) : get_page_by_path( $path );
			if ( ! $page ) {
				WP_CLI::warning( "No page at /$path/" );
				continue;
			}
			WPSEO_Meta::set_value( 'title', '' === $path ? $title : $title . $end, $page->ID );
			WPSEO_Meta::set_value( 'metadesc', $description, $page->ID );
		}

		// Dogs, Cats and single posts.
		$options = array(
			'title-ptarchive-dog'    => 'Adopt a Dog in Calaveras County' . $end,
			'metadesc-ptarchive-dog' => 'Meet the dogs and puppies ready for adoption at Calaveras Humane Society in Angels Camp, California. New dogs arrive often, so check back soon.',
			'title-ptarchive-cat'    => 'Adopt a Cat in Calaveras County' . $end,
			'metadesc-ptarchive-cat' => 'Meet the cats and kittens ready for adoption at Calaveras Humane Society in Angels Camp, California. New cats arrive often, so check back soon.',
			'title-dog'              => '%%title%%, %%ct_animal_status%% Dog' . $end,
			'metadesc-dog'           => '%%excerpt%%',
			'title-cat'              => '%%title%%, %%ct_animal_status%% Cat' . $end,
			'metadesc-cat'           => '%%excerpt%%',
			'metadesc-post'          => '%%excerpt%%',
		);
		foreach ( $options as $key => $value ) {
			WPSEO_Options::set( $key, $value, 'wpseo_titles' );
		}

		$terms = array(
			'adopted'   => array( 'Recent Pet Adoptions', 'See the dogs and cats who have found homes through Calaveras Humane Society in Angels Camp, California, starting with the most recent.' ),
			'available' => array( 'Pets Available Now', 'Meet the dogs and cats ready for adoption at Calaveras Humane Society in Angels Camp, California.' ),
			'pending'   => array( 'Adoptions Pending', 'See the dogs and cats at Calaveras Humane Society whose adoptions are pending.' ),
		);
		foreach ( $terms as $slug => list( $title, $description ) ) {
			$term = get_term_by( 'slug', $slug, 'animal_status' );
			if ( $term ) {
				WPSEO_Taxonomy_Meta::set_values(
					$term->term_id,
					'animal_status',
					array(
						'wpseo_title' => $title . $end,
						'wpseo_desc'  => $description,
					)
				);
			}
		}
		WP_CLI::success( 'Titles and descriptions saved. Now run: wp yoast index --reindex --skip-confirmation' );
	}
);

/**
 * Hide pages from Google that mostly repeat others. Visitors can still open them.
 *
 * ddev wp --require=migration/seo.php chs hide-from-google
 */
WP_CLI::add_command(
	'chs hide-from-google',
	function () {
		global $wpdb;
		// Category, tag, author and image attachment pages.
		foreach ( array( 'noindex-tax-category', 'noindex-tax-post_tag', 'noindex-author-wpseo', 'noindex-attachment' ) as $key ) {
			WPSEO_Options::set( $key, true, 'wpseo_titles' );
		}
		// These repeat /dogs/ and /cats/.
		foreach ( array( 'available', 'pending' ) as $slug ) {
			$term = get_term_by( 'slug', $slug, 'animal_status' );
			if ( $term ) {
				WPSEO_Taxonomy_Meta::set_values( $term->term_id, 'animal_status', array( 'wpseo_noindex' => 'noindex' ) );
				// Yoast's saved copy. It makes a new one on the next visit.
				$wpdb->delete(
					$wpdb->prefix . 'yoast_indexable',
					array(
						'object_id'   => $term->term_id,
						'object_type' => 'term',
					)
				);
			}
		}
		WP_CLI::success( 'Hidden from Google.' );
	}
);
