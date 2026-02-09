<?php
get_header(); ?>

<h1><?php the_title(); ?></h1>

<?php if (has_post_thumbnail()) : ?>
    <?php the_post_thumbnail('large'); ?>
<?php endif; ?>

<div>
    <?php the_content(); ?>
</div>

<?php get_footer(); ?>



<?php get_header(); ?>

<h1><?php the_title(); ?></h1>

<?php
$duration = get_post_meta(get_the_ID(), 'duration', true);
$rating   = get_post_meta(get_the_ID(), 'rating', true);
?>

<?php if ($duration) : ?>
    <p><strong>Duration:</strong> <?php echo esc_html($duration); ?> minutes</p>
<?php endif; ?>

<?php if ($rating) : ?>
    <p><strong>Rating:</strong> <?php echo esc_html($rating); ?></p>
<?php endif; ?>

<div>
    <?php the_content(); ?>
</div>

<?php get_footer(); ?>
