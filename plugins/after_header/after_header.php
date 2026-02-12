<?php
/**
 * Plugin Name: After Header Text
 * Plugin URI: https://wp2.com/after-header
 * Description: Add text after the header from admin dashboard (Action + Filter example).
 * Version: 1.0.0
 * Author: Oliver
 * Author URI: https://wp2.com
 */

defined('ABSPATH') || exit;

/*
|--------------------------------------------------------------------------
| 1️⃣ ADMIN MENU (ACTION)
|--------------------------------------------------------------------------
| Add menu page in dashboard
*/
add_action('admin_menu', 'aht_add_admin_menu');

function aht_add_admin_menu() {
    add_menu_page(
            'After Header Text',
            'After Header Text',
            'manage_options',
            'after-header-text',
            'aht_render_admin_page',
            'dashicons-editor-textcolor',
            100
    );
}

/*
|--------------------------------------------------------------------------
| 2️⃣ ADMIN PAGE (ACTION)
|--------------------------------------------------------------------------
| Save text to database
*/
function aht_render_admin_page() {

    if (isset($_POST['aht_text'])) {
        update_option(
                'after_header_text',
                sanitize_text_field($_POST['aht_text'])
        );

        echo '<div class="updated"><p>Text saved!</p></div>';
    }

    $current_text = get_option('after_header_text', '');
    ?>
    <div class="wrap">
        <h1>After Header Text</h1>

        <form method="post">
            <textarea name="aht_text"
                      rows="5"
                      style="width:100%;"><?php echo esc_textarea($current_text); ?></textarea>

            <br><br>
            <input type="submit" class="button button-primary" value="Save Text">
        </form>
    </div>
    <?php
}

/*
|--------------------------------------------------------------------------
| 3️⃣ FILTER (CHANGE DATA)
|--------------------------------------------------------------------------
| Modify the text before display
*/
add_filter('aht_modify_text', 'aht_add_star_to_text');

function aht_add_star_to_text($text) {
    return '⭐ ' . $text;
}

/*
|--------------------------------------------------------------------------
| 4️⃣ FRONTEND DISPLAY (ACTION)
|--------------------------------------------------------------------------
| Show text after header
*/
add_action('wp_body_open', 'aht_display_text');

function aht_display_text() {

    $text = get_option('after_header_text', '');

    if ($text) {

        // APPLY FILTER (CHANGE DATA)
        $text = apply_filters('aht_modify_text', $text);

        // DISPLAY (ACTION)
        echo '<p style="
            text-align:center;
            color:gray;
            margin:10px 0;
            font-size:16px;
        ">' .  esc_html($text) . '</p>';

        echo '<my-small-theme style="
            display:block;
            text-align:center;
            color:#aaa;
        ">
        </my-small-theme>';
    }
}
