<footer class="site-footer">
	<div class="footer-top">
		<div class="footer-brand">
			<p class="footer-word">مِتّي</p>
			<p class="footer-note"><?php echo esc_html( mitti_opt( 'footer_note' ) ); ?></p>
		</div>
		<nav class="footer-nav" aria-label="قائمة الفوتر"><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'nav-list', 'depth' => 1, 'fallback_cb' => 'mitti_menu_fallback' ) ); ?></nav>
		<div class="footer-contact">
			<p class="footer-label">كلّمنا</p>
			<a href="mailto:hello@mitti.eg">hello@mitti.eg</a>
			<a href="tel:+201000000000">+20 100 000 0000</a>
			<p class="footer-social">انستجرام · واتساب · فيسبوك</p>
		</div>
	</div>
	<div class="footer-bottom">
		<span>© <span class="year">2026</span> مِتّي</span>
		<span>الدفع: كاش عند الاستلام · فيزا · فودافون كاش</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
