<?php
/**
 * تافت — هدوم أطفال theme functions.
 *
 * @package tuft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'tuft_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function tuft_setup() {
	load_theme_textdomain( 'tuft', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'tuft' ),
			'footer'  => __( 'قائمة الفوتر', 'tuft' ),
		)
	);
	add_image_size( 'tuft-card', 900, 1100, true );
	add_image_size( 'tuft-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'tuft_setup' );

/**
 * Front-end assets.
 */
function tuft_assets() {
	wp_enqueue_style( 'tuft-style', get_stylesheet_uri(), array(), tuft_VERSION );
	wp_style_add_data( 'tuft-style', 'rtl', 'replace' );
	wp_enqueue_script( 'tuft-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), tuft_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'tuft_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function tuft_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'tuft_language_attributes' );

/**
 * Option defaults.
 */
function tuft_defaults() {
	return array(
		'ticker' => 'قطن عضوي ١٠٠٪ · استبدال مقاس ٣٠ يوم · شحن مجاني فوق ٩٠٠ ج.م',
		'hero_kicker' => 'TUFT — هدوم أطفال',
		'hero_word' => 'تافت',
		'hero_title' => 'هدوم صغيرة، مريحة بجد',
		'hero_note' => 'قطن عضوي بيغسل كتير وبيفضل ناعم. مقاسات من حديثي الولادة لحد ١٢ سنة.',
		'hero_cta' => 'شوف كل المقاسات',
		'age_label' => 'اختار السن',
		'products_title' => 'اللي الناس بتشتريه',
		'fit_title' => 'ليه الأمهات بيرجعوا',
		'reviews_title' => 'كلام الأمهات',
		'news_title' => 'قوائم المقاسات الجديدة',
		'news_text' => 'مرة في الشهر: المقاسات اللي نزلت، واللي خلص، وكود خصم صغير.',
		'footer_note' => 'تافت — هدوم أطفال من قطن عضوي، بتتفصّل واسعة شوية عشان تكبر مع الطفل.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function tuft_opt( $key ) {
	$defaults = tuft_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function tuft_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'tuft_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'tuft' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'tuft_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'tuft' ),
			'panel' => 'tuft_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'قطن عضوي ١٠٠٪ · استبدال مقاس ٣٠ يوم · شحن مجاني فوق ٩٠٠ ج.م',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'TUFT — هدوم أطفال',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'الهيرو — سطر فوق', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_word',
		array(
			'default'           => 'تافت',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_word',
		array(
			'label'   => __( 'الكلمة العملاقة', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'هدوم صغيرة، مريحة بجد',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'قطن عضوي بيغسل كتير وبيفضل ناعم. مقاسات من حديثي الولادة لحد ١٢ سنة.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'شوف كل المقاسات',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الهيرو', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'age_label',
		array(
			'default'           => 'اختار السن',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'age_label',
		array(
			'label'   => __( 'عنوان المقاسات', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'اللي الناس بتشتريه',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'fit_title',
		array(
			'default'           => 'ليه الأمهات بيرجعوا',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'fit_title',
		array(
			'label'   => __( 'عنوان المزايا', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام الأمهات',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'قوائم المقاسات الجديدة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'مرة في الشهر: المقاسات اللي نزلت، واللي خلص، وكود خصم صغير.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'تافت — هدوم أطفال من قطن عضوي، بتتفصّل واسعة شوية عشان تكبر مع الطفل.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'tuft' ),
			'section' => 'tuft_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'tuft_customize' );

/**
 * Products post type.
 */
function tuft_register_product() {
	register_post_type(
		'tuft_product',
		array(
			'labels'       => array(
				'name'          => __( 'القطع', 'tuft' ),
				'singular_name' => __( 'قطعة', 'tuft' ),
				'add_new_item'  => __( 'إضافة قطعة', 'tuft' ),
				'edit_item'     => __( 'تعديل قطعة', 'tuft' ),
				'search_items'  => __( 'بحث في القطع', 'tuft' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'tuft' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'tuft_collection',
		'tuft_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'tuft' ),
				'singular_name' => __( 'تصنيف', 'tuft' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'tuft-collection' ),
		)
	);
}
add_action( 'init', 'tuft_register_product' );

/**
 * Price and note fields.
 */
function tuft_metabox() {
	add_meta_box( 'tuft_details', __( 'بيانات قطعة', 'tuft' ), 'tuft_metabox_render', 'tuft_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'tuft_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function tuft_metabox_render( $post ) {
	wp_nonce_field( 'tuft_save', 'tuft_nonce' );
	$price = get_post_meta( $post->ID, '_tuft_price', true );
	$note  = get_post_meta( $post->ID, '_tuft_note', true );
	echo '<p><label for="tuft-price"><strong>' . esc_html__( 'السعر', 'tuft' ) . '</strong></label>';
	echo '<input type="text" id="tuft-price" name="tuft_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="tuft-note"><strong>' . esc_html__( 'سطر قصير', 'tuft' ) . '</strong></label>';
	echo '<input type="text" id="tuft-note" name="tuft_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'tuft' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function tuft_metabox_save( $post_id ) {
	if ( ! isset( $_POST['tuft_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tuft_nonce'] ) ), 'tuft_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'tuft_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_tuft_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_tuft_product', 'tuft_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function tuft_query( $name ) {
	$args = array(
		'post_type'      => 'tuft_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'tuft_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['tuft_loop_index'] = 0;
	$GLOBALS['tuft_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function tuft_item_index() {
	$GLOBALS['tuft_loop_index'] = isset( $GLOBALS['tuft_loop_index'] ) ? $GLOBALS['tuft_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['tuft_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function tuft_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'tuft-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['tuft_img_index'] = isset( $GLOBALS['tuft_img_index'] ) ? $GLOBALS['tuft_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['tuft_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function tuft_item_term() {
	$terms = get_the_terms( get_the_ID(), 'tuft_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function tuft_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'tuft_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'tuft' ) . '</a></li>';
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
function tuft_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'tuft' ),
			'id'            => 'tuft-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'tuft_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function tuft_seed_demo() {
	if ( get_option( 'tuft_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'tuft_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'tuft_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'أفرول كتان', 'price' => '٤٩٠ ج.م', 'note' => 'أصفر · ٦ شهور – ٣ سنين', 'term' => 'new' ),
		array( 'title' => 'فستان بليسيه', 'price' => '٥٥٠ ج.م', 'note' => 'وردي · ١ – ٦ سنين', 'term' => 'new' ),
		array( 'title' => 'بلوفر تريكو', 'price' => '٤٢٠ ج.م', 'note' => 'أخضر سيج · ٢ – ٨ سنين', 'term' => 'new' ),
		array( 'title' => 'جاكيت قطن', 'price' => '٦٢٠ ج.م', 'note' => 'بيج · ١ – ٥ سنين', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'tuft_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_tuft_price', $item['price'] );
			update_post_meta( $id, '_tuft_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'tuft_collection' );
			}
		}
	}
	update_option( 'tuft_seeded', 1 );
}
add_action( 'after_switch_theme', 'tuft_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function tuft_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'tuft_excerpt_length' );
