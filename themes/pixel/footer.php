<?php
$footer_text   = get_field('footer_text', 'option');
$footer_email  = get_field('footer_email', 'option');
$footer_phone  = get_field('footer_phone', 'option');
$facebook_url  = get_field('facebook_url', 'option');
$twitter_url   = get_field('twitter_url', 'option');
$instagram_url = get_field('instagram_url', 'option');
?>

<footer>
    <?php if($footer_text): ?>
        <p><?php echo esc_html($footer_text); ?></p>
    <?php endif; ?>

    <?php if($footer_email): ?>
        <p>Email: <a href="mailto:<?php echo esc_attr($footer_email); ?>"><?php echo esc_html($footer_email); ?></a></p>
    <?php endif; ?>

    <?php if($footer_phone): ?>
        <p>Phone: <?php echo esc_html($footer_phone); ?></p>
    <?php endif; ?>

    <div class="social-links">
        <?php if($facebook_url): ?>
            <a href="<?php echo esc_url($facebook_url); ?>" target="_blank">Facebook</a>
        <?php endif; ?>
        <?php if($twitter_url): ?>
            <a href="<?php echo esc_url($twitter_url); ?>" target="_blank">Twitter</a>
        <?php endif; ?>
        <?php if($instagram_url): ?>
            <a href="<?php echo esc_url($instagram_url); ?>" target="_blank">Instagram</a>
        <?php endif; ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
