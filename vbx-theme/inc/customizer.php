<?php
/**
 * Theme Customizer — company information.
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function vbx_theme_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'vbx_company',
		array(
			'title'    => __( 'Thông tin VBX', 'vbx-theme' ),
			'priority' => 30,
		)
	);

	$fields = vbx_theme_option_fields();

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'textarea' === $field['type'] ? 'sanitize_textarea_field' : ( 'email' === $field['type'] ? 'sanitize_email' : 'sanitize_text_field' ),
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field['label'],
				'section' => 'vbx_company',
				'type'    => 'textarea' === $field['type'] ? 'textarea' : 'text',
			)
		);
	}
}
add_action( 'customize_register', 'vbx_theme_customize_register' );

/**
 * Helper to get company option with default.
 *
 * @param string $key     Setting key.
 * @param string $default Default value.
 * @return string
 */
function vbx_get_option( $key, $default = '' ) {
	$value = get_theme_mod( $key, $default );
	return is_string( $value ) ? $value : $default;
}
