<?php
/**
 * فيلد داي — متجر ستريت وير theme functions.
 *
 * @package fieldday
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'fieldday_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function fieldday_setup() {
	load_theme_textdomain( 'fieldday', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'fieldday' ),
			'footer'  => __( 'قائمة الفوتر', 'fieldday' ),
		)
	);
	add_image_size( 'fieldday-card', 900, 1100, true );
	add_image_size( 'fieldday-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'fieldday_setup' );

/**
 * Front-end assets.
 */
function fieldday_assets() {
	wp_enqueue_style( 'fieldday-style', get_stylesheet_uri(), array(), fieldday_VERSION );
	wp_style_add_data( 'fieldday-style', 'rtl', 'replace' );
	wp_enqueue_script( 'fieldday-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), fieldday_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'fieldday_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function fieldday_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'fieldday_language_attributes' );

/**
 * Option defaults.
 */
function fieldday_defaults() {
	return array(
		'ticker' => 'درُوب ٠٧ الجمعة ٩م · شحن مجاني فوق ١٢٠٠ ج.م · استبدال ١٤ يوم',
		'hero_word_1' => 'فيلد',
		'hero_word_2' => 'داي',
		'hero_note' => 'قطع محدودة، تتقص ٤٠ قطعة في الدفعة. مفيش إعادة إنتاج.',
		'drops_title' => 'الدروب الجاي',
		'drop_label' => 'درُوب ٠٧ — جاكيت وورك',
		'drop_date' => '2027-01-08T21:00',
		'look_title' => 'لوك بوك الشتا',
		'products_title' => 'لسه متاح',
		'reviews_title' => 'الناس بتقول إيه',
		'news_title' => 'اعرف قبل الدروب',
		'news_text' => 'رسالة واحدة قبل كل دروب بـ٢٤ ساعة. مفيش إعلانات.',
		'footer_note' => 'فيلد داي — ستريت وير بيتعمل في القاهرة، بقطع محدودة وكميات صغيرة.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function fieldday_opt( $key ) {
	$defaults = fieldday_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function fieldday_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'fieldday_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'fieldday' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'fieldday_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'fieldday' ),
			'panel' => 'fieldday_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'درُوب ٠٧ الجمعة ٩م · شحن مجاني فوق ١٢٠٠ ج.م · استبدال ١٤ يوم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_word_1',
		array(
			'default'           => 'فيلد',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_word_1',
		array(
			'label'   => __( 'الهيرو — السطر الأول', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_word_2',
		array(
			'default'           => 'داي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_word_2',
		array(
			'label'   => __( 'الهيرو — السطر التاني', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'قطع محدودة، تتقص ٤٠ قطعة في الدفعة. مفيش إعادة إنتاج.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'سطر تحت الهيرو', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'drops_title',
		array(
			'default'           => 'الدروب الجاي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'drops_title',
		array(
			'label'   => __( 'عنوان الدروبات', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'drop_label',
		array(
			'default'           => 'درُوب ٠٧ — جاكيت وورك',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'drop_label',
		array(
			'label'   => __( 'اسم الدروب', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'drop_date',
		array(
			'default'           => '2027-01-08T21:00',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'drop_date',
		array(
			'label'   => __( 'تاريخ الدروب (YYYY-MM-DDTHH:MM)', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'look_title',
		array(
			'default'           => 'لوك بوك الشتا',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'look_title',
		array(
			'label'   => __( 'عنوان اللوك بوك', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'لسه متاح',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'الناس بتقول إيه',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'اعرف قبل الدروب',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'رسالة واحدة قبل كل دروب بـ٢٤ ساعة. مفيش إعلانات.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'فيلد داي — ستريت وير بيتعمل في القاهرة، بقطع محدودة وكميات صغيرة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'fieldday' ),
			'section' => 'fieldday_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'fieldday_customize' );

/**
 * Products post type.
 */
function fieldday_register_product() {
	register_post_type(
		'fieldday_product',
		array(
			'labels'       => array(
				'name'          => __( 'القطع', 'fieldday' ),
				'singular_name' => __( 'قطعة', 'fieldday' ),
				'add_new_item'  => __( 'إضافة قطعة', 'fieldday' ),
				'edit_item'     => __( 'تعديل قطعة', 'fieldday' ),
				'search_items'  => __( 'بحث في القطع', 'fieldday' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'fieldday' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'fieldday_collection',
		'fieldday_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'fieldday' ),
				'singular_name' => __( 'تصنيف', 'fieldday' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'fieldday-collection' ),
		)
	);
}
add_action( 'init', 'fieldday_register_product' );

/**
 * Price and note fields.
 */
function fieldday_metabox() {
	add_meta_box( 'fieldday_details', __( 'بيانات قطعة', 'fieldday' ), 'fieldday_metabox_render', 'fieldday_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'fieldday_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function fieldday_metabox_render( $post ) {
	wp_nonce_field( 'fieldday_save', 'fieldday_nonce' );
	$price = get_post_meta( $post->ID, '_fieldday_price', true );
	$note  = get_post_meta( $post->ID, '_fieldday_note', true );
	echo '<p><label for="fieldday-price"><strong>' . esc_html__( 'السعر', 'fieldday' ) . '</strong></label>';
	echo '<input type="text" id="fieldday-price" name="fieldday_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="fieldday-note"><strong>' . esc_html__( 'سطر قصير', 'fieldday' ) . '</strong></label>';
	echo '<input type="text" id="fieldday-note" name="fieldday_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'fieldday' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function fieldday_metabox_save( $post_id ) {
	if ( ! isset( $_POST['fieldday_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fieldday_nonce'] ) ), 'fieldday_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'fieldday_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_fieldday_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_fieldday_product', 'fieldday_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function fieldday_query( $name ) {
	$args = array(
		'post_type'      => 'fieldday_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'fieldday_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['fieldday_loop_index'] = 0;
	$GLOBALS['fieldday_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function fieldday_item_index() {
	$GLOBALS['fieldday_loop_index'] = isset( $GLOBALS['fieldday_loop_index'] ) ? $GLOBALS['fieldday_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['fieldday_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function fieldday_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'fieldday-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['fieldday_img_index'] = isset( $GLOBALS['fieldday_img_index'] ) ? $GLOBALS['fieldday_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['fieldday_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function fieldday_item_term() {
	$terms = get_the_terms( get_the_ID(), 'fieldday_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function fieldday_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'fieldday_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'fieldday' ) . '</a></li>';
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
function fieldday_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'fieldday' ),
			'id'            => 'fieldday-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'fieldday_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function fieldday_seed_demo() {
	if ( get_option( 'fieldday_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'fieldday_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'fieldday_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'جاكيت وورك', 'price' => '٢٬٤٠٠ ج.م', 'note' => 'قطن تقيل · ٤ ألوان', 'term' => 'new' ),
		array( 'title' => 'هودي أوفرداي', 'price' => '١٬٦٥٠ ج.م', 'note' => '٤٥٠ جرام · أسود', 'term' => 'new' ),
		array( 'title' => 'تيشيرت جريد', 'price' => '٧٥٠ ج.م', 'note' => 'قطن ٢٤٠ · أبيض', 'term' => 'new' ),
		array( 'title' => 'كاب دانيم', 'price' => '٤٥٠ ج.م', 'note' => 'دانيم مغسول', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'fieldday_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fieldday_price', $item['price'] );
			update_post_meta( $id, '_fieldday_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'fieldday_collection' );
			}
		}
	}
	update_option( 'fieldday_seeded', 1 );
}
add_action( 'after_switch_theme', 'fieldday_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function fieldday_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'fieldday_excerpt_length' );
