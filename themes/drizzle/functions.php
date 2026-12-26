<?php
/**
 * درِزل — معاطف مطر theme functions.
 *
 * @package drizzle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'drizzle_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function drizzle_setup() {
	load_theme_textdomain( 'drizzle', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'drizzle' ),
			'footer'  => __( 'قائمة الفوتر', 'drizzle' ),
		)
	);
	add_image_size( 'drizzle-card', 900, 1100, true );
	add_image_size( 'drizzle-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'drizzle_setup' );

/**
 * Front-end assets.
 */
function drizzle_assets() {
	wp_enqueue_style( 'drizzle-style', get_stylesheet_uri(), array(), drizzle_VERSION );
	wp_style_add_data( 'drizzle-style', 'rtl', 'replace' );
	wp_enqueue_script( 'drizzle-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), drizzle_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'drizzle_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function drizzle_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'drizzle_language_attributes' );

/**
 * Option defaults.
 */
function drizzle_defaults() {
	return array(
		'ticker' => 'مقاوم ماء ١٠ آلاف · طبقات مسدودة · شحن مجاني فوق ٢٥٠٠ ج.م',
		'hero_kicker' => 'DRIZZLE — معاطف مطر',
		'hero_title' => 'خلي المطر ينزل',
		'hero_note' => 'معطف واحد بثلاث ألوان، طبقات مسدودة، وغطاء راس بيتقفل. اسحب يمين وشمال عشان تغيّر اللون.',
		'hero_cta' => 'شوف المقاسات',
		'products_title' => 'المعاطف',
		'how_title' => 'بيشتغل إزاي',
		'reviews_title' => 'كلام اللي لبسوه',
		'news_title' => 'بداية الشتا عندنا',
		'news_text' => 'قبل أول مطرة: الألوان والمقاسات المتاحة، وكود خصم للمشتركين.',
		'footer_note' => 'درِزل — معاطف مطر بتتعمل في مصر، بضمان سنتين على السحّاب واللحامات.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function drizzle_opt( $key ) {
	$defaults = drizzle_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function drizzle_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'drizzle_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'drizzle' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'drizzle_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'drizzle' ),
			'panel' => 'drizzle_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'مقاوم ماء ١٠ آلاف · طبقات مسدودة · شحن مجاني فوق ٢٥٠٠ ج.م',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'DRIZZLE — معاطف مطر',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'سطر فوق', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'خلي المطر ينزل',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'معطف واحد بثلاث ألوان، طبقات مسدودة، وغطاء راس بيتقفل. اسحب يمين وشمال عشان تغيّر اللون.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'شوف المقاسات',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الهيرو', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'المعاطف',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'how_title',
		array(
			'default'           => 'بيشتغل إزاي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'how_title',
		array(
			'label'   => __( 'عنوان المزايا', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام اللي لبسوه',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'بداية الشتا عندنا',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'قبل أول مطرة: الألوان والمقاسات المتاحة، وكود خصم للمشتركين.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'درِزل — معاطف مطر بتتعمل في مصر، بضمان سنتين على السحّاب واللحامات.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'drizzle' ),
			'section' => 'drizzle_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'drizzle_customize' );

/**
 * Products post type.
 */
function drizzle_register_product() {
	register_post_type(
		'drizzle_product',
		array(
			'labels'       => array(
				'name'          => __( 'المعاطف', 'drizzle' ),
				'singular_name' => __( 'معطف', 'drizzle' ),
				'add_new_item'  => __( 'إضافة معطف', 'drizzle' ),
				'edit_item'     => __( 'تعديل معطف', 'drizzle' ),
				'search_items'  => __( 'بحث في المعاطف', 'drizzle' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'drizzle' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'drizzle_collection',
		'drizzle_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'drizzle' ),
				'singular_name' => __( 'تصنيف', 'drizzle' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'drizzle-collection' ),
		)
	);
}
add_action( 'init', 'drizzle_register_product' );

/**
 * Price and note fields.
 */
function drizzle_metabox() {
	add_meta_box( 'drizzle_details', __( 'بيانات معطف', 'drizzle' ), 'drizzle_metabox_render', 'drizzle_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'drizzle_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function drizzle_metabox_render( $post ) {
	wp_nonce_field( 'drizzle_save', 'drizzle_nonce' );
	$price = get_post_meta( $post->ID, '_drizzle_price', true );
	$note  = get_post_meta( $post->ID, '_drizzle_note', true );
	echo '<p><label for="drizzle-price"><strong>' . esc_html__( 'السعر', 'drizzle' ) . '</strong></label>';
	echo '<input type="text" id="drizzle-price" name="drizzle_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="drizzle-note"><strong>' . esc_html__( 'سطر قصير', 'drizzle' ) . '</strong></label>';
	echo '<input type="text" id="drizzle-note" name="drizzle_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'drizzle' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function drizzle_metabox_save( $post_id ) {
	if ( ! isset( $_POST['drizzle_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['drizzle_nonce'] ) ), 'drizzle_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'drizzle_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_drizzle_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_drizzle_product', 'drizzle_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function drizzle_query( $name ) {
	$args = array(
		'post_type'      => 'drizzle_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'drizzle_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['drizzle_loop_index'] = 0;
	$GLOBALS['drizzle_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function drizzle_item_index() {
	$GLOBALS['drizzle_loop_index'] = isset( $GLOBALS['drizzle_loop_index'] ) ? $GLOBALS['drizzle_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['drizzle_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function drizzle_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'drizzle-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['drizzle_img_index'] = isset( $GLOBALS['drizzle_img_index'] ) ? $GLOBALS['drizzle_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['drizzle_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function drizzle_item_term() {
	$terms = get_the_terms( get_the_ID(), 'drizzle_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function drizzle_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'drizzle_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'drizzle' ) . '</a></li>';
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
function drizzle_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'drizzle' ),
			'id'            => 'drizzle-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'drizzle_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function drizzle_seed_demo() {
	if ( get_option( 'drizzle_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'drizzle_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'drizzle_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'معطف كوبالت', 'price' => '٣٬٢٠٠ ج.م', 'note' => 'أزرق · ١٠ آلاف مم', 'term' => 'new' ),
		array( 'title' => 'معطف أصفر', 'price' => '٣٬٢٠٠ ج.م', 'note' => 'أصفر · غطاء راس', 'term' => 'new' ),
		array( 'title' => 'معطف مخطط', 'price' => '٢٬٩٠٠ ج.م', 'note' => 'مخطط · خفيف', 'term' => 'new' ),
		array( 'title' => 'معطف أحمر', 'price' => '٣٬٤٠٠ ج.م', 'note' => 'أحمر · بطانة شبك', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'drizzle_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_drizzle_price', $item['price'] );
			update_post_meta( $id, '_drizzle_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'drizzle_collection' );
			}
		}
	}
	update_option( 'drizzle_seeded', 1 );
}
add_action( 'after_switch_theme', 'drizzle_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function drizzle_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'drizzle_excerpt_length' );
