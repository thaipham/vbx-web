<?php
/**
 * Theme Options admin page — company / contact fields.
 * Stores values as theme_mod (same keys as Customizer).
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions shared with the options form.
 *
 * @return array<string, array{label:string,default:string,type:string,rows?:int}>
 */
function vbx_theme_option_fields() {
	return array(
		'vbx_company_name'   => array(
			'label'   => __( 'Tên công ty', 'vbx-theme' ),
			'default' => 'CÔNG TY CỔ PHẦN VBX TECHNOLOGY',
			'type'    => 'text',
		),
		'vbx_address'        => array(
			'label'   => __( 'Địa chỉ', 'vbx-theme' ),
			'default' => 'Số 5, Phố Nguyễn Cao, Phường Hai Bà Trưng, Hà Nội, Việt Nam',
			'type'    => 'textarea',
			'rows'    => 3,
		),
		'vbx_phone'          => array(
			'label'   => __( 'Số điện thoại', 'vbx-theme' ),
			'default' => '+84 903251199',
			'type'    => 'text',
		),
		'vbx_email'          => array(
			'label'   => __( 'Email', 'vbx-theme' ),
			'default' => 'managervbx@vbxtech.vn',
			'type'    => 'email',
		),
		'vbx_tax_id'         => array(
			'label'   => __( 'Mã số thuế', 'vbx-theme' ),
			'default' => '0111643292',
			'type'    => 'text',
		),
		'vbx_representative' => array(
			'label'   => __( 'Người đại diện', 'vbx-theme' ),
			'default' => 'Trần Lê Như',
			'type'    => 'text',
		),
	);
}

/**
 * Admin tabs for Theme Options (grouped by page / surface).
 *
 * @return array<string, array{label:string,description:string}>
 */
function vbx_theme_options_tabs() {
	return array(
		'company'   => array(
			'label'       => __( 'Công ty', 'vbx-theme' ),
			'description' => __( 'Thông tin pháp lý dùng cho footer, top bar, Giới thiệu và Liên hệ.', 'vbx-theme' ),
		),
		'chrome'    => array(
			'label'       => __( 'Header & Footer', 'vbx-theme' ),
			'description' => __( 'Thương hiệu ngắn, tagline footer và nút CTA trên header.', 'vbx-theme' ),
		),
		'contact'   => array(
			'label'       => __( 'Liên hệ', 'vbx-theme' ),
			'description' => __( 'Nội dung trang Liên hệ: banner, cột thông tin và bản đồ.', 'vbx-theme' ),
		),
		'solutions' => array(
			'label'       => __( 'Giải pháp', 'vbx-theme' ),
			'description' => __( 'Tiêu đề archive Giải pháp và danh sách FAQ.', 'vbx-theme' ),
		),
		'products'  => array(
			'label'       => __( 'Sản phẩm', 'vbx-theme' ),
			'description' => __( 'Lead archive Sản phẩm và nội dung từng dòng sản phẩm.', 'vbx-theme' ),
		),
		'archives'  => array(
			'label'       => __( 'Tin tức & Dự án', 'vbx-theme' ),
			'description' => __( 'Lead ngắn trên trang Tin tức và archive Dự án.', 'vbx-theme' ),
		),
	);
}

/**
 * Resolves active tab from request.
 *
 * @return string
 */
