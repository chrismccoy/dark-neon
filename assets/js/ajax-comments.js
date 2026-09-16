/**
 * Comment submission without a page reload.
 */
( function () {
	'use strict';

	var data = window.darkNeonComments || {};
	var form = document.getElementById( 'commentform' );

	if ( ! form || ! data.root || ! window.fetch ) {
		return;
	}

	var status = document.querySelector( '.dn-comment-status' );
	var list = document.querySelector( '.dn-comment-list' );

	function announce( message, tone ) {
		if ( ! status ) {
			return;
		}

		status.textContent = message;
		status.classList.toggle( 'text-warm', 'error' === tone );
		status.classList.toggle( 'text-pop', 'success' === tone );
	}

	form.addEventListener( 'submit', function ( event ) {
		var textarea = form.querySelector( '#comment' );

		if ( ! textarea || '' === textarea.value.trim() ) {
			return;
		}

		event.preventDefault();

		var submit = form.querySelector( '[type="submit"]' );
		var body = new URLSearchParams( new FormData( form ) );

		if ( submit ) {
			submit.disabled = true;
		}

		announce( data.sending || '', 'success' );

		window.fetch( data.root + '/comment', {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded',
				'X-WP-Nonce': data.nonce
			},
			body: body.toString()
		} ).then( function ( response ) {
			return response.json();
		} ).then( function ( result ) {
			if ( ! result || result.code ) {
				announce( ( result && result.message ) || data.error, 'error' );

				if ( submit ) {
					submit.disabled = false;
				}

				return;
			}

			form.reset();

			if ( submit ) {
				submit.disabled = false;
			}

			announce( result.message || data.sent, 'success' );

			if ( result.markup && list ) {
				list.insertAdjacentHTML( 'beforeend', result.markup );
			}

			if ( window.addComment && 'function' === typeof window.addComment.cancelEvent ) {
				window.addComment.cancelEvent();
			}
		} ).catch( function () {
			announce( data.error || '', 'error' );

			if ( submit ) {
				submit.disabled = false;
			}
		} );
	} );
}() );
