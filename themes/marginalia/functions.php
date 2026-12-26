<?php
/**
 * مارجيناليا — مكتبة theme functions.
 *
 * @package marginalia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'marginalia_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function marginalia_setup() {
	load_theme_textdomain( 'marginalia', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'القائمة الرئيسية', 'marginalia' ),
			'footer'  => __( 'قائمة الفوتر', 'marginalia' ),
		)
	);
	add_image_size( 'marginalia-card', 900, 1100, true );
	add_image_size( 'marginalia-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'marginalia_setup' );

/**
 * Front-end assets.
 */
function marginalia_assets() {
	wp_enqueue_style( 'marginalia-style', get_stylesheet_uri(), array(), marginalia_VERSION );
	wp_style_add_data( 'marginalia-style', 'rtl', 'replace' );
	wp_enqueue_script( 'marginalia-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), marginalia_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'marginalia_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function marginalia_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'marginalia_language_attributes' );

/**
 * Option defaults.
 */
function marginalia_defaults() {
	return array(
		'ticker' => 'شحن مجاني فوق ٧٥٠ ج.م · تغليف ورقي · طلبات خاصة من الخارج',
		'hero_kicker' => 'MARGINALIA — مكتبة',
		'hero_word' => 'مارجيناليا',
		'hero_title' => 'رف صغير، اختيار شخصي',
		'hero_note' => '٨٠ كتاب بس، كل واحد اتقرأ قبل ما يتعرض. اختار مزاجك وهنرشّحلك من الرف.',
		'hero_cta' => 'اتفرج على الرف',
		'mood_label' => 'مزاجك إيه النهاردة؟',
		'products_title' => 'على الرف',
		'reviews_title' => 'مراجعات قصيرة',
		'news_title' => 'كتاب واحد كل خميس',
		'news_text' => 'رسالة واحدة فيها كتاب واحد وسبب اختياره. من غير إعلانات.',
		'footer_note' => 'مارجيناليا — مكتبة صغيرة في القاهرة، بتختار كتب بتحبها وبتكتب مراجعاتها.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function marginalia_opt( $key ) {
	$defaults = marginalia_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function marginalia_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'marginalia_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'marginalia' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'marginalia_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'marginalia' ),
			'panel' => 'marginalia_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'شحن مجاني فوق ٧٥٠ ج.م · تغليف ورقي · طلبات خاصة من الخارج',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'MARGINALIA — مكتبة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'سطر فوق', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_word',
		array(
			'default'           => 'مارجيناليا',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_word',
		array(
			'label'   => __( 'الكلمة العملاقة', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'رف صغير، اختيار شخصي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => '٨٠ كتاب بس، كل واحد اتقرأ قبل ما يتعرض. اختار مزاجك وهنرشّحلك من الرف.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'اتفرج على الرف',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الهيرو', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'mood_label',
		array(
			'default'           => 'مزاجك إيه النهاردة؟',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'mood_label',
		array(
			'label'   => __( 'عنوان المزاج', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'على الرف',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان الكتب', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'مراجعات قصيرة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان المراجعات', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'كتاب واحد كل خميس',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'رسالة واحدة فيها كتاب واحد وسبب اختياره. من غير إعلانات.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'مارجيناليا — مكتبة صغيرة في القاهرة، بتختار كتب بتحبها وبتكتب مراجعاتها.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'marginalia' ),
			'section' => 'marginalia_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'marginalia_customize' );

/**
 * Products post type.
 */
function marginalia_register_product() {
	register_post_type(
		'marginalia_product',
		array(
			'labels'       => array(
				'name'          => __( 'الكتب', 'marginalia' ),
				'singular_name' => __( 'كتاب', 'marginalia' ),
				'add_new_item'  => __( 'إضافة كتاب', 'marginalia' ),
				'edit_item'     => __( 'تعديل كتاب', 'marginalia' ),
				'search_items'  => __( 'بحث في الكتب', 'marginalia' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'marginalia' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'marginalia_collection',
		'marginalia_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'marginalia' ),
				'singular_name' => __( 'تصنيف', 'marginalia' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'marginalia-collection' ),
		)
	);
}
add_action( 'init', 'marginalia_register_product' );

/**
 * Price and note fields.
 */
function marginalia_metabox() {
	add_meta_box( 'marginalia_details', __( 'بيانات كتاب', 'marginalia' ), 'marginalia_metabox_render', 'marginalia_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'marginalia_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function marginalia_metabox_render( $post ) {
	wp_nonce_field( 'marginalia_save', 'marginalia_nonce' );
	$price = get_post_meta( $post->ID, '_marginalia_price', true );
	$note  = get_post_meta( $post->ID, '_marginalia_note', true );
	echo '<p><label for="marginalia-price"><strong>' . esc_html__( 'السعر', 'marginalia' ) . '</strong></label>';
	echo '<input type="text" id="marginalia-price" name="marginalia_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="marginalia-note"><strong>' . esc_html__( 'سطر قصير', 'marginalia' ) . '</strong></label>';
	echo '<input type="text" id="marginalia-note" name="marginalia_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'marginalia' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function marginalia_metabox_save( $post_id ) {
	if ( ! isset( $_POST['marginalia_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['marginalia_nonce'] ) ), 'marginalia_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'marginalia_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_marginalia_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_marginalia_product', 'marginalia_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function marginalia_query( $name ) {
	$args = array(
		'post_type'      => 'marginalia_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'marginalia_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['marginalia_loop_index'] = 0;
	$GLOBALS['marginalia_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function marginalia_item_index() {
	$GLOBALS['marginalia_loop_index'] = isset( $GLOBALS['marginalia_loop_index'] ) ? $GLOBALS['marginalia_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['marginalia_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function marginalia_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'marginalia-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['marginalia_img_index'] = isset( $GLOBALS['marginalia_img_index'] ) ? $GLOBALS['marginalia_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['marginalia_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function marginalia_item_term() {
	$terms = get_the_terms( get_the_ID(), 'marginalia_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function marginalia_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'marginalia_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'marginalia' ) . '</a></li>';
	}
	$skip = get_page_by_path( 'sample-page' );
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
			'number'   => 3,
			'exclude'  => $skip ? $skip->ID : '',
		)
	);
	echo '</ul>';
}

/**
 * Footer widget area.
 */
function marginalia_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'marginalia' ),
			'id'            => 'marginalia-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'marginalia_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function marginalia_seed_demo() {
	if ( get_option( 'marginalia_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'marginalia_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'marginalia_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'فندق الزجاج', 'price' => '٣٨٠ ج.م', 'note' => 'رواية · ترجمة عربية', 'term' => 'new' ),
		array( 'title' => 'ساعة زرقاء', 'price' => '٣٢٠ ج.م', 'note' => 'شعر · طبعة ثانية', 'term' => 'new' ),
		array( 'title' => 'أطلس الحجر', 'price' => '٤٥٠ ج.م', 'note' => 'مقالات · مصوّر', 'term' => 'new' ),
		array( 'title' => 'دفتر الحواشي', 'price' => '٢٦٠ ج.م', 'note' => 'يوميات · ترجمة', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'marginalia_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_marginalia_price', $item['price'] );
			update_post_meta( $id, '_marginalia_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'marginalia_collection' );
			}
		}
	}
	update_option( 'marginalia_seeded', 1 );
}
add_action( 'after_switch_theme', 'marginalia_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function marginalia_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'marginalia_excerpt_length' );
