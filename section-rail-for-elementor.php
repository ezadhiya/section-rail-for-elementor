<?php
/**
 * Plugin Name:       Section Rail for Elementor
 * Plugin URI:        https://github.com/ezadhiya/section-rail-for-elementor
 * Description:       A slim, fixed section navigation rail for one-page Elementor sites. Highlights the section in view, adapts to dark sections, and supports multilingual labels (works with Language Switch for Elementor).
 * Version:           1.0.2
 * Author:            Ezadhiya
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       srfe
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Elementor requires at least: 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SRFE_VERSION', '1.0.2' );
define( 'SRFE_PATH', plugin_dir_path( __FILE__ ) );
define( 'SRFE_URL', plugin_dir_url( __FILE__ ) );
define( 'SRFE_MIN_ELEMENTOR', '3.5.0' );

add_action( 'plugins_loaded', 'srfe_init' );

/**
 * Boot the plugin only when Elementor is active and recent enough.
 */
function srfe_init() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'srfe_notice_missing_elementor' );
		return;
	}
	if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, SRFE_MIN_ELEMENTOR, '<' ) ) {
		add_action( 'admin_notices', 'srfe_notice_old_elementor' );
		return;
	}

	add_action( 'elementor/frontend/after_register_scripts', 'srfe_register_scripts' );
	add_action( 'elementor/frontend/after_register_styles', 'srfe_register_styles' );
	add_action( 'elementor/widgets/register', 'srfe_register_widget' );
}

function srfe_register_scripts() {
	wp_register_script( 'srfe-section-rail', SRFE_URL . 'assets/js/section-rail.js', array( 'jquery' ), SRFE_VERSION, true );
}

function srfe_register_styles() {
	wp_register_style( 'srfe-section-rail', SRFE_URL . 'assets/css/section-rail.css', array(), SRFE_VERSION );
}

/**
 * @param \Elementor\Widgets_Manager $widgets_manager
 */
function srfe_register_widget( $widgets_manager ) {
	require_once SRFE_PATH . 'includes/class-section-rail-widget.php';
	$widgets_manager->register( new \SRFE\Section_Rail_Widget() );
}

function srfe_notice_missing_elementor() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>'
		. esc_html__( 'Section Rail for Elementor requires Elementor to be installed and active.', 'srfe' )
		. '</p></div>';
}

function srfe_notice_old_elementor() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>'
		/* translators: %s: minimum Elementor version */
		. esc_html( sprintf( __( 'Section Rail for Elementor requires Elementor version %s or newer.', 'srfe' ), SRFE_MIN_ELEMENTOR ) )
		. '</p></div>';
}
