<?php
/**
 * مِتّي — بقالة بيتي theme functions.
 *
 * @package mitti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'mitti_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function mitti_setup() {
	load_theme_textdomain( 'mitti', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'mitti' ),
			'footer'  => __( 'قائمة الفوتر', 'mitti' ),
		)
	);
	add_image_size( 'mitti-card', 900, 1100, true );
	add_image_size( 'mitti-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'mitti_setup' );

/**
 * Front-end assets.
 */
function mitti_assets() {
	wp_enqueue_style( 'mitti-style', get_stylesheet_uri(), array(), mitti_VERSION );
	wp_style_add_data( 'mitti-style', 'rtl', 'replace' );
	wp_enqueue_script( 'mitti-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), mitti_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'mitti_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function mitti_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'mitti_language_attributes' );

/**
 * Option defaults.
 */
function mitti_defaults() {
	return array(
		'ticker' => 'توصيل في نفس اليوم جوه القاهرة · شحن مجاني فوق ٦٠٠ ج.م · من غير مواد حافظة',
		'hero_kicker' => 'MITTI — بقالة صغيرة',
		'hero_word' => 'عسل الغابة',
		'hero_note' => 'عسل بري من منحل واحد في الفيوم، معصور على البارد ومعبّى في نفس الأسبوع.',
		'hero_price' => '٣٢٠ ج.م',
		'hero_cta' => 'ضيفه للسلة',
		'flavour_label' => 'اختار الطعم',
		'shelf_title' => 'على الرف دلوقتي',
		'why_title' => 'ليه ميتي',
		'reviews_title' => 'الناس بتقول',
		'news_title' => 'إيه اللي وصل الرف الأسبوع ده',
		'news_text' => 'رسالة واحدة كل خميس: الجديد، واللي خلص، ووصفة صغيرة.',
		'footer_note' => 'مِتّي — بقالة صغيرة بتختار حاجات قليلة بس نضيفة، من مصادر معلومة.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function mitti_opt( $key ) {
	$defaults = mitti_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function mitti_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'mitti_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'mitti' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'mitti_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'mitti' ),
			'panel' => 'mitti_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'توصيل في نفس اليوم جوه القاهرة · شحن مجاني فوق ٦٠٠ ج.م · من غير مواد حافظة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'MITTI — بقالة صغيرة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'الهيرو — سطر فوق', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_word',
		array(
			'default'           => 'عسل الغابة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_word',
		array(
			'label'   => __( 'الكلمة العملاقة', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'عسل بري من منحل واحد في الفيوم، معصور على البارد ومعبّى في نفس الأسبوع.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف تحت الكلمة', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_price',
		array(
			'default'           => '٣٢٠ ج.م',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_price',
		array(
			'label'   => __( 'السعر', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'ضيفه للسلة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الشراء', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'flavour_label',
		array(
			'default'           => 'اختار الطعم',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'flavour_label',
		array(
			'label'   => __( 'عنوان الطعميات', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'shelf_title',
		array(
			'default'           => 'على الرف دلوقتي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'shelf_title',
		array(
			'label'   => __( 'عنوان الرف', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'why_title',
		array(
			'default'           => 'ليه ميتي',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'why_title',
		array(
			'label'   => __( 'عنوان المزايا', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'الناس بتقول',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'إيه اللي وصل الرف الأسبوع ده',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'رسالة واحدة كل خميس: الجديد، واللي خلص، ووصفة صغيرة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'مِتّي — بقالة صغيرة بتختار حاجات قليلة بس نضيفة، من مصادر معلومة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'mitti' ),
			'section' => 'mitti_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'mitti_customize' );

/**
 * Products post type.
 */
function mitti_register_product() {
	register_post_type(
		'mitti_product',
		array(
			'labels'       => array(
				'name'          => __( 'المنتجات', 'mitti' ),
				'singular_name' => __( 'منتج', 'mitti' ),
				'add_new_item'  => __( 'إضافة منتج', 'mitti' ),
				'edit_item'     => __( 'تعديل منتج', 'mitti' ),
				'search_items'  => __( 'بحث في المنتجات', 'mitti' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'mitti' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'mitti_collection',
		'mitti_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'mitti' ),
				'singular_name' => __( 'تصنيف', 'mitti' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'mitti-collection' ),
		)
	);
}
add_action( 'init', 'mitti_register_product' );

/**
 * Price and note fields.
 */
function mitti_metabox() {
	add_meta_box( 'mitti_details', __( 'بيانات منتج', 'mitti' ), 'mitti_metabox_render', 'mitti_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'mitti_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function mitti_metabox_render( $post ) {
	wp_nonce_field( 'mitti_save', 'mitti_nonce' );
	$price = get_post_meta( $post->ID, '_mitti_price', true );
	$note  = get_post_meta( $post->ID, '_mitti_note', true );
	echo '<p><label for="mitti-price"><strong>' . esc_html__( 'السعر', 'mitti' ) . '</strong></label>';
	echo '<input type="text" id="mitti-price" name="mitti_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="mitti-note"><strong>' . esc_html__( 'سطر قصير', 'mitti' ) . '</strong></label>';
	echo '<input type="text" id="mitti-note" name="mitti_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'mitti' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function mitti_metabox_save( $post_id ) {
	if ( ! isset( $_POST['mitti_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mitti_nonce'] ) ), 'mitti_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'mitti_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_mitti_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_mitti_product', 'mitti_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function mitti_query( $name ) {
	$args = array(
		'post_type'      => 'mitti_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'mitti_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['mitti_loop_index'] = 0;
	$GLOBALS['mitti_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function mitti_item_index() {
	$GLOBALS['mitti_loop_index'] = isset( $GLOBALS['mitti_loop_index'] ) ? $GLOBALS['mitti_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['mitti_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function mitti_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'mitti-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['mitti_img_index'] = isset( $GLOBALS['mitti_img_index'] ) ? $GLOBALS['mitti_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['mitti_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function mitti_item_term() {
	$terms = get_the_terms( get_the_ID(), 'mitti_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function mitti_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'mitti_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'mitti' ) . '</a></li>';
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
function mitti_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'mitti' ),
			'id'            => 'mitti-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'mitti_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function mitti_seed_demo() {
	if ( get_option( 'mitti_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'mitti_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'mitti_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'عسل الغابة', 'price' => '٣٢٠ ج.م', 'note' => '٣٥٠ جرام · منحل الفيوم', 'term' => 'new' ),
		array( 'title' => 'طحينة بلدي', 'price' => '١٢٠ ج.م', 'note' => 'سمسم محمّص · ٤٠٠ جرام', 'term' => 'new' ),
		array( 'title' => 'زيت زيتون', 'price' => '٤٥٠ ج.م', 'note' => 'عصرة أولى · ٧٥٠ مل', 'term' => 'new' ),
		array( 'title' => 'ملح بحري خشن', 'price' => '٦٥ ج.م', 'note' => 'من سيناء · ٥٠٠ جرام', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'mitti_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_mitti_price', $item['price'] );
			update_post_meta( $id, '_mitti_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'mitti_collection' );
			}
		}
	}
	update_option( 'mitti_seeded', 1 );
}
add_action( 'after_switch_theme', 'mitti_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function mitti_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'mitti_excerpt_length' );
