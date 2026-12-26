<section class="newsletter">
	<div class="news-inner">
		<p class="kicker">WINTER</p>
		<h2 class="news-title"><?php echo esc_html( drizzle_opt( 'news_title' ) ); ?></h2>
		<p class="news-text"><?php echo esc_html( drizzle_opt( 'news_text' ) ); ?></p>
		<form class="news-form" action="#" method="post">
			<label class="screen-reader-text" for="news-email">الإيميل</label>
			<input id="news-email" type="email" name="email" dir="ltr" placeholder="name@email.com" required>
			<button class="btn btn-yellow" type="submit">بلّغني</button>
		</form>
	</div>
</section>
