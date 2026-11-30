<?php
/**
 * About page (Giới thiệu) editable content via post meta.
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta key for serialized about content.
 */
define( 'VBX_ABOUT_META_KEY', '_vbx_about' );

/**
 * Default About page content (fallback when meta empty).
 *
 * @return array
 */
function vbx_about_defaults() {
	$company = vbx_get_option( 'vbx_company_name', 'CÔNG TY CỔ PHẦN VBX TECHNOLOGY' );
	$rep     = vbx_get_option( 'vbx_representative', 'Trần Lê Như' );

	return array(
		'banner_title'   => __( 'Về VBX Technology', 'vbx-theme' ),
		'intro_eyebrow'  => '',
		'intro_title'    => __( 'Về VBX Technology', 'vbx-theme' ),
		'intro_lead'     => __( 'Làm chủ công nghệ – Kiến tạo giải pháp an ninh toàn diện', 'vbx-theme' ),
		'pillars_eyebrow'=> __( 'Năng lực cốt lõi', 'vbx-theme' ),
		'pillars_title'  => __( 'Giải pháp toàn diện từ công nghệ đến triển khai thực tế', 'vbx-theme' ),
		'pillars_lead'   => '',
		'pillar_link'    => __( 'Xem giải pháp', 'vbx-theme' ),
		'pillars'        => array(
			array(
				'title' => __( 'VBX Platform', 'vbx-theme' ),
				'text'  => __( 'Nền tảng phần mềm do VBX phát triển, quản lý tập trung và linh hoạt.', 'vbx-theme' ),
				'url'   => '',
				'icon'  => 'layers',
			),
			array(
				'title' => __( 'Tích hợp hệ thống', 'vbx-theme' ),
				'text'  => __( 'Kết nối đồng bộ các thiết bị và giải pháp an ninh trong một hệ thống thống nhất.', 'vbx-theme' ),
				'url'   => '',
				'icon'  => 'network',
			),
			array(
				'title' => __( 'Tùy biến giải pháp', 'vbx-theme' ),
				'text'  => __( 'Thiết kế và triển khai theo đặc thù, quy mô và mục tiêu vận hành của từng khách hàng.', 'vbx-theme' ),
				'url'   => '',
				'icon'  => 'sliders',
			),
		),
		'vision_title'   => __( 'Tầm nhìn', 'vbx-theme' ),
		'vision_text'    => __( 'Trở thành doanh nghiệp công nghệ top đầu tại Việt Nam trong lĩnh vực phần mềm giám sát và giải pháp an ninh thông minh, từng bước xây dựng hệ sinh thái công nghệ đồng bộ, linh hoạt và có khả năng mở rộng.', 'vbx-theme' ),
		'mission_title'  => __( 'Sứ mệnh', 'vbx-theme' ),
		'mission_quote'  => __( 'Phát triển và ứng dụng công nghệ nhằm mang đến những giải pháp giám sát, quản lý an ninh hiệu quả, dễ vận hành và phù hợp với nhu cầu thực tế, giúp khách hàng tối ưu đầu tư và nâng cao hiệu quả quản lý.', 'vbx-theme' ),
		'mission_eyebrow'=> __( 'Sứ mệnh', 'vbx-theme' ),
		'mission_cite'   => '',
		'values_eyebrow' => '',
		'values_title'   => __( 'Giá trị cốt lõi', 'vbx-theme' ),
		'values'         => array(
			array(
				'title' => __( 'Làm chủ công nghệ', 'vbx-theme' ),
				'text'  => __( 'Chủ động phát triển, tích hợp và hoàn thiện giải pháp.', 'vbx-theme' ),
				'icon'  => 'chip',
			),
			array(
				'title' => __( 'Lấy khách hàng làm trọng tâm', 'vbx-theme' ),
				'text'  => __( 'Thiết kế giải pháp từ nhu cầu và đặc thù vận hành thực tế.', 'vbx-theme' ),
				'icon'  => 'users',
			),
			array(
				'title' => __( 'Chất lượng và trách nhiệm', 'vbx-theme' ),
				'text'  => __( 'Đề cao tính ổn định, hiệu quả và sự tin cậy trong từng hệ thống.', 'vbx-theme' ),
				'icon'  => 'shield',
			),
			array(
				'title' => __( 'Đổi mới và phát triển bền vững', 'vbx-theme' ),
				'text'  => __( 'Không ngừng cải tiến công nghệ, nâng cao năng lực và đồng hành lâu dài cùng khách hàng.', 'vbx-theme' ),
				'icon'  => 'layers',
			),
		),
		'team_eyebrow'   => __( 'Đội ngũ', 'vbx-theme' ),
		'team_title'     => __( 'Đội ngũ đồng hành dự án', 'vbx-theme' ),
		'team_lead'      => __( 'Mỗi hạng mục có đầu mối rõ ràng — từ tư vấn đến hỗ trợ sau bàn giao.', 'vbx-theme' ),
		'team'           => array(
			array(
				'name' => $rep,
				'role' => __( 'Người đại diện', 'vbx-theme' ),
				'init' => 'TN',
			),
			array(
				'name' => __( 'Kinh doanh giải pháp', 'vbx-theme' ),
				'role' => __( 'Tư vấn nhu cầu & đề xuất phương án', 'vbx-theme' ),
				'init' => 'KD',
			),
			array(
				'name' => __( 'Kỹ thuật & Giải pháp', 'vbx-theme' ),
				'role' => __( 'Thiết kế hệ thống, tích hợp thiết bị', 'vbx-theme' ),
				'init' => 'KT',
			),
			array(
				'name' => __( 'Triển khai dự án', 'vbx-theme' ),
				'role' => __( 'Lắp đặt, cấu hình, nghiệm thu', 'vbx-theme' ),
				'init' => 'DA',
			),
			array(
				'name' => __( 'Hỗ trợ khách hàng', 'vbx-theme' ),
				'role' => __( 'Vận hành, bảo trì, phản hồi sự cố', 'vbx-theme' ),
				'init' => 'HT',
			),
			array(
				'name' => __( 'Hành chính – Vận hành', 'vbx-theme' ),
				'role' => __( 'Điều phối nội bộ & hồ sơ dự án', 'vbx-theme' ),
				'init' => 'HC',
			),
		),
		'certs_eyebrow'  => __( 'Đồng hành cùng khách hàng', 'vbx-theme' ),
		'certs_title'    => __( 'Không chỉ là công nghệ, mà là sự đồng hành lâu dài', 'vbx-theme' ),
		'certs_lead'     => __( 'VBX Technology đồng hành cùng khách hàng trong toàn bộ quá trình từ tư vấn, khảo sát, thiết kế giải pháp đến triển khai, đào tạo và hỗ trợ vận hành. Hướng tới hiệu quả quản lý, khả năng mở rộng và giá trị bền vững.', 'vbx-theme' ),
		'certs'          => array(
			__( 'Khảo sát & đề xuất rõ ràng', 'vbx-theme' ),
			__( 'Triển khai đúng tiến độ', 'vbx-theme' ),
			__( 'Đào tạo bàn giao', 'vbx-theme' ),
			__( 'Hỗ trợ sau vận hành', 'vbx-theme' ),
		),
		'cta_solutions'     => __( 'Xem giải pháp', 'vbx-theme' ),
		'cta_solutions_url' => '',
		'cta_contact'       => __( 'Liên hệ VBX', 'vbx-theme' ),
		'cta_contact_url'   => '/lien-he/',
		'banner_image_id'     => 0,
		'overview_image_id'   => 0,
		'commitment_image_id' => 0,
		'_company_hint'     => $company,
	);
}

