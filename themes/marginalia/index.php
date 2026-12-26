<?php
/**
 * Blog / archive fallback.
 *
 * @package marginalia
 */

get_header();
?>
<main id="main" class="page-shell">
	<header class="page-head">
		<p class="eyebrow"><?php echo esc_html( 'MARGINALIA' ); ?></p>
		<h1 class="page-title">
			<?php
			if ( is_search() ) {
				echo esc_html__( 'نتائج البحث', 'marginalia' );
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				echo esc_html__( 'المدونة', 'marginalia' );
			}
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="loop-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'loop-card' ); ?>>
					<a class="loop-card-media" href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'marginalia-card' ); ?>
						<?php else : ?>
							<span class="loop-card-fallback" aria-hidden="true"></span>
						<?php endif; ?>
					</a>
					<div class="loop-card-body">
						<h2 class="loop-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="loop-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
	<?php else : ?>
		<p class="empty-state"><?php esc_html_e( 'مفيش حاجة هنا لسه.', 'marginalia' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
