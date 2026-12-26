<section class="hero" data-hero>
	<p class="hero-ghost" aria-hidden="true">بْروم</p>
	<div class="hero-copy">
		<p class="eyebrow"><span class="dot"></span><?php echo esc_html( brume_opt( 'hero_eyebrow' ) ); ?></p>
		<h1 class="hero-title"><?php echo esc_html( brume_opt( 'hero_title' ) ); ?></h1>
		<p class="hero-text"><?php echo esc_html( brume_opt( 'hero_text' ) ); ?></p>
		<div class="hero-buy">
			<span class="hero-price"><?php echo esc_html( brume_opt( 'hero_price' ) ); ?></span>
			<a class="btn btn-solid" href="<?php echo esc_url( get_post_type_archive_link( 'brume_product' ) ); ?>"><?php echo esc_html( brume_opt( 'hero_cta' ) ); ?></a>
		</div>
	</div>
	<div class="hero-stage">
		<div class="hero-arch" data-arch></div>
		<div class="hero-bottle" data-bottle>
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/bottle.svg' ) ); ?>" alt="سيروم بْروم" width="420" height="620">
		</div>
		<div class="seal" aria-hidden="true">
			<svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="57" fill="none" stroke="currentColor" stroke-width="1" stroke-opacity=".7"/><circle cx="60" cy="60" r="46" fill="none" stroke="currentColor" stroke-width=".7" stroke-dasharray="1.5 5" stroke-opacity=".8"/></svg>
			<span class="seal-text">N°05<em>بْروم</em></span>
		</div>
	<div class="swatches" role="group" aria-label="اختيار درجة السيروم">
		<button type="button" class="swatch is-active" data-tint="#C97B4E" data-arch="#3E2A3F" data-label="ترميم" style="--sw:#C97B4E" aria-label="ترميم"></button>
		<button type="button" class="swatch" data-tint="#E8B4A0" data-arch="#5A3B4E" data-label="تفتيح" style="--sw:#E8B4A0" aria-label="تفتيح"></button>
		<button type="button" class="swatch" data-tint="#9DB39A" data-arch="#2F3B33" data-label="تهدئة" style="--sw:#9DB39A" aria-label="تهدئة"></button>
		<button type="button" class="swatch" data-tint="#D9A93B" data-arch="#4A3320" data-label="تجديد" style="--sw:#D9A93B" aria-label="تجديد"></button>
		<button type="button" class="swatch" data-tint="#B7A6D6" data-arch="#3A2B52" data-label="حماية" style="--sw:#B7A6D6" aria-label="حماية"></button>
		<span class="swatch-label" data-swatch-label>ترميم</span>
	</div>
	</div>
	<p class="hero-foot"><span>تكوين بسيط</span><span>خالي من العطور</span><span>مناسب للبشرة الحساسة</span></p>
</section>
