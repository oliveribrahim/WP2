<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?> | <?php bloginfo('description'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
<!--    <h1>--><?php //bloginfo('name'); ?><!-- - Custom Child Header</h1>-->
    <div class="wrapper">
<!--        <h1>Our Approach</h1>-->
<!--        <h5>Building strong relationships with our clients. that’s why we take a personalised approach to security design</h5>-->
        <p><?php bloginfo('description'); ?></p>
    </div>

</header>