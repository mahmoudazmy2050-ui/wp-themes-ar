<?php
/**
 * بْروم — متجر عناية بالبشرة theme functions.
 *
 * @package brume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'brume_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function brume_setup() {
	load_theme_textdomain( 'brume', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'brume' ),
			'footer'  => __( 'قائمة الفوتر', 'brume' ),
		)
	);
	add_image_size( 'brume-card', 900, 1100, true );
	add_image_size( 'brume-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'brume_setup' );

/**
 * Front-end assets.
 */
function brume_assets() {
	wp_enqueue_style( 'brume-style', get_stylesheet_uri(), array(), brume_VERSION );
	wp_style_add_data( 'brume-style', 'rtl', 'replace' );
	wp_enqueue_script( 'brume-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), brume_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'brume_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function brume_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'brume_language_attributes' );

/**
 * Option defaults.
 */
function brume_defaults() {
	return array(
		'announce' => 'شحن مجاني فوق ٩٥٠ ج.م · عيّنة مع كل طلب',
		'hero_eyebrow' => 'N°05 · سيروم الترميم',
		'hero_title' => 'ترطيب يفضل معاك طول اليوم',
		'hero_text' => 'سيروم خفيف بزيت الورد والنياسيناميد، بيتشرب في ثواني وبيسيب البشرة ناعمة من غير لزوجة.',
		'hero_price' => '٤٥٠ ج.م',
		'hero_cta' => 'اشتري السيروم',
		'ingredients_title' => 'تلاتة بيعملوا كل الشغل',
		'routine_title' => 'روتين تلات دقايق',
		'products_title' => 'الأكثر طلبًا',
		'reviews_title' => 'كلام من اللي جرّبوا',
		'news_title' => '١٠٪ على أول طلب',
		'news_text' => 'سيب إيميلك ونبعتلك كود الخصم مع روتين مكتوب على مقاس بشرتك.',
		'footer_note' => 'بْروم — عناية تُصنع ببطء في القاهرة. منتجات بكميات صغيرة، ومكوّنات مكتوبة كلها على العلبة.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function brume_opt( $key ) {
	$defaults = brume_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function brume_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'brume_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'brume' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'brume_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'brume' ),
			'panel' => 'brume_panel',
		)
	);
	$wp_customize->add_setting(
		'announce',
		array(
			'default'           => 'شحن مجاني فوق ٩٥٠ ج.م · عيّنة مع كل طلب',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'announce',
		array(
			'label'   => __( 'شريط الإعلان', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_eyebrow',
		array(
			'default'           => 'N°05 · سيروم الترميم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_eyebrow',
		array(
			'label'   => __( 'سطر فوق العنوان', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'ترطيب يفضل معاك طول اليوم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_text',
		array(
			'default'           => 'سيروم خفيف بزيت الورد والنياسيناميد، بيتشرب في ثواني وبيسيب البشرة ناعمة من غير لزوجة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'hero_text',
		array(
			'label'   => __( 'وصف الهيرو', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'hero_price',
		array(
			'default'           => '٤٥٠ ج.م',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_price',
		array(
			'label'   => __( 'سعر الهيرو', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'اشتري السيروم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الهيرو', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'ingredients_title',
		array(
			'default'           => 'تلاتة بيعملوا كل الشغل',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ingredients_title',
		array(
			'label'   => __( 'عنوان المكوّنات', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'routine_title',
		array(
			'default'           => 'روتين تلات دقايق',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'routine_title',
		array(
			'label'   => __( 'عنوان الروتين', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'الأكثر طلبًا',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام من اللي جرّبوا',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => '١٠٪ على أول طلب',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'سيب إيميلك ونبعتلك كود الخصم مع روتين مكتوب على مقاس بشرتك.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'بْروم — عناية تُصنع ببطء في القاهرة. منتجات بكميات صغيرة، ومكوّنات مكتوبة كلها على العلبة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'brume' ),
			'section' => 'brume_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'brume_customize' );

/**
 * Products post type.
 */
function brume_register_product() {
	register_post_type(
		'brume_product',
		array(
			'labels'       => array(
				'name'          => __( 'المنتجات', 'brume' ),
				'singular_name' => __( 'منتج', 'brume' ),
				'add_new_item'  => __( 'إضافة منتج', 'brume' ),
				'edit_item'     => __( 'تعديل منتج', 'brume' ),
				'search_items'  => __( 'بحث في المنتجات', 'brume' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'brume' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'brume_collection',
		'brume_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'brume' ),
				'singular_name' => __( 'تصنيف', 'brume' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'brume-collection' ),
		)
	);
}
add_action( 'init', 'brume_register_product' );

/**
 * Price and note fields.
 */
function brume_metabox() {
	add_meta_box( 'brume_details', __( 'بيانات منتج', 'brume' ), 'brume_metabox_render', 'brume_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'brume_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function brume_metabox_render( $post ) {
	wp_nonce_field( 'brume_save', 'brume_nonce' );
	$price = get_post_meta( $post->ID, '_brume_price', true );
	$note  = get_post_meta( $post->ID, '_brume_note', true );
	echo '<p><label for="brume-price"><strong>' . esc_html__( 'السعر', 'brume' ) . '</strong></label>';
	echo '<input type="text" id="brume-price" name="brume_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="brume-note"><strong>' . esc_html__( 'سطر قصير', 'brume' ) . '</strong></label>';
	echo '<input type="text" id="brume-note" name="brume_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'brume' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function brume_metabox_save( $post_id ) {
	if ( ! isset( $_POST['brume_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['brume_nonce'] ) ), 'brume_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'brume_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_brume_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_brume_product', 'brume_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function brume_query( $name ) {
	$args = array(
		'post_type'      => 'brume_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'brume_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['brume_loop_index'] = 0;
	$GLOBALS['brume_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function brume_item_index() {
	$GLOBALS['brume_loop_index'] = isset( $GLOBALS['brume_loop_index'] ) ? $GLOBALS['brume_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['brume_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function brume_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'brume-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['brume_img_index'] = isset( $GLOBALS['brume_img_index'] ) ? $GLOBALS['brume_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['brume_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function brume_item_term() {
	$terms = get_the_terms( get_the_ID(), 'brume_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function brume_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'brume_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'brume' ) . '</a></li>';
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
function brume_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'brume' ),
			'id'            => 'brume-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'brume_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function brume_seed_demo() {
	if ( get_option( 'brume_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'brume_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'brume_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'سيروم الترميم N°05', 'price' => '٤٥٠ ج.م', 'note' => '٣٠ مل', 'term' => 'new' ),
		array( 'title' => 'غسول لطيف بالشوفان', 'price' => '٢٩٠ ج.م', 'note' => '٢٠٠ مل', 'term' => 'new' ),
		array( 'title' => 'كريم ليلي بالورد', 'price' => '٣٨٠ ج.م', 'note' => '٥٠ مل', 'term' => 'new' ),
		array( 'title' => 'ماسك الطين الوردي', 'price' => '٣٢٠ ج.م', 'note' => '٧٥ مل', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'brume_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_brume_price', $item['price'] );
			update_post_meta( $id, '_brume_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'brume_collection' );
			}
		}
	}
	update_option( 'brume_seeded', 1 );
}
add_action( 'after_switch_theme', 'brume_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function brume_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'brume_excerpt_length' );
