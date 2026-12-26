<?php
/**
 * Front page.
 *
 * @package tuft
 */

get_header();

get_template_part( 'template-parts/hero' );

get_template_part( 'template-parts/sizes' );

get_template_part( 'template-parts/products' );

get_template_part( 'template-parts/fit' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
