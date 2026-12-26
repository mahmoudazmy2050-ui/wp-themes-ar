<footer class="site-footer">
	<div class="footer-top">
		<div class="footer-brand">
			<span class="brand-mark">بْروم</span>
			<p><?php echo esc_html( brume_opt( 'footer_note' ) ); ?></p>
		</div>
		<nav class="footer-nav" aria-label="قائمة الفوتر"><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'nav-list', 'depth' => 1, 'fallback_cb' => 'brume_menu_fallback' ) ); ?></nav>
		<div class="footer-contact">
			<p class="footer-label">تواصل</p>
			<a href="mailto:hello@brume.eg">hello@brume.eg</a>
			<a href="tel:+201000000000">+20 100 000 0000</a>
		</div>
	</div>
	<div class="footer-bottom">
		<span>© <span class="year">2026</span> بْروم. كل الحقوق محفوظة.</span>
		<span class="footer-pay">فيزا · ماستركارد · الدفع عند الاستلام</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
