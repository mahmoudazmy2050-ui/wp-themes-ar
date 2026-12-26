<section class="hero" data-hero style="--bg:#2548E8;--coat:#F5C518;--coat2:#1B37B8">
	<div class="rain" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
	<div class="hero-copy">
		<p class="kicker"><?php echo esc_html( drizzle_opt( 'hero_kicker' ) ); ?></p>
		<h1 class="hero-title"><?php echo esc_html( drizzle_opt( 'hero_title' ) ); ?></h1>
		<p class="hero-note"><?php echo esc_html( drizzle_opt( 'hero_note' ) ); ?></p>
		<div class="hero-buy">
			<a class="btn btn-yellow" href="<?php echo esc_url( get_post_type_archive_link( 'drizzle_product' ) ); ?>"><?php echo esc_html( drizzle_opt( 'hero_cta' ) ); ?></a>
			<div class="dots" role="group" aria-label="ألوان المعطف">
				<button class="dot is-on" type="button" data-bg="#2548E8" data-coat="#F5C518" data-coat2="#1B37B8" aria-label="كوبالت"></button>
				<button class="dot" type="button" data-bg="#6B3FD4" data-coat="#E9D8FF" data-coat2="#4E2BA8" aria-label="بنفسجي"></button>
				<button class="dot" type="button" data-bg="#12244F" data-coat="#F2B33D" data-coat2="#0B1733" aria-label="كحلي"></button>
			</div>
		</div>
	</div>
	<div class="hero-stage" data-drag>
		<div class="rail" aria-hidden="true"></div>
		<div class="coats">
			<svg class="coat coat-a" viewBox="0 0 240 400" role="img" aria-label="معطف أصفر"><path d="M78 44 L120 76 L162 44 L162 28 L78 28 Z" fill="var(--coat2)"/><path d="M78 44 C56 120 50 260 52 380 L188 380 C190 260 184 120 162 44 L120 76 Z" fill="var(--coat)"/><rect x="114" y="76" width="12" height="304" fill="var(--coat2)"/><circle cx="120" cy="140" r="4" fill="var(--coat2)"/><circle cx="120" cy="200" r="4" fill="var(--coat2)"/><rect x="60" y="300" width="28" height="12" fill="var(--coat2)"/><rect x="152" y="300" width="28" height="12" fill="var(--coat2)"/></svg>
			<svg class="coat coat-b" viewBox="0 0 240 400" role="img" aria-label="معطف مخطط"><path d="M78 44 L120 76 L162 44 L162 28 L78 28 Z" fill="#F7F3E8"/><path d="M78 44 C56 120 50 260 52 380 L188 380 C190 260 184 120 162 44 L120 76 Z" fill="#F7F3E8"/><g fill="#20335E"><rect x="56" y="120" width="128" height="12"/><rect x="52" y="170" width="136" height="12"/><rect x="52" y="220" width="136" height="12"/><rect x="52" y="270" width="136" height="12"/><rect x="52" y="320" width="136" height="12"/></g><rect x="114" y="76" width="12" height="304" fill="#20335E"/></svg>
			<svg class="coat coat-c" viewBox="0 0 240 400" role="img" aria-label="معطف أحمر"><path d="M78 44 L120 76 L162 44 L162 28 L78 28 Z" fill="#8E1F16"/><path d="M78 44 C56 120 50 260 52 380 L188 380 C190 260 184 120 162 44 L120 76 Z" fill="#C8341F"/><rect x="114" y="76" width="12" height="304" fill="#8E1F16"/><circle cx="120" cy="150" r="4" fill="#8E1F16"/><circle cx="120" cy="210" r="4" fill="#8E1F16"/></svg>
		</div>
		<span class="drag-hint">اسحب ← →</span>
	</div>
</section>
