<section class="hero" data-moods>
	<span class="hero-ghost" aria-hidden="true"><?php echo esc_html( marginalia_opt( 'hero_word' ) ); ?></span>
	<div class="hero-copy">
		<p class="kicker"><?php echo esc_html( marginalia_opt( 'hero_kicker' ) ); ?></p>
		<h1 class="hero-title"><?php echo esc_html( marginalia_opt( 'hero_title' ) ); ?></h1>
		<p class="hero-note"><?php echo esc_html( marginalia_opt( 'hero_note' ) ); ?></p>
		<div class="moods">
			<span class="moods-label"><?php echo esc_html( marginalia_opt( 'mood_label' ) ); ?></span>
			<div class="mood-row" role="group" aria-label="<?php echo esc_html( marginalia_opt( 'mood_label' ) ); ?>">
				<button class="mood is-on" type="button" data-mood="هدوء">هدوء</button>
				<button class="mood" type="button" data-mood="سفر">سفر</button>
				<button class="mood" type="button" data-mood="شتا">شتا</button>
				<button class="mood" type="button" data-mood="حاجة تقيلة">حاجة تقيلة</button>
				<button class="mood" type="button" data-mood="حاجة خفيفة">حاجة خفيفة</button>
			</div>
			<p class="mood-hint" data-mood-hint>هدوء: روايات بطيئة، وصف كتير، وأحداث قليلة. اختار مزاج تاني لو مش ده اللي في دماغك.</p>
		</div>
	</div>
	<div class="shelf" aria-hidden="true">
		<div class="shelf-books">
			<span class="bk bk-1"></span><span class="bk bk-2"></span><span class="bk bk-3"></span><span class="bk bk-4"></span><span class="bk bk-5"></span><span class="bk bk-6"></span><span class="bk bk-7"></span><span class="bk bk-8"></span>
		</div>
		<div class="shelf-plank"></div>
		<div class="shelf-books shelf-books-2">
			<span class="bk bk-3"></span><span class="bk bk-5"></span><span class="bk bk-1"></span><span class="bk bk-7"></span><span class="bk bk-2"></span><span class="bk bk-4"></span>
		</div>
		<div class="shelf-plank"></div>
	</div>
</section>
