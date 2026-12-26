<?php
/**
 * Single page.
 *
 * @package marginalia
 */

get_header();
?>
<main id="main" class="page-shell">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'prose-wrap' ); ?>>
			<header class="page-head">
				<h1 class="page-title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-media"><?php the_post_thumbnail( 'marginalia-wide' ); ?></figure>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
