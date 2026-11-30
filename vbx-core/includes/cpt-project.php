<?php
/**
 * Project custom post type.
 *
 * @package VBX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the project CPT.
 */
function vbx_core_register_project_cpt() {
	$labels = array(
		'name'               => __( 'Dự án', 'vbx-core' ),
		'singular_name'      => __( 'Dự án', 'vbx-core' ),
		'menu_name'          => __( 'Dự án', 'vbx-core' ),
		'name_admin_bar'     => __( 'Dự án', 'vbx-core' ),
		'add_new'            => __( 'Thêm mới', 'vbx-core' ),
		'add_new_item'       => __( 'Thêm dự án mới', 'vbx-core' ),
		'new_item'           => __( 'Dự án mới', 'vbx-core' ),
		'edit_item'          => __( 'Sửa dự án', 'vbx-core' ),
		'view_item'          => __( 'Xem dự án', 'vbx-core' ),
		'all_items'          => __( 'Tất cả dự án', 'vbx-core' ),
		'search_items'       => __( 'Tìm dự án', 'vbx-core' ),
		'not_found'          => __( 'Không tìm thấy dự án.', 'vbx-core' ),
		'not_found_in_trash' => __( 'Không có dự án trong thùng rác.', 'vbx-core' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'du-an' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
	);

	register_post_type( 'project', $args );
}
add_action( 'init', 'vbx_core_register_project_cpt' );
