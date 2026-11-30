<?php
/**
 * Custom template tags.
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand asset variants extracted from VBX Web Portal Asset Package.
 *
 * @return string[] Map of variant => relative path under assets/brand/.
 */
function vbx_brand_assets() {
	return array(
		'light' => 'logo-header-light.png',
		'dark'  => 'logo-header-dark.png',
		'mark'  => 'logo-mark.png',
	);
}

/**
 * Returns URI for a brand logo asset.
 *
 * @param string $variant light|dark|mark.
 * @return string
 */
function vbx_get_brand_logo_uri( $variant = 'light' ) {
	$assets = vbx_brand_assets();
	$file   = isset( $assets[ $variant ] ) ? $assets[ $variant ] : $assets['light'];
	return VBX_THEME_URI . '/assets/brand/' . $file;
}

/**
 * Prints the theme logo (Customizer logo wins; otherwise brand pack).
 * On dark shells, wrap in a glass pill badge for contrast against navy backgrounds.
 *
 * @param string $variant light|dark|mark.
 * @param array  $args {
 *     Optional.
 *     @type string $class   Extra CSS class.
 *     @type int    $width   Image width attribute.
 *     @type string $loading loading attribute.
 *     @type bool   $badge   Wrap in glass pill (default true for dark/header/footer).
 * }
 */
function vbx_the_logo( $variant = 'light', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'   => '',
			'width'   => 0,
			'loading' => 'eager',
			'badge'   => true,
		)
	);

	$home = home_url( '/' );
	$name = get_bloginfo( 'name', 'display' );
	if ( ! $name ) {
		$name = 'VBX';
	}

	$classes = trim( 'site-logo site-logo--' . sanitize_html_class( $variant ) . ' ' . $args['class'] );
	if ( $args['badge'] ) {
		$classes .= ' site-logo--badge';
	}

	echo '<a class="' . esc_attr( $classes ) . '" href="' . esc_url( $home ) . '" rel="home">';

	if ( $args['badge'] ) {
		echo '<span class="site-logo__badge">';
	}

	if ( 'light' === $variant && has_custom_logo() ) {
		$custom_id = get_theme_mod( 'custom_logo' );
		echo wp_get_attachment_image(
			$custom_id,
			'full',
			false,
			array(
				'class'    => 'site-logo__img custom-logo',
				'alt'      => $name,
				'loading'  => $args['loading'],
				'decoding' => 'async',
			)
		);
	} else {
		$uri   = vbx_get_brand_logo_uri( $variant );
		$width = absint( $args['width'] );
		printf(
			'<img class="site-logo__img" src="%1$s" alt="%2$s"%3$s loading="%4$s" decoding="async" />',
			esc_url( $uri ),
			esc_attr( $name ),
			$width ? ' width="' . $width . '"' : '',
			esc_attr( $args['loading'] )
		);
	}

	if ( $args['badge'] ) {
		echo '</span>';
	}

	echo '</a>';
}

/**
 * Prints phone link.
 */
function vbx_the_phone() {
	$phone = vbx_get_option( 'vbx_phone', '+84 903251199' );
	$tel   = preg_replace( '/[^\d+]/', '', $phone );
	printf(
		'<a href="tel:%1$s">%2$s</a>',
		esc_attr( $tel ),
		esc_html( $phone )
	);
}

/**
 * Prints email link.
 */
function vbx_the_email() {
	$email = vbx_get_option( 'vbx_email', 'managervbx@vbxtech.vn' );
	printf(
		'<a href="mailto:%1$s">%1$s</a>',
		esc_attr( $email )
	);
}

/**
 * Returns product line archive URL by slug.
 *
 * @param string $slug Term slug.
 * @return string
 */
function vbx_get_product_line_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_line' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		return is_wp_error( $link ) ? home_url( '/san-pham/' ) : $link;
	}
	return home_url( '/san-pham/' );
}

/**
 * Splits features meta into array of lines.
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function vbx_get_product_features( $post_id = 0 ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$features = get_post_meta( $post_id, 'vbx_features', true );
	if ( ! $features ) {
		return array();
	}
	$lines = preg_split( '/\r\n|\r|\n/', $features );
	return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/**
 * Resolves an icon slug for solution cards from explicit meta or title keywords.
 *
 * @param string $title   Card title.
 * @param int    $index   Fallback index.
 * @param string $context problem|feature|why.
 * @param string $explicit Explicit icon slug.
 * @return string
 */
