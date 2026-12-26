<?php
/**
 * Front page.
 *
 * @package rift
 */

get_header();

get_template_part( 'template-parts/hero' );

get_template_part( 'template-parts/products' );

get_template_part( 'template-parts/tech' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
