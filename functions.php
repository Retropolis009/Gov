<?php
/**
 * tmcgulberg theme — based on _s (Underscores) + TownPress v1.0.3 library.
 *
 * All assets in tmc-assets/ and js/ are copied from the live
 * tmcgulberg.com theme bundle (GPL).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TMC_VERSION', '1.0.0' );
define( 'TMC_DIR', get_template_directory() );

require_once TMC_DIR . '/inc/helpers.php';
require_once TMC_DIR . '/inc/meta.php';
require_once TMC_DIR . '/inc/complaints.php';
require_once TMC_DIR . '/inc/seed.php';

/**
 * Theme setup.
 */
function tmc_setup() {
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'post', 'trackbacks' );
}
add_action( 'after_setup_theme', 'tmc_setup' );

/**
 * Rename the built-in Posts type to "Updates" (as on the live site) and
 * disable its archive — /gulberg360/ is the archive page.
 */
function tmc_rename_posts() {
	global $wp_post_types;

	if ( isset( $wp_post_types['post'] ) ) {
		$p              = $wp_post_types['post'];
		$p->label       = __( 'Updates', 'tmcgulberg' );
		$p->labels->name                = __( 'Updates', 'tmcgulberg' );
		$p->labels->singular_name       = __( 'Update', 'tmcgulberg' );
		$p->labels->menu_name           = __( 'Updates', 'tmcgulberg' );
		$p->labels->name_admin_bar      = __( 'Update', 'tmcgulberg' );
		$p->labels->add_new             = __( 'Add New', 'tmcgulberg' );
		$p->labels->add_new_item        = __( 'Add New Update', 'tmcgulberg' );
		$p->labels->edit_item           = __( 'Edit Update', 'tmcgulberg' );
		$p->labels->all_items           = __( 'All Updates', 'tmcgulberg' );
		$p->labels->search_items        = __( 'Search Updates', 'tmcgulberg' );
		$p->labels->not_found           = __( 'No updates found.', 'tmcgulberg' );
		$p->labels->not_found_in_trash  = __( 'No updates found in Trash.', 'tmcgulberg' );
		$p->has_archive = false;
	}
}
add_action( 'init', 'tmc_rename_posts', 20 );

/**
 * Styles — exactly the three stylesheets the live site loads, plus the RTL
 * companion and small reconstruction additions.
 */
function tmc_styles() {
	// _s base (theme header stylesheet).
	wp_enqueue_style( 'tmc-style', get_stylesheet_uri(), array(), TMC_VERSION );
	wp_style_add_data( 'tmc-style', 'rtl', 'replace' );

	// TownPress framework (includes Bootstrap 3 grid, Font Awesome, components).
	wp_enqueue_style(
		'tmc-townpress',
		get_theme_file_uri( '/tmc-assets/library/css/style.css' ),
		array( 'tmc-style' ),
		TMC_VERSION
	);

	// Red skin — with the site's dark-green #page-header override.
	wp_enqueue_style(
		'tmc-skin',
		get_theme_file_uri( '/tmc-assets/library/css/skin/red.css' ),
		array( 'tmc-townpress' ),
		TMC_VERSION
	);

	// The site's custom.css (live copy).
	wp_enqueue_style(
		'tmc-custom',
		get_theme_file_uri( '/tmc-assets/library/css/custom.css' ),
		array( 'tmc-skin' ),
		'7.1.2'
	);

	// Reconstruction additions (blank media, Urdu font, section glue).
	wp_enqueue_style(
		'tmc-clone',
		get_theme_file_uri( '/tmc-assets/library/css/tmc-clone.css' ),
		array( 'tmc-custom' ),
		TMC_VERSION
	);

	// Urdu Nastaliq webfont.
	wp_enqueue_style(
		'tmc-urdu',
		'https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400..700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'tmc_styles' );

/**
 * Scripts — same stack as the live site: jQuery, TownPress library scripts,
 * navigation.js, magnific-popup (lightbox used by theme.js) and theme.js.
 */
function tmc_scripts() {
	wp_enqueue_script( 'jquery' );

	wp_enqueue_script(
		'tmc-scripts',
		get_theme_file_uri( '/tmc-assets/library/js/scripts.js' ),
		array( 'jquery' ),
		TMC_VERSION,
		true
	);

	wp_enqueue_script(
		'tmc-navigation',
		get_theme_file_uri( '/js/navigation.js' ),
		array( 'jquery' ),
		TMC_VERSION,
		true
	);

	wp_enqueue_script(
		'tmc-magnific',
		get_theme_file_uri( '/tmc-assets/library/js/magnific-popup.min.js' ),
		array( 'jquery' ),
		'1.1.0',
		true
	);

	wp_enqueue_script(
		'tmc-theme',
		get_theme_file_uri( '/js/theme.js' ),
		array( 'jquery', 'tmc-magnific' ),
		TMC_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tmc_scripts' );

/**
 * Process the public complaint form before any output.
 */
function tmc_complaint_form_handler() {
	if ( ! isset( $_POST['tmc_submit'] ) ) {
		return;
	}

	$result = tmc_submit_complaint( $_POST, $_FILES );

	if ( $result['ok'] ) {
		wp_safe_redirect( add_query_arg(
			array(
				'tmc_done' => '1',
				'ticket'   => $result['ticket'],
			),
			home_url( '/complaint/' )
		) . '#gc-new' );
		exit;
	}

	$args = array( 'tmc_err' => '1' );
	foreach ( array_keys( $result['errors'] ) as $key ) {
		$args[ 'e_' . $key ] = '1';
	}
	wp_safe_redirect( add_query_arg( $args, home_url( '/complaint/' ) ) . '#gc-new' );
	exit;
}
add_action( 'template_redirect', 'tmc_complaint_form_handler' );

/**
 * Body classes for the TownPress layout.
 */
function tmc_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'm-has-page-header';
	}
	return $classes;
}
add_filter( 'body_class', 'tmc_body_classes' );

/**
 * Dashboard widget — totals for updates and complaints.
 */
function tmc_dashboard_widgets() {
	wp_add_dashboard_widget(
		'tmc_dashboard',
		__( 'TMC Gulberg Overview', 'tmcgulberg' ),
		'tmc_dashboard_widget_render'
	);
}
add_action( 'wp_dashboard_setup', 'tmc_dashboard_widgets' );

function tmc_dashboard_widget_render() {
	$posts   = wp_count_posts( 'post' );
	$complaints = wp_count_posts( 'complaint' );

	echo '<ul style="list-style:none;margin:0">';
	printf( '<li><strong>%s</strong>: %d</li>', esc_html__( 'Updates published', 'tmcgulberg' ), (int) $posts->publish );
	printf( '<li><strong>%s</strong>: %d</li>', esc_html__( 'Drafts', 'tmcgulberg' ), (int) $posts->draft );

	if ( $complaints ) {
		foreach ( Complaint::STATUSES as $status => $label ) {
			printf( '<li><strong>%s</strong>: %d</li>', esc_html( $label ), isset( $complaints->{$status} ) ? (int) $complaints->{$status} : 0 );
		}
	}
	echo '</ul>';
}
