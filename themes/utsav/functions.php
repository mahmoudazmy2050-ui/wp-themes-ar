<?php
/**
 * أُتساف — هدوم مناسبات theme functions.
 *
 * @package utsav
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'utsav_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function utsav_setup() {
	load_theme_textdomain( 'utsav', get_template_directory() . '/languages' );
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
			'primary' => __( 'القائمة الرئيسية', 'utsav' ),
			'footer'  => __( 'قائمة الفوتر', 'utsav' ),
		)
	);
	add_image_size( 'utsav-card', 900, 1100, true );
	add_image_size( 'utsav-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'utsav_setup' );

/**
 * Front-end assets.
 */
function utsav_assets() {
	wp_enqueue_style( 'utsav-style', get_stylesheet_uri(), array(), utsav_VERSION );
	wp_style_add_data( 'utsav-style', 'rtl', 'replace' );
	wp_enqueue_script( 'utsav-script', get_theme_file_uri( 'assets/js/theme.js' ), array(), utsav_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'utsav_assets' );

/**
 * The design is right-to-left by default, even on an English install.
 */
function utsav_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'utsav_language_attributes' );

/**
 * Option defaults.
 */
function utsav_defaults() {
	return array(
		'ticker' => 'تفصيل على المقاس في ٣ أسابيع · شحن لكل المحافظات · استشارة ستايل مجانية',
		'hero_kicker' => 'UTSAV — هدوم مناسبات',
		'hero_title' => 'لُبس الفرح',
		'hero_note' => 'لينجات وأطقم بتتفصّل على مقاسك، بتطريز يدوي وشغل بياخد وقته. للفرح والخطوبة والعيد.',
		'hero_cta' => 'شوف المجموعة',
		'occasion_label' => 'المناسبة إيه؟',
		'products_title' => 'قطع المجموعة',
		'craft_title' => 'الشغل بياخد وقته ليه',
		'reviews_title' => 'كلام العرايس',
		'news_title' => 'مواعيد المجموعة الجديدة',
		'news_text' => 'قبل كل موسم بموعد كافي للتفصيل: رسالة واحدة فيها الألوان والمقاسات المتاحة.',
		'footer_note' => 'أُتساف — أتولييه هدوم مناسبات، تفصيل على المقاس وتطريز يدوي.',
	);
}

/**
 * Read a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function utsav_opt( $key ) {
	$defaults = utsav_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function utsav_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'utsav_panel',
		array(
			'title'    => __( 'إعدادات القالب', 'utsav' ),
			'priority' => 10,
		)
	);
	$wp_customize->add_section(
		'utsav_main',
		array(
			'title' => __( 'نصوص الصفحة الرئيسية', 'utsav' ),
			'panel' => 'utsav_panel',
		)
	);
	$wp_customize->add_setting(
		'ticker',
		array(
			'default'           => 'تفصيل على المقاس في ٣ أسابيع · شحن لكل المحافظات · استشارة ستايل مجانية',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ticker',
		array(
			'label'   => __( 'شريط متحرك', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_kicker',
		array(
			'default'           => 'UTSAV — هدوم مناسبات',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_kicker',
		array(
			'label'   => __( 'الهيرو — سطر فوق', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => 'لُبس الفرح',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'عنوان الهيرو', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_note',
		array(
			'default'           => 'لينجات وأطقم بتتفصّل على مقاسك، بتطريز يدوي وشغل بياخد وقته. للفرح والخطوبة والعيد.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_note',
		array(
			'label'   => __( 'وصف الهيرو', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'hero_cta',
		array(
			'default'           => 'شوف المجموعة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'hero_cta',
		array(
			'label'   => __( 'زر الهيرو', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'occasion_label',
		array(
			'default'           => 'المناسبة إيه؟',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'occasion_label',
		array(
			'label'   => __( 'عنوان المناسبات', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'products_title',
		array(
			'default'           => 'قطع المجموعة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'products_title',
		array(
			'label'   => __( 'عنوان المنتجات', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'craft_title',
		array(
			'default'           => 'الشغل بياخد وقته ليه',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'craft_title',
		array(
			'label'   => __( 'عنوان الخياطة', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'reviews_title',
		array(
			'default'           => 'كلام العرايس',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'reviews_title',
		array(
			'label'   => __( 'عنوان التقييمات', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_title',
		array(
			'default'           => 'مواعيد المجموعة الجديدة',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'news_title',
		array(
			'label'   => __( 'عنوان النشرة', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'news_text',
		array(
			'default'           => 'قبل كل موسم بموعد كافي للتفصيل: رسالة واحدة فيها الألوان والمقاسات المتاحة.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'news_text',
		array(
			'label'   => __( 'وصف النشرة', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'footer_note',
		array(
			'default'           => 'أُتساف — أتولييه هدوم مناسبات، تفصيل على المقاس وتطريز يدوي.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'footer_note',
		array(
			'label'   => __( 'سطر الفوتر', 'utsav' ),
			'section' => 'utsav_main',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'utsav_customize' );

/**
 * Products post type.
 */
