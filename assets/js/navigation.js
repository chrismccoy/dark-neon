/**
 * Sidebar drawer, copy-link and share controls.
 */
( function () {
	'use strict';

	var LG = 1024;
	var toggle = document.getElementById( 'dn-menu-toggle' );
	var icon = document.getElementById( 'dn-menu-icon' );
	var sidebar = document.getElementById( 'dn-sidebar' );
	var backdrop = document.getElementById( 'dn-backdrop' );
	var open = false;

	function isDesktop() {
		return window.innerWidth >= LG;
	}

	function syncInert() {
		if ( ! sidebar ) {
			return;
		}

		if ( isDesktop() || open ) {
			sidebar.removeAttribute( 'inert' );
		} else {
			sidebar.setAttribute( 'inert', '' );
		}
	}

	function setOpen( next ) {
		if ( ! sidebar || ! toggle ) {
			return;
		}

		open = next;
		sidebar.classList.toggle( '-translate-x-full', ! open );
		sidebar.classList.toggle( 'translate-x-0', open );
		toggle.setAttribute( 'aria-expanded', String( open ) );

		if ( backdrop ) {
			backdrop.hidden = ! open;
		}

		if ( icon ) {
			icon.classList.toggle( 'fa-bars', ! open );
			icon.classList.toggle( 'fa-xmark', open );
		}

		document.body.style.overflow = open && ! isDesktop() ? 'hidden' : '';
		syncInert();
	}

	if ( toggle && sidebar ) {
		toggle.addEventListener( 'click', function () {
			setOpen( ! open );
		} );

		if ( backdrop ) {
			backdrop.addEventListener( 'click', function () {
				setOpen( false );
			} );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && open ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		sidebar.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) && ! isDesktop() ) {
				setOpen( false );
			}
		} );

		var wasDesktop = isDesktop();

		window.addEventListener( 'resize', function () {
			var nowDesktop = isDesktop();

			if ( nowDesktop !== wasDesktop ) {
				wasDesktop = nowDesktop;
				setOpen( false );
			} else {
				syncInert();
			}
		} );

		syncInert();
	}

	document.addEventListener( 'click', function ( event ) {
		var copy = event.target.closest( '.dn-copy-link' );
		var share = event.target.closest( '.dn-share' );
		var print = event.target.closest( '.dn-print' );

		if ( print ) {
			event.preventDefault();
			window.print();

			return;
		}

		if ( copy && navigator.clipboard ) {
			event.preventDefault();

			navigator.clipboard.writeText( copy.dataset.url || window.location.href ).then( function () {
				var label = copy.querySelector( 'span' ) || copy;
				var original = label.textContent;

				label.textContent = '✓';
				window.setTimeout( function () {
					label.textContent = original;
				}, 1500 );
			} );

			return;
		}

		if ( share && navigator.share ) {
			event.preventDefault();

			navigator.share( {
				title: share.dataset.title || document.title,
				url: share.dataset.url || window.location.href
			} ).catch( function () {} );
		}
	} );
}() );
