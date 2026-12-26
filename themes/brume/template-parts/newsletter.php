<section class="newsletter">
	<div class="news-inner">
		<p class="kicker kicker-light">النشرة / LETTER</p>
		<h2 class="news-title"><?php echo esc_html( brume_opt( 'news_title' ) ); ?></h2>
		<p class="news-text"><?php echo esc_html( brume_opt( 'news_text' ) ); ?></p>
		<form class="news-form" action="#" method="post">
			<label class="screen-reader-text" for="news-email">الإيميل</label>
			<input id="news-email" type="email" name="email" dir="ltr" placeholder="name@email.com" required>
			<button class="btn btn-light" type="submit">ابعتلي الكود</button>
		</form>
		<p class="news-small">مش بنبعت أكتر من رسالتين في الشهر.</p>
	</div>
</section>
