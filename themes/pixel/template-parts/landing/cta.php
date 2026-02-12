<?php
$cta_title    = get_field('cta_title');
$cta_subtitle = get_field('cta_subtitle');
$cta_btn_text = get_field('cta_btn_text');
$cta_btn_url  = get_field('cta_btn_url');

if( $cta_title || $cta_subtitle || ($cta_btn_text && $cta_btn_url) ): ?>
    <section class="cta">
        <?php if($cta_title): ?>
            <h2 class="cta__title"><?php echo esc_html($cta_title); ?></h2>
        <?php endif; ?>

        <?php if($cta_subtitle): ?>
            <p class="cta__subtitle"><?php echo esc_html($cta_subtitle); ?></p>
        <?php endif; ?>

        <?php if($cta_btn_text && $cta_btn_url): ?>
            <a href="<?php echo esc_url($cta_btn_url); ?>" class="cta__button">
                <?php echo esc_html($cta_btn_text); ?>
            </a>
        <?php endif; ?>
    </section>
<?php endif; ?>
