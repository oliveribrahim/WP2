<?php if( have_rows('features') ): ?>
    <section class="features">
        <div class="container">
            <?php while( have_rows('features') ): the_row();
                $icon = get_sub_field('feature_icon');
                $title = get_sub_field('feature_title');
                $desc = get_sub_field('feature_desc');

                // Get optimized image
                $icon_url = '';
                $icon_alt = $title ? esc_attr($title) : '';

                if( $icon ) {
                    if( is_array($icon) && isset($icon['url']) ) {
                        $icon_url = $icon['url'];
                        $icon_alt = isset($icon['alt']) ? esc_attr($icon['alt']) : $icon_alt;
                    } else if( is_numeric($icon) ) {
                        $icon_url = wp_get_attachment_image_url($icon, 'pixel-feature-icon');
                        if( !$icon_url ) {
                            $icon_url = wp_get_attachment_url($icon);
                        }
                        $icon_alt = get_post_meta($icon, '_wp_attachment_image_alt', true) ?: $icon_alt;
                    }
                }
                ?>
                <div class="feature-card">
                    <?php if($icon_url): ?>
                        <img src="<?php echo esc_url($icon_url); ?>" alt="<?php echo $icon_alt; ?>" class="feature-card__icon" width="100" height="100">
                    <?php endif; ?>
                    <?php if($title): ?>
                        <h3><?php echo esc_html($title); ?></h3>
                    <?php endif; ?>
                    <?php if($desc): ?>
                        <p><?php echo esc_html($desc); ?></p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
<?php endif; ?>
