/**
 * Like button and view beacon.
 */
( function () {
	'use strict';

	var data = window.darkNeonLikes || {};

	if ( ! data.root || ! window.fetch ) {
		return;
	}

	/**
	 * Post to one of the theme's REST routes.
	 */
	function send( route, postId ) {
		return window.fetch( data.root + route, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': data.nonce
			},
			body: JSON.stringify( { post_id: postId } )
		} ).then( function ( response ) {
			return response.json();
		} );
	}

	var STORE = 'darkNeonSeen';

	/**
	 * Read the recorded IDs for one kind of interaction.
	 */
	function recorded( kind ) {
		try {
			var raw = window.localStorage.getItem( STORE + ':' + kind );

			return raw ? JSON.parse( raw ) : [];
		} catch ( error ) {
			return [];
		}
	}

	/**
	 * Remember an ID, keeping the stored list bounded.
	 */
	function remember( kind, postId ) {
		try {
			var ids = recorded( kind );

			if ( ids.indexOf( postId ) === -1 ) {
				ids.push( postId );
			}

			window.localStorage.setItem( STORE + ':' + kind, JSON.stringify( ids.slice( -200 ) ) );
		} catch ( error ) {
			// Private browsing and full storage
		}
	}

	function syncCounters( postId, count ) {
		var nodes = document.querySelectorAll(
			'.dn-like-count[data-post="' + postId + '"], .dn-like[data-post="' + postId + '"] .dn-like-count'
		);

		Array.prototype.forEach.call( nodes, function ( node ) {
			node.textContent = count;
		} );
	}

	function markLiked( button ) {
		button.classList.add( 'is-liked' );
		button.setAttribute( 'aria-pressed', 'true' );

		var glyph = button.querySelector( 'i' );

		if ( glyph ) {
			glyph.classList.add( 'text-warm' );
		}
	}

	var likedOnThisDevice = recorded( 'like' );

	Array.prototype.forEach.call( document.querySelectorAll( '.dn-like' ), function ( button ) {
		if ( likedOnThisDevice.indexOf( button.dataset.post ) !== -1 ) {
			markLiked( button );
		}
	} );

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '.dn-like' );

		if ( ! button || button.disabled ) {
			return;
		}

		event.preventDefault();

		var postId = button.dataset.post;

		if ( ! postId ) {
			return;
		}

		if ( recorded( 'like' ).indexOf( postId ) !== -1 ) {
			markLiked( button );

			return;
		}

		button.disabled = true;

		send( '/like', postId ).then( function ( payload ) {
			if ( payload && payload.count ) {
				syncCounters( postId, payload.count );
			}

			if ( payload && payload.liked ) {
				remember( 'like', postId );
				markLiked( button );

				return;
			}

			button.disabled = false;
		} ).catch( function () {
			button.disabled = false;
		} );
	} );

	if ( data.postId && recorded( 'view' ).indexOf( String( data.postId ) ) === -1 ) {
		var beacon = function () {
			send( '/view', data.postId ).then( function () {
				remember( 'view', String( data.postId ) );
			} ).catch( function () {} );
		};

		if ( 'requestIdleCallback' in window ) {
			window.requestIdleCallback( beacon, { timeout: 3000 } );
		} else {
			window.setTimeout( beacon, 1200 );
		}
	}
}() );
