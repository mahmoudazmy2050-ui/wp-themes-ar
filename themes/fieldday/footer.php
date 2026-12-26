<footer class="site-footer">
	<div class="footer-top">
		<div class="footer-brand">
			<p class="footer-word"><?php echo esc_html( fieldday_opt( 'hero_word_1' ) ); ?><br><?php echo esc_html( fieldday_opt( 'hero_word_2' ) ); ?></p>
			<p class="footer-note"><?php echo esc_html( fieldday_opt( 'footer_note' ) ); ?></p>
		</div>
		<nav class="footer-nav" aria-label="قائمة الفوتر"><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'nav-list', 'depth' => 1, 'fallback_cb' => 'fieldday_menu_fallback' ) ); ?></nav>
		<div class="footer-contact">
			<p class="footer-label">تواصل</p>
			<a href="mailto:hey@fieldday.eg">hey@fieldday.eg</a>
			<a href="tel:+201000000000">+20 100 000 0000</a>
			<p class="footer-social">انستجرام · تيك توك · فيسبوك</p>
		</div>
	</div>
	<div class="footer-bottom">
		<span>© <span class="year">2026</span> فيلد داي</span>
		<span>الدفع: فيزا · ماستركارد · فودافون كاش</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
