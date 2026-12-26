<?php
/**
 * Not found.
 *
 * @package marginalia
 */

get_header();
?>
<main id="main" class="page-shell notfound">
	<p class="notfound-code">404</p>
	<h1 class="page-title"><?php esc_html_e( 'الصفحة مش موجودة', 'marginalia' ); ?></h1>
	<p class="notfound-text"><?php esc_html_e( 'يمكن اللينك قديم أو اتكتب غلط. جرّب ترجع للرئيسية.', 'marginalia' ); ?></p>
	<a class="btn btn-solid" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'marginalia' ); ?></a>
</main>
<?php
get_footer();
