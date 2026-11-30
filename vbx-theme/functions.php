<?php
/**
 * VBX Theme functions and definitions.
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VBX_THEME_VERSION', '2.10.2' );
// Use __DIR__ so Local WP symlinks resolve to the real theme folder
// (get_template_directory() can point at a non-existent .../themes/vbx-theme path).
define( 'VBX_THEME_DIR', __DIR__ );
define( 'VBX_THEME_URI', get_template_directory_uri() );

require_once VBX_THEME_DIR . '/inc/customizer.php';
require_once VBX_THEME_DIR . '/inc/theme-options.php';
require_once VBX_THEME_DIR . '/inc/site-copy.php';
require_once VBX_THEME_DIR . '/inc/about-meta.php';
require_once VBX_THEME_DIR . '/inc/home-meta.php';
require_once VBX_THEME_DIR . '/inc/page-config-sync.php';
require_once VBX_THEME_DIR . '/inc/template-tags.php';
require_once VBX_THEME_DIR . '/inc/contact-form.php';
require_once VBX_THEME_DIR . '/inc/solutions-data.php';

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function vbx_theme_setup() {
	load_theme_textdomain( 'vbx-theme', VBX_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'vbx-theme' ),
			'footer'  => __( 'Footer Menu', 'vbx-theme' ),
		)
	);

	add_image_size( 'vbx-card', 720, 450, true );
}
add_action( 'after_setup_theme', 'vbx_theme_setup' );

/**
 * Registers widget areas.
 */
function vbx_theme_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'vbx-theme' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here.', 'vbx-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'vbx_theme_widgets_init' );

/**
 * Enqueues scripts and styles.
 */
