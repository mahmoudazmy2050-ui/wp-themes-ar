<?php
/**
 * Front page.
 *
 * @package hale
 */

get_header();

get_template_part( 'template-parts/rail' );

get_template_part( 'template-parts/products' );

get_template_part( 'template-parts/care' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
