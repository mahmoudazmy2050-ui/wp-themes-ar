<?php
/**
 * Single item.
 *
 * @package marginalia
 */

get_header();
?>
<main id="main" class="page-shell">
	<?php
	while ( have_posts() ) :
		the_post();
		$price = get_post_meta( get_the_ID(), '_marginalia_price', true );
		$note  = get_post_meta( get_the_ID(), '_marginalia_note', true );
		?>
		<article <?php post_class( 'single-item' ); ?>>
			<div class="single-media">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'marginalia-card' ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/item.svg' ) ); ?>" alt="">
				<?php endif; ?>
			</div>
			<div class="single-body">
				<p class="eyebrow"><?php echo esc_html( marginalia_item_term() ); ?></p>
				<h1 class="single-title"><?php the_title(); ?></h1>
				<?php if ( $price ) : ?>
					<p class="single-price"><?php echo esc_html( $price ); ?></p>
				<?php endif; ?>
				<?php if ( $note ) : ?>
					<p class="single-note"><?php echo esc_html( $note ); ?></p>
				<?php endif; ?>
				<div class="prose"><?php the_content(); ?></div>
				<a class="btn btn-solid" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'رجوع للمتجر', 'marginalia' ); ?></a>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
