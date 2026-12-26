<?php
/**
 * Front page.
 *
 * @package mitti
 */

get_header();

get_template_part( 'template-parts/hero' );

get_template_part( 'template-parts/shelf' );

get_template_part( 'template-parts/why' );

get_template_part( 'template-parts/reviews' );

get_template_part( 'template-parts/newsletter' );

get_footer();
