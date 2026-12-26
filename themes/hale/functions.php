<?php
/**
 * هيل — ستاند هدوم theme functions.
 *
 * @package hale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'hale_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function hale_setup() {
	load_theme_textdomain( 'hale', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'hale' ),
			'footer'  => __( 'قائمة الفوتر', 'hale' ),
		)
	);
	add_image_size( 'hale-card', 900, 1100, true );
	add_image_size( 'hale-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'hale_setup' );

/**
 * Front-end assets.
 */
function hale_assets() {
	wp_enqueue_style( 'hale-style', get_stylesheet_uri(), array(), hale_VERSION );
	wp_style_add_data( 'hale-style', 'rtl', 'replace' );
	wp_enqueue_script( 'hale-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), hale_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'hale_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function hale_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'hale_language_attributes' );

/**
 * Option defaults.
 */
function hale_defaults() {
	return array(
		'ticker' => 'اسحب الستاند وشوف القطع · شحن مجاني فوق ١٥٠٠ ج.م · استبدال ١٤ يوم',
		'hero_kicker' => 'HALE — ستاند قطع مختارة',
		'hero_title' => 'اسحب الستاند',
		'hero_note' => 'كل قطعة معلّقة على السكة ليها صفحة. اسحب بإيدك أو اضغط عليها، وهتلاقي المقاس والخامة والسعر على الشمال.',
		'detail_cta' => 'أضف للسلة',
		'products_title' => 'على الستاند دلوقتي',
		'care_title' => 'العناية بالقطع',
		'reviews_title' => 'كلام الناس',
		'news_title' => 'قطع جديدة كل خميس',
		'news_text' => 'رسالة واحدة: القطع اللي اتعلّقت على الستاند الأسبوع ده، والمقاسات المتاحة.',
		'footer_note' => 'هيل — ستاند قطع مختارة، قطع قليلة كل موسم ومفيش إعادة إنتاج.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function hale_opt( $key ) {
	$defaults = hale_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function hale_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'hale_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'hale' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'hale_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'hale' ),
			'panel' => 'hale_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'اسحب الستاند وشوف القطع · شحن مجاني فوق ١٥٠٠ ج.م · استبدال ١٤ يوم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'HALE — ستاند قطع مختارة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'الهيرو — سطر فوق', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'اسحب الستاند',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'كل قطعة معلّقة على السكة ليها صفحة. اسحب بإيدك أو اضغط عليها، وهتلاقي المقاس والخامة والسعر على الشمال.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'detail_cta',
		array(
			'default'           => 'أضف للسلة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'detail_cta',
		array(
			'label'   => __( 'زر التفاصيل', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'على الستاند دلوقتي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'care_title',
		array(
			'default'           => 'العناية بالقطع',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'care_title',
		array(
			'label'   => __( 'عنوان العناية', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام الناس',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'قطع جديدة كل خميس',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'رسالة واحدة: القطع اللي اتعلّقت على الستاند الأسبوع ده، والمقاسات المتاحة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'هيل — ستاند قطع مختارة، قطع قليلة كل موسم ومفيش إعادة إنتاج.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'hale' ),
			'section' => 'hale_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'hale_customize' );

/**
 * Products post type.
 */
function hale_register_product() {
	register_post_type(
		'hale_product',
		array(
			'labels'       => array(
				'name'          => __( 'القطع', 'hale' ),
				'singular_name' => __( 'قطعة', 'hale' ),
				'add_new_item'  => __( 'إضافة قطعة', 'hale' ),
				'edit_item'     => __( 'تعديل قطعة', 'hale' ),
				'search_items'  => __( 'بحث في القطع', 'hale' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'hale' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'hale_collection',
		'hale_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'hale' ),
				'singular_name' => __( 'تصنيف', 'hale' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'hale-collection' ),
		)
	);
}
add_action( 'init', 'hale_register_product' );

/**
 * Price and note fields.
 */
function hale_metabox() {
	add_meta_box( 'hale_details', __( 'بيانات قطعة', 'hale' ), 'hale_metabox_render', 'hale_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'hale_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function hale_metabox_render( $post ) {
	wp_nonce_field( 'hale_save', 'hale_nonce' );
	$price = get_post_meta( $post->ID, '_hale_price', true );
	$note  = get_post_meta( $post->ID, '_hale_note', true );
	echo '<p><label for="hale-price"><strong>' . esc_html__( 'السعر', 'hale' ) . '</strong></label>';
	echo '<input type="text" id="hale-price" name="hale_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="hale-note"><strong>' . esc_html__( 'سطر قصير', 'hale' ) . '</strong></label>';
	echo '<input type="text" id="hale-note" name="hale_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'hale' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function hale_metabox_save( $post_id ) {
	if ( ! isset( $_POST['hale_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hale_nonce'] ) ), 'hale_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'hale_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_hale_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_hale_product', 'hale_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function hale_query( $name ) {
	$args = array(
		'post_type'      => 'hale_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'hale_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['hale_loop_index'] = 0;
	$GLOBALS['hale_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function hale_item_index() {
	$GLOBALS['hale_loop_index'] = isset( $GLOBALS['hale_loop_index'] ) ? $GLOBALS['hale_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['hale_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function hale_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'hale-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['hale_img_index'] = isset( $GLOBALS['hale_img_index'] ) ? $GLOBALS['hale_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['hale_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function hale_item_term() {
	$terms = get_the_terms( get_the_ID(), 'hale_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function hale_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'hale_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'hale' ) . '</a></li>';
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
function hale_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'hale' ),
			'id'            => 'hale-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'hale_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function hale_seed_demo() {
	if ( get_option( 'hale_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'hale_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'hale_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'جاكيت قميص طوبي', 'price' => '٢٬٢٠٠ ج.م', 'note' => 'قطن تقيل · مقاسات S–XL', 'term' => 'new' ),
		array( 'title' => 'معطف صوف زيتي', 'price' => '٣٬٨٠٠ ج.م', 'note' => 'صوف ٧٠٪ · بطانة فسكوز', 'term' => 'new' ),
		array( 'title' => 'بليزر كحلي', 'price' => '٢٬٩٠٠ ج.م', 'note' => 'كتان مخلوط · كتف مبني', 'term' => 'new' ),
		array( 'title' => 'جاكيت دنيم', 'price' => '١٬٩٥٠ ج.م', 'note' => 'دنيم ١٢ أونصة', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'hale_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_hale_price', $item['price'] );
			update_post_meta( $id, '_hale_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'hale_collection' );
			}
		}
	}
	update_option( 'hale_seeded', 1 );
}
add_action( 'after_switch_theme', 'hale_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function hale_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'hale_excerpt_length' );
