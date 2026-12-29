/**
 * Copy link and Share buttons in the Animal Contact block.
 */
document.querySelectorAll( '.wp-block-chs-animal-contact__share' ).forEach( ( row ) => {
	const { url, title } = row.dataset;
	const copy = row.querySelector( '[data-share="copy"]' );
	const share = row.querySelector( '[data-share="native"]' );
	const status = row.querySelector( '[role="status"]' );
	const label = copy.textContent;
	let timer;

	if ( navigator.clipboard ) {
		copy.hidden = false;
		copy.addEventListener( 'click', async () => {
			let message = 'Link copied';
			try {
				await navigator.clipboard.writeText( url );
			} catch {
				message = "Couldn't copy";
			}
			copy.textContent = message;
			status.textContent = message;
			clearTimeout( timer );
			timer = setTimeout( () => {
				copy.textContent = label;
				status.textContent = '';
			}, 2500 );
		} );
	}

	// Phones and tablets only: their share menu covers texts and other apps.
	if ( navigator.share && window.matchMedia( '(pointer: coarse)' ).matches ) {
		share.hidden = false;
		share.addEventListener( 'click', () => {
			// Closing the menu without sharing rejects, which is fine.
			navigator.share( { title, url } ).catch( () => {} );
		} );
	}
} );
