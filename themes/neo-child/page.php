<?php get_header(); ?>

    <main>
        <?php
        /**
         * SECTION: Our Solutions
         */

        /* =========================
           1. HEADER REPEATER (Hero Card)
        ========================= */
        if ( have_rows( 'header' ) ) : ?>
            <section class="our-solutions">
                <div class="container">

                    <?php while ( have_rows( 'header' ) ) : the_row();
                        $header_title   = get_sub_field( 'title' );
                        $header_text    = get_sub_field( 'paragraph' );
                        $header_image   = get_sub_field( 'image' );
                        ?>

                        <section class="page-hero">
                            <div class="page-hero__card">
                                <?php if ( $header_image ) : ?>
                                    <img
                                        class="page-hero__image"
                                        src="<?php echo esc_url( $header_image ); ?>"
                                        alt="<?php echo esc_attr( $header_title ); ?>"
                                    >
                                <?php endif; ?>

                                <div class="page-hero__overlay">
                                    <?php if ( $header_title ) : ?>
                                        <h2 class="page-hero__title">
                                            <?php echo esc_html( $header_title ); ?>
                                        </h2>
                                    <?php endif; ?>

                                    <?php if ( $header_text ) : ?>
                                        <p class="page-hero__subtitle">
                                            <?php echo esc_html( $header_text ); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </section>
                    <?php endwhile; ?>

                    <?php
                    /* =========================
                       2. OUR SOLUTIONS REPEATER
                    ========================= */
                    if ( have_rows( 'our_solutions' ) ) : ?>
                        <div class="solutions-grid">

                            <?php while ( have_rows( 'our_solutions' ) ) : the_row();
                                $image = get_sub_field( 'image' );
                                $title = get_sub_field( 'title' );
                                ?>
                                <div class="solution-box">

                                    <?php if ( $image ) : ?>
                                        <img
                                                src="<?php echo esc_url( $image ); ?>"
                                                alt="<?php echo esc_attr( $title ); ?>"
                                        >
                                    <?php endif; ?>

                                    <?php if ( $title ) : ?>
                                        <h3><?php echo esc_html( $title ); ?></h3>
                                    <?php endif; ?>

                                </div>
                            <?php endwhile; ?>

                        </div>
                    <?php endif; ?>

                    <?php
                    /* =========================
                       3. BUTTON FIELD
                    ========================= */
                    $button = get_field( 'section_button' );

                    if ( $button ) :
                        $btn_url    = $button['url'];
                        $btn_title  = $button['title'];
                        $btn_target = $button['target'] ?: '_self';
                        ?>
                        <div class="section-button">
                            <a
                                    href="<?php echo esc_url( $btn_url ); ?>"
                                    class="btn"
                                    target="<?php echo esc_attr( $btn_target ); ?>"
                            >
                                <?php echo esc_html( $btn_title ); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            </section>
        <?php endif; ?>

        <!---------------------------------------------------------->
        <!---------------------------------------------------------->
        <!---------------------------------------------------------->
        <!---------------------------------------------------------->
        <?php if ( have_rows( 'approach_boxes' ) ): ?>
            <section class="our-approach">
                <div class="container">
                    <div class="approach-grid">
                        <?php while ( have_rows( 'approach_boxes' ) ) : the_row();
                            $icon        = get_sub_field( 'icon' );
                            $title       = get_sub_field( 'title' );
                            $description = get_sub_field( 'description' );
                            ?>
                            <div class="approach-box">
                                <?php if ( $icon ): ?>
                                    <img src="<?php echo esc_url( $icon ); ?>" alt="<?php echo esc_attr( $title ); ?>">
                                <?php endif; ?>
                                <?php if ( $title ): ?>
                                    <h3><?php echo esc_html( $title ); ?></h3>
                                <?php endif; ?>
                                <?php if ( $description ): ?>
                                    <p><?php echo esc_html( $description ); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <?php
                    $button         = get_field( 'approach_button' );

                    if ( $button ) :
                        $btn_url = $button['url'];
                        $btn_title  = $button['title'];
                        $btn_target = $button['target'] ? $button['target'] : '_self';
                        ?>
                        <div class="approach-button">
                            <a
                                    href="<?php echo esc_url( $btn_url ); ?>"
                                    class="btn"
                                    target="<?php echo esc_attr( $btn_target ); ?>"
                            >
                                <?php echo esc_html( $btn_title ); ?>
                                ➡
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

<?php get_footer(); ?>