<?php
/**
 * Sync structured page config from MCP-writable HTML blocks → post meta.
 *
 * Block MCP cannot write post meta / theme options directly. Agents write a
 * `core/html` block whose content is a JSON object:
 *   - about: intro_title / pillars / …
 *   - home:  hero_badge / hero_headline_1 / …
 *   - site:  brand_short / solutions_faq / product_lines / … → option `vbx_site_copy`
 *
 * Optionally wrapped in:
 *
 *   <script type="application/json" id="vbx-page-config" data-vbx-config="about">…</script>
 *
 * On save_post the theme extracts JSON and updates meta / options.
 * Config markup is stripped from front-end `the_content`.
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether decoded array looks like an About config.
 *
 * @param array $data Data.
 * @return bool
 */
function vbx_is_about_config_payload( $data ) {
	return is_array( $data ) && ( isset( $data['intro_title'] ) || isset( $data['pillars'] ) || isset( $data['vision_title'] ) );
}

/**
 * Whether decoded array looks like a Home config.
 *
 * @param array $data Data.
 * @return bool
 */
function vbx_is_home_config_payload( $data ) {
	return is_array( $data ) && ( isset( $data['hero_badge'] ) || isset( $data['hero_headline_1'] ) || isset( $data['why_title'] ) );
}

/**
 * Tries to decode a JSON string (with HTML entity decode).
 *
 * @param string $json Candidate JSON.
 * @return array|null
 */
