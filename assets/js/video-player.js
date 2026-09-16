/**
 * Video player chrome.
 */
( function () {
	'use strict';

	var data = window.darkNeonPlayer || {};
	var rates = [
		{ value: 1, text: '1.0' },
		{ value: 1.25, text: '1.25' },
		{ value: 1.5, text: '1.5' },
		{ value: 2, text: '2.0' },
		{ value: 0.5, text: '0.5' }
	];

	function rateIndex( value ) {
		var index;

		for ( index = 0; index < rates.length; index++ ) {
			if ( rates[ index ].value === value ) {
				return index;
			}
		}

		return 0;
	}

	function label( key, fallback ) {
		return data[ key ] || fallback;
	}

	function clock( seconds ) {
		if ( ! isFinite( seconds ) || seconds < 0 ) {
			seconds = 0;
		}

		var whole = Math.floor( seconds );
		var hours = Math.floor( whole / 3600 );
		var mins = Math.floor( ( whole % 3600 ) / 60 );
		var secs = whole % 60;

		if ( hours ) {
			return hours + ':' + String( mins ).padStart( 2, '0' ) + ':' + String( secs ).padStart( 2, '0' );
		}

		return mins + ':' + String( secs ).padStart( 2, '0' );
	}

	function icon( button, name ) {
		var glyph = button.querySelector( 'i' );

		if ( glyph ) {
			glyph.className = 'fa-solid fa-' + name + ' text-[10px]';
		}
	}

	function setup( shell ) {
		var video = shell.querySelector( 'video' );

		if ( ! video ) {
			return;
		}

		var section = shell.closest( 'section' );
		var play = shell.querySelector( '.dn-player-play' );
		var track = shell.querySelector( '.dn-player-track' );
		var fill = shell.querySelector( '.dn-player-fill' );
		var bar = section ? section.querySelector( '.dn-player-bar' ) : null;
		var toggle = bar ? bar.querySelector( '.dn-player-toggle' ) : null;
		var mute = bar ? bar.querySelector( '.dn-player-mute' ) : null;
		var rate = bar ? bar.querySelector( '.dn-player-rate' ) : null;
		var full = bar ? bar.querySelector( '.dn-player-full' ) : null;
		var time = bar ? bar.querySelector( '.dn-player-time' ) : null;

		if ( ! play || ! track || ! fill || ! bar ) {
			return;
		}

		video.removeAttribute( 'controls' );
		video.setAttribute( 'playsinline', 'playsinline' );

		play.classList.remove( 'hidden' );
		track.classList.remove( 'hidden' );
		bar.classList.remove( 'hidden' );

		var painted = -1;
		var frame = 0;

		/**
		 * Write the progress bar and the clock.
		 */
		function render() {
			frame = 0;

			var total = video.duration;
			var at = video.currentTime;
			var percent = total > 0 ? Math.min( 100, ( at / total ) * 100 ) : 0;
			var rounded = Math.round( percent );

			fill.style.width = percent + '%';
			track.setAttribute( 'aria-valuenow', String( rounded ) );
			track.setAttribute( 'aria-valuetext', label( 'played', '%s% played' ).replace( '%s', rounded ) );

			if ( ! time ) {
				return;
			}

			if ( ! isFinite( total ) || total <= 0 ) {
				time.textContent = clock( at );

				return;
			}

			time.textContent = label( 'progress', '%1$s of %2$s - %3$s% watched' )
				.replace( '%1$s', clock( at ) )
				.replace( '%2$s', clock( total ) )
				.replace( '%3$s', String( rounded ) );
		}

		function paint( force ) {
			var total = video.duration;
			var rounded = total > 0 ? Math.round( Math.min( 100, ( video.currentTime / total ) * 100 ) ) : 0;
			var stamp = Math.floor( video.currentTime ) * 1000 + rounded;

			if ( true !== force && stamp === painted ) {
				return;
			}

			painted = stamp;

			if ( ! window.requestAnimationFrame ) {
				render();

				return;
			}

			if ( frame ) {
				return;
			}

			frame = window.requestAnimationFrame( render );
		}

		function paintPlayState() {
			var playing = ! video.paused && ! video.ended;

			play.classList.toggle( 'hidden', playing );
			play.setAttribute( 'aria-label', playing ? label( 'pause', 'Pause' ) : label( 'play', 'Play' ) );

			if ( ! toggle ) {
				return;
			}

			icon( toggle, playing ? 'pause' : 'play' );
			toggle.setAttribute( 'aria-label', playing ? label( 'pause', 'Pause' ) : label( 'play', 'Play' ) );
		}

		function togglePlay() {
			if ( video.paused || video.ended ) {
				var started = video.play();

				if ( started && started.catch ) {
					started.catch( function () {} );
				}

				return;
			}

			video.pause();
		}

		function seekTo( ratio ) {
			if ( ! isFinite( video.duration ) || video.duration <= 0 ) {
				return;
			}

			video.currentTime = Math.max( 0, Math.min( 1, ratio ) ) * video.duration;

			paint( true );
		}

		function nudge( seconds ) {
			if ( ! isFinite( video.duration ) || video.duration <= 0 ) {
				return;
			}

			video.currentTime = Math.max( 0, Math.min( video.duration, video.currentTime + seconds ) );

			paint( true );
		}

		play.addEventListener( 'click', togglePlay );
		video.addEventListener( 'click', togglePlay );
		video.addEventListener( 'play', paintPlayState );
		video.addEventListener( 'pause', paintPlayState );
		video.addEventListener( 'ended', paintPlayState );
		video.addEventListener( 'timeupdate', paint );
		video.addEventListener( 'loadedmetadata', paint );

		if ( toggle ) {
			toggle.addEventListener( 'click', togglePlay );
		}

		track.addEventListener( 'click', function ( event ) {
			var box = track.getBoundingClientRect();

			if ( ! box.width ) {
				return;
			}

			seekTo( ( event.clientX - box.left ) / box.width );
		} );

		track.addEventListener( 'keydown', function ( event ) {
			var keys = {
				ArrowRight: 5,
				ArrowUp: 5,
				ArrowLeft: -5,
				ArrowDown: -5
			};

			if ( Object.prototype.hasOwnProperty.call( keys, event.key ) ) {
				event.preventDefault();
				nudge( keys[ event.key ] );

				return;
			}

			if ( 'Home' === event.key ) {
				event.preventDefault();
				seekTo( 0 );

				return;
			}

			if ( 'End' === event.key ) {
				event.preventDefault();
				seekTo( 1 );

				return;
			}

			if ( ' ' === event.key || 'Enter' === event.key ) {
				event.preventDefault();
				togglePlay();
			}
		} );

		if ( mute ) {
			mute.addEventListener( 'click', function () {
				video.muted = ! video.muted;

				icon( mute, video.muted ? 'volume-xmark' : 'volume-high' );
				mute.setAttribute( 'aria-pressed', video.muted ? 'true' : 'false' );
				mute.setAttribute( 'aria-label', video.muted ? label( 'unmute', 'Unmute' ) : label( 'mute', 'Mute' ) );
			} );
		}

		if ( rate ) {
			rate.addEventListener( 'click', function () {
				var next = rates[ ( rateIndex( video.playbackRate ) + 1 ) % rates.length ];

				video.playbackRate = next.value;
				rate.textContent = next.text + '×';
			} );
		}

		if ( full && section && section.requestFullscreen ) {
			full.addEventListener( 'click', function () {
				if ( document.fullscreenElement ) {
					document.exitFullscreen();

					return;
				}

				var request = section.requestFullscreen();

				if ( request && request.catch ) {
					request.catch( function () {} );
				}
			} );

			document.addEventListener( 'fullscreenchange', function () {
				var on = document.fullscreenElement === section;

				icon( full, on ? 'compress' : 'expand' );
				full.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
				full.setAttribute( 'aria-label', on ? label( 'exit', 'Exit fullscreen' ) : label( 'fullscreen', 'Fullscreen' ) );
			} );
		} else if ( full ) {
			full.remove();
		}

		paintPlayState();
		paint( true );
	}

	var shells = document.querySelectorAll( '[data-dn-player]' );
	var index;

	for ( index = 0; index < shells.length; index++ ) {
		setup( shells[ index ] );
	}
}() );
