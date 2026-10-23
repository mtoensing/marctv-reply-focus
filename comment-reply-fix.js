/**
 * Keep WordPress reply handling and focus the comment field after a successful move.
 */
( function () {
	'use strict';

	function enhanceReplyFocus() {
		if ( ! window.addComment || typeof window.addComment.moveForm !== 'function' || window.addComment.moveForm.marctvReplyFocus ) {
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
		window.addComment.moveForm.marctvReplyFocus = true;
	}

	// Core may load asynchronously, including on optimized visitor pages.
	var coreScript = document.getElementById( 'comment-reply-js' );
	if ( coreScript ) {
		coreScript.addEventListener( 'load', enhanceReplyFocus );
	}
	document.addEventListener( 'DOMContentLoaded', enhanceReplyFocus );
	window.addEventListener( 'load', enhanceReplyFocus );
	enhanceReplyFocus();
}() );