function vbx_resolve_solution_icon( $title, $index = 0, $context = 'feature', $explicit = '' ) {
	$explicit = sanitize_key( $explicit );
	if ( $explicit ) {
		return $explicit;
	}

	$hay = function_exists( 'mb_strtolower' ) ? mb_strtolower( $title ) : strtolower( $title );

	$map = array(
		'hình ảnh kém'     => 'image-off',
		'hinh anh kem'     => 'image-off',
		'môi trường'       => 'cloud',
		'moi truong'       => 'cloud',
		'dữ liệu rải'      => 'scatter',
		'du lieu rai'      => 'scatter',
		'xem lại'          => 'rewind',
		'xem lai'          => 'rewind',
		'người lạ'         => 'user-x',
		'nguoi la'         => 'user-x',
		'lịch sử'          => 'history',
		'lich su'          => 'history',
		'nhân lực'         => 'users',
		'nhan luc'         => 'users',
		'phân tán'         => 'buildings',
		'phan tan'         => 'buildings',
		'phần mềm rời'     => 'apps',
		'phan mem roi'     => 'apps',
		'cái nhìn'         => 'eye',
		'cai nhin'         => 'eye',
		'tìm video'        => 'search',
		'tim video'        => 'search',
		'mở rộng'          => 'expand',
		'mo rong'          => 'expand',
		'bảo mật'          => 'shield',
		'bao mat'          => 'shield',
		'phân quyền'       => 'key',
		'phan quyen'       => 'key',
		'thời gian'        => 'clock',
		'thoi gian'        => 'clock',
		'báo cáo'          => 'file',
		'bao cao'          => 'file',
		'trực quan'        => 'monitor',
		'truc quan'        => 'monitor',
		'an ninh'          => 'shield-check',
		'lưu trữ'          => 'database',
		'luu tru'          => 'database',
		'công nghệ'        => 'cpu',
		'cong nghe'        => 'cpu',
		'tập trung'        => 'network',
		'tap trung'        => 'network',
		'tìm kiếm'         => 'playback',
		'tim kiem'         => 'playback',
		'phân tích'        => 'spark',
		'phan tich'        => 'spark',
		'tư vấn'           => 'compass',
		'tu van'           => 'compass',
		'thiết bị'         => 'chip',
		'thiet bi'         => 'chip',
		'triển khai'       => 'wrench',
		'trien khai'       => 'wrench',
		'tích hợp'         => 'layers',
		'tich hop'         => 'layers',
		'nghiệm thu'       => 'check',
		'nghiem thu'       => 'check',
		'bảo hành'         => 'headset',
		'bao hanh'         => 'headset',
	);

	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $hay, $needle ) ) {
			return $icon;
		}
	}

	$defaults = array(
		'problem' => array( 'alert', 'cloud', 'scatter', 'rewind' ),
		'feature' => array( 'shield', 'monitor', 'database', 'spark' ),
	);
	$list = isset( $defaults[ $context ] ) ? $defaults[ $context ] : $defaults['feature'];
	return $list[ $index % count( $list ) ];
}

/**
 * Prints an inline SVG icon for solution info cards.
 *
 * @param string $slug Icon slug.
 */
