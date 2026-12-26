<section class="section shelf" id="shelf">
	<div class="section-head section-head-row">
		<div>
			<p class="kicker">THE SHELF</p>
			<h2 class="section-title"><?php echo esc_html( mitti_opt( 'shelf_title' ) ); ?></h2>
		</div>
		<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'mitti_product' ) ); ?>">الرف كله ←</a>
	</div>
	<div class="prod-grid">
		<?php $q = mitti_query( 'products' ); if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>

		<article class="prod-card" data-reveal>
			<a class="prod-media" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( mitti_item_image() ); ?>" alt="<?php the_title(); ?>" loading="lazy"></a>
			<div class="prod-body">
				<h3 class="prod-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<p class="prod-note"><?php echo esc_html( get_post_meta( get_the_ID(), '_mitti_note', true ) ); ?></p>
				<div class="prod-foot"><span class="prod-price"><?php echo esc_html( get_post_meta( get_the_ID(), '_mitti_price', true ) ); ?></span><button class="add" type="button" aria-label="أضف <?php the_title(); ?>">+</button></div>
			</div>
		</article>
		
<?php endwhile; wp_reset_postdata(); endif; ?>
	</div>
</section>
