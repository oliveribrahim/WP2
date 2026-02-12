<?php
// Enqueue parent theme styles first, then child theme styles
add_action( 'wp_enqueue_scripts', function () {
    // Enqueue parent theme stylesheet
    wp_enqueue_style(
            'neo-parent-style',
            get_template_directory_uri() . '/style.css',
            array(),
            '1.0'
    );

    // Enqueue child theme stylesheet (loads after parent)
    wp_enqueue_style(
            'neo-child-style',
            get_stylesheet_directory_uri() . '/style.css',
            array( 'neo-parent-style' ),
            '1.0'
    );
} );

// Register Custom Post Type: Movie
function neo_register_movie_cpt() {
    register_post_type( 'movie', array(
        'labels'       => array(
            'name'          => 'Movies',
            'singular_name' => 'Movie',
            'add_new'      => 'Add New Movie',
            'add_new_item' => 'Add New Movie',
            'edit_item'    => 'Edit Movie',
            'new_item'     => 'New Movie',
            'view_item'    => 'View Movie',
            'search_items' => 'Search Movies',
            'not_found'    => 'No movies found',
            'not_found_in_trash' => 'No movies found in Trash',
        ),
        'public'       => true,
        'menu_icon'    => 'dashicons-video-alt2',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'movies' ),
        'show_in_rest' => true,
        'menu_position' => 5,
    ) );
}
add_action( 'init', 'neo_register_movie_cpt' );

// Add Meta Box to Movie
function neo_add_movie_meta_box() {
    add_meta_box(
        'movie_details',
        'Movie Details',
        'neo_movie_meta_html',
        'movie',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'neo_add_movie_meta_box' );

// Meta Box HTML
function neo_movie_meta_html( $post ) {
    // Security field
    wp_nonce_field( 'neo_save_movie', 'neo_movie_nonce' );

    // Get saved values
    $duration = get_post_meta( $post->ID, 'duration', true );
    $rating   = get_post_meta( $post->ID, 'rating', true );
    ?>

    <p>
        <label for="duration"><strong>Duration (minutes)</strong></label><br>
        <input type="number" name="duration" id="duration" value="<?php echo esc_attr( $duration ); ?>" style="width: 100%; padding: 5px;">
    </p>

    <p>
        <label for="rating"><strong>Rating</strong></label><br>
        <input type="text" name="rating" id="rating" value="<?php echo esc_attr( $rating ); ?>" style="width: 100%; padding: 5px;" placeholder="e.g., PG-13, R, 5/5">
    </p>

    <?php
}

// Save Movie Meta Data
function neo_save_movie_meta( $post_id ) {
    // Check security
    if ( ! isset( $_POST['neo_movie_nonce'] ) ||
         ! wp_verify_nonce( $_POST['neo_movie_nonce'], 'neo_save_movie' ) ) {
        return;
    }

    // Stop autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Check permissions
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Save duration
    if ( isset( $_POST['duration'] ) ) {
        update_post_meta( $post_id, 'duration', sanitize_text_field( $_POST['duration'] ) );
    }

    // Save rating
    if ( isset( $_POST['rating'] ) ) {
        update_post_meta( $post_id, 'rating', sanitize_text_field( $_POST['rating'] ) );
    }
}
add_action( 'save_post', 'neo_save_movie_meta' );

// Flush rewrite rules on theme activation
function neo_flush_rewrite_rules() {
    neo_register_movie_cpt();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'neo_flush_rewrite_rules' );
