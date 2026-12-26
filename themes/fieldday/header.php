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
<div class="ticker"><div class="ticker-track"><span><?php echo esc_html( fieldday_opt( 'ticker' ) ); ?></span><span aria-hidden="true"><?php echo esc_html( fieldday_opt( 'ticker' ) ); ?></span><span aria-hidden="true"><?php echo esc_html( fieldday_opt( 'ticker' ) ); ?></span><span aria-hidden="true"><?php echo esc_html( fieldday_opt( 'ticker' ) ); ?></span></div></div>
<header class="site-header">
	<a class="brand" href="<?php echo esc_url( home_url( '/home/' ) ); ?>"><span class="brand-mark"><?php echo esc_html( fieldday_opt( 'hero_word_1' ) ); ?> <?php echo esc_html( fieldday_opt( 'hero_word_2' ) ); ?></span><span class="brand-lat">FIELD DAY</span></a>
	<nav class="site-nav" aria-label="القائمة الرئيسية"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-list', 'depth' => 1, 'fallback_cb' => 'fieldday_menu_fallback' ) ); ?></nav>
	<div class="header-tools">
		<a class="tool" href="<?php echo esc_url( get_post_type_archive_link( 'fieldday_product' ) ); ?>">بحث</a>
		<a class="tool tool-bag" href="<?php echo esc_url( get_post_type_archive_link( 'fieldday_product' ) ); ?>">السلة <span class="bag-count">٠</span></a>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-label="القائمة"><span></span><span></span></button>
	</div>
</header>

