<section class="section drops" id="drops">
	<div class="drop-card">
		<p class="kicker">NEXT DROP</p>
		<h2 class="drop-title"><?php echo esc_html( fieldday_opt( 'drop_label' ) ); ?></h2>
		<div class="countdown" data-countdown data-date="<?php echo esc_html( fieldday_opt( 'drop_date' ) ); ?>">
			<div class="cd-cell"><span data-cd="d">00</span><small>يوم</small></div>
			<div class="cd-cell"><span data-cd="h">00</span><small>ساعة</small></div>
			<div class="cd-cell"><span data-cd="m">00</span><small>دقيقة</small></div>
			<div class="cd-cell"><span data-cd="s">00</span><small>ثانية</small></div>
		</div>
		<form class="drop-form" action="#" method="post">
			<label class="screen-reader-text" for="drop-email">الإيميل</label>
			<input id="drop-email" type="email" name="email" dir="ltr" placeholder="name@email.com" required>
			<button class="btn btn-ink" type="submit">ذكّرني</button>
		</form>
	</div>
	<ol class="drop-list">
		<li><span class="drop-num">٠٦</span><span class="drop-name">هودي أوفرداي</span><span class="drop-state is-done">خلص</span></li>
		<li><span class="drop-num">٠٥</span><span class="drop-name">تيشيرت جريد</span><span class="drop-state is-low">آخر ٦ قطع</span></li>
		<li><span class="drop-num">٠٤</span><span class="drop-name">كارجو نايلون</span><span class="drop-state">أرشيف</span></li>
	</ol>
</section>
