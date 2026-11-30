<?php
/**
 * Solution helpers — content comes from the `solution` CPT (Admin CRUD).
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns published solutions ordered for front-end display.
 *
 * @param int $limit Max posts. -1 for all.
 * @return WP_Post[]
 */
function vbx_get_solution_posts( $limit = -1 ) {
	return get_posts(
		array(
			'post_type'      => 'solution',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Builds a normalized solution array from a post.
 *
 * @param WP_Post|int $post Post object or ID.
 * @return array<string, mixed>|null
 */
function vbx_get_solution_data( $post ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post || 'solution' !== $post->post_type ) {
		return null;
	}

	$pairs = static function ( $key ) use ( $post ) {
		if ( function_exists( 'vbx_core_get_solution_pairs' ) ) {
			return vbx_core_get_solution_pairs( $post->ID, $key );
		}
		$raw = get_post_meta( $post->ID, $key, true );
		if ( ! is_string( $raw ) || '' === $raw ) {
			return array();
		}
		$decoded = json_decode( $raw, true );
		return is_array( $decoded ) ? $decoded : array();
	};

	$home_text = get_post_meta( $post->ID, 'vbx_home_text', true );
	if ( ! is_string( $home_text ) || '' === $home_text ) {
		$home_text = $post->post_excerpt;
	}

	$thumbnail_id = (int) get_post_thumbnail_id( $post );

	return array(
		'id'             => $post->ID,
		'slug'           => $post->post_name,
		'title'          => get_the_title( $post ),
		'short'          => $post->post_excerpt,
		'home_text'      => $home_text,
		'banner'         => (string) get_post_meta( $post->ID, 'vbx_banner', true ),
		'problems_intro' => (string) get_post_meta( $post->ID, 'vbx_problems_intro', true ),
		'solution_title' => (string) get_post_meta( $post->ID, 'vbx_solution_title', true ),
		'solution_lead'  => (string) get_post_meta( $post->ID, 'vbx_solution_lead', true ),
		'solution_intro' => $post->post_content,
		'problems'       => $pairs( 'vbx_problems' ),
		'features'       => $pairs( 'vbx_solution_features' ),
		'faqs'           => $pairs( 'vbx_faqs' ),
		'url'            => get_permalink( $post ),
		'thumbnail_id'   => $thumbnail_id,
		'has_image'      => $thumbnail_id > 0,
	);
}

/**
 * Returns solution data arrays for listings.
 *
 * @param int $limit Max posts.
 * @return array<int, array<string, mixed>>
 */
function vbx_get_solutions( $limit = -1 ) {
	$out = array();
	foreach ( vbx_get_solution_posts( $limit ) as $post ) {
		$data = vbx_get_solution_data( $post );
		if ( $data ) {
			$out[] = $data;
		}
	}
	return $out;
}

/**
 * Archive URL for solutions.
 *
 * @return string
 */
function vbx_get_solutions_archive_url() {
	$link = get_post_type_archive_link( 'solution' );
	return $link ? $link : home_url( '/giai-phap/' );
}
