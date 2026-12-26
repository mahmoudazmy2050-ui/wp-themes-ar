<?php
/**
 * Not found.
 *
 * @package drizzle
 */

get_header();
?>
<main id="main" class="page-shell notfound">
	<p class="notfound-code">404</p>
	<h1 class="page-title"><?php esc_html_e( 'الصفحة مش موجودة', 'drizzle' ); ?></h1>
	<p class="notfound-text"><?php esc_html_e( 'يمكن اللينك قديم أو اتكتب غلط. جرّب ترجع للرئيسية.', 'drizzle' ); ?></p>
	<a class="btn btn-solid" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'drizzle' ); ?></a>
</main>
<?php
get_footer();
