/**
 * Category image chooser.
 */
( function ( $ ) {
	'use strict';

	var data = window.darkNeonTermImage || {};
	var frame = null;

	function refresh( attachmentId, html ) {
		$( '#dark-neon-term-image' ).val( attachmentId );
		$( '.dn-term-image__preview' ).html( html );
		$( '.dn-term-image__remove' ).prop( 'hidden', ! attachmentId );
	}

	$( document ).on( 'click', '.dn-term-image__select', function ( event ) {
		event.preventDefault();

		if ( frame ) {
			frame.open();

			return;
		}

		frame = wp.media( {
			title: data.title || 'Choose a category image',
			button: { text: data.button || 'Use this image' },
			library: { type: 'image' },
			multiple: false
		} );

		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();
			var size = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;

			refresh( attachment.id, '<img src="' + size + '" alt="" width="150" height="150">' );
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.dn-term-image__remove', function ( event ) {
		event.preventDefault();
		refresh( '', '' );
	} );

	$( document ).on( 'ajaxSuccess', function ( event, xhr, settings ) {
		if ( settings.data && settings.data.indexOf( 'action=add-tag' ) !== -1 ) {
			refresh( '', '' );
		}
	} );
}( jQuery ) );
