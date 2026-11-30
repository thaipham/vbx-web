<?php
/**
 * Post meta registration and metaboxes.
 *
 * @package VBX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers post meta for REST and sanitization.
 */
function vbx_core_register_meta() {
	$project_fields = array(
		'vbx_client'   => __( 'Khách hàng', 'vbx-core' ),
		'vbx_location' => __( 'Địa điểm', 'vbx-core' ),
		'vbx_scale'    => __( 'Quy mô', 'vbx-core' ),
	);

	foreach ( $project_fields as $key => $label ) {
		register_post_meta(
			'project',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
		unset( $label );
	}

	$product_fields = array(
		'vbx_features'  => 'sanitize_textarea_field',
		'vbx_platforms' => 'sanitize_text_field',
		'vbx_cta_url'   => 'esc_url_raw',
	);

	foreach ( $product_fields as $key => $sanitize ) {
		register_post_meta(
			'product',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	$solution_text = array(
		'vbx_home_text'      => 'sanitize_text_field',
		'vbx_banner'         => 'sanitize_text_field',
		'vbx_problems_intro' => 'sanitize_textarea_field',
		'vbx_solution_title' => 'sanitize_text_field',
		'vbx_solution_lead'  => 'sanitize_text_field',
	);

	foreach ( $solution_text as $key => $sanitize ) {
		register_post_meta(
			'solution',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	$solution_json = array( 'vbx_problems', 'vbx_solution_features', 'vbx_faqs' );
	foreach ( $solution_json as $key ) {
		register_post_meta(
			'solution',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'vbx_core_sanitize_json_meta',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'vbx_core_register_meta' );

/**
 * Adds metaboxes.
 */
function vbx_core_add_metaboxes() {
	add_meta_box(
		'vbx_project_details',
		__( 'Chi tiết dự án', 'vbx-core' ),
		'vbx_core_render_project_metabox',
		'project',
		'normal',
		'high'
	);

	add_meta_box(
		'vbx_product_details',
		__( 'Chi tiết sản phẩm', 'vbx-core' ),
		'vbx_core_render_product_metabox',
		'product',
		'normal',
		'high'
	);

	add_meta_box(
		'vbx_solution_details',
		__( 'Chi tiết giải pháp', 'vbx-core' ),
		'vbx_core_render_solution_metabox',
		'solution',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'vbx_core_add_metaboxes' );

/**
 * Enqueues solution metabox assets.
 *
 * @param string $hook Current admin page.
 */
function vbx_core_enqueue_solution_metabox( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'solution' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_style(
		'vbx-core-solution-metabox',
		VBX_CORE_URL . 'assets/css/solution-metabox.css',
		array(),
		VBX_CORE_VERSION
	);
	wp_enqueue_script(
		'vbx-core-solution-metabox',
		VBX_CORE_URL . 'assets/js/solution-metabox.js',
		array(),
		VBX_CORE_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'vbx_core_enqueue_solution_metabox' );

/**
 * Sanitizes JSON meta payloads for solution repeaters.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function vbx_core_sanitize_json_meta( $value ) {
	if ( is_array( $value ) ) {
		$value = wp_json_encode( $value, JSON_UNESCAPED_UNICODE );
	}

	if ( ! is_string( $value ) ) {
		return '';
	}

	$decoded = json_decode( wp_unslash( $value ), true );
	if ( ! is_array( $decoded ) ) {
		return '';
	}

	return wp_json_encode( $decoded, JSON_UNESCAPED_UNICODE );
}

/**
 * Decodes a solution JSON meta field into an array.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @return array<int, array<string, string>>
 */
function vbx_core_get_solution_pairs( $post_id, $key ) {
	$raw = get_post_meta( $post_id, $key, true );
	if ( ! is_string( $raw ) || '' === $raw ) {
		return array();
	}

	$decoded = json_decode( $raw, true );
	return is_array( $decoded ) ? $decoded : array();
}

/**
 * Renders a title/text repeater field.
 *
 * @param string               $name   Field name prefix.
 * @param string               $label  Field label.
 * @param array<int, array>    $rows   Existing rows.
 * @param string               $key_a  First key.
 * @param string               $key_b  Second key.
 * @param string               $ph_a   Placeholder A.
 * @param string               $ph_b   Placeholder B.
 */
function vbx_core_render_repeater_field( $name, $label, $rows, $key_a, $key_b, $ph_a, $ph_b ) {
	?>
	<div class="vbx-repeater" data-vbx-repeater>
		<span class="vbx-repeater__label"><?php echo esc_html( $label ); ?></span>
		<div data-vbx-list>
			<?php
			if ( empty( $rows ) ) {
				$rows = array( array( $key_a => '', $key_b => '' ) );
			}
			foreach ( $rows as $row ) :
				?>
				<div class="vbx-repeater__row" data-vbx-row>
					<input type="text" name="<?php echo esc_attr( $name . '[' . $key_a . '][]' ); ?>" value="<?php echo esc_attr( isset( $row[ $key_a ] ) ? $row[ $key_a ] : '' ); ?>" placeholder="<?php echo esc_attr( $ph_a ); ?>">
					<textarea name="<?php echo esc_attr( $name . '[' . $key_b . '][]' ); ?>" rows="2" placeholder="<?php echo esc_attr( $ph_b ); ?>"><?php echo esc_textarea( isset( $row[ $key_b ] ) ? $row[ $key_b ] : '' ); ?></textarea>
					<button type="button" class="button" data-vbx-remove><?php esc_html_e( 'Xóa', 'vbx-core' ); ?></button>
				</div>
			<?php endforeach; ?>
		</div>
		<template>
			<div class="vbx-repeater__row" data-vbx-row>
				<input type="text" name="<?php echo esc_attr( $name . '[' . $key_a . '][]' ); ?>" value="" placeholder="<?php echo esc_attr( $ph_a ); ?>">
				<textarea name="<?php echo esc_attr( $name . '[' . $key_b . '][]' ); ?>" rows="2" placeholder="<?php echo esc_attr( $ph_b ); ?>"></textarea>
				<button type="button" class="button" data-vbx-remove><?php esc_html_e( 'Xóa', 'vbx-core' ); ?></button>
			</div>
		</template>
		<p class="vbx-repeater__actions">
			<button type="button" class="button" data-vbx-add><?php esc_html_e( 'Thêm mục', 'vbx-core' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * Builds sanitized pairs from posted repeater arrays.
 *
 * @param array  $posted Posted data.
 * @param string $key_a  First key.
 * @param string $key_b  Second key.
 * @return array<int, array<string, string>>
 */
function vbx_core_collect_repeater_pairs( $posted, $key_a, $key_b ) {
	$out = array();
	if ( ! is_array( $posted ) || empty( $posted[ $key_a ] ) || ! is_array( $posted[ $key_a ] ) ) {
		return $out;
	}

	$as = $posted[ $key_a ];
	$bs = isset( $posted[ $key_b ] ) && is_array( $posted[ $key_b ] ) ? $posted[ $key_b ] : array();

	foreach ( $as as $index => $a_raw ) {
		$a = sanitize_text_field( wp_unslash( (string) $a_raw ) );
		$b = isset( $bs[ $index ] ) ? sanitize_textarea_field( wp_unslash( (string) $bs[ $index ] ) ) : '';
		if ( '' === $a && '' === $b ) {
			continue;
		}
		$out[] = array(
			$key_a => $a,
			$key_b => $b,
		);
	}

	return $out;
}

/**
 * Renders project metabox.
 *
 * @param WP_Post $post Current post.
 */
function vbx_core_render_project_metabox( $post ) {
	wp_nonce_field( 'vbx_core_save_meta', 'vbx_core_meta_nonce' );

	$client   = get_post_meta( $post->ID, 'vbx_client', true );
	$location = get_post_meta( $post->ID, 'vbx_location', true );
	$scale    = get_post_meta( $post->ID, 'vbx_scale', true );
	?>
	<p>
		<label for="vbx_client"><strong><?php esc_html_e( 'Khách hàng', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_client" name="vbx_client" value="<?php echo esc_attr( $client ); ?>">
	</p>
	<p>
		<label for="vbx_location"><strong><?php esc_html_e( 'Địa điểm', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_location" name="vbx_location" value="<?php echo esc_attr( $location ); ?>">
	</p>
	<p>
		<label for="vbx_scale"><strong><?php esc_html_e( 'Quy mô', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_scale" name="vbx_scale" value="<?php echo esc_attr( $scale ); ?>" placeholder="<?php esc_attr_e( 'VD: 450 camera, 500 cửa', 'vbx-core' ); ?>">
	</p>
	<?php
}

/**
 * Renders product metabox.
 *
 * @param WP_Post $post Current post.
 */
function vbx_core_render_product_metabox( $post ) {
	wp_nonce_field( 'vbx_core_save_meta', 'vbx_core_meta_nonce' );

	$features  = get_post_meta( $post->ID, 'vbx_features', true );
	$platforms = get_post_meta( $post->ID, 'vbx_platforms', true );
	$cta_url   = get_post_meta( $post->ID, 'vbx_cta_url', true );
	?>
	<p>
		<label for="vbx_features"><strong><?php esc_html_e( 'Tính năng nổi bật (mỗi dòng một mục)', 'vbx-core' ); ?></strong></label><br>
		<textarea class="widefat" rows="6" id="vbx_features" name="vbx_features"><?php echo esc_textarea( $features ); ?></textarea>
	</p>
	<p>
		<label for="vbx_platforms"><strong><?php esc_html_e( 'Nền tảng', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_platforms" name="vbx_platforms" value="<?php echo esc_attr( $platforms ); ?>" placeholder="<?php esc_attr_e( 'VD: iOS, Android, Web', 'vbx-core' ); ?>">
	</p>
	<p>
		<label for="vbx_cta_url"><strong><?php esc_html_e( 'URL nút CTA', 'vbx-core' ); ?></strong></label><br>
		<input type="url" class="widefat" id="vbx_cta_url" name="vbx_cta_url" value="<?php echo esc_url( $cta_url ); ?>">
	</p>
	<?php
}

/**
 * Saves metabox fields.
 *
 * @param int $post_id Post ID.
 */
function vbx_core_save_meta( $post_id ) {
	if ( ! isset( $_POST['vbx_core_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vbx_core_meta_nonce'] ) ), 'vbx_core_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );

	if ( 'project' === $post_type ) {
		$fields = array( 'vbx_client', 'vbx_location', 'vbx_scale' );
		foreach ( $fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
			}
		}
	}

	if ( 'product' === $post_type ) {
		if ( isset( $_POST['vbx_features'] ) ) {
			update_post_meta( $post_id, 'vbx_features', sanitize_textarea_field( wp_unslash( $_POST['vbx_features'] ) ) );
		}
		if ( isset( $_POST['vbx_platforms'] ) ) {
			update_post_meta( $post_id, 'vbx_platforms', sanitize_text_field( wp_unslash( $_POST['vbx_platforms'] ) ) );
		}
		if ( isset( $_POST['vbx_cta_url'] ) ) {
			update_post_meta( $post_id, 'vbx_cta_url', esc_url_raw( wp_unslash( $_POST['vbx_cta_url'] ) ) );
		}
	}

	if ( 'solution' === $post_type ) {
		$text_fields = array(
			'vbx_home_text'      => 'sanitize_text_field',
			'vbx_banner'         => 'sanitize_text_field',
			'vbx_problems_intro' => 'sanitize_textarea_field',
			'vbx_solution_title' => 'sanitize_text_field',
			'vbx_solution_lead'  => 'sanitize_text_field',
		);

		foreach ( $text_fields as $field => $sanitize ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $field, call_user_func( $sanitize, wp_unslash( $_POST[ $field ] ) ) );
			}
		}

		$problems = isset( $_POST['vbx_problems'] ) ? vbx_core_collect_repeater_pairs( wp_unslash( $_POST['vbx_problems'] ), 'title', 'text' ) : array();
		$features = isset( $_POST['vbx_solution_features'] ) ? vbx_core_collect_repeater_pairs( wp_unslash( $_POST['vbx_solution_features'] ), 'title', 'text' ) : array();
		$faqs     = isset( $_POST['vbx_faqs'] ) ? vbx_core_collect_repeater_pairs( wp_unslash( $_POST['vbx_faqs'] ), 'q', 'a' ) : array();

		update_post_meta( $post_id, 'vbx_problems', wp_json_encode( $problems, JSON_UNESCAPED_UNICODE ) );
		update_post_meta( $post_id, 'vbx_solution_features', wp_json_encode( $features, JSON_UNESCAPED_UNICODE ) );
		update_post_meta( $post_id, 'vbx_faqs', wp_json_encode( $faqs, JSON_UNESCAPED_UNICODE ) );
	}
}
add_action( 'save_post', 'vbx_core_save_meta' );

/**
 * Renders solution metabox.
 *
 * @param WP_Post $post Current post.
 */
function vbx_core_render_solution_metabox( $post ) {
	wp_nonce_field( 'vbx_core_save_meta', 'vbx_core_meta_nonce' );

	$home_text      = get_post_meta( $post->ID, 'vbx_home_text', true );
	$banner         = get_post_meta( $post->ID, 'vbx_banner', true );
	$problems_intro = get_post_meta( $post->ID, 'vbx_problems_intro', true );
	$solution_title = get_post_meta( $post->ID, 'vbx_solution_title', true );
	$solution_lead  = get_post_meta( $post->ID, 'vbx_solution_lead', true );
	$problems       = vbx_core_get_solution_pairs( $post->ID, 'vbx_problems' );
	$features       = vbx_core_get_solution_pairs( $post->ID, 'vbx_solution_features' );
	$faqs           = vbx_core_get_solution_pairs( $post->ID, 'vbx_faqs' );
	?>
	<p class="description"><?php esc_html_e( 'Tiêu đề, Excerpt, nội dung giới thiệu dùng các ô tiêu chuẩn bên trên. Ảnh đại diện (Featured Image) dùng một lần trên hero trang chi tiết (và card danh sách). Các trường dưới đây bổ sung cấu trúc trang.', 'vbx-core' ); ?></p>

	<div class="vbx-field">
		<label for="vbx_home_text"><strong><?php esc_html_e( 'Teaser trang chủ', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_home_text" name="vbx_home_text" value="<?php echo esc_attr( $home_text ); ?>">
	</div>
	<div class="vbx-field">
		<label for="vbx_banner"><strong><?php esc_html_e( 'Mô tả banner', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_banner" name="vbx_banner" value="<?php echo esc_attr( $banner ); ?>">
	</div>
	<div class="vbx-field">
		<label for="vbx_problems_intro"><strong><?php esc_html_e( 'Mở đầu phần vấn đề', 'vbx-core' ); ?></strong></label><br>
		<textarea class="widefat" rows="3" id="vbx_problems_intro" name="vbx_problems_intro"><?php echo esc_textarea( $problems_intro ); ?></textarea>
	</div>
	<div class="vbx-field">
		<label for="vbx_solution_title"><strong><?php esc_html_e( 'Tiêu đề khối giải pháp', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_solution_title" name="vbx_solution_title" value="<?php echo esc_attr( $solution_title ); ?>">
	</div>
	<div class="vbx-field">
		<label for="vbx_solution_lead"><strong><?php esc_html_e( 'Lead khối giải pháp', 'vbx-core' ); ?></strong></label><br>
		<input type="text" class="widefat" id="vbx_solution_lead" name="vbx_solution_lead" value="<?php echo esc_attr( $solution_lead ); ?>">
	</div>

	<?php
	vbx_core_render_repeater_field(
		'vbx_problems',
		__( 'Vấn đề thường gặp', 'vbx-core' ),
		$problems,
		'title',
		'text',
		__( 'Tiêu đề vấn đề', 'vbx-core' ),
		__( 'Mô tả', 'vbx-core' )
	);
	vbx_core_render_repeater_field(
		'vbx_solution_features',
		__( 'Tính năng / điểm giải pháp', 'vbx-core' ),
		$features,
		'title',
		'text',
		__( 'Tiêu đề', 'vbx-core' ),
		__( 'Mô tả', 'vbx-core' )
	);
	vbx_core_render_repeater_field(
		'vbx_faqs',
		__( 'Câu hỏi thường gặp', 'vbx-core' ),
		$faqs,
		'q',
		'a',
		__( 'Câu hỏi', 'vbx-core' ),
		__( 'Trả lời', 'vbx-core' )
	);
}
