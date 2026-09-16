/**
 * Shows a sponsor size control once the post picks its sponsor.
 */
( function () {
	'use strict';

	function sync( select ) {
		var wrap = document.getElementById( select.dataset.dnSize + '-wrap' );

		if ( ! wrap ) {
			return;
		}

		wrap.hidden = '0' === select.value || '' === select.value;
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var selects = document.querySelectorAll( '.dn-sponsor-select' );

		Array.prototype.forEach.call( selects, function ( select ) {
			sync( select );
			select.addEventListener( 'change', function () {
				sync( select );
			} );
		} );
	} );
}() );
