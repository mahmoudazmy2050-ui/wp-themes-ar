<?php
/**
 * سايد بي — أسطوانات theme functions.
 *
 * @package sidebar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'sidebar_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function sidebar_setup() {
	load_theme_textdomain( 'sidebar', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'sidebar' ),
			'footer'  => __( 'قائمة الفوتر', 'sidebar' ),
		)
	);
	add_image_size( 'sidebar-card', 900, 1100, true );
	add_image_size( 'sidebar-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'sidebar_setup' );

/**
 * Front-end assets.
 */
function sidebar_assets() {
	wp_enqueue_style( 'sidebar-style', get_stylesheet_uri(), array(), sidebar_VERSION );
	wp_style_add_data( 'sidebar-style', 'rtl', 'replace' );
	wp_enqueue_script( 'sidebar-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), sidebar_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'sidebar_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function sidebar_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'sidebar_language_attributes' );

/**
 * Option defaults.
 */
function sidebar_defaults() {
	return array(
		'ticker' => 'أسطوانات مستوردة · حالة NM/VG+ · شحن بحماية كرتون',
		'hero_kicker' => 'SIDE B — متجر أسطوانات',
		'hero_title' => 'سلو درِفت',
		'hero_artist' => 'لو فيرير',
		'hero_note' => 'ألبوم ٢٠٢٤، ١٨٠ جرام، نسخة محدودة بـ٣٠٠ كوبي. الأسطوانة بتلف — اسحبها تشوف الناحية التانية.',
		'hero_price' => '١٬٤٥٠ ج.م',
		'hero_cta' => 'ضيفها للسلة',
		'products_title' => 'وصل جديد',
		'tracks_title' => 'قوائم التشغيل',
		'reviews_title' => 'كلام اللي بيشتروا',
		'news_title' => 'الوارد الأسبوعي',
		'news_text' => 'كل خميس: الأسطوانات اللي وصلت، وقائمة تشغيل واحدة مختارة.',
		'footer_note' => 'سايد بي — متجر أسطوانات صغير في القاهرة، كل أسطوانة بتتفحص وتتغسل قبل الشحن.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function sidebar_opt( $key ) {
	$defaults = sidebar_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function sidebar_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'sidebar_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'sidebar' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'sidebar_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'sidebar' ),
			'panel' => 'sidebar_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'أسطوانات مستوردة · حالة NM/VG+ · شحن بحماية كرتون',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'SIDE B — متجر أسطوانات',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'سطر فوق', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'سلو درِفت',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_artist',
		array(
			'default'           => 'لو فيرير',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_artist',
		array(
			'label'   => __( 'اسم الفنان', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'ألبوم ٢٠٢٤، ١٨٠ جرام، نسخة محدودة بـ٣٠٠ كوبي. الأسطوانة بتلف — اسحبها تشوف الناحية التانية.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_price',
		array(
			'default'           => '١٬٤٥٠ ج.م',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_price',
		array(
			'label'   => __( 'السعر', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'ضيفها للسلة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الهيرو', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'وصل جديد',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'tracks_title',
		array(
			'default'           => 'قوائم التشغيل',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'tracks_title',
		array(
			'label'   => __( 'عنوان القائمة', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام اللي بيشتروا',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان المراجعات', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'الوارد الأسبوعي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'كل خميس: الأسطوانات اللي وصلت، وقائمة تشغيل واحدة مختارة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'سايد بي — متجر أسطوانات صغير في القاهرة، كل أسطوانة بتتفحص وتتغسل قبل الشحن.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'sidebar' ),
			'section' => 'sidebar_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'sidebar_customize' );

/**
 * Products post type.
 */
function sidebar_register_product() {
	register_post_type(
		'sidebar_product',
		array(
			'labels'       => array(
				'name'          => __( 'الأسطوانات', 'sidebar' ),
				'singular_name' => __( 'أسطوانة', 'sidebar' ),
				'add_new_item'  => __( 'إضافة أسطوانة', 'sidebar' ),
				'edit_item'     => __( 'تعديل أسطوانة', 'sidebar' ),
				'search_items'  => __( 'بحث في الأسطوانات', 'sidebar' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'sidebar' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'sidebar_collection',
		'sidebar_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'sidebar' ),
				'singular_name' => __( 'تصنيف', 'sidebar' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'sidebar-collection' ),
		)
	);
}
add_action( 'init', 'sidebar_register_product' );

/**
 * Price and note fields.
 */
function sidebar_metabox() {
	add_meta_box( 'sidebar_details', __( 'بيانات أسطوانة', 'sidebar' ), 'sidebar_metabox_render', 'sidebar_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'sidebar_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function sidebar_metabox_render( $post ) {
	wp_nonce_field( 'sidebar_save', 'sidebar_nonce' );
	$price = get_post_meta( $post->ID, '_sidebar_price', true );
	$note  = get_post_meta( $post->ID, '_sidebar_note', true );
	echo '<p><label for="sidebar-price"><strong>' . esc_html__( 'السعر', 'sidebar' ) . '</strong></label>';
	echo '<input type="text" id="sidebar-price" name="sidebar_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="sidebar-note"><strong>' . esc_html__( 'سطر قصير', 'sidebar' ) . '</strong></label>';
	echo '<input type="text" id="sidebar-note" name="sidebar_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'sidebar' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function sidebar_metabox_save( $post_id ) {
	if ( ! isset( $_POST['sidebar_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sidebar_nonce'] ) ), 'sidebar_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'sidebar_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_sidebar_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_sidebar_product', 'sidebar_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function sidebar_query( $name ) {
	$args = array(
		'post_type'      => 'sidebar_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'sidebar_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['sidebar_loop_index'] = 0;
	$GLOBALS['sidebar_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function sidebar_item_index() {
	$GLOBALS['sidebar_loop_index'] = isset( $GLOBALS['sidebar_loop_index'] ) ? $GLOBALS['sidebar_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['sidebar_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function sidebar_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'sidebar-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['sidebar_img_index'] = isset( $GLOBALS['sidebar_img_index'] ) ? $GLOBALS['sidebar_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['sidebar_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function sidebar_item_term() {
	$terms = get_the_terms( get_the_ID(), 'sidebar_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function sidebar_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'sidebar_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'sidebar' ) . '</a></li>';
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
function sidebar_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'sidebar' ),
			'id'            => 'sidebar-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'sidebar_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function sidebar_seed_demo() {
	if ( get_option( 'sidebar_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'sidebar_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'sidebar_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'سلو درِفت', 'price' => '١٬٤٥٠ ج.م', 'note' => 'LP · ١٨٠ جرام', 'term' => 'new' ),
		array( 'title' => 'سوفت ستاتيك', 'price' => '١٬٢٠٠ ج.م', 'note' => 'LP · أخضر شفاف', 'term' => 'new' ),
		array( 'title' => 'نايت هور', 'price' => '٩٥٠ ج.م', 'note' => '7" · نسخة محدودة', 'term' => 'new' ),
		array( 'title' => 'بلو هور', 'price' => '١٬٣٥٠ ج.م', 'note' => 'LP · مستورد', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'sidebar_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_sidebar_price', $item['price'] );
			update_post_meta( $id, '_sidebar_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'sidebar_collection' );
			}
		}
	}
	update_option( 'sidebar_seeded', 1 );
}
add_action( 'after_switch_theme', 'sidebar_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function sidebar_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'sidebar_excerpt_length' );
