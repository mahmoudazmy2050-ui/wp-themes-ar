<section class="section products" id="shop">
	<div class="section-head section-head-row">
		<div>
			<p class="kicker">SHOP</p>
			<h2 class="section-title"><?php echo esc_html( fieldday_opt( 'products_title' ) ); ?></h2>
		</div>
		<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'fieldday_product' ) ); ?>">المتجر كله ←</a>
	</div>
	<div class="prod-grid">
		<?php $q = fieldday_query( 'products' ); if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>

		<article class="prod-card" data-reveal>
			<a class="prod-media" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( fieldday_item_image() ); ?>" alt="<?php the_title(); ?>" loading="lazy"><span class="prod-quick">اعرف المقاس</span></a>
			<div class="prod-body">
				<h3 class="prod-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<p class="prod-note"><?php echo esc_html( get_post_meta( get_the_ID(), '_fieldday_note', true ) ); ?></p>
				<p class="prod-price"><?php echo esc_html( get_post_meta( get_the_ID(), '_fieldday_price', true ) ); ?></p>
			</div>
		</article>
		
<?php endwhile; wp_reset_postdata(); endif; ?>
	</div>
</section>
