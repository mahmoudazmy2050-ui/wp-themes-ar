<section class="hero" data-velo style="--frame:#2F6B4F;--saddle:#4A2E22;--rack:0">
	<div class="stage">
		<span class="stage-blob" aria-hidden="true"></span>
		<svg class="bike" viewBox="0 0 620 380" role="img" aria-label="معاينة العجلة">
			<g fill="none" stroke-linecap="round">
				<circle cx="150" cy="262" r="78" stroke="#1B1B1B" stroke-width="8"/>
				<circle cx="150" cy="262" r="66" stroke="#8C9184" stroke-width="2"/>
				<circle cx="470" cy="262" r="78" stroke="#1B1B1B" stroke-width="8"/>
				<circle cx="470" cy="262" r="66" stroke="#8C9184" stroke-width="2"/>
				<path d="M150 262 L272 262 L316 158 L210 158 Z" stroke="var(--frame)" stroke-width="12" stroke-linejoin="round"/>
				<path d="M272 262 L330 132 L410 132" stroke="var(--frame)" stroke-width="12" stroke-linejoin="round"/>
				<path d="M316 158 L410 158 L470 262" stroke="var(--frame)" stroke-width="12" stroke-linejoin="round"/>
				<path d="M316 158 L272 262" stroke="var(--frame)" stroke-width="10"/>
				<path d="M410 132 L440 108" stroke="#1B1B1B" stroke-width="10"/>
				<path d="M424 96 L468 96" stroke="#1B1B1B" stroke-width="10"/>
				<path d="M330 132 L318 108" stroke="#1B1B1B" stroke-width="10"/>
				<path d="M300 104 L336 104" stroke="var(--saddle)" stroke-width="14"/>
			</g>
			<circle cx="272" cy="262" r="16" fill="none" stroke="#1B1B1B" stroke-width="6"/>
			<g class="rack-group" style="opacity:var(--rack)">
				<path d="M430 150 L520 150 L520 190 L430 190" fill="none" stroke="#1B1B1B" stroke-width="7"/>
				<path d="M470 190 L470 240" stroke="#1B1B1B" stroke-width="7"/>
			</g>
		</svg>
		<span class="stage-tag">معاينة مباشرة</span>
	</div>
	<div class="panel">
		<p class="kicker"><?php echo esc_html( velo_opt( 'hero_kicker' ) ); ?></p>
		<h1 class="panel-title"><?php echo esc_html( velo_opt( 'hero_title' ) ); ?></h1>
		<p class="panel-note"><?php echo esc_html( velo_opt( 'hero_note' ) ); ?></p>

		<div class="opt">
			<span class="opt-label"><?php echo esc_html( velo_opt( 'frame_label' ) ); ?></span>
			<div class="swatches" data-group="frame">
				<button class="sw is-on" type="button" data-val="#2F6B4F" style="--sw:#2F6B4F" aria-label="أخضر"></button>
				<button class="sw" type="button" data-val="#1F3A93" style="--sw:#1F3A93" aria-label="أزرق"></button>
				<button class="sw" type="button" data-val="#C0392B" style="--sw:#C0392B" aria-label="أحمر"></button>
				<button class="sw" type="button" data-val="#1B1B1B" style="--sw:#1B1B1B" aria-label="أسود"></button>
				<button class="sw" type="button" data-val="#E4DCC8" style="--sw:#E4DCC8" aria-label="كريمي"></button>
			</div>
		</div>

		<div class="opt">
			<span class="opt-label"><?php echo esc_html( velo_opt( 'saddle_label' ) ); ?></span>
			<div class="swatches" data-group="saddle">
				<button class="sw is-on" type="button" data-val="#4A2E22" style="--sw:#4A2E22" aria-label="بني"></button>
				<button class="sw" type="button" data-val="#1B1B1B" style="--sw:#1B1B1B" aria-label="أسود"></button>
				<button class="sw" type="button" data-val="#B5763B" style="--sw:#B5763B" aria-label="عسلي"></button>
			</div>
		</div>

		<div class="opt">
			<span class="opt-label"><?php echo esc_html( velo_opt( 'extra_label' ) ); ?></span>
			<div class="extras" data-group="extra">
				<button class="extra" type="button" data-add="0" data-rack="0">من غير سلة</button>
				<button class="extra is-on" type="button" data-add="450" data-rack="1">سلة أمامية +٤٥٠</button>
			</div>
		</div>

		<div class="panel-foot">
			<div>
				<span class="price-label"><?php echo esc_html( velo_opt( 'price_label' ) ); ?></span>
				<span class="price" data-price>٨٬٥٠٠ ج.م</span>
			</div>
			<a class="btn btn-ink" href="<?php echo esc_url( get_post_type_archive_link( 'velo_product' ) ); ?>"><?php echo esc_html( velo_opt( 'cta' ) ); ?></a>
		</div>
	</div>
</section>
