<?php
/**
 * رِفت — جواكت تقنية theme functions.
 *
 * @package rift
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'rift_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function rift_setup() {
	load_theme_textdomain( 'rift', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'rift' ),
			'footer'  => __( 'قائمة الفوتر', 'rift' ),
		)
	);
	add_image_size( 'rift-card', 900, 1100, true );
	add_image_size( 'rift-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'rift_setup' );

/**
 * Front-end assets.
 */
function rift_assets() {
	wp_enqueue_style( 'rift-style', get_stylesheet_uri(), array(), rift_VERSION );
	wp_style_add_data( 'rift-style', 'rtl', 'replace' );
	wp_enqueue_script( 'rift-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), rift_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'rift_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function rift_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'rift_language_attributes' );

/**
 * Option defaults.
 */
function rift_defaults() {
	return array(
		'ticker' => 'ضمان ٥ سنين على السحّاب · إصلاح مجاني · شحن مجاني فوق ٣٠٠٠ ج.م',
		'hero_word' => 'VOLT',
		'hero_kicker' => 'RIFT — جواكت تقنية',
		'hero_title' => 'اسحب السحّاب',
		'hero_note' => 'اسحب المقبض لتحت وافتح الجاكيت. اللي تحت هو الدفعة الجديدة: ڤولت، طبقة واحدة، مقاوم للمطر.',
		'hero_cta' => 'شوف الدفعة',
		'products_title' => 'الدفعة الحالية',
		'tech_title' => 'إيه اللي جوه الجاكيت',
		'reviews_title' => 'من اللي لبسوه',
		'news_title' => 'الدفعات بتنزل مرتين في السنة',
		'news_text' => 'سيب إيميلك وهنقولك قبل الدفعة بأسبوع، ومعاك أولوية في المقاسات.',
		'footer_note' => 'رِفت — جواكت تقنية بتتعمل في القاهرة، بقطع محدودة وإصلاح مدى الحياة.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function rift_opt( $key ) {
	$defaults = rift_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function rift_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'rift_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'rift' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'rift_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'rift' ),
			'panel' => 'rift_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'ضمان ٥ سنين على السحّاب · إصلاح مجاني · شحن مجاني فوق ٣٠٠٠ ج.م',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_word',
		array(
			'default'           => 'VOLT',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_word',
		array(
			'label'   => __( 'الكلمة الكبيرة', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'RIFT — جواكت تقنية',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'سطر فوق', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'اسحب السحّاب',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'اسحب المقبض لتحت وافتح الجاكيت. اللي تحت هو الدفعة الجديدة: ڤولت، طبقة واحدة، مقاوم للمطر.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'شوف الدفعة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الهيرو', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'الدفعة الحالية',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'tech_title',
		array(
			'default'           => 'إيه اللي جوه الجاكيت',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'tech_title',
		array(
			'label'   => __( 'عنوان التقنية', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'من اللي لبسوه',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'الدفعات بتنزل مرتين في السنة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'سيب إيميلك وهنقولك قبل الدفعة بأسبوع، ومعاك أولوية في المقاسات.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'رِفت — جواكت تقنية بتتعمل في القاهرة، بقطع محدودة وإصلاح مدى الحياة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'rift' ),
			'section' => 'rift_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'rift_customize' );

/**
 * Products post type.
 */
function rift_register_product() {
	register_post_type(
		'rift_product',
		array(
			'labels'       => array(
				'name'          => __( 'القطع', 'rift' ),
				'singular_name' => __( 'قطعة', 'rift' ),
				'add_new_item'  => __( 'إضافة قطعة', 'rift' ),
				'edit_item'     => __( 'تعديل قطعة', 'rift' ),
				'search_items'  => __( 'بحث في القطع', 'rift' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'rift' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'rift_collection',
		'rift_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'rift' ),
				'singular_name' => __( 'تصنيف', 'rift' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'rift-collection' ),
		)
	);
}
add_action( 'init', 'rift_register_product' );

/**
 * Price and note fields.
 */
function rift_metabox() {
	add_meta_box( 'rift_details', __( 'بيانات قطعة', 'rift' ), 'rift_metabox_render', 'rift_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'rift_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function rift_metabox_render( $post ) {
	wp_nonce_field( 'rift_save', 'rift_nonce' );
	$price = get_post_meta( $post->ID, '_rift_price', true );
	$note  = get_post_meta( $post->ID, '_rift_note', true );
	echo '<p><label for="rift-price"><strong>' . esc_html__( 'السعر', 'rift' ) . '</strong></label>';
	echo '<input type="text" id="rift-price" name="rift_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="rift-note"><strong>' . esc_html__( 'سطر قصير', 'rift' ) . '</strong></label>';
	echo '<input type="text" id="rift-note" name="rift_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'rift' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function rift_metabox_save( $post_id ) {
	if ( ! isset( $_POST['rift_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rift_nonce'] ) ), 'rift_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'rift_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_rift_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_rift_product', 'rift_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function rift_query( $name ) {
	$args = array(
		'post_type'      => 'rift_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'rift_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['rift_loop_index'] = 0;
	$GLOBALS['rift_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function rift_item_index() {
	$GLOBALS['rift_loop_index'] = isset( $GLOBALS['rift_loop_index'] ) ? $GLOBALS['rift_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['rift_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function rift_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'rift-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['rift_img_index'] = isset( $GLOBALS['rift_img_index'] ) ? $GLOBALS['rift_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['rift_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function rift_item_term() {
	$terms = get_the_terms( get_the_ID(), 'rift_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function rift_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'rift_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'rift' ) . '</a></li>';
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
function rift_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'rift' ),
			'id'            => 'rift-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'rift_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function rift_seed_demo() {
	if ( get_option( 'rift_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'rift_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'rift_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'جاكيت ڤولت', 'price' => '٦٬٨٠٠ ج.م', 'note' => 'ليموني · ٢٠ ألف مقاوم ماء', 'term' => 'new' ),
		array( 'title' => 'جاكيت شل أحمر', 'price' => '٥٬٤٠٠ ج.م', 'note' => 'طبقة واحدة · قابلة للطيّ', 'term' => 'new' ),
		array( 'title' => 'جاكيت أسود تقيل', 'price' => '٧٬٩٠٠ ج.م', 'note' => '٣ طبقات · للجبل', 'term' => 'new' ),
		array( 'title' => 'كاب تقني', 'price' => '٩٥٠ ج.م', 'note' => 'مقاوم ماء · حزام سحب', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'rift_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_rift_price', $item['price'] );
			update_post_meta( $id, '_rift_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'rift_collection' );
			}
		}
	}
	update_option( 'rift_seeded', 1 );
}
add_action( 'after_switch_theme', 'rift_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function rift_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'rift_excerpt_length' );
