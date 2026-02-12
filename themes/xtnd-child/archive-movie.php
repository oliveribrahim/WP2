<?php get_header(); ?>

<main>
    <h1>All Movies</h1>

    <?php if ( have_posts() ) : ?>
        <div class="movies-grid">
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="movie-item">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="movie-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="movie-content">
                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        <?php if ( has_excerpt() ) : ?>
                            <div class="movie-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                        <?php endif; ?>
                        <?php
                        $duration = get_post_meta( get_the_ID(), 'duration', true );
                        $rating   = get_post_meta( get_the_ID(), 'rating', true );
                        if ( $duration || $rating ) :
                            ?>
                            <div class="movie-meta">
                                <?php if ( $duration ) : ?>
                                    <span class="duration">Duration: <?php echo esc_html( $duration ); ?> min</span>
                                <?php endif; ?>
                                <?php if ( $rating ) : ?>
                                    <span class="rating">Rating: <?php echo esc_html( $rating ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '← Previous', 'xtnd-child' ),
                'next_text' => __( 'Next →', 'xtnd-child' ),
            ) );
            ?>
        </div>
    <?php else : ?>
        <p>No movies found.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>

