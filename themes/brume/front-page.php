<?php
/**
 * Front page.
 *
 * @package brume
 */

get_header();

get_template_part( 'template-parts/hero' );

get_template_part( 'template-parts/ingredients' );

get_template_part( 'template-parts/routine' );

get_template_part( 'template-parts/products' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
