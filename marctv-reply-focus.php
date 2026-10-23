<?php
/**
 * Plugin Name: MarcTV Reply Focus Fix
 * Plugin URI: https://marc.tv/blog/marctv-wordpress-plugins/
 * Description: Focuses the comment field when replying, while preserving WordPress comment handling.
 * Version: 1.5.0
 * Requires at least: 5.0
 * Author: Marc Tönsing
 * Author URI: https://marc.tv
 * GitHub Plugin URI: mtoensing/marctv-reply-focus
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package MarcTV_Reply_Focus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueues the focus enhancement alongside WordPress threaded comment support.
 */
function marctv_reply_focus_enqueue_script() {
	if ( ! is_singular() || ! comments_open() || ! get_option( 'thread_comments' ) ) {
		return;
	}

	wp_enqueue_script(
		'marctv-reply-focus',
		plugins_url( 'comment-reply-fix.js', __FILE__ ),
		array( 'comment-reply' ),
		'1.5.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'marctv_reply_focus_enqueue_script' );
