<?php
/**
 * Product custom post type.
 *
 * @package VBX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the product CPT.
 */
function vbx_core_register_product_cpt() {
	$labels = array(
		'name'               => __( 'Sản phẩm', 'vbx-core' ),
		'singular_name'      => __( 'Sản phẩm', 'vbx-core' ),
		'menu_name'          => __( 'Sản phẩm', 'vbx-core' ),
		'name_admin_bar'     => __( 'Sản phẩm', 'vbx-core' ),
		'add_new'            => __( 'Thêm mới', 'vbx-core' ),
		'add_new_item'       => __( 'Thêm sản phẩm mới', 'vbx-core' ),
		'new_item'           => __( 'Sản phẩm mới', 'vbx-core' ),
		'edit_item'          => __( 'Sửa sản phẩm', 'vbx-core' ),
		'view_item'          => __( 'Xem sản phẩm', 'vbx-core' ),
		'all_items'          => __( 'Tất cả sản phẩm', 'vbx-core' ),
		'search_items'       => __( 'Tìm sản phẩm', 'vbx-core' ),
		'not_found'          => __( 'Không tìm thấy sản phẩm.', 'vbx-core' ),
		'not_found_in_trash' => __( 'Không có sản phẩm trong thùng rác.', 'vbx-core' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'san-pham' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 21,
		'menu_icon'          => 'dashicons-products',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
	);

	register_post_type( 'product', $args );
}
add_action( 'init', 'vbx_core_register_product_cpt' );
