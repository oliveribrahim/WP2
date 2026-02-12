<?php get_header(); ?>

<main>
    <?php while ( have_posts() ) : the_post(); ?>
        <article class="single-movie">
            <header class="movie-header">
                <h1><?php the_title(); ?></h1>
                
                <?php
                $duration = get_post_meta( get_the_ID(), 'duration', true );
                $rating   = get_post_meta( get_the_ID(), 'rating', true );
                if ( $duration || $rating ) :
                    ?>
                    <div class="movie-meta">
                        <?php if ( $duration ) : ?>
                            <span class="duration">Duration: <?php echo esc_html( $duration ); ?> minutes</span>
                        <?php endif; ?>
                        <?php if ( $rating ) : ?>
                            <span class="rating">Rating: <?php echo esc_html( $rating ); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="movie-featured-image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="movie-content">
                <?php the_content(); ?>
            </div>

            <?php if ( has_excerpt() ) : ?>
                <div class="movie-excerpt">
                    <p><strong>Summary:</strong> <?php the_excerpt(); ?></p>
                </div>
            <?php endif; ?>
        </article>

        <nav class="movie-navigation">
            <div class="nav-previous">
                <?php previous_post_link( '%link', '← Previous Movie' ); ?>
            </div>
            <div class="nav-next">
                <?php next_post_link( '%link', 'Next Movie →' ); ?>
            </div>
        </nav>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
