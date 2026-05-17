<?php

/*
  Plugin Name: MarcTV Reply Focus Fix
  Plugin URI: http://marc.tv/blog/marctv-wordpress-plugins/
  Description: Lost focus? You need a fix!
  Version: 1.4.1
  Tested up to: 7.0
  Author: Marc Tönsing
  Author URI: https://marc.tv
  GitHub Plugin URI: mtoensing/marctv-reply-focus
  License: GPL v2 - http://www.gnu.org/licenses/old-licenses/gpl-2.0.html

  This program is free software; you can redistribute it and/or modify
  it under the terms of the GNU General Public License as published by
  the Free Software Foundation; either version 2 of the License, or
  (at your option) any later version.
  your option) any later version.

  This software uses the galleria http://galleria.io framework which uses the MIT License.
  The license is also GPL-compatible, meaning that the GPL permits combination
  and redistribution with software that uses the MIT License.

 */

define( 'MARCTV_REPLY_FOCUS_VERSION', '1.4.1' );

function marctv_reply_focus_should_enqueue() {
    return is_singular() && comments_open() && get_option( 'thread_comments' );
}

function marctv_reply_focus_enqueue_script() {
    if ( ! marctv_reply_focus_should_enqueue() ) {
        return;
    }

    wp_deregister_script( 'comment-reply' );
    wp_enqueue_script(
        'comment-reply-fix',
        plugins_url( 'comment-reply-fix.js', __FILE__ ),
        array(),
        MARCTV_REPLY_FOCUS_VERSION,
        true
    );
}

add_action( 'wp_enqueue_scripts', 'marctv_reply_focus_enqueue_script' );