function vbx_theme_scripts() {
	wp_enqueue_style(
		'vbx-theme-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'vbx-theme-style',
		get_stylesheet_uri(),
		array(),
		VBX_THEME_VERSION
	);

	wp_enqueue_style(
		'vbx-theme-main',
		VBX_THEME_URI . '/assets/css/main.css',
		array( 'vbx-theme-style' ),
		VBX_THEME_VERSION
	);

	wp_enqueue_script(
		'vbx-theme-main',
		VBX_THEME_URI . '/assets/js/main.js',
		array(),
		VBX_THEME_VERSION,
		true
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'three',
			'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js',
			array(),
			'r128',
			true
		);

		wp_enqueue_script(
			'vbx-hero-camera',
			VBX_THEME_URI . '/assets/js/hero-camera.js',
			array( 'three' ),
			VBX_THEME_VERSION,
			true
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'vbx_theme_scripts' );

/**
 * Outputs brand favicons from the VBX asset package.
 */
function vbx_theme_site_icons() {
	$base = VBX_THEME_URI . '/assets/brand/favicon';
	$ver  = VBX_THEME_VERSION;
	?>
	<link rel="icon" href="<?php echo esc_url( $base . '/favicon.ico?v=' . $ver ); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $base . '/favicon-32x32.png?v=' . $ver ); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $base . '/favicon-16x16.png?v=' . $ver ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $base . '/apple-touch-icon.png?v=' . $ver ); ?>">
	<?php
}
add_action( 'wp_head', 'vbx_theme_site_icons', 2 );

/**
 * Fallback primary menu when none is assigned.
 */
function vbx_theme_fallback_menu() {
	$items = array(
		array(
			'label' => __( 'Trang chủ', 'vbx-theme' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'Giới thiệu', 'vbx-theme' ),
			'url'   => home_url( '/gioi-thieu/' ),
		),
		array(
			'label'    => __( 'Sản phẩm', 'vbx-theme' ),
			'url'      => home_url( '/san-pham/' ),
			'children' => array(
				array(
					'label' => __( 'VBX Dân Dụng', 'vbx-theme' ),
					'url'   => vbx_get_product_line_url( 'dan-dung' ),
				),
				array(
					'label' => __( 'VBX Doanh Nghiệp', 'vbx-theme' ),
					'url'   => vbx_get_product_line_url( 'doanh-nghiep' ),
				),
			),
		),
		array(
			'label' => __( 'Giải pháp', 'vbx-theme' ),
			'url'   => function_exists( 'vbx_get_solutions_archive_url' ) ? vbx_get_solutions_archive_url() : home_url( '/giai-phap/' ),
		),
		array(
			'label' => __( 'Dự án', 'vbx-theme' ),
			'url'   => get_post_type_archive_link( 'project' ) ? get_post_type_archive_link( 'project' ) : home_url( '/du-an/' ),
		),
		array(
			'label' => __( 'Tin tức', 'vbx-theme' ),
			'url'   => get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/tin-tuc/' ),
		),
		array(
			'label' => __( 'Liên hệ', 'vbx-theme' ),
			'url'   => home_url( '/lien-he/' ),
		),
	);

	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $item ) {
		$has_children = ! empty( $item['children'] );
		printf(
			'<li class="menu-item%s">',
			$has_children ? ' menu-item-has-children' : ''
		);
		printf( '<a href="%s">%s</a>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
		if ( $has_children ) {
			echo '<ul class="sub-menu">';
			foreach ( $item['children'] as $child ) {
				printf(
					'<li class="menu-item"><a href="%s">%s</a></li>',
					esc_url( $child['url'] ),
					esc_html( $child['label'] )
				);
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Fallback footer menu: Sản phẩm, Giải pháp, Dự án.
 */
function vbx_theme_fallback_footer_menu() {
	$items = array(
		array(
			'label' => __( 'Sản phẩm', 'vbx-theme' ),
			'url'   => home_url( '/san-pham/' ),
		),
		array(
			'label' => __( 'Giải pháp', 'vbx-theme' ),
			'url'   => function_exists( 'vbx_get_solutions_archive_url' ) ? vbx_get_solutions_archive_url() : home_url( '/giai-phap/' ),
		),
		array(
			'label' => __( 'Dự án', 'vbx-theme' ),
			'url'   => get_post_type_archive_link( 'project' ) ? get_post_type_archive_link( 'project' ) : home_url( '/du-an/' ),
		),
	);

	echo '<ul id="footer-menu" class="menu">';
	foreach ( $items as $item ) {
		printf(
			'<li class="menu-item"><a href="%s">%s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Default page templates by slug (SETUP.md).
 *
 * @return array<string, string>
 */
function vbx_theme_page_template_map() {
	return array(
		'lien-he'    => 'page-templates/template-contact.php',
		'gioi-thieu' => 'page-templates/template-about.php',
	);
}

/**
 * Orders solution archive by menu order.
 *
 * @param WP_Query $query Query.
 */
function vbx_theme_solution_archive_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'solution' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		$query->set( 'posts_per_page', 12 );
	}
}
add_action( 'pre_get_posts', 'vbx_theme_solution_archive_order' );

/**
 * Assigns theme page templates for known slugs when unset.
 */
function vbx_theme_sync_page_templates() {
	foreach ( vbx_theme_page_template_map() as $slug => $template ) {
		$page = get_page_by_path( $slug );
		if ( ! $page instanceof WP_Post ) {
			continue;
		}

		$current = get_page_template_slug( $page->ID );
		if ( $current === $template ) {
			continue;
		}

		// Only fill empty/default — do not override a manually chosen template.
		if ( '' === $current || 'default' === $current ) {
			update_post_meta( $page->ID, '_wp_page_template', $template );
		}
	}
}
add_action( 'init', 'vbx_theme_sync_page_templates', 20 );

/**
 * Ensures known pages render with their theme templates even before meta sync.
 *
 * @param string $template Current template path.
 * @return string
 */
function vbx_theme_force_page_templates( $template ) {
	if ( ! is_page() ) {
		return $template;
	}

	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$map  = vbx_theme_page_template_map();

	if ( ! isset( $map[ $slug ] ) ) {
		return $template;
	}

	$current = get_page_template_slug();
	if ( '' !== $current && 'default' !== $current && $current !== $map[ $slug ] ) {
		return $template;
	}

	$custom = locate_template( $map[ $slug ] );
	return $custom ? $custom : $template;
}
add_filter( 'template_include', 'vbx_theme_force_page_templates', 99 );
