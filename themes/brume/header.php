<?php /** * Header */ ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<noscript><style>[data-reveal]{opacity:1 !important;transform:none !important}</style></noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="announce"><span><?php echo esc_html( brume_opt( 'announce' ) ); ?></span></div>
<header class="site-header">
	<a class="brand" href="<?php echo esc_url( home_url( '/home/' ) ); ?>">
		<span class="brand-mark">بْروم</span>
		<span class="brand-lat">BRUME</span>
	</a>
	<nav class="site-nav" aria-label="القائمة الرئيسية"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-list', 'depth' => 1, 'fallback_cb' => 'brume_menu_fallback' ) ); ?></nav>
	<div class="header-tools">
		<a class="tool" href="<?php echo esc_url( get_post_type_archive_link( 'brume_product' ) ); ?>">المتجر</a>
		<a class="tool tool-bag" href="<?php echo esc_url( get_post_type_archive_link( 'brume_product' ) ); ?>">الحقيبة <span class="bag-count">٠</span></a>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-label="القائمة"><span></span><span></span></button>
	</div>
</header>

