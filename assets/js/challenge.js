/* Robot challenge. Distances and answers are read from the page, so they can be changed in WordPress. */
( function () {
	'use strict';

	var picture =
		'<svg class="tn-challenge__flag" width="48" height="52" viewBox="0 0 48 52"><path class="tn-fill-white" d="M2 3h3v49H2z"/><path class="tn-fill-yellow" d="M5 3l38 11L5 26z"/></svg>' +
		'<svg class="tn-challenge__robot" width="54" height="44" viewBox="0 0 54 44"><rect class="tn-fill-white" x="9" y="2" width="36" height="22" rx="7"/><rect class="tn-fill-navy" x="19" y="7" width="24" height="10" rx="4"/><circle class="tn-fill-turquoise" cx="27" cy="12" r="2.5"/><circle class="tn-fill-turquoise" cx="36" cy="12" r="2.5"/><rect class="tn-fill-turquoise" x="1" y="21" width="52" height="14" rx="6"/><circle class="tn-fill-yellow" cx="12" cy="36" r="8"/><circle class="tn-fill-yellow" cx="42" cy="36" r="8"/></svg>';

	function distance( button ) {
		return parseInt( button.textContent.replace( /[^0-9]/g, '' ), 10 ) || 0;
	}

	document.querySelectorAll( '.tn-challenge' ).forEach( function ( box ) {
		var buttons = Array.prototype.slice.call( box.querySelectorAll( '.tn-challenge__buttons button' ) );
		var answers = box.querySelectorAll( '.tn-challenge__answers li' );
		var goal = box.querySelector( '.tn-challenge__goal button' );
		var message = box.querySelector( '.tn-challenge__message' );
		var longest = Math.max.apply( null, buttons.map( distance ) );
		var track, timer;

		// Something was removed in the editor: leave the readable list.
		if ( ! goal || ! message || ! ( longest > 0 ) || answers.length < buttons.length ) {
			return;
		}

		track = document.createElement( 'div' );
		track.className = 'tn-challenge__track';
		track.setAttribute( 'aria-hidden', 'true' );
		track.innerHTML = picture;
		track.querySelector( '.tn-challenge__flag' ).style.left = ( 100 * distance( goal ) / longest ) + '%';
		message.parentNode.insertBefore( track, message );
		message.setAttribute( 'role', 'status' );
		box.classList.add( 'is-ready' );

		buttons.forEach( function ( button, index ) {
			button.addEventListener( 'click', function () {
				track.querySelector( '.tn-challenge__robot' ).style.left = ( 100 * distance( button ) / longest ) + '%';
				// Emptied first, so that a screen reader also reads the same answer a second time.
				message.textContent = '';
				clearTimeout( timer );
				timer = setTimeout( function () {
					message.textContent = answers[ index ].textContent;
				}, 60 );
			} );
		} );
	} );
}() );
