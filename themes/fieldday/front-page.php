<?php
/**
 * Front page.
 *
 * @package fieldday
 */

get_header();

get_template_part( 'template-parts/hero' );

get_template_part( 'template-parts/drops' );

get_template_part( 'template-parts/lookbook' );

get_template_part( 'template-parts/products' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
