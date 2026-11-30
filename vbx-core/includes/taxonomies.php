<?php
/**
 * Taxonomies for VBX Core.
 *
 * @package VBX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers product_line taxonomy.
 */
function vbx_core_register_taxonomies() {
	$labels = array(
		'name'          => __( 'Dòng sản phẩm', 'vbx-core' ),
		'singular_name' => __( 'Dòng sản phẩm', 'vbx-core' ),
		'search_items'  => __( 'Tìm dòng sản phẩm', 'vbx-core' ),
		'all_items'     => __( 'Tất cả dòng sản phẩm', 'vbx-core' ),
		'edit_item'     => __( 'Sửa dòng sản phẩm', 'vbx-core' ),
		'update_item'   => __( 'Cập nhật dòng sản phẩm', 'vbx-core' ),
		'add_new_item'  => __( 'Thêm dòng sản phẩm', 'vbx-core' ),
		'new_item_name' => __( 'Tên dòng sản phẩm mới', 'vbx-core' ),
		'menu_name'     => __( 'Dòng sản phẩm', 'vbx-core' ),
	);

	register_taxonomy(
		'product_line',
		array( 'product' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'dong-san-pham' ),
		)
	);
}
add_action( 'init', 'vbx_core_register_taxonomies' );

/**
 * Seeds default product line terms.
 */
function vbx_core_seed_product_lines() {
	$terms = array(
		'dan-dung'      => 'VBX Dân Dụng',
		'doanh-nghiep'  => 'VBX Doanh Nghiệp',
	);

	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'product_line' ) ) {
			wp_insert_term(
				$name,
				'product_line',
				array( 'slug' => $slug )
			);
		}
	}
}
