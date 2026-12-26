<?php
/**
 * Front page.
 *
 * @package utsav
 */

get_header();

get_template_part( 'template-parts/hero' );

get_template_part( 'template-parts/products' );

get_template_part( 'template-parts/craft' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