function vbx_the_solution_icon( $slug ) {
	$slug = sanitize_key( $slug );
	$icons = array(
		'image-off'    => '<path d="M4 7h11l5 5v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z"/><path d="m2 2 20 20"/><circle cx="9" cy="11" r="1.5"/><path d="M6 18l3.5-3.5L14 18"/>',
		'cloud'        => '<path d="M7 18h10a4 4 0 0 0 .4-8 6 6 0 0 0-11.5-1.5A3.5 3.5 0 0 0 7 18Z"/>',
		'scatter'      => '<circle cx="6" cy="7" r="2"/><circle cx="17" cy="6" r="2"/><circle cx="8" cy="17" r="2"/><circle cx="18" cy="15" r="2"/><path d="M8 9l7-1M9 15l7-1"/>',
		'rewind'       => '<path d="M11 7 5 12l6 5V7Z"/><path d="M19 7l-6 5 6 5V7Z"/>',
		'user-x'       => '<circle cx="9" cy="8" r="3.5"/><path d="M3.5 19a5.5 5.5 0 0 1 9.4-3.8"/><path d="m16 14 5 5M21 14l-5 5"/>',
		'history'      => '<path d="M4 12a8 8 0 1 0 2.3-5.6"/><path d="M4 5v4h4"/><path d="M12 8v5l3 2"/>',
		'users'        => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/><path d="M15 19a4.5 4.5 0 0 1 5.5-4.4"/>',
		'buildings'    => '<path d="M4 20V7l7-3v16"/><path d="M11 20V9l9 3v8"/><path d="M7 10h.01M7 13h.01M15 13h.01M15 16h.01"/>',
		'apps'         => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'eye'          => '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>',
		'search'       => '<circle cx="11" cy="11" r="6"/><path d="m20 20-3.5-3.5"/>',
		'expand'       => '<path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7"/>',
		'shield'       => '<path d="M12 3 4.5 6v5c0 5 3.2 8.5 7.5 10 4.3-1.5 7.5-5 7.5-10V6L12 3Z"/>',
		'shield-check' => '<path d="M12 3 4.5 6v5c0 5 3.2 8.5 7.5 10 4.3-1.5 7.5-5 7.5-10V6L12 3Z"/><path d="m9 12 2 2 4-4"/>',
		'key'          => '<circle cx="8" cy="14" r="4"/><path d="M11 11.5 20 3l2 2-2 2 2 2-2.5 1.5"/>',
		'clock'        => '<circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/>',
		'file'         => '<path d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
		'monitor'      => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
		'database'     => '<ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6"/><path d="M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/>',
		'cpu'          => '<rect x="7" y="7" width="10" height="10" rx="1.5"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M1 9h3M1 15h3M20 9h3M20 15h3"/>',
		'network'      => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="18" r="2.5"/><circle cx="19" cy="18" r="2.5"/><path d="M12 7.5v3.5M10.5 12H5.8M13.5 12h4.7M12 11l-5.5 5M12 11l5.5 5"/>',
		'playback'     => '<circle cx="12" cy="12" r="8"/><path d="M10 9.5v5l4.5-2.5L10 9.5Z"/>',
		'spark'        => '<path d="M12 3v4M12 17v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M3 12h4M17 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8"/><circle cx="12" cy="12" r="2.5"/>',
		'compass'      => '<circle cx="12" cy="12" r="8"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/>',
		'chip'         => '<rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v2M15 2v2M9 20v2M15 20v2M2 9h2M2 15h2M20 9h2M20 15h2"/>',
		'wrench'       => '<path d="M14.5 6.5a4 4 0 0 0-5.6 5.6L4 17v3h3l4.9-4.9a4 4 0 0 0 5.6-5.6l-2.5 2.5-2.5-2.5 2.5-2.5Z"/>',
		'layers'       => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/>',
		'sliders'      => '<path d="M21 4H14M10 4H3M21 12H12M8 12H3M21 20H16M12 20H3"/><path d="M14 2v4M8 10v4M16 18v4"/>',
		'check'        => '<circle cx="12" cy="12" r="8"/><path d="m8.5 12.5 2.5 2.5 5-5"/>',
		'headset'      => '<path d="M4 13v-1a8 8 0 0 1 16 0v1"/><path d="M4 13v4a2 2 0 0 0 2 2h1v-6H6a2 2 0 0 0-2 2Z"/><path d="M20 13v4a2 2 0 0 1-2 2h-1v-6h1a2 2 0 0 1 2 2Z"/><path d="M14 21h-2a2 2 0 0 1-2-2"/>',
		'alert'        => '<path d="M12 4 3 19h18L12 4Z"/><path d="M12 10v4M12 16.5h.01"/>',
	);

	$path = isset( $icons[ $slug ] ) ? $icons[ $slug ] : $icons['shield'];

	printf(
		'<span class="info-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">%s</svg></span>',
		$path // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG path fragments.
	);
}
