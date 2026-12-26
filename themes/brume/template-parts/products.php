<section class="section section-products" id="shop">
	<div class="section-head section-head-row">
		<div>
			<p class="kicker">المتجر / SHOP</p>
			<h2 class="section-title"><?php echo esc_html( brume_opt( 'products_title' ) ); ?></h2>
		</div>
		<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'brume_product' ) ); ?>">كل المنتجات ←</a>
	</div>
	<div class="prod-grid">
		<?php $q = brume_query( 'products' ); if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>

		<article class="prod-card" data-reveal>
			<a class="prod-media" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( brume_item_image() ); ?>" alt="<?php the_title(); ?>" loading="lazy"></a>
			<div class="prod-body">
				<p class="prod-cat"><?php echo esc_html( brume_item_term() ); ?></p>
				<h3 class="prod-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<p class="prod-note"><?php echo esc_html( get_post_meta( get_the_ID(), '_brume_note', true ) ); ?></p>
				<p class="prod-price"><?php echo esc_html( get_post_meta( get_the_ID(), '_brume_price', true ) ); ?></p>
			</div>
		</article>
		
<?php endwhile; wp_reset_postdata(); endif; ?>
	</div>
</section>
