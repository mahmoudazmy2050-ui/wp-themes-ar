<section class="hero" data-occasion>
	<div class="hero-copy">
		<p class="kicker"><?php echo esc_html( utsav_opt( 'hero_kicker' ) ); ?></p>
		<h1 class="hero-title" data-hero-title><?php echo esc_html( utsav_opt( 'hero_title' ) ); ?></h1>
		<p class="hero-note" data-hero-note><?php echo esc_html( utsav_opt( 'hero_note' ) ); ?></p>
		<div class="hero-buy">
			<a class="btn btn-ink" href="<?php echo esc_url( get_post_type_archive_link( 'utsav_product' ) ); ?>"><?php echo esc_html( utsav_opt( 'hero_cta' ) ); ?></a>
			<span class="hero-meta">تفصيل ٣ أسابيع · ٢ بروفة</span>
		</div>
		<div class="occasions">
			<span class="occ-label"><?php echo esc_html( utsav_opt( 'occasion_label' ) ); ?></span>
			<div class="occ-row" role="group" aria-label="<?php echo esc_html( utsav_opt( 'occasion_label' ) ); ?>">
				<button class="occ is-on" type="button" data-acc="#6B1F2A" data-title="لُبس الفرح" data-note="لينجات وأطقم بتتفصّل على مقاسك، بتطريز يدوي وشغل بياخد وقته. للفرح والخطوبة والعيد.">فرح</button>
				<button class="occ" type="button" data-acc="#B4557A" data-title="لُبس الخطوبة" data-note="ألوان أهدى وقصّات أخف، بتتلبس من العصر للآخر. تفصيل على المقاس في ٣ أسابيع.">خطوبة</button>
				<button class="occ" type="button" data-acc="#C08A1E" data-title="لُبس العيد" data-note="أطقم كورتا وألوان دافية للزيارات. قماش بيتنفس في حر الصيف.">عيد</button>
				<button class="occ" type="button" data-acc="#3F5E52" data-title="لُبس السواريه" data-note="قطع سواريه للعزايم والمناسبات القريبة، جاهزة للتعديل على مقاسك.">سواريه</button>
			</div>
		</div>
	</div>
	<div class="hero-stage">
		<svg class="dress dress-a" viewBox="0 0 300 620" role="img" aria-label="لينجا مارون">
			<path d="M118 60 L150 92 L182 60 L172 44 L128 44 Z" fill="#7C2534"/>
			<path d="M118 60 C108 100 104 130 104 160 L196 160 C196 130 192 100 182 60 L150 92 Z" fill="#8A2A3B"/>
			<path d="M104 160 C92 168 82 180 78 196 L100 204 C104 186 108 172 112 162 Z" fill="#8A2A3B"/><path d="M196 160 C208 168 218 180 222 196 L200 204 C196 186 192 172 188 162 Z" fill="#8A2A3B"/><path d="M104 160 L196 160 C226 250 250 380 258 490 L42 490 C50 380 74 250 104 160 Z" fill="#6B1F2A"/>
			<path d="M42 490 L258 490 L262 520 L38 520 Z" fill="#C9A227"/>
			<path d="M104 160 L196 160 L196 172 L104 172 Z" fill="#C9A227"/>
			<path d="M150 172 L150 500" stroke="#C9A227" stroke-width="2" opacity="0.5"/>
			<circle cx="128" cy="220" r="3" fill="#C9A227"/><circle cx="172" cy="220" r="3" fill="#C9A227"/>
			<circle cx="120" cy="300" r="3" fill="#C9A227"/><circle cx="180" cy="300" r="3" fill="#C9A227"/>
			<circle cx="112" cy="380" r="3" fill="#C9A227"/><circle cx="188" cy="380" r="3" fill="#C9A227"/>
		</svg>
		<svg class="dress dress-b" viewBox="0 0 300 620" role="img" aria-label="فستان خوخي">
			<path d="M124 58 L150 86 L176 58 L168 44 L132 44 Z" fill="#E9A6A0"/>
			<path d="M124 58 C116 96 112 124 112 150 L188 150 C188 124 184 96 176 58 L150 86 Z" fill="#F0B7B0"/>
			<path d="M112 150 C102 158 94 170 90 184 L110 192 C114 176 116 164 120 152 Z" fill="#F0B7B0"/><path d="M188 150 C198 158 206 170 210 184 L190 192 C186 176 184 164 180 152 Z" fill="#F0B7B0"/><path d="M112 150 L188 150 C218 240 242 380 250 495 L50 495 C58 380 82 240 112 150 Z" fill="#EFC3BC"/>
			<path d="M50 495 L250 495 L252 520 L48 520 Z" fill="#E9A6A0"/>
			<path d="M112 150 L188 150 L188 160 L112 160 Z" fill="#D89089"/>
			<path d="M150 160 L150 505" stroke="#FFFFFF" stroke-width="2" opacity="0.35"/>
		</svg>
		<span class="stage-note">تطريز يدوي · بروفتين قبل التسليم</span>
	</div>
</section>
