<section class="hero" data-flavour>
	<div class="hero-ghost" aria-hidden="true" data-ghost><?php echo esc_html( mitti_opt( 'hero_word' ) ); ?></div>
	<div class="hero-inner">
		<div class="hero-copy">
			<p class="kicker"><?php echo esc_html( mitti_opt( 'hero_kicker' ) ); ?></p>
			<h1 class="hero-title"><?php echo esc_html( mitti_opt( 'hero_word' ) ); ?></h1>
			<p class="hero-note"><?php echo esc_html( mitti_opt( 'hero_note' ) ); ?></p>
			<div class="hero-buy">
				<span class="hero-price"><?php echo esc_html( mitti_opt( 'hero_price' ) ); ?></span>
				<button class="btn btn-ink" type="button"><?php echo esc_html( mitti_opt( 'hero_cta' ) ); ?></button>
			</div>
			<div class="flavours">
				<span class="flavours-label"><?php echo esc_html( mitti_opt( 'flavour_label' ) ); ?></span>
				<div class="flavour-row" role="group" aria-label="<?php echo esc_html( mitti_opt( 'flavour_label' ) ); ?>">
					<button class="flavour is-on" type="button" style="--fl:#E39B2E" data-word="عسل الغابة" data-label="عسل الغابة" data-color="#E39B2E" aria-label="عسل الغابة"></button>
					<button class="flavour" type="button" style="--fl:#8E3B6B" data-word="مربى التين" data-label="مربى التين" data-color="#8E3B6B" aria-label="مربى التين"></button>
					<button class="flavour" type="button" style="--fl:#D6412C" data-word="صلصة طماطم" data-label="صلصة طماطم" data-color="#D6412C" aria-label="صلصة طماطم"></button>
					<button class="flavour" type="button" style="--fl:#55703C" data-word="مخلل ليمون" data-label="مخلل ليمون" data-color="#55703C" aria-label="مخلل ليمون"></button>
				</div>
			</div>
		</div>
		<div class="hero-art">
			<span class="art-shadow" aria-hidden="true"></span>
			<svg class="jar" viewBox="0 0 420 560" role="img" aria-label="برطمان مِتّي">
				<rect x="118" y="52" width="184" height="46" rx="14" class="jar-lid"/>
				<rect x="132" y="86" width="156" height="18" rx="8" class="jar-lid-2"/>
				<path d="M96 130 C96 112 112 100 132 100 L288 100 C308 100 324 112 324 130 L324 470 C324 502 300 524 268 524 L152 524 C120 524 96 502 96 470 Z" class="jar-glass"/>
				<path d="M112 200 L308 200 L308 462 C308 486 292 502 268 502 L152 502 C128 502 112 486 112 462 Z" class="jar-fill"/>
				<rect x="130" y="250" width="160" height="180" rx="8" class="jar-label"/>
				<text x="210" y="306" text-anchor="middle" class="jar-brand">مِتّي</text>
				<text x="210" y="348" text-anchor="middle" class="jar-name" data-jar-label>عسل الغابة</text>
				<text x="210" y="392" text-anchor="middle" class="jar-meta">٣٥٠ جرام</text>
				<circle cx="210" cy="420" r="9" class="jar-dot"/>
			</svg>
			<span class="art-tag">منحل واحد · موسم واحد</span>
		</div>
	</div>
</section>
