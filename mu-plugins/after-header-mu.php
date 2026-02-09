<?php
/**
 * Plugin Name: After Header MU Plugin
 * Description: Must-Use plugin example with Action and Filter
 */

defined('ABSPATH') || exit;

/*
|--------------------------------------------------------------------------
| FILTER: modify text (CHANGE DATA)
|--------------------------------------------------------------------------
*/
add_filter('aht_mu_text', function ($text) {
	return '⭐ ' . $text;
});

/*
|--------------------------------------------------------------------------
| ACTION: display text (DO SOMETHING)
|--------------------------------------------------------------------------
*/
add_action('wp_body_open', function () {

	// Original data
	$text = 'Hello from MU Plugin';

	// Apply filter (change data)
	$text = apply_filters('aht_mu_text', $text);

	// Action output (do something)
	echo '<p style="
        text-align:center;
        color:blue;
        margin:10px 0;
        font-size:16px;
    ">' . esc_html($text) . '</p>';

});
