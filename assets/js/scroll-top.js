/**
 * Scroll back to top.
 */
( function () {
	'use strict';

	var button = document.getElementById( 'dn-to-top' );

	if ( ! button ) {
		return;
	}

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var shown = false;

	function onScroll() {
		var next = window.scrollY > 400;

		if ( next === shown ) {
			return;
		}

		shown = next;
		button.classList.toggle( 'opacity-0', ! shown );
		button.classList.toggle( 'translate-y-3', ! shown );
		button.classList.toggle( 'pointer-events-none', ! shown );
	}

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();

	button.addEventListener( 'click', function () {
		window.scrollTo( { top: 0, behavior: reduce.matches ? 'auto' : 'smooth' } );
	} );
}() );
