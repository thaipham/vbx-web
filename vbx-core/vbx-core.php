<?php
/**
 * Plugin Name: VBX Core
 * Plugin URI: https://github.com/thaipham/vbx-web
 * Description: Custom post types, taxonomies, and meta for VBX Technology website.
 * Version: 1.1.0
 * Author: VBX Technology
 * Text Domain: vbx-core
 * Requires at least: 6.0
 * Requires PHP: 7.4
 *
 * @package VBX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VBX_CORE_VERSION', '1.1.0' );
define( 'VBX_CORE_FILE', __FILE__ );
define( 'VBX_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'VBX_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once VBX_CORE_PATH . 'includes/cpt-project.php';
require_once VBX_CORE_PATH . 'includes/cpt-product.php';
require_once VBX_CORE_PATH . 'includes/cpt-solution.php';
require_once VBX_CORE_PATH . 'includes/taxonomies.php';
require_once VBX_CORE_PATH . 'includes/meta.php';

/**
 * Runs on plugin activation.
 */
function vbx_core_activate() {
	vbx_core_register_project_cpt();
	vbx_core_register_product_cpt();
	vbx_core_register_solution_cpt();
	vbx_core_register_taxonomies();
	vbx_core_seed_product_lines();
	delete_option( 'vbx_core_solutions_seeded' );
	vbx_core_maybe_seed_solutions();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'vbx_core_activate' );

/**
 * Runs on plugin deactivation.
 */
function vbx_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'vbx_core_deactivate' );
