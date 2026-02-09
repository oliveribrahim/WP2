<?php
// Enqueue parent theme styles first, then child theme styles
add_action( 'wp_enqueue_scripts', function () {
    // Enqueue parent theme stylesheet
    wp_enqueue_style(
            'xtnd-parent-style',
            get_template_directory_uri() . '/style.css',
            array(),
            '1.0'
    );

    // Enqueue child theme stylesheet (loads after parent)
    wp_enqueue_style(
            'xtnd-child-style',
            get_stylesheet_directory_uri() . '/style.css',
            array( 'xtnd-parent-style' ),
            '1.0'
    );
} );

/*****************************************************/
/*****************************************************/
/*****************************************************/
/*****************************************************/
/*****************************************************/
/*****************************************************/
/*****************************************************/


// 1. Register Custom Post Type: Movie
function xtnd_register_movie_cpt() {

    register_post_type( 'movie', array(
            'labels'       => array(
                    'name'          => 'Movies',
                    'singular_name' => 'Movie',
            ),
            'public'       => true,
            'menu_icon'    => 'dashicons-video-alt2',
            'supports'     => array( 'title', 'editor', 'thumbnail' ),
            'has_archive'  => true,
            'rewrite'      => array( 'slug' => 'movies' ),
            'show_in_rest' => true,
    ) );
}

add_action( 'init', 'xtnd_register_movie_cpt' );


// 2. Add Meta Box to Movie
function xtnd_add_movie_meta_box() {

    add_meta_box(
            'movie_details',          // ID
            'Movie Details',          // Box title
            'xtnd_movie_meta_html',   // HTML function
            'movie',                  // Post type
            'normal',                 // Position
            'default'
    );
}

add_action( 'add_meta_boxes', 'xtnd_add_movie_meta_box' );

// 3. Meta Box HTML
function xtnd_movie_meta_html( $post ) {

    // Security field
    wp_nonce_field( 'xtnd_save_movie', 'xtnd_movie_nonce' );

    // Get saved values
    $duration = get_post_meta( $post->ID, 'duration', true );
    $rating   = get_post_meta( $post->ID, 'rating', true );
    ?>

    <p>
        <label>Duration (minutes)</label><br>
        <input type="number" name="duration" value="<?php echo esc_attr( $duration ); ?>">
    </p>

    <p>
        <label>Rating</label><br>
        <input type="text" name="rating" value="<?php echo esc_attr( $rating ); ?>">
    </p>

    <?php
}


// 4. Save Movie Meta Data
function xtnd_save_movie_meta( $post_id ) {

    // Check security
    if ( ! isset( $_POST['xtnd_movie_nonce'] ) ||
         ! wp_verify_nonce( $_POST['xtnd_movie_nonce'], 'xtnd_save_movie' ) ) {
        return;
    }

    // Stop autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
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

add_action( 'save_post', 'xtnd_save_movie_meta' );
