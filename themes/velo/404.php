<?php
/**
 * Not found.
 *
 * @package velo
 */

get_header();
?>
<main id="main" class="page-shell notfound">
	<p class="notfound-code">404</p>
	<h1 class="page-title"><?php esc_html_e( 'الصفحة مش موجودة', 'velo' ); ?></h1>
	<p class="notfound-text"><?php esc_html_e( 'يمكن اللينك قديم أو اتكتب غلط. جرّب ترجع للرئيسية.', 'velo' ); ?></p>
	<a class="btn btn-solid" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'velo' ); ?></a>
</main>
<?php
get_footer();