function utsav_register_product() {
	register_post_type(
		'utsav_product',
		array(
			'labels'       => array(
				'name'          => __( 'القطع', 'utsav' ),
				'singular_name' => __( 'قطعة', 'utsav' ),
				'add_new_item'  => __( 'إضافة قطعة', 'utsav' ),
				'edit_item'     => __( 'تعديل قطعة', 'utsav' ),
				'search_items'  => __( 'بحث في القطع', 'utsav' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-store',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'utsav' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'utsav_collection',
		'utsav_product',
		array(
			'labels'            => array(
				'name'          => __( 'التصنيفات', 'utsav' ),
				'singular_name' => __( 'تصنيف', 'utsav' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'utsav-collection' ),
		)
	);
}
add_action( 'init', 'utsav_register_product' );

/**
 * Price and note fields.
 */
function utsav_metabox() {
	add_meta_box( 'utsav_details', __( 'بيانات قطعة', 'utsav' ), 'utsav_metabox_render', 'utsav_product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'utsav_metabox' );

/**
 * Render the fields.
 *
 * @param WP_Post $post Post.
 */
function utsav_metabox_render( $post ) {
	wp_nonce_field( 'utsav_save', 'utsav_nonce' );
	$price = get_post_meta( $post->ID, '_utsav_price', true );
	$note  = get_post_meta( $post->ID, '_utsav_note', true );
	echo '<p><label for="utsav-price"><strong>' . esc_html__( 'السعر', 'utsav' ) . '</strong></label>';
	echo '<input type="text" id="utsav-price" name="utsav_price" class="widefat" value="' . esc_attr( $price ) . '" placeholder="٤٥٠ ج.م"></p>';
	echo '<p><label for="utsav-note"><strong>' . esc_html__( 'سطر قصير', 'utsav' ) . '</strong></label>';
	echo '<input type="text" id="utsav-note" name="utsav_note" class="widefat" value="' . esc_attr( $note ) . '" placeholder="' . esc_attr__( 'مثال: ٣٠ مل', 'utsav' ) . '"></p>';
}

/**
 * Save the fields.
 *
 * @param int $post_id Post ID.
 */
function utsav_metabox_save( $post_id ) {
	if ( ! isset( $_POST['utsav_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['utsav_nonce'] ) ), 'utsav_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'price', 'note' ) as $field ) {
		$key = 'utsav_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_utsav_' . $field, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_utsav_product', 'utsav_metabox_save' );

/**
 * Query used by the front page loops.
 *
 * @param string $name Loop name.
 * @return WP_Query
 */
function utsav_query( $name ) {
	$args = array(
		'post_type'      => 'utsav_product',
		'posts_per_page' => 'products' === $name ? 8 : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	);
	if ( 'products' !== $name ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'utsav_collection',
				'field'    => 'slug',
				'terms'    => $name,
			),
		);
	}
	$GLOBALS['utsav_loop_index'] = 0;
	$GLOBALS['utsav_img_index']  = 0;
	return new WP_Query( $args );
}

/**
 * Item index inside a loop.
 */
function utsav_item_index() {
	$GLOBALS['utsav_loop_index'] = isset( $GLOBALS['utsav_loop_index'] ) ? $GLOBALS['utsav_loop_index'] + 1 : 1;
	return str_pad( (string) $GLOBALS['utsav_loop_index'], 2, '0', STR_PAD_LEFT );
}

/**
 * Item image, with a drawn fallback.
 */
function utsav_item_image() {
	if ( has_post_thumbnail() ) {
		$src = get_the_post_thumbnail_url( get_the_ID(), 'utsav-card' );
		if ( $src ) {
			return $src;
		}
	}
	$GLOBALS['utsav_img_index'] = isset( $GLOBALS['utsav_img_index'] ) ? $GLOBALS['utsav_img_index'] + 1 : 1;
	$slot = ( ( $GLOBALS['utsav_img_index'] - 1 ) % 4 ) + 1;
	$file = 'assets/img/item-' . $slot . '.svg';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		$file = 'assets/img/item.svg';
	}
	return get_theme_file_uri( $file );
}

/**
 * First collection name.
 */
function utsav_item_term() {
	$terms = get_the_terms( get_the_ID(), 'utsav_collection' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Fallback menu.
 */
function utsav_menu_fallback() {
	echo '<ul class="nav-list">';
	$archive = get_post_type_archive_link( 'utsav_product' );
	if ( $archive ) {
		echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html__( 'المتجر', 'utsav' ) . '</a></li>';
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
function utsav_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'أسفل الصفحة', 'utsav' ),
			'id'            => 'utsav-footer',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'utsav_widgets' );

/**
 * Create the demo items once, so a fresh install looks complete.
 */
function utsav_seed_demo() {
	if ( get_option( 'utsav_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'utsav_product', 'numberposts' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'utsav_seeded', 1 );
		return;
	}
	$items = array(
		array( 'title' => 'لينجا مارون', 'price' => '١٢٬٥٠٠ ج.م', 'note' => 'تطريز ذهبي · تفصيل على المقاس', 'term' => 'new' ),
		array( 'title' => 'فستان خوخي', 'price' => '٨٬٤٠٠ ج.م', 'note' => 'شيفون طبقات · للخطوبة', 'term' => 'new' ),
		array( 'title' => 'طقم كورتا', 'price' => '٤٬٢٠٠ ج.م', 'note' => 'حرير مخلوط · للعيد', 'term' => 'new' ),
		array( 'title' => 'دوباتا مطرّزة', 'price' => '٢٬٦٠٠ ج.م', 'note' => 'شغل يد · ٣ ألوان', 'term' => 'new' ),
	);
	foreach ( $items as $index => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'utsav_product',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'menu_order'  => $index,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_utsav_price', $item['price'] );
			update_post_meta( $id, '_utsav_note', $item['note'] );
			if ( $item['term'] ) {
				wp_set_object_terms( $id, $item['term'], 'utsav_collection' );
			}
		}
	}
	update_option( 'utsav_seeded', 1 );
}
add_action( 'after_switch_theme', 'utsav_seed_demo' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function utsav_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'utsav_excerpt_length' );
