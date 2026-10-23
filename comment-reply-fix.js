/**
 * Keep WordPress reply handling and focus the comment field after a successful move.
 */
( function () {
	'use strict';

	if ( ! window.addComment || typeof window.addComment.moveForm !== 'function' ) {
		return;
	}

	var moveForm = window.addComment.moveForm;

	window.addComment.moveForm = function () {
		var result = moveForm.apply( this, arguments );
		var respond = document.getElementById( arguments[ 2 ] );
		var comment = respond && respond.querySelector( 'textarea:not([aria-hidden="true"]):not([tabindex="-1"])' );

		if ( result === false && comment && ! comment.disabled && comment.getClientRects().length && window.getComputedStyle( comment ).visibility === 'visible' ) {
			comment.focus();
		}

		return result;
	};
}() );
