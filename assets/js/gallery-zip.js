/**
 * Gallery archive download.
 */
( function () {
	'use strict';

	var data = window.darkNeonZip || {};

	if ( ! data.root || ! window.fetch ) {
		return;
	}

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '.dn-zip' );

		if ( ! button || button.disabled ) {
			return;
		}

		event.preventDefault();

		var postId = button.dataset.post;
		var label = button.querySelector( '.dn-zip-label' );
		var status = document.querySelector( '.dn-zip-status' );
		var original = label ? label.textContent : '';

		button.disabled = true;

		if ( label ) {
			label.textContent = data.building || '';
		}

		if ( status ) {
			status.textContent = data.building || '';
		}

		window.fetch( data.root + '/zip', {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': data.nonce
			},
			body: JSON.stringify( { post_id: parseInt( postId, 10 ) } )
		} ).then( function ( response ) {
			return response.json();
		} ).then( function ( result ) {
			button.disabled = false;

			if ( label ) {
				label.textContent = original || data.ready;
			}

			if ( ! result || ! result.url ) {
				if ( status ) {
					status.textContent = result.message || data.error || '';
				}

				return;
			}

			if ( status ) {
				status.textContent = '';
			}

			var link = document.createElement( 'a' );

			link.href = result.url;
			link.download = result.filename || '';
			document.body.appendChild( link );
			link.click();
			document.body.removeChild( link );
		} ).catch( function () {
			button.disabled = false;

			if ( label ) {
				label.textContent = original || data.ready;
			}

			if ( status ) {
				status.textContent = data.error || '';
			}
		} );
	} );
}() );
