<footer class="site-footer">
	<div class="footer-top">
		<div class="footer-brand">
			<p class="footer-word">RIFT</p>
			<p class="footer-note"><?php echo esc_html( rift_opt( 'footer_note' ) ); ?></p>
		</div>
		<nav class="footer-nav" aria-label="قائمة الفوتر"><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'nav-list', 'depth' => 1, 'fallback_cb' => 'rift_menu_fallback' ) ); ?></nav>
		<div class="footer-contact">
			<p class="footer-label">الدعم</p>
			<a href="mailto:gear@rift.eg">gear@rift.eg</a>
			<a href="tel:+201000000000">+20 100 000 0000</a>
			<p class="footer-social">انستجرام · يوتيوب</p>
		</div>
	</div>
	<div class="footer-bottom">
		<span>© <span class="year">2026</span> رِفت</span>
		<span>الدفع: فيزا · ماستركارد · تقسيط</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
