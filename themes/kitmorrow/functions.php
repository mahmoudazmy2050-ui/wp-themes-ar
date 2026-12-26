<?php
/**
 * كِت آند مورو — ورشة تفصيل جاكيتات theme functions.
 *
 * @package kitmorrow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'kitmorrow_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function kitmorrow_setup() {
	load_theme_textdomain( 'kitmorrow', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'kitmorrow' ),
			'footer'  => __( 'قائمة الفوتر', 'kitmorrow' ),
		)
	);
	add_image_size( 'kitmorrow-card', 900, 1100, true );
	add_image_size( 'kitmorrow-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'kitmorrow_setup' );

/**
 * Front-end assets.
 */
function kitmorrow_assets() {
	wp_enqueue_style( 'kitmorrow-style', get_stylesheet_uri(), array(), kitmorrow_VERSION );
	wp_style_add_data( 'kitmorrow-style', 'rtl', 'replace' );
	wp_enqueue_script( 'kitmorrow-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), kitmorrow_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'kitmorrow_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function kitmorrow_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'kitmorrow_language_attributes' );

/**
 * Option defaults.
 */
function kitmorrow_defaults() {
	return array(
		'ticker' => 'تفصيل على مقاسك في ١٠ أيام · شحن مجاني داخل مصر · استبدال مقاس ١٤ يوم',
		'hero_kicker' => 'ATELIER — الإسكندرية',
		'product_title' => 'جاكيت فارسيتي',
		'product_note' => 'صوف مخلوط · بطانة ساتان · تفصيل يدوي في الورشة',
		'price' => '٣٬٤٥٠ ج.م',
		'cta' => 'أضف للسلة',
		'body_label' => 'لون الجسم',
		'sleeve_label' => 'لون الأكمام',
		'trim_label' => 'لون الحروف والحواف',
		'patch_label' => 'اكتب حروفك (٣ حروف)',
		'size_label' => 'المقاس',
		'craft_title' => 'إزاي الجاكيت بيتعمل',
		'products_title' => 'شغل خلص واتسلّم',
		'reviews_title' => 'كلام العملاء',
		'news_title' => 'اعرف لما قائمة الانتظار تفتح',
		'news_text' => 'الورشة بتاخد ٢٠ طلب في الشهر بس. سيب إيميلك وهنبعتلك قبل ما تفتح.',
		'footer_note' => 'كِت آند مورو — ورشة تفصيل في الإسكندرية، جاكيتات فارسيتي بحروفك إنت.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function kitmorrow_opt( $key ) {
	$defaults = kitmorrow_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function kitmorrow_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'kitmorrow_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'kitmorrow' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'kitmorrow_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'kitmorrow' ),
			'panel' => 'kitmorrow_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'تفصيل على مقاسك في ١٠ أيام · شحن مجاني داخل مصر · استبدال مقاس ١٤ يوم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'ATELIER — الإسكندرية',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'الهيرو — سطر فوق', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'product_title',
		array(
			'default'           => 'جاكيت فارسيتي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'product_title',
		array(
			'label'   => __( 'اسم القطعة', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'product_note',
		array(
			'default'           => 'صوف مخلوط · بطانة ساتان · تفصيل يدوي في الورشة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'product_note',
		array(
			'label'   => __( 'وصف القطعة', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'price',
		array(
			'default'           => '٣٬٤٥٠ ج.م',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'price',
		array(
			'label'   => __( 'السعر', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'cta',
		array(
			'default'           => 'أضف للسلة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'cta',
		array(
			'label'   => __( 'زر الشراء', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'body_label',
		array(
			'default'           => 'لون الجسم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'body_label',
		array(
			'label'   => __( 'عنوان لون الجسم', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'sleeve_label',
		array(
			'default'           => 'لون الأكمام',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sleeve_label',
		array(
			'label'   => __( 'عنوان لون الأكمام', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'trim_label',
		array(
			'default'           => 'لون الحروف والحواف',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'trim_label',
		array(
			'label'   => __( 'عنوان لون الحروف', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'patch_label',
		array(
			'default'           => 'اكتب حروفك (٣ حروف)',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'patch_label',
		array(
			'label'   => __( 'عنوان خانة الحروف', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'size_label',
		array(
			'default'           => 'المقاس',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'size_label',
		array(
			'label'   => __( 'عنوان المقاس', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'craft_title',
		array(
			'default'           => 'إزاي الجاكيت بيتعمل',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'craft_title',
		array(
			'label'   => __( 'عنوان مراحل العمل', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'شغل خلص واتسلّم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام العملاء',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'اعرف لما قائمة الانتظار تفتح',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'الورشة بتاخد ٢٠ طلب في الشهر بس. سيب إيميلك وهنبعتلك قبل ما تفتح.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'كِت آند مورو — ورشة تفصيل في الإسكندرية، جاكيتات فارسيتي بحروفك إنت.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'kitmorrow' ),
			'section' => 'kitmorrow_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'kitmorrow_customize' );

/**
 * Products post type.
 */
function kitmorrow_register_product() {
	register_post_type(
		'kitmorrow_product',
		array(
			'labels'       => array(
				'name'          => __( 'القطع', 'kitmorrow' ),
				'singular_name' => __( 'قطعة', 'kitmorrow' ),
				'add_new_item'  => __( 'إضافة قطعة', 'kitmorrow' ),
				'edit_item'     => __( 'تعديل قطعة', 'kitmorrow' ),
				'search_items'  => __( 'بحث في القطع', 'kitmorrow' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'kitmorrow' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'kitmorrow_collection',
		'kitmorrow_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'kitmorrow' ),
				'singular_name' => __( 'تصنيف', 'kitmorrow' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'kitmorrow-collection' ),
		)
	);
}
add_action( 'init', 'kitmorrow_register_product' );

/**
 * Price and note fields.
 */
function kitmorrow_metabox() {
	add_meta_box( 'kitmorrow_details', __( 'بيانات قطعة', 'kitmorrow' ), 'kitmorrow_metabox_render', 'kitmorrow_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'kitmorrow_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function kitmorrow_metabox_render( $post ) {
	wp_nonce_field( 'kitmorrow_save', 'kitmorrow_nonce' );
	$price = get_post_meta( $post->ID, '_kitmorrow_price', true );
	$note  = get_post_meta( $post->ID, '_kitmorrow_note', true );
	echo '<p><label for="kitmorrow-price"><strong>' . esc_html__( 'السعر', 'kitmorrow' ) . '</strong></label>';
	echo '<input type="text" id="kitmorrow-price" name="kitmorrow_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="kitmorrow-note"><strong>' . esc_html__( 'سطر قصير', 'kitmorrow' ) . '</strong></label>';
	echo '<input type="text" id="kitmorrow-note" name="kitmorrow_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'kitmorrow' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function kitmorrow_metabox_save( $post_id ) {
	if ( ! isset( $_POST['kitmorrow_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kitmorrow_nonce'] ) ), 'kitmorrow_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'kitmorrow_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_kitmorrow_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_kitmorrow_product', 'kitmorrow_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function kitmorrow_query( $name ) {
	$args = array(
		'post_type'      => 'kitmorrow_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'kitmorrow_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['kitmorrow_loop_index'] = 0;
	$GLOBALS['kitmorrow_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function kitmorrow_item_index() {
	$GLOBALS['kitmorrow_loop_index'] = isset( $GLOBALS['kitmorrow_loop_index'] ) ? $GLOBALS['kitmorrow_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['kitmorrow_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function kitmorrow_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'kitmorrow-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['kitmorrow_img_index'] = isset( $GLOBALS['kitmorrow_img_index'] ) ? $GLOBALS['kitmorrow_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['kitmorrow_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function kitmorrow_item_term() {
	$terms = get_the_terms( get_the_ID(), 'kitmorrow_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function kitmorrow_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'kitmorrow_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'kitmorrow' ) . '</a></li>';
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
function kitmorrow_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'kitmorrow' ),
			'id'            => 'kitmorrow-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'kitmorrow_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function kitmorrow_seed_demo() {
	if ( get_option( 'kitmorrow_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'kitmorrow_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'kitmorrow_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'فارسيتي أزرق ملكي', 'price' => '٣٬٤٥٠ ج.م', 'note' => 'حروف وردي · صوف مخلوط', 'term' => 'new' ),
		array( 'title' => 'فارسيتي طوبي', 'price' => '٣٬٤٥٠ ج.م', 'note' => 'حروف كريمي · بطانة ساتان', 'term' => 'new' ),
		array( 'title' => 'فارسيتي أسود', 'price' => '٣٬٦٠٠ ج.م', 'note' => 'حروف ذهبي · دفعة محدودة', 'term' => 'new' ),
		array( 'title' => 'كاب الورشة', 'price' => '٦٥٠ ج.م', 'note' => 'صوف · تطريز KM', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'kitmorrow_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_kitmorrow_price', $item['price'] );
			update_post_meta( $id, '_kitmorrow_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'kitmorrow_collection' );
			}
		}
	}
	update_option( 'kitmorrow_seeded', 1 );
}
add_action( 'after_switch_theme', 'kitmorrow_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function kitmorrow_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'kitmorrow_excerpt_length' );