function vbx_theme_options_active_tab() {
	$tabs = vbx_theme_options_tabs();
	$tab  = '';
	if ( isset( $_REQUEST['tab'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab = sanitize_key( wp_unslash( $_REQUEST['tab'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( isset( $_POST['vbx_active_tab'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$tab = sanitize_key( wp_unslash( $_POST['vbx_active_tab'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
	if ( ! isset( $tabs[ $tab ] ) ) {
		$tab = 'company';
	}
	return $tab;
}

/**
 * Registers Appearance → Thông tin VBX.
 */
function vbx_theme_options_menu() {
	add_theme_page(
		__( 'Thông tin VBX', 'vbx-theme' ),
		__( 'Thông tin VBX', 'vbx-theme' ),
		'edit_theme_options',
		'vbx-theme-options',
		'vbx_theme_options_render_page'
	);
}
add_action( 'admin_menu', 'vbx_theme_options_menu' );

/**
 * Enqueues admin assets on Theme Options only.
 *
 * @param string $hook_suffix Current admin page.
 */
function vbx_theme_options_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_vbx-theme-options' !== $hook_suffix ) {
		return;
	}
	$ver = defined( 'VBX_THEME_VERSION' ) ? VBX_THEME_VERSION : '1.0.0';
	$uri = defined( 'VBX_THEME_URI' ) ? VBX_THEME_URI : get_template_directory_uri();
	wp_enqueue_style(
		'vbx-theme-options',
		$uri . '/assets/admin/theme-options.css',
		array(),
		$ver
	);
	wp_enqueue_script(
		'vbx-theme-options',
		$uri . '/assets/admin/theme-options.js',
		array(),
		$ver,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'vbx_theme_options_admin_assets' );

/**
 * Handles save on admin_post / options form submit.
 */
function vbx_theme_options_handle_save() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Bạn không có quyền chỉnh sửa theme options.', 'vbx-theme' ) );
	}

	check_admin_referer( 'vbx_theme_options_save', 'vbx_theme_options_nonce' );

	foreach ( vbx_theme_option_fields() as $key => $field ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
		if ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $raw );
		} elseif ( 'email' === $field['type'] ) {
			$value = sanitize_email( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}
		set_theme_mod( $key, $value );
	}

	$tab = 'company';
	if ( isset( $_POST['vbx_active_tab'] ) ) {
		$candidate = sanitize_key( wp_unslash( $_POST['vbx_active_tab'] ) );
		if ( isset( vbx_theme_options_tabs()[ $candidate ] ) ) {
			$tab = $candidate;
		}
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'    => 'vbx-theme-options',
				'tab'     => $tab,
				'updated' => '1',
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_vbx_theme_options_save', 'vbx_theme_options_handle_save' );

/**
 * Renders a single scalar field row.
 *
 * @param string               $key   Field key / input name.
 * @param array{label:string,type:string,rows?:int} $field Field meta.
 * @param string               $value Current value.
 * @param string               $name  Optional override input name (e.g. vbx_site[key]).
 * @param string               $id    Optional override input id.
 */
function vbx_theme_options_render_field_row( $key, $field, $value, $name = '', $id = '' ) {
	$name = $name ? $name : $key;
	$id   = $id ? $id : $key;
	?>
	<tr>
		<th scope="row">
			<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		</th>
		<td>
			<?php if ( 'textarea' === $field['type'] ) : ?>
				<textarea
					class="large-text"
					rows="<?php echo esc_attr( (string) ( $field['rows'] ?? 3 ) ); ?>"
					id="<?php echo esc_attr( $id ); ?>"
					name="<?php echo esc_attr( $name ); ?>"
				><?php echo esc_textarea( $value ); ?></textarea>
			<?php else : ?>
				<input
					class="regular-text"
					type="<?php echo 'email' === $field['type'] ? 'email' : 'text'; ?>"
					id="<?php echo esc_attr( $id ); ?>"
					name="<?php echo esc_attr( $name ); ?>"
					value="<?php echo esc_attr( $value ); ?>"
				>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Renders the company tab fields.
 */
function vbx_theme_options_render_company_panel() {
	?>
	<table class="form-table" role="presentation">
		<?php foreach ( vbx_theme_option_fields() as $key => $field ) : ?>
			<?php
			$value = get_theme_mod( $key, $field['default'] );
			$value = is_string( $value ) ? $value : $field['default'];
			vbx_theme_options_render_field_row( $key, $field, $value );
			?>
		<?php endforeach; ?>
	</table>
	<?php
}

/**
 * Renders the Theme Options page.
 */
function vbx_theme_options_render_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$tabs       = vbx_theme_options_tabs();
	$active_tab = vbx_theme_options_active_tab();
	$base_url   = admin_url( 'themes.php?page=vbx-theme-options' );
	?>
	<div class="wrap vbx-options-wrap">
		<h1><?php esc_html_e( 'Thông tin VBX', 'vbx-theme' ); ?></h1>

		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Đã lưu thông tin.', 'vbx-theme' ); ?></p>
			</div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper wp-clearfix" role="tablist" aria-label="<?php esc_attr_e( 'Các mục Thông tin VBX', 'vbx-theme' ); ?>">
			<?php foreach ( $tabs as $tab_id => $tab ) : ?>
				<a
					href="<?php echo esc_url( add_query_arg( 'tab', $tab_id, $base_url ) ); ?>"
					class="nav-tab <?php echo $active_tab === $tab_id ? 'nav-tab-active' : ''; ?>"
					data-tab="<?php echo esc_attr( $tab_id ); ?>"
					role="tab"
					aria-selected="<?php echo $active_tab === $tab_id ? 'true' : 'false'; ?>"
				><?php echo esc_html( $tab['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="vbx_theme_options_save">
			<input type="hidden" name="vbx_active_tab" id="vbx_active_tab" value="<?php echo esc_attr( $active_tab ); ?>">
			<?php wp_nonce_field( 'vbx_theme_options_save', 'vbx_theme_options_nonce' ); ?>

			<?php foreach ( $tabs as $tab_id => $tab ) : ?>
				<section
					class="vbx-options-panel <?php echo $active_tab === $tab_id ? 'is-active' : ''; ?>"
					data-tab="<?php echo esc_attr( $tab_id ); ?>"
					role="tabpanel"
					<?php echo $active_tab === $tab_id ? '' : 'hidden'; ?>
				>
					<h2><?php echo esc_html( $tab['label'] ); ?></h2>
					<p class="description"><?php echo esc_html( $tab['description'] ); ?></p>

					<?php if ( 'company' === $tab_id ) : ?>
						<?php vbx_theme_options_render_company_panel(); ?>
					<?php elseif ( function_exists( 'vbx_site_copy_render_tab' ) ) : ?>
						<?php vbx_site_copy_render_tab( $tab_id ); ?>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>

			<?php submit_button( __( 'Lưu thay đổi', 'vbx-theme' ) ); ?>
		</form>
	</div>
	<?php
}
