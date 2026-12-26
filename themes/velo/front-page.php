<?php
/**
 * Front page.
 *
 * @package velo
 */

get_header();

get_template_part( 'template-parts/config' );

get_template_part( 'template-parts/products' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
