<?php
// Get fields
$hero_title    = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
$hero_bg       = get_field('hero_bg'); // returns array or ID
$hero_cta_text = get_field('hero_cta_text');
$hero_cta_url  = get_field('hero_cta_url');

// Get optimized image URL
$hero_bg_url = '';
if( $hero_bg ) {
if( is_array($hero_bg) && isset($hero_bg['url']) ) {
$hero_bg_url = $hero_bg['url'];
} else if( is_numeric($hero_bg) ) {
$hero_bg_url = wp_get_attachment_image_url($hero_bg, 'pixel-hero');
if( !$hero_bg_url ) {
$hero_bg_url = wp_get_attachment_url($hero_bg);
}
}
}
?>

<section class="hero"<?php if($hero_bg_url): ?> style="background-image: url('<?php echo esc_url($hero_bg_url); ?>');"<?php endif; ?>>
    <?php if($hero_title): ?>
        <h1 class="hero__title"><?php echo esc_html($hero_title); ?></h1>
    <?php endif; ?>

    <?php if($hero_subtitle): ?>
        <p class="hero__subtitle"><?php echo esc_html($hero_subtitle); ?></p>
    <?php endif; ?>

    <?php if($hero_cta_text && $hero_cta_url): ?>
        <a href="<?php echo esc_url($hero_cta_url); ?>" class="hero__cta">
            <?php echo esc_html($hero_cta_text); ?>
        </a>
    <?php endif; ?>
</section>