function vbx_try_decode_config_json( $json ) {
	$json = trim( html_entity_decode( (string) $json, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	if ( '' === $json || '{' !== substr( $json, 0, 1 ) ) {
		return null;
	}
	$data = json_decode( $json, true );
	return is_array( $data ) && ! empty( $data ) ? $data : null;
}

/**
 * Matcher callback for a config type.
 *
 * @param string $config_type about|home|site.
 * @return string|null
 */
function vbx_page_config_matcher( $config_type ) {
	$map = array(
		'about' => 'vbx_is_about_config_payload',
		'home'  => 'vbx_is_home_config_payload',
		'site'  => 'vbx_is_site_config_payload',
	);
	return isset( $map[ $config_type ] ) ? $map[ $config_type ] : null;
}

/**
 * Extracts JSON config from post content.
 *
 * @param string $content     Post content.
 * @param string $config_type about|home|site.
 * @return array|null
 */
function vbx_extract_page_config( $content, $config_type ) {
	$content     = (string) $content;
	$config_type = sanitize_key( $config_type );
	if ( '' === $content || '' === $config_type ) {
		return null;
	}

	$is_match = vbx_page_config_matcher( $config_type );
	if ( ! $is_match || ! function_exists( $is_match ) ) {
		return null;
	}

	// 1) Explicit script marker (if KSES allows it).
	$patterns = array(
		'/<script[^>]*\bid=["\']vbx-page-config["\'][^>]*\bdata-vbx-config=["\']' . preg_quote( $config_type, '/' ) . '["\'][^>]*>(.*?)<\/script>/is',
		'/<script[^>]*\bdata-vbx-config=["\']' . preg_quote( $config_type, '/' ) . '["\'][^>]*\bid=["\']vbx-page-config["\'][^>]*>(.*?)<\/script>/is',
	);
	foreach ( $patterns as $pattern ) {
		if ( preg_match( $pattern, $content, $matches ) ) {
			$data = vbx_try_decode_config_json( $matches[1] );
			if ( $data && call_user_func( $is_match, $data ) ) {
				return $data;
			}
		}
	}

	// 2) core/html blocks whose body is raw JSON (Gutenberg often strips <script>).
	if ( function_exists( 'parse_blocks' ) ) {
		foreach ( parse_blocks( $content ) as $block ) {
			if ( empty( $block['blockName'] ) || 'core/html' !== $block['blockName'] ) {
				continue;
			}
			$html = isset( $block['innerHTML'] ) ? (string) $block['innerHTML'] : '';
			if ( '' === trim( $html ) && ! empty( $block['innerContent'] ) && is_array( $block['innerContent'] ) ) {
				$html = implode( '', array_filter( $block['innerContent'], 'is_string' ) );
			}

			// Script wrapper inside html block.
			foreach ( $patterns as $pattern ) {
				if ( preg_match( $pattern, $html, $matches ) ) {
					$data = vbx_try_decode_config_json( $matches[1] );
					if ( $data && call_user_func( $is_match, $data ) ) {
						return $data;
					}
				}
			}

			$data = vbx_try_decode_config_json( $html );
			if ( $data && call_user_func( $is_match, $data ) ) {
				return $data;
			}
		}
	}

	return null;
}

/**
 * Strips config scripts / raw config HTML blocks from front-end content.
 *
 * @param string $content Content.
 * @return string
 */
function vbx_strip_page_config_scripts( $content ) {
	$content = (string) preg_replace(
		'/<script[^>]*\bid=["\']vbx-page-config["\'][^>]*>.*?<\/script>/is',
		'',
		(string) $content
	);

	// Hide core/html blocks that are pure page-config JSON.
	if ( function_exists( 'parse_blocks' ) && function_exists( 'serialize_blocks' ) && has_blocks( $content ) ) {
		$blocks  = parse_blocks( $content );
		$changed = false;
		foreach ( $blocks as $i => $block ) {
			if ( empty( $block['blockName'] ) || 'core/html' !== $block['blockName'] ) {
				continue;
			}
			$html = isset( $block['innerHTML'] ) ? (string) $block['innerHTML'] : '';
			$data = vbx_try_decode_config_json( $html );
			if ( $data && (
				vbx_is_about_config_payload( $data )
				|| vbx_is_home_config_payload( $data )
				|| ( function_exists( 'vbx_is_site_config_payload' ) && vbx_is_site_config_payload( $data ) )
			) ) {
				unset( $blocks[ $i ] );
				$changed = true;
			}
		}
		if ( $changed ) {
			$content = serialize_blocks( array_values( $blocks ) );
		}
	}

	return $content;
}
add_filter( 'the_content', 'vbx_strip_page_config_scripts', 8 );

/**
 * Builds a core/html block def for MCP rewrite_post_blocks (raw JSON body).
 *
 * @param string $config_type about|home|site.
 * @param array  $data        Config payload.
 * @return array
 */
function vbx_page_config_html_block( $config_type, $data ) {
	unset( $config_type ); // Type inferred from payload keys on extract.
	$json = wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	return array(
		'name'       => 'core/html',
		'attributes' => array(),
		'innerHTML'  => $json,
	);
}

/**
 * Syncs About config from post content into meta (MCP write path).
 *
 * @param int $post_id Post ID.
 */
function vbx_about_sync_config_from_content( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( 'page' !== get_post_type( $post_id ) || ! function_exists( 'vbx_is_about_page' ) || ! vbx_is_about_page( $post_id ) ) {
		return;
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		return;
	}

	$raw = vbx_extract_page_config( $post->post_content, 'about' );
	if ( null === $raw || ! function_exists( 'vbx_about_sanitize_config_array' ) ) {
		return;
	}

	$clean = vbx_about_sanitize_config_array( $raw );
	if ( empty( $clean ) ) {
		return;
	}

	$existing = get_post_meta( $post_id, VBX_ABOUT_META_KEY, true );
	if ( ! is_array( $existing ) ) {
		$existing = array();
	}
	$merged = array_merge( $existing, $clean );

	remove_action( 'save_post_page', 'vbx_about_sync_config_from_content', 30 );
	update_post_meta( $post_id, VBX_ABOUT_META_KEY, $merged );
	add_action( 'save_post_page', 'vbx_about_sync_config_from_content', 30 );
}
add_action( 'save_post_page', 'vbx_about_sync_config_from_content', 30 );

/**
 * Syncs Home config from post content into meta (MCP write path).
 *
 * @param int $post_id Post ID.
 */
function vbx_home_sync_config_from_content( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( 'page' !== get_post_type( $post_id ) || ! function_exists( 'vbx_is_home_page' ) || ! vbx_is_home_page( $post_id ) ) {
		return;
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		return;
	}

	$raw = vbx_extract_page_config( $post->post_content, 'home' );
	if ( null === $raw || ! function_exists( 'vbx_home_sanitize_config_array' ) ) {
		return;
	}

	$clean = vbx_home_sanitize_config_array( $raw );
	if ( empty( $clean ) ) {
		return;
	}

	remove_action( 'save_post_page', 'vbx_home_sync_config_from_content', 30 );
	update_post_meta( $post_id, VBX_HOME_META_KEY, $clean );
	add_action( 'save_post_page', 'vbx_home_sync_config_from_content', 30 );
}
add_action( 'save_post_page', 'vbx_home_sync_config_from_content', 30 );

/**
 * Syncs Site copy config from front-page content into option `vbx_site_copy`.
 *
 * @param int $post_id Post ID.
 */
function vbx_site_sync_config_from_content( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( 'page' !== get_post_type( $post_id ) ) {
		return;
	}
	// Accept on front page, or any page that carries a site payload.
	$post = get_post( $post_id );
	if ( ! $post ) {
		return;
	}

	$raw = vbx_extract_page_config( $post->post_content, 'site' );
	if ( null === $raw || ! function_exists( 'vbx_update_site_copy' ) ) {
		return;
	}

	remove_action( 'save_post_page', 'vbx_site_sync_config_from_content', 35 );
	vbx_update_site_copy( $raw );
	add_action( 'save_post_page', 'vbx_site_sync_config_from_content', 35 );
}
add_action( 'save_post_page', 'vbx_site_sync_config_from_content', 35 );
