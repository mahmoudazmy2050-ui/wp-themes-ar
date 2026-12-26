<?php
/**
 * ڤيلو — عجل theme functions.
 *
 * @package velo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'velo_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function velo_setup() {
	load_theme_textdomain( 'velo', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'velo' ),
			'footer'  => __( 'قائمة الفوتر', 'velo' ),
		)
	);
	add_image_size( 'velo-card', 900, 1100, true );
	add_image_size( 'velo-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'velo_setup' );

/**
 * Front-end assets.
 */
function velo_assets() {
	wp_enqueue_style( 'velo-style', get_stylesheet_uri(), array(), velo_VERSION );
	wp_style_add_data( 'velo-style', 'rtl', 'replace' );
	wp_enqueue_script( 'velo-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), velo_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'velo_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function velo_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'velo_language_attributes' );

/**
 * Option defaults.
 */
function velo_defaults() {
	return array(
		'ticker' => 'تجميع مجاني في الورشة · ضمان ٣ سنين على الإطار · توصيل لكل المحافظات',
		'hero_kicker' => 'VÉLO — عجل مدينة',
		'hero_title' => 'اعملها على مزاجك',
		'hero_note' => 'اختار لون الإطار، الكرسي، وهل تحب سلة ولا لأ. السعر بيتحدّث قدامك.',
		'frame_label' => 'لون الإطار',
		'saddle_label' => 'لون الكرسي',
		'extra_label' => 'إضافات',
		'price_label' => 'الإجمالي',
		'cta' => 'احجزها',
		'products_title' => 'عجل جاهزة',
		'reviews_title' => 'كلام الركّاب',
		'news_title' => 'جولات الورشة',
		'news_text' => 'مرة في الشهر: جولة صيانة مجانية، وقطع جديدة وصلت الورشة.',
		'footer_note' => 'ڤيلو — عجل مدينة بيتجمّع في ورشة الإسكندرية، وبيتصلّح عندنا مدى الحياة.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function velo_opt( $key ) {
	$defaults = velo_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function velo_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'velo_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'velo' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'velo_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'velo' ),
			'panel' => 'velo_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'تجميع مجاني في الورشة · ضمان ٣ سنين على الإطار · توصيل لكل المحافظات',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'VÉLO — عجل مدينة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'سطر فوق', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'اعملها على مزاجك',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'اختار لون الإطار، الكرسي، وهل تحب سلة ولا لأ. السعر بيتحدّث قدامك.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'frame_label',
		array(
			'default'           => 'لون الإطار',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'frame_label',
		array(
			'label'   => __( 'عنوان لون الإطار', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'saddle_label',
		array(
			'default'           => 'لون الكرسي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'saddle_label',
		array(
			'label'   => __( 'عنوان لون الكرسي', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'extra_label',
		array(
			'default'           => 'إضافات',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'extra_label',
		array(
			'label'   => __( 'عنوان الإضافات', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'price_label',
		array(
			'default'           => 'الإجمالي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'price_label',
		array(
			'label'   => __( 'كلمة السعر', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'cta',
		array(
			'default'           => 'احجزها',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'cta',
		array(
			'label'   => __( 'زر الشراء', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'عجل جاهزة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام الركّاب',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'جولات الورشة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'مرة في الشهر: جولة صيانة مجانية، وقطع جديدة وصلت الورشة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'ڤيلو — عجل مدينة بيتجمّع في ورشة الإسكندرية، وبيتصلّح عندنا مدى الحياة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'velo' ),
			'section' => 'velo_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'velo_customize' );

/**
 * Products post type.
 */
function velo_register_product() {
	register_post_type(
		'velo_product',
		array(
			'labels'       => array(
				'name'          => __( 'العجل', 'velo' ),
				'singular_name' => __( 'عجلة', 'velo' ),
				'add_new_item'  => __( 'إضافة عجلة', 'velo' ),
				'edit_item'     => __( 'تعديل عجلة', 'velo' ),
				'search_items'  => __( 'بحث في العجل', 'velo' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'velo' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'velo_collection',
		'velo_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'velo' ),
				'singular_name' => __( 'تصنيف', 'velo' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'velo-collection' ),
		)
	);
}
add_action( 'init', 'velo_register_product' );

/**
 * Price and note fields.
 */
function velo_metabox() {
	add_meta_box( 'velo_details', __( 'بيانات عجلة', 'velo' ), 'velo_metabox_render', 'velo_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'velo_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function velo_metabox_render( $post ) {
	wp_nonce_field( 'velo_save', 'velo_nonce' );
	$price = get_post_meta( $post->ID, '_velo_price', true );
	$note  = get_post_meta( $post->ID, '_velo_note', true );
	echo '<p><label for="velo-price"><strong>' . esc_html__( 'السعر', 'velo' ) . '</strong></label>';
	echo '<input type="text" id="velo-price" name="velo_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="velo-note"><strong>' . esc_html__( 'سطر قصير', 'velo' ) . '</strong></label>';
	echo '<input type="text" id="velo-note" name="velo_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'velo' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function velo_metabox_save( $post_id ) {
	if ( ! isset( $_POST['velo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['velo_nonce'] ) ), 'velo_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'velo_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_velo_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_velo_product', 'velo_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function velo_query( $name ) {
	$args = array(
		'post_type'      => 'velo_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'velo_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['velo_loop_index'] = 0;
	$GLOBALS['velo_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function velo_item_index() {
	$GLOBALS['velo_loop_index'] = isset( $GLOBALS['velo_loop_index'] ) ? $GLOBALS['velo_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['velo_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function velo_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'velo-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['velo_img_index'] = isset( $GLOBALS['velo_img_index'] ) ? $GLOBALS['velo_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['velo_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function velo_item_term() {
	$terms = get_the_terms( get_the_ID(), 'velo_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function velo_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'velo_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'velo' ) . '</a></li>';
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
function velo_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'velo' ),
			'id'            => 'velo-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'velo_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function velo_seed_demo() {
	if ( get_option( 'velo_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'velo_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'velo_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'ڤيلو سيتي', 'price' => '٨٬٥٠٠ ج.م', 'note' => '٣ سرعات · إطار ستيل', 'term' => 'new' ),
		array( 'title' => 'ڤيلو كومّوت', 'price' => '١٠٬٢٠٠ ج.م', 'note' => '٧ سرعات · سلة', 'term' => 'new' ),
		array( 'title' => 'ڤيلو كارجو', 'price' => '١٢٬٤٠٠ ج.م', 'note' => 'حمالة خلفية · ٧ سرعات', 'term' => 'new' ),
		array( 'title' => 'ڤيلو ميني', 'price' => '٦٬٩٠٠ ج.م', 'note' => '٢٠ بوصة · للبنات', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'velo_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_velo_price', $item['price'] );
			update_post_meta( $id, '_velo_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'velo_collection' );
			}
		}
	}
	update_option( 'velo_seeded', 1 );
}
add_action( 'after_switch_theme', 'velo_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function velo_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'velo_excerpt_length' );