/**
 * About page-banner background image URL.
 *
 * @param array $about About content.
 * @return string
 */
function vbx_about_banner_image_url( $about ) {
	$image_id = isset( $about['banner_image_id'] ) ? (int) $about['banner_image_id'] : 0;
	if ( $image_id > 0 ) {
		$url = wp_get_attachment_image_url( $image_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return VBX_THEME_URI . '/assets/images/page-banner-about.png';
}

/**
 * About overview (intro) side image URL.
 *
 * @param array $about About content.
 * @return string
 */
function vbx_about_overview_image_url( $about ) {
	$image_id = isset( $about['overview_image_id'] ) ? (int) $about['overview_image_id'] : 0;
	if ( $image_id > 0 ) {
		$url = wp_get_attachment_image_url( $image_id, 'large' );
		if ( ! $url ) {
			$url = wp_get_attachment_image_url( $image_id, 'full' );
		}
		if ( $url ) {
			return $url;
		}
	}
	return VBX_THEME_URI . '/assets/images/about-overview.png';
}

/**
 * Commitment section background image URL.
 *
 * @param array $about About content.
 * @return string
 */
function vbx_about_commitment_image_url( $about ) {
	$image_id = isset( $about['commitment_image_id'] ) ? (int) $about['commitment_image_id'] : 0;
	if ( $image_id > 0 ) {
		$url = wp_get_attachment_image_url( $image_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return VBX_THEME_URI . '/assets/images/about-commitment.png';
}

/**
 * Icon choices for admin selects.
 *
 * @return string[]
 */
function vbx_about_icon_choices() {
	return array( 'key', 'monitor', 'network', 'compass', 'wrench', 'layers', 'sliders', 'headset', 'shield', 'chip', 'check', 'users', 'eye' );
}

/**
 * One-shot refresh for About intro + pillars copy.
 */
function vbx_about_maybe_refresh_pillars() {
	$version = '2026-03-21-about-commitment-copy';
	if ( get_option( 'vbx_about_pillars_version' ) === $version ) {
		return;
	}

	$defaults = vbx_about_defaults();
	$pages    = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'any',
			'posts_per_page' => 20,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'page-templates/template-about.php',
			'fields'         => 'ids',
		)
	);

	foreach ( $pages as $page_id ) {
		$saved = get_post_meta( $page_id, VBX_ABOUT_META_KEY, true );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$saved['intro_eyebrow']   = $defaults['intro_eyebrow'];
		$saved['intro_title']     = $defaults['intro_title'];
		$saved['intro_lead']      = $defaults['intro_lead'];
		$saved['pillars_eyebrow'] = $defaults['pillars_eyebrow'];
		$saved['pillars_title']   = $defaults['pillars_title'];
		$saved['pillars_lead']    = $defaults['pillars_lead'];
		$saved['pillars']         = $defaults['pillars'];
		$saved['vision_title']    = $defaults['vision_title'];
		$saved['vision_text']     = $defaults['vision_text'];
		$saved['mission_title']   = $defaults['mission_title'];
		$saved['mission_quote']   = $defaults['mission_quote'];
		$saved['mission_cite']    = $defaults['mission_cite'];
		$saved['values_eyebrow']  = $defaults['values_eyebrow'];
		$saved['values_title']    = $defaults['values_title'];
		$saved['values']          = $defaults['values'];
		$saved['certs_eyebrow']   = $defaults['certs_eyebrow'];
		$saved['certs_title']     = $defaults['certs_title'];
		$saved['certs_lead']      = $defaults['certs_lead'];
		update_post_meta( $page_id, VBX_ABOUT_META_KEY, $saved );
	}

	update_option( 'vbx_about_pillars_version', $version, false );
}
add_action( 'init', 'vbx_about_maybe_refresh_pillars', 40 );

/**
 * Whether a page uses the About template.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function vbx_is_about_page( $post_id ) {
	$template = get_page_template_slug( $post_id );
	return 'page-templates/template-about.php' === $template;
}

/**
 * Gets merged About content for a page.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function vbx_get_about_content( $post_id = 0 ) {
	$post_id  = $post_id ? (int) $post_id : get_the_ID();
	$defaults = vbx_about_defaults();
	$saved    = get_post_meta( $post_id, VBX_ABOUT_META_KEY, true );

	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return $defaults;
	}

	$data = $defaults;

	$scalars = array(
		'banner_title',
		'intro_eyebrow',
		'intro_title',
		'intro_lead',
		'pillars_eyebrow',
		'pillars_title',
		'pillars_lead',
		'pillar_link',
		'vision_title',
		'vision_text',
		'values_eyebrow',
		'values_title',
		'mission_eyebrow',
		'mission_title',
		'mission_quote',
		'mission_cite',
		'team_eyebrow',
		'team_title',
		'team_lead',
		'certs_eyebrow',
		'certs_title',
		'certs_lead',
		'cta_solutions',
		'cta_solutions_url',
		'cta_contact',
		'cta_contact_url',
	);

	foreach ( $scalars as $key ) {
		if ( isset( $saved[ $key ] ) && is_string( $saved[ $key ] ) && '' !== trim( $saved[ $key ] ) ) {
			$data[ $key ] = $saved[ $key ];
		}
	}

	// Allow intentionally blank solutions URL (falls back to archive in template).
	if ( array_key_exists( 'cta_solutions_url', $saved ) && is_string( $saved['cta_solutions_url'] ) ) {
		$data['cta_solutions_url'] = $saved['cta_solutions_url'];
	}

	if ( isset( $saved['banner_image_id'] ) ) {
		$data['banner_image_id'] = absint( $saved['banner_image_id'] );
	}

	if ( isset( $saved['overview_image_id'] ) ) {
		$data['overview_image_id'] = absint( $saved['overview_image_id'] );
	}

	if ( isset( $saved['commitment_image_id'] ) ) {
		$data['commitment_image_id'] = absint( $saved['commitment_image_id'] );
	}

	if ( ! empty( $saved['pillars'] ) && is_array( $saved['pillars'] ) ) {
		foreach ( array_values( $saved['pillars'] ) as $i => $row ) {
			if ( $i > 2 || ! is_array( $row ) ) {
				continue;
			}
			foreach ( array( 'title', 'text', 'url', 'icon' ) as $field ) {
				if ( isset( $row[ $field ] ) && is_string( $row[ $field ] ) && '' !== trim( $row[ $field ] ) ) {
					$data['pillars'][ $i ][ $field ] = $row[ $field ];
				}
			}
		}
	}

	if ( ! empty( $saved['values'] ) && is_array( $saved['values'] ) ) {
		foreach ( array_values( $saved['values'] ) as $i => $row ) {
			if ( $i > 3 || ! is_array( $row ) ) {
				continue;
			}
			foreach ( array( 'title', 'text', 'icon' ) as $field ) {
				if ( isset( $row[ $field ] ) && is_string( $row[ $field ] ) && '' !== trim( $row[ $field ] ) ) {
					$data['values'][ $i ][ $field ] = $row[ $field ];
				}
			}
		}
	}

	if ( ! empty( $saved['team'] ) && is_array( $saved['team'] ) ) {
		foreach ( array_values( $saved['team'] ) as $i => $row ) {
			if ( $i > 5 || ! is_array( $row ) ) {
				continue;
			}
			foreach ( array( 'name', 'role', 'init' ) as $field ) {
				if ( isset( $row[ $field ] ) && is_string( $row[ $field ] ) && '' !== trim( $row[ $field ] ) ) {
					$data['team'][ $i ][ $field ] = $row[ $field ];
				}
			}
		}
	}

	if ( ! empty( $saved['certs'] ) && is_array( $saved['certs'] ) ) {
		foreach ( array_values( $saved['certs'] ) as $i => $label ) {
			if ( $i > 3 || ! is_string( $label ) || '' === trim( $label ) ) {
				continue;
			}
			$data['certs'][ $i ] = $label;
		}
	}

	return $data;
}

/**
 * Registers the About content metabox.
 */
function vbx_about_add_meta_box() {
	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! $post_id && isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$post_id = (int) $_POST['post_ID']; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}

	// Always register on page; render checks template.
	add_meta_box(
		'vbx_about_content',
		__( 'Nội dung trang Giới thiệu', 'vbx-theme' ),
		'vbx_about_render_meta_box',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'vbx_about_add_meta_box' );

/**
 * Admin field helper.
 *
 * @param string $name  Input name.
 * @param string $label Label.
 * @param string $value Value.
 * @param string $type  text|textarea|url.
 * @param int    $rows  Textarea rows.
 */
function vbx_about_admin_field( $name, $label, $value, $type = 'text', $rows = 2 ) {
	printf( '<p><label for="%1$s"><strong>%2$s</strong></label><br>', esc_attr( $name ), esc_html( $label ) );
	if ( 'textarea' === $type ) {
		printf(
			'<textarea class="large-text" rows="%1$d" id="%2$s" name="%2$s">%3$s</textarea>',
			(int) $rows,
			esc_attr( $name ),
			esc_textarea( $value )
		);
	} else {
		printf(
			'<input class="large-text" type="%1$s" id="%2$s" name="%2$s" value="%3$s">',
			esc_attr( $type ),
			esc_attr( $name ),
			esc_attr( $value )
		);
	}
	echo '</p>';
}

/**
 * Renders About metabox.
 *
 * @param WP_Post $post Post.
 */
function vbx_about_render_meta_box( $post ) {
	if ( ! vbx_is_about_page( $post->ID ) ) {
		echo '<p>' . esc_html__( 'Chỉ hiện khi trang dùng template “Giới thiệu”.', 'vbx-theme' ) . '</p>';
		return;
	}

	$data  = vbx_get_about_content( $post->ID );
	$icons = vbx_about_icon_choices();
	wp_nonce_field( 'vbx_about_save', 'vbx_about_nonce' );
	?>
	<style>
		.vbx-about-admin details{border:1px solid #dcdcde;border-radius:6px;margin:0 0 12px;padding:0 12px 12px;background:#fff}
		.vbx-about-admin summary{cursor:pointer;font-weight:600;padding:12px 0}
		.vbx-about-admin .vbx-about-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
		.vbx-about-admin .vbx-about-card{border:1px solid #e2e4e7;border-radius:6px;padding:10px 12px;background:#f6f7f7}
		@media (max-width:782px){.vbx-about-admin .vbx-about-grid{grid-template-columns:1fr}}
	</style>
	<div class="vbx-about-admin">
		<p class="description"><?php esc_html_e( 'Đoạn giới thiệu công ty: chỉnh trong editor WordPress phía trên. Các mục dưới đây điều khiển các section còn lại trên trang Giới thiệu.', 'vbx-theme' ); ?></p>

		<details open>
			<summary><?php esc_html_e( 'Banner trang', 'vbx-theme' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Đoạn giới thiệu công ty chỉnh trong editor phía trên (nội dung WordPress).', 'vbx-theme' ); ?></p>
			<?php
			vbx_about_admin_field( 'vbx_about[banner_title]', __( 'Tiêu đề banner', 'vbx-theme' ), $data['banner_title'] );
			vbx_about_admin_field( 'vbx_about[intro_eyebrow]', __( 'Eyebrow banner', 'vbx-theme' ), $data['intro_eyebrow'] );
			vbx_about_admin_field( 'vbx_about[intro_title]', __( 'Tiêu đề banner', 'vbx-theme' ), $data['intro_title'] );
			vbx_about_admin_field( 'vbx_about[intro_lead]', __( 'Lead banner', 'vbx-theme' ), $data['intro_lead'], 'textarea', 2 );
			vbx_about_admin_field( 'vbx_about[banner_image_id]', __( 'ID ảnh nền banner Media (0 = ảnh theme mặc định)', 'vbx-theme' ), (string) (int) $data['banner_image_id'], 'number' );
			vbx_about_admin_field( 'vbx_about[overview_image_id]', __( 'ID ảnh cột phải overview Media (0 = ảnh theme mặc định)', 'vbx-theme' ), (string) (int) $data['overview_image_id'], 'number' );
			?>
		</details>

		<details open>
			<summary><?php esc_html_e( 'Ba trụ cột giải pháp', 'vbx-theme' ); ?></summary>
			<?php
			vbx_about_admin_field( 'vbx_about[pillars_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['pillars_eyebrow'] );
			vbx_about_admin_field( 'vbx_about[pillars_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['pillars_title'] );
			vbx_about_admin_field( 'vbx_about[pillars_lead]', __( 'Lead', 'vbx-theme' ), $data['pillars_lead'], 'textarea', 2 );
			vbx_about_admin_field( 'vbx_about[pillar_link]', __( 'Nhãn link trụ cột', 'vbx-theme' ), $data['pillar_link'] );
			?>
			<div class="vbx-about-grid">
				<?php foreach ( $data['pillars'] as $i => $pillar ) : ?>
					<div class="vbx-about-card">
						<strong><?php echo esc_html( sprintf( __( 'Trụ cột %d', 'vbx-theme' ), $i + 1 ) ); ?></strong>
						<?php
						vbx_about_admin_field( "vbx_about[pillars][$i][title]", __( 'Tiêu đề', 'vbx-theme' ), $pillar['title'] );
						vbx_about_admin_field( "vbx_about[pillars][$i][text]", __( 'Mô tả', 'vbx-theme' ), $pillar['text'], 'textarea', 3 );
						vbx_about_admin_field( "vbx_about[pillars][$i][url]", __( 'URL (đường dẫn tương đối hoặc đầy đủ)', 'vbx-theme' ), $pillar['url'], 'text' );
						?>
						<p>
							<label><strong><?php esc_html_e( 'Icon', 'vbx-theme' ); ?></strong></label><br>
							<select name="<?php echo esc_attr( "vbx_about[pillars][$i][icon]" ); ?>">
								<?php foreach ( $icons as $icon ) : ?>
									<option value="<?php echo esc_attr( $icon ); ?>" <?php selected( $pillar['icon'], $icon ); ?>><?php echo esc_html( $icon ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
		</details>

		<details>
			<summary><?php esc_html_e( 'Tầm nhìn · Sứ mệnh · Giá trị', 'vbx-theme' ); ?></summary>
			<?php
			vbx_about_admin_field( 'vbx_about[vision_title]', __( 'Tiêu đề tầm nhìn', 'vbx-theme' ), $data['vision_title'] );
			vbx_about_admin_field( 'vbx_about[vision_text]', __( 'Nội dung tầm nhìn', 'vbx-theme' ), $data['vision_text'], 'textarea', 4 );
			vbx_about_admin_field( 'vbx_about[mission_title]', __( 'Tiêu đề sứ mệnh', 'vbx-theme' ), $data['mission_title'] );
			vbx_about_admin_field( 'vbx_about[mission_quote]', __( 'Nội dung sứ mệnh', 'vbx-theme' ), $data['mission_quote'], 'textarea', 4 );
			vbx_about_admin_field( 'vbx_about[values_eyebrow]', __( 'Eyebrow giá trị', 'vbx-theme' ), $data['values_eyebrow'] );
			vbx_about_admin_field( 'vbx_about[values_title]', __( 'Tiêu đề giá trị', 'vbx-theme' ), $data['values_title'] );
			?>
			<div class="vbx-about-grid">
				<?php foreach ( $data['values'] as $i => $value ) : ?>
					<div class="vbx-about-card">
						<strong><?php echo esc_html( sprintf( __( 'Giá trị %d', 'vbx-theme' ), $i + 1 ) ); ?></strong>
						<?php
						vbx_about_admin_field( "vbx_about[values][$i][title]", __( 'Tiêu đề', 'vbx-theme' ), $value['title'] );
						vbx_about_admin_field( "vbx_about[values][$i][text]", __( 'Mô tả', 'vbx-theme' ), $value['text'], 'textarea', 3 );
						?>
						<p>
							<label><strong><?php esc_html_e( 'Icon', 'vbx-theme' ); ?></strong></label><br>
							<select name="<?php echo esc_attr( "vbx_about[values][$i][icon]" ); ?>">
								<?php foreach ( $icons as $icon ) : ?>
									<option value="<?php echo esc_attr( $icon ); ?>" <?php selected( $value['icon'], $icon ); ?>><?php echo esc_html( $icon ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
		</details>

		<details>
			<summary><?php esc_html_e( 'Đội ngũ', 'vbx-theme' ); ?></summary>
			<?php
			vbx_about_admin_field( 'vbx_about[team_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['team_eyebrow'] );
			vbx_about_admin_field( 'vbx_about[team_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['team_title'] );
			vbx_about_admin_field( 'vbx_about[team_lead]', __( 'Lead', 'vbx-theme' ), $data['team_lead'], 'textarea', 2 );
			?>
			<div class="vbx-about-grid">
				<?php foreach ( $data['team'] as $i => $member ) : ?>
					<div class="vbx-about-card">
						<strong><?php echo esc_html( sprintf( __( 'Thành viên %d', 'vbx-theme' ), $i + 1 ) ); ?></strong>
						<?php
						vbx_about_admin_field( "vbx_about[team][$i][name]", __( 'Tên / bộ phận', 'vbx-theme' ), $member['name'] );
						vbx_about_admin_field( "vbx_about[team][$i][role]", __( 'Vai trò', 'vbx-theme' ), $member['role'] );
						vbx_about_admin_field( "vbx_about[team][$i][init]", __( 'Chữ viết tắt (avatar)', 'vbx-theme' ), $member['init'] );
						?>
					</div>
				<?php endforeach; ?>
			</div>
		</details>

		<details>
			<summary><?php esc_html_e( 'Cam kết & CTA', 'vbx-theme' ); ?></summary>
			<?php
			vbx_about_admin_field( 'vbx_about[certs_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['certs_eyebrow'] );
			vbx_about_admin_field( 'vbx_about[certs_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['certs_title'] );
			vbx_about_admin_field( 'vbx_about[certs_lead]', __( 'Mô tả', 'vbx-theme' ), $data['certs_lead'], 'textarea', 4 );
			vbx_about_admin_field( 'vbx_about[commitment_image_id]', __( 'ID ảnh nền Media (0 = ảnh theme mặc định)', 'vbx-theme' ), (string) (int) $data['commitment_image_id'], 'number' );
			vbx_about_admin_field( 'vbx_about[cta_contact]', __( 'Nút liên hệ', 'vbx-theme' ), $data['cta_contact'] );
			vbx_about_admin_field( 'vbx_about[cta_contact_url]', __( 'URL nút liên hệ', 'vbx-theme' ), $data['cta_contact_url'] );
			vbx_about_admin_field( 'vbx_about[cta_solutions]', __( 'Nút xem giải pháp', 'vbx-theme' ), $data['cta_solutions'] );
			vbx_about_admin_field( 'vbx_about[cta_solutions_url]', __( 'URL nút giải pháp (trống = archive Giải pháp)', 'vbx-theme' ), $data['cta_solutions_url'] );
			?>
		</details>
	</div>
	<?php
}

/**
 * Sanitizes an About config array (metabox or MCP JSON).
 *
 * @param array $raw Raw config.
 * @return array
 */
function vbx_about_sanitize_config_array( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$clean   = array();
	$scalars = array(
		'banner_title',
		'intro_eyebrow',
		'intro_title',
		'intro_lead',
		'pillars_eyebrow',
		'pillars_title',
		'pillars_lead',
		'pillar_link',
		'vision_title',
		'vision_text',
		'values_eyebrow',
		'values_title',
		'mission_eyebrow',
		'mission_title',
		'mission_quote',
		'mission_cite',
		'team_eyebrow',
		'team_title',
		'team_lead',
		'certs_eyebrow',
		'certs_title',
		'certs_lead',
		'cta_solutions',
		'cta_solutions_url',
		'cta_contact',
		'cta_contact_url',
	);

	foreach ( $scalars as $key ) {
		if ( ! isset( $raw[ $key ] ) || ! is_string( $raw[ $key ] ) ) {
			continue;
		}
		$clean[ $key ] = in_array( $key, array( 'intro_lead', 'pillars_lead', 'vision_text', 'mission_quote', 'team_lead', 'certs_lead' ), true )
			? sanitize_textarea_field( $raw[ $key ] )
			: sanitize_text_field( $raw[ $key ] );
	}

	if ( isset( $raw['banner_image_id'] ) ) {
		$clean['banner_image_id'] = absint( $raw['banner_image_id'] );
	}

	if ( isset( $raw['overview_image_id'] ) ) {
		$clean['overview_image_id'] = absint( $raw['overview_image_id'] );
	}

	if ( isset( $raw['commitment_image_id'] ) ) {
		$clean['commitment_image_id'] = absint( $raw['commitment_image_id'] );
	}

	$clean['pillars'] = array();
	if ( ! empty( $raw['pillars'] ) && is_array( $raw['pillars'] ) ) {
		foreach ( array_slice( array_values( $raw['pillars'] ), 0, 3 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean['pillars'][] = array(
				'title' => isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '',
				'text'  => isset( $row['text'] ) ? sanitize_textarea_field( (string) $row['text'] ) : '',
				'url'   => isset( $row['url'] ) ? sanitize_text_field( (string) $row['url'] ) : '',
				'icon'  => isset( $row['icon'] ) ? sanitize_key( (string) $row['icon'] ) : 'shield',
			);
		}
	}

	$clean['values'] = array();
	if ( ! empty( $raw['values'] ) && is_array( $raw['values'] ) ) {
		foreach ( array_slice( array_values( $raw['values'] ), 0, 4 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean['values'][] = array(
				'title' => isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '',
				'text'  => isset( $row['text'] ) ? sanitize_textarea_field( (string) $row['text'] ) : '',
				'icon'  => isset( $row['icon'] ) ? sanitize_key( (string) $row['icon'] ) : 'compass',
			);
		}
	}

	$clean['team'] = array();
	if ( ! empty( $raw['team'] ) && is_array( $raw['team'] ) ) {
		foreach ( array_slice( array_values( $raw['team'] ), 0, 6 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean['team'][] = array(
				'name' => isset( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : '',
				'role' => isset( $row['role'] ) ? sanitize_text_field( (string) $row['role'] ) : '',
				'init' => isset( $row['init'] ) ? sanitize_text_field( (string) $row['init'] ) : '',
			);
		}
	}

	$clean['certs'] = array();
	if ( ! empty( $raw['certs'] ) && is_array( $raw['certs'] ) ) {
		foreach ( array_slice( array_values( $raw['certs'] ), 0, 4 ) as $label ) {
			$clean['certs'][] = sanitize_text_field( (string) $label );
		}
	}

	return $clean;
}

/**
 * Saves About meta.
 *
 * @param int $post_id Post ID.
 */
function vbx_about_save_meta( $post_id ) {
	if ( ! isset( $_POST['vbx_about_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vbx_about_nonce'] ) ), 'vbx_about_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'page' !== get_post_type( $post_id ) || ! vbx_is_about_page( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['vbx_about'] ) || ! is_array( $_POST['vbx_about'] ) ) {
		return;
	}

	$raw   = wp_unslash( $_POST['vbx_about'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$clean = vbx_about_sanitize_config_array( $raw );
	update_post_meta( $post_id, VBX_ABOUT_META_KEY, $clean );
}
add_action( 'save_post_page', 'vbx_about_save_meta' );

/**
 * Resolves About URL/path (relative → home_url). Empty uses $fallback.
 *
 * @param string $url      URL or path.
 * @param string $fallback Absolute URL when empty.
 * @return string
 */
function vbx_about_resolve_url( $url, $fallback = '' ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return $fallback ? $fallback : home_url( '/' );
	}
	if ( preg_match( '#^https?://#i', $url ) ) {
		return $url;
	}
	return home_url( '/' . ltrim( $url, '/' ) );
}
