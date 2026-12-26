<section class="hero" data-zip style="--open:0">
	<div class="reveal-layer">
		<span class="reveal-word"><?php echo esc_html( rift_opt( 'hero_word' ) ); ?></span>
		<span class="reveal-note">دفعة ٠٨ · ١٢٠ قطعة</span>
	</div>
	<div class="panel panel-a" aria-hidden="true"></div>
	<div class="panel panel-b" aria-hidden="true"></div>
	<div class="zip-line" aria-hidden="true">
		<span class="zip-teeth zip-teeth-a"></span>
		<span class="zip-teeth zip-teeth-b"></span>
	</div>
	<button class="zip-slider" type="button" data-zip-slider aria-label="اسحب السحّاب لفتح الجاكيت">
		<span class="zip-pull"></span>
	</button>
	<div class="hero-copy">
		<p class="kicker"><?php echo esc_html( rift_opt( 'hero_kicker' ) ); ?></p>
		<h1 class="hero-title"><?php echo esc_html( rift_opt( 'hero_title' ) ); ?></h1>
		<p class="hero-note"><?php echo esc_html( rift_opt( 'hero_note' ) ); ?></p>
		<a class="btn btn-volt" href="<?php echo esc_url( get_post_type_archive_link( 'rift_product' ) ); ?>"><?php echo esc_html( rift_opt( 'hero_cta' ) ); ?></a>
	</div>
	<div class="zip-hint" aria-hidden="true"><span>اسحب ↓</span></div>
</section>
