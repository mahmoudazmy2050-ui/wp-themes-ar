<section class="hero" id="custom" data-config>
	<div class="cfg-panel">
		<p class="kicker"><?php echo esc_html( kitmorrow_opt( 'hero_kicker' ) ); ?></p>
		<h1 class="cfg-title"><?php echo esc_html( kitmorrow_opt( 'product_title' ) ); ?></h1>
		<p class="cfg-note"><?php echo esc_html( kitmorrow_opt( 'product_note' ) ); ?></p>

		<div class="cfg-row">
			<span class="cfg-label"><?php echo esc_html( kitmorrow_opt( 'body_label' ) ); ?></span>
			<div class="swatches" data-group="body" role="group" aria-label="<?php echo esc_html( kitmorrow_opt( 'body_label' ) ); ?>">
				<button class="swatch is-on" type="button" data-color="#2C3BA8" style="--sw:#2C3BA8" aria-label="أزرق ملكي"></button>
				<button class="swatch" type="button" data-color="#C0392B" style="--sw:#C0392B" aria-label="طوبي"></button>
				<button class="swatch" type="button" data-color="#1E1E22" style="--sw:#1E1E22" aria-label="أسود"></button>
				<button class="swatch" type="button" data-color="#E7D9C3" style="--sw:#E7D9C3" aria-label="كريمي"></button>
			</div>
		</div>

		<div class="cfg-row">
			<span class="cfg-label"><?php echo esc_html( kitmorrow_opt( 'sleeve_label' ) ); ?></span>
			<div class="swatches" data-group="sleeve" role="group" aria-label="<?php echo esc_html( kitmorrow_opt( 'sleeve_label' ) ); ?>">
				<button class="swatch is-on" type="button" data-color="#E7D9C3" style="--sw:#E7D9C3" aria-label="كريمي"></button>
				<button class="swatch" type="button" data-color="#2C3BA8" style="--sw:#2C3BA8" aria-label="أزرق ملكي"></button>
				<button class="swatch" type="button" data-color="#1E1E22" style="--sw:#1E1E22" aria-label="أسود"></button>
				<button class="swatch" type="button" data-color="#C0392B" style="--sw:#C0392B" aria-label="طوبي"></button>
			</div>
		</div>

		<div class="cfg-row">
			<span class="cfg-label"><?php echo esc_html( kitmorrow_opt( 'trim_label' ) ); ?></span>
			<div class="swatches" data-group="trim" role="group" aria-label="<?php echo esc_html( kitmorrow_opt( 'trim_label' ) ); ?>">
				<button class="swatch is-on" type="button" data-color="#F2A6C0" style="--sw:#F2A6C0" aria-label="وردي"></button>
				<button class="swatch" type="button" data-color="#FFFFFF" style="--sw:#FFFFFF" aria-label="أبيض"></button>
				<button class="swatch" type="button" data-color="#E4B33C" style="--sw:#E4B33C" aria-label="ذهبي"></button>
				<button class="swatch" type="button" data-color="#1E1E22" style="--sw:#1E1E22" aria-label="أسود"></button>
			</div>
		</div>

		<div class="cfg-row cfg-row-patch">
			<label class="cfg-label" for="patch"><?php echo esc_html( kitmorrow_opt( 'patch_label' ) ); ?></label>
			<input class="patch-input" id="patch" type="text" value="KM" maxlength="3" data-patch dir="ltr" autocomplete="off">
		</div>

		<div class="cfg-row">
			<span class="cfg-label"><?php echo esc_html( kitmorrow_opt( 'size_label' ) ); ?></span>
			<div class="sizes" role="group" aria-label="<?php echo esc_html( kitmorrow_opt( 'size_label' ) ); ?>">
				<button class="size" type="button">S</button>
				<button class="size is-on" type="button">M</button>
				<button class="size" type="button">L</button>
				<button class="size" type="button">XL</button>
			</div>
		</div>

		<div class="cfg-foot">
			<div class="cfg-price-box">
				<span class="cfg-price"><?php echo esc_html( kitmorrow_opt( 'price' ) ); ?></span>
				<span class="cfg-hint">السعر النهائي حسب المقاس</span>
			</div>
			<button class="btn btn-ink" type="button"><?php echo esc_html( kitmorrow_opt( 'cta' ) ); ?></button>
		</div>
	</div>

	<div class="stage">
		<span class="stage-glow" aria-hidden="true"></span>
		<svg class="jacket" viewBox="0 0 620 760" role="img" aria-label="معاينة الجاكيت">
			<g class="j-sleeve">
				<path d="M172 152 C130 164 104 196 94 240 L62 500 C58 532 74 550 102 553 L148 557 C160 498 170 400 180 290 Z"/>
				<path d="M448 152 C490 164 516 196 526 240 L558 500 C562 532 546 550 518 553 L472 557 C460 498 450 400 440 290 Z"/>
				<rect x="92" y="518" width="60" height="34" rx="8" transform="rotate(6 122 535)" class="j-trim"/>
				<rect x="468" y="518" width="60" height="34" rx="8" transform="rotate(-6 498 535)" class="j-trim"/>
			</g>
			<path class="j-body" d="M170 150 C170 118 225 96 310 96 C395 96 450 118 450 150 L462 600 C463 630 444 648 414 648 L206 648 C176 648 157 630 158 600 Z"/>
			<path class="j-trim" d="M250 104 L310 200 L370 104 L370 82 L250 82 Z"/>
			<rect class="j-trim" x="302" y="200" width="16" height="416" rx="4"/>
			<rect class="j-trim" x="176" y="620" width="268" height="30" rx="6"/>
			<circle class="j-snap" cx="310" cy="256" r="7"/>
			<circle class="j-snap" cx="310" cy="340" r="7"/>
			<circle class="j-snap" cx="310" cy="424" r="7"/>
			<text class="j-patch" x="228" y="344" text-anchor="middle">K</text>
			<text class="j-patch" x="392" y="344" text-anchor="middle">M</text>
			<text class="j-letters" x="310" y="492" text-anchor="middle">KM</text>
		</svg>
		<div class="stage-badge">حروفك على الجاكيت</div>
		<div class="stage-tags"><span>صوف مخلوط</span><span>بطانة ساتان</span><span>تفصيل يدوي</span></div>
	</div>
</section>
