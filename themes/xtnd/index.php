<?php get_header(); ?>

    <main>
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article>
                    <h2><a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?></a></h2>
                    <div class="post-meta">
                        <span>Published: <?php the_date(); ?></span>
                    </div>
                    <div class="post-content">
                        <?php the_content(); ?>
                        <p><strong> Author : </strong><?php the_field( 'author' ); ?> </p>
                        <p><strong>Price:</strong> <?php the_field( 'price' ); ?> EGP</p>
                        <?php if ( $pages = get_field( 'pages' ) ) : ?>
                            <p><strong>Pages:</strong> <?php echo esc_html( $pages ); ?></p>
                        <?php endif; ?>

                        <?php if ( $duration = get_field( 'duration' ) ) : ?>
                            <p><strong>Duration:</strong> <?php echo esc_html( $duration ); ?> min</p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>No posts found.</p>
        <?php endif; ?>
    </main>

<?php get_footer(); ?>