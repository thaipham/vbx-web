<?php
/**
 * Site-wide editable copy (archives, chrome, contact, product-line frames).
 * Stored as option `vbx_site_copy`. MCP can write via core/html JSON on Trang chủ
 * (page-config-sync type "site").
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VBX_SITE_COPY_OPTION', 'vbx_site_copy' );

/**
 * Default site copy (mirrors previous hardcoded strings).
 *
 * @return array
 */
function vbx_site_copy_defaults() {
	return array(
		'brand_short'             => 'VBX Technology',
		'footer_tagline'          => 'Giải pháp an ninh & công nghệ',
		'header_cta_label'        => 'Tư vấn',
		'header_cta_url'          => '/lien-he/',
		'news_lead'               => 'Cập nhật hoạt động, giải pháp và thông tin từ VBX Technology.',
		'projects_lead'           => 'Các dự án tiêu biểu của VBX Technology.',
		'products_lead'           => 'Dòng sản phẩm VBX Dân Dụng và VBX Doanh Nghiệp.',
		'solutions_eyebrow'       => 'Giải pháp của VBX',
		'solutions_title'         => 'Ba trụ cột tích hợp',
		'solutions_lead'          => 'Mỗi giải pháp gắn với vận hành thực tế — từ khảo sát, triển khai đến hỗ trợ lâu dài.',
		'solutions_faq_eyebrow'   => 'Câu hỏi thường gặp',
		'solutions_faq_title'     => 'Trước khi triển khai',
		'solutions_cta_label'     => 'Liên hệ tư vấn',
		'solutions_faq'           => array(
			array(
				'q' => 'Kiểm soát ra vào và camera có tích hợp với nhau được không?',
				'a' => 'Có. VBX tích hợp kiểm soát ra vào, camera giám sát và báo động trên một nền tảng quản lý tập trung, hiển thị sự kiện và cảnh báo tại một nơi.',
			),
			array(
				'q' => 'VBX có dùng lại camera và thiết bị đang có không?',
				'a' => 'Giải pháp quản lý video của VBX tích hợp được với hầu hết các dòng camera. Khả năng dùng lại từng thiết bị cụ thể sẽ được đánh giá khi khảo sát.',
			),
			array(
				'q' => 'Một dự án triển khai gồm những bước nào?',
				'a' => 'Gồm khảo sát, thiết kế, triển khai, đào tạo và bảo trì sau bàn giao.',
			),
			array(
				'q' => 'Có quản lý được nhiều địa điểm trên cùng một hệ thống không?',
				'a' => 'Có. Hệ thống hỗ trợ mô hình quản lý tập trung cho nhiều thành phố và nhiều địa điểm.',
			),
			array(
				'q' => 'Chi phí và thời gian triển khai là bao nhiêu?',
				'a' => 'Phụ thuộc quy mô và hạng mục của từng công trình. VBX đề xuất phương án và báo giá sau khi khảo sát.',
			),
		),
		'contact_banner_lead'     => 'Nhận hỗ trợ tư vấn từ đội ngũ VBX.',
		'contact_aside_lead'      => 'Liên hệ trực tiếp hoặc gửi yêu cầu tư vấn — đội ngũ VBX sẽ phản hồi sớm.',
		'contact_map_title'       => 'Trụ sở VBX',
		'contact_map_iframe_title'=> 'Bản đồ trụ sở VBX',
		'product_lines'           => array(
			'dan-dung'     => array(
				'intro'       => 'Ứng dụng VBX giúp theo dõi và quản lý camera trên thiết bị di động — phù hợp gia đình, cửa hàng và không gian cá nhân.',
				'frame_title' => 'An ninh trong tầm tay',
				'features'    => array(
					'Theo dõi camera từ ứng dụng di động',
					'Thông báo sự kiện thông minh',
					'Cài đặt đơn giản cho hộ gia đình / cửa hàng',
					'Hỗ trợ đa nền tảng',
				),
			),
			'doanh-nghiep' => array(
				'intro'       => 'Nền tảng quản lý an ninh tập trung cho doanh nghiệp — giám sát, dữ liệu và vận hành theo quy mô.',
				'frame_title' => 'Quản lý an ninh tập trung',
				'features'    => array(
					'Giám sát video & sự kiện tập trung',
					'Kiểm soát ra vào / khách / phương tiện',
					'Bảng điều khiển vận hành doanh nghiệp',
					'Mở rộng theo quy mô đa địa điểm',
				),
			),
		),
	);
}

/**
 * Whether decoded array looks like a Site config payload.
 *
 * @param array $data Data.
 * @return bool
 */
function vbx_is_site_config_payload( $data ) {
	if ( ! is_array( $data ) ) {
		return false;
	}
	// Home/about payloads also carry products_lead / solutions_* — exclude them.
	if ( function_exists( 'vbx_is_home_config_payload' ) && vbx_is_home_config_payload( $data ) ) {
		return false;
	}
	if ( function_exists( 'vbx_is_about_config_payload' ) && vbx_is_about_config_payload( $data ) ) {
		return false;
	}
	return isset( $data['brand_short'] )
		|| isset( $data['solutions_faq'] )
		|| isset( $data['footer_tagline'] )
		|| isset( $data['header_cta_label'] )
		|| isset( $data['contact_banner_lead'] )
		|| isset( $data['product_lines'] );
}

/**
 * Sanitizes site copy array.
 *
 * @param array $raw Raw.
 * @return array
 */
function vbx_site_copy_sanitize( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$defaults = vbx_site_copy_defaults();
	$clean    = array();

	$scalars = array(
		'brand_short',
		'footer_tagline',
		'header_cta_label',
		'header_cta_url',
		'news_lead',
		'projects_lead',
		'products_lead',
		'solutions_eyebrow',
		'solutions_title',
		'solutions_lead',
		'solutions_faq_eyebrow',
		'solutions_faq_title',
		'solutions_cta_label',
		'contact_banner_lead',
		'contact_aside_lead',
		'contact_map_title',
		'contact_map_iframe_title',
	);

	foreach ( $scalars as $key ) {
		if ( ! isset( $raw[ $key ] ) || ! is_string( $raw[ $key ] ) ) {
			continue;
		}
		$long = in_array( $key, array( 'news_lead', 'projects_lead', 'products_lead', 'solutions_lead', 'contact_banner_lead', 'contact_aside_lead' ), true );
		$clean[ $key ] = $long ? sanitize_textarea_field( $raw[ $key ] ) : sanitize_text_field( $raw[ $key ] );
	}

	$clean['solutions_faq'] = array();
	if ( ! empty( $raw['solutions_faq'] ) && is_array( $raw['solutions_faq'] ) ) {
		foreach ( array_slice( array_values( $raw['solutions_faq'] ), 0, 8 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$q = isset( $row['q'] ) ? sanitize_text_field( (string) $row['q'] ) : '';
			$a = isset( $row['a'] ) ? sanitize_textarea_field( (string) $row['a'] ) : '';
			if ( '' === $q && '' === $a ) {
				continue;
			}
			$clean['solutions_faq'][] = array(
				'q' => $q,
				'a' => $a,
			);
		}
	}

	$clean['product_lines'] = array();
	foreach ( array( 'dan-dung', 'doanh-nghiep' ) as $slug ) {
		$src = array();
		if ( ! empty( $raw['product_lines'][ $slug ] ) && is_array( $raw['product_lines'][ $slug ] ) ) {
			$src = $raw['product_lines'][ $slug ];
		}
		$features = array();
		if ( ! empty( $src['features'] ) && is_array( $src['features'] ) ) {
			foreach ( array_slice( array_values( $src['features'] ), 0, 8 ) as $feat ) {
				$feat = sanitize_text_field( (string) $feat );
				if ( '' !== $feat ) {
					$features[] = $feat;
				}
			}
		}
		$clean['product_lines'][ $slug ] = array(
			'intro'       => isset( $src['intro'] ) ? sanitize_textarea_field( (string) $src['intro'] ) : $defaults['product_lines'][ $slug ]['intro'],
			'frame_title' => isset( $src['frame_title'] ) ? sanitize_text_field( (string) $src['frame_title'] ) : $defaults['product_lines'][ $slug ]['frame_title'],
			'features'    => $features ? $features : $defaults['product_lines'][ $slug ]['features'],
		);
	}

	return $clean;
}

/**
 * Merged site copy.
 *
 * @return array
 */
function vbx_get_site_copy() {
	$defaults = vbx_site_copy_defaults();
	$saved    = get_option( VBX_SITE_COPY_OPTION, array() );
	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return $defaults;
	}

	$clean = vbx_site_copy_sanitize( $saved );
	$data  = $defaults;

	foreach ( $defaults as $key => $default_value ) {
		if ( ! array_key_exists( $key, $clean ) ) {
			continue;
		}
		if ( 'solutions_faq' === $key ) {
			// Honor stored FAQ (including empty) once the option has the key.
			if ( array_key_exists( 'solutions_faq', $saved ) ) {
				$data['solutions_faq'] = $clean['solutions_faq'];
			} elseif ( ! empty( $clean['solutions_faq'] ) ) {
				$data['solutions_faq'] = $clean['solutions_faq'];
			}
			continue;
		}
		if ( 'product_lines' === $key ) {
			foreach ( array( 'dan-dung', 'doanh-nghiep' ) as $slug ) {
				if ( ! empty( $clean['product_lines'][ $slug ] ) ) {
					$data['product_lines'][ $slug ] = array_merge( $defaults['product_lines'][ $slug ], $clean['product_lines'][ $slug ] );
				}
			}
			continue;
		}
		if ( is_string( $clean[ $key ] ) && '' !== trim( $clean[ $key ] ) ) {
			$data[ $key ] = $clean[ $key ];
		}
	}

	return $data;
}

/**
 * One site-copy string.
 *
 * @param string $key     Key.
 * @param string $fallback Fallback if empty.
 * @return string
 */
function vbx_site_copy( $key, $fallback = '' ) {
	$copy = vbx_get_site_copy();
	if ( isset( $copy[ $key ] ) && is_string( $copy[ $key ] ) && '' !== trim( $copy[ $key ] ) ) {
		return $copy[ $key ];
	}
	return $fallback;
}

/**
 * Contact / CTA URL from site copy (relative → home_url).
 *
 * @param string $fallback Fallback path or URL.
 * @return string
 */
function vbx_get_contact_url( $fallback = '/lien-he/' ) {
	$url = trim( (string) vbx_site_copy( 'header_cta_url', $fallback ) );
	if ( '' === $url ) {
		$url = $fallback;
	}
	if ( preg_match( '#^https?://#i', $url ) ) {
		return $url;
	}
	return home_url( '/' . ltrim( $url, '/' ) );
}

/**
 * Product-line frame copy by slug.
 *
 * @param string $slug dan-dung|doanh-nghiep.
 * @return array{intro:string,frame_title:string,features:string[]}
 */
function vbx_get_product_line_copy( $slug ) {
	$slug = sanitize_title( $slug );
	$copy = vbx_get_site_copy();
	$defaults = vbx_site_copy_defaults();
	if ( isset( $copy['product_lines'][ $slug ] ) ) {
		return $copy['product_lines'][ $slug ];
	}
	if ( isset( $defaults['product_lines'][ $slug ] ) ) {
		return $defaults['product_lines'][ $slug ];
	}
	return array(
		'intro'       => '',
		'frame_title' => '',
		'features'    => array(),
	);
}

/**
 * Persists site copy option.
 *
 * @param array $raw Raw config.
 * @return bool
 */
function vbx_update_site_copy( $raw ) {
	$had_faq = is_array( $raw ) && array_key_exists( 'solutions_faq', $raw );
	$clean   = vbx_site_copy_sanitize( $raw );
	if ( empty( $clean ) ) {
		return false;
	}
	$current = get_option( VBX_SITE_COPY_OPTION, array() );
	if ( ! is_array( $current ) ) {
		$current = array();
	}
	$merged = array_merge( vbx_site_copy_defaults(), $current, $clean );
	// Persist FAQ when the payload included it (admin CRUD may send an empty list).
	if ( $had_faq || ! empty( $clean['solutions_faq'] ) ) {
		$merged['solutions_faq'] = isset( $clean['solutions_faq'] ) ? $clean['solutions_faq'] : array();
	}
	if ( ! empty( $clean['product_lines'] ) ) {
		$merged['product_lines'] = array_merge(
			vbx_site_copy_defaults()['product_lines'],
			isset( $current['product_lines'] ) && is_array( $current['product_lines'] ) ? $current['product_lines'] : array(),
			$clean['product_lines']
		);
	}
	$merged = vbx_site_copy_sanitize( $merged );
	return update_option( VBX_SITE_COPY_OPTION, $merged, false );
}

/**
 * Seeds option once with defaults (so admin/MCP see populated values).
 */
function vbx_site_copy_maybe_seed() {
	$version = '2026-03-22-site-copy-v1';
	if ( get_option( 'vbx_site_copy_version' ) === $version ) {
		return;
	}
	$existing = get_option( VBX_SITE_COPY_OPTION, null );
	if ( ! is_array( $existing ) || empty( $existing ) ) {
		update_option( VBX_SITE_COPY_OPTION, vbx_site_copy_defaults(), false );
	}
	update_option( 'vbx_site_copy_version', $version, false );
}
add_action( 'init', 'vbx_site_copy_maybe_seed', 5 );

/**
 * Scalar field definitions grouped by Theme Options tab.
 *
 * @return array<string, array<string, array{label:string,type:string,rows?:int}>>
 */
function vbx_site_copy_tab_fields() {
	$long = array( 'type' => 'textarea', 'rows' => 2 );

	return array(
		'chrome'    => array(
			'brand_short'      => array(
				'label' => __( 'Tên thương hiệu ngắn (footer)', 'vbx-theme' ),
				'type'  => 'text',
			),
			'footer_tagline'   => array(
				'label' => __( 'Tagline footer', 'vbx-theme' ),
				'type'  => 'text',
			),
			'header_cta_label' => array(
				'label' => __( 'Nhãn nút header CTA', 'vbx-theme' ),
				'type'  => 'text',
			),
			'header_cta_url'   => array(
				'label' => __( 'URL nút header CTA', 'vbx-theme' ),
				'type'  => 'text',
			),
		),
		'contact'   => array(
			'contact_banner_lead'      => array_merge(
				array( 'label' => __( 'Lead banner Liên hệ', 'vbx-theme' ) ),
				$long
			),
			'contact_aside_lead'       => array_merge(
				array( 'label' => __( 'Lead cột thông tin Liên hệ', 'vbx-theme' ) ),
				$long
			),
			'contact_map_title'        => array(
				'label' => __( 'Tiêu đề map Liên hệ', 'vbx-theme' ),
				'type'  => 'text',
			),
			'contact_map_iframe_title' => array(
				'label' => __( 'Title iframe map', 'vbx-theme' ),
				'type'  => 'text',
			),
		),
		'solutions' => array(
			'solutions_eyebrow'     => array(
				'label' => __( 'Eyebrow Giải pháp', 'vbx-theme' ),
				'type'  => 'text',
			),
			'solutions_title'       => array(
				'label' => __( 'Tiêu đề Giải pháp', 'vbx-theme' ),
				'type'  => 'text',
			),
			'solutions_lead'        => array_merge(
				array( 'label' => __( 'Lead Giải pháp', 'vbx-theme' ) ),
				$long
			),
			'solutions_faq_eyebrow' => array(
				'label' => __( 'Eyebrow FAQ giải pháp', 'vbx-theme' ),
				'type'  => 'text',
			),
			'solutions_faq_title'   => array(
				'label' => __( 'Tiêu đề FAQ giải pháp', 'vbx-theme' ),
				'type'  => 'text',
			),
			'solutions_cta_label'   => array(
				'label' => __( 'Nhãn CTA giải pháp', 'vbx-theme' ),
				'type'  => 'text',
			),
		),
		'products'  => array(
			'products_lead' => array_merge(
				array( 'label' => __( 'Lead archive Sản phẩm', 'vbx-theme' ) ),
				$long
			),
		),
		'archives'  => array(
			'news_lead'     => array_merge(
				array( 'label' => __( 'Lead trang Tin tức', 'vbx-theme' ) ),
				$long
			),
			'projects_lead' => array_merge(
				array( 'label' => __( 'Lead archive Dự án', 'vbx-theme' ) ),
				$long
			),
		),
	);
}

/**
 * Product-line labels for admin.
 *
 * @return array<string, string>
 */
function vbx_site_copy_product_line_labels() {
	return array(
		'dan-dung'     => __( 'VBX Dân dụng', 'vbx-theme' ),
		'doanh-nghiep' => __( 'VBX Doanh nghiệp', 'vbx-theme' ),
	);
}

/**
 * Renders scalar site-copy fields for a tab.
 *
 * @param array<string, array{label:string,type:string,rows?:int}> $fields Fields.
 * @param array                                                    $copy   Current copy.
 */
function vbx_site_copy_render_scalar_fields( $fields, $copy ) {
	echo '<table class="form-table" role="presentation">';
	foreach ( $fields as $key => $field ) {
		$val = isset( $copy[ $key ] ) && is_string( $copy[ $key ] ) ? $copy[ $key ] : '';
		$name = 'vbx_site[' . $key . ']';
		$id   = 'vbx_site_' . $key;
		if ( function_exists( 'vbx_theme_options_render_field_row' ) ) {
			vbx_theme_options_render_field_row( $key, $field, $val, $name, $id );
		}
	}
	echo '</table>';
}

/**
 * Renders one FAQ row.
 *
 * @param int    $index Index.
 * @param string $q     Question.
 * @param string $a     Answer.
 */
function vbx_site_copy_render_faq_row( $index, $q = '', $a = '' ) {
	?>
	<div class="vbx-crud__row">
		<div class="vbx-crud__row-head">
			<p class="vbx-crud__row-title"><?php echo esc_html( sprintf( __( 'Câu hỏi %d', 'vbx-theme' ), $index + 1 ) ); ?></p>
			<button type="button" class="button-link-delete vbx-crud__remove"><?php esc_html_e( 'Xóa', 'vbx-theme' ); ?></button>
		</div>
		<div class="vbx-crud__field">
			<label><?php esc_html_e( 'Câu hỏi', 'vbx-theme' ); ?></label>
			<input type="text" name="<?php echo esc_attr( "vbx_site[solutions_faq][$index][q]" ); ?>" value="<?php echo esc_attr( $q ); ?>">
		</div>
		<div class="vbx-crud__field">
			<label><?php esc_html_e( 'Trả lời', 'vbx-theme' ); ?></label>
			<textarea rows="3" name="<?php echo esc_attr( "vbx_site[solutions_faq][$index][a]" ); ?>"><?php echo esc_textarea( $a ); ?></textarea>
		</div>
	</div>
	<?php
}

/**
 * Renders FAQ CRUD form.
 *
 * @param array $faq FAQ rows.
 */
function vbx_site_copy_render_faq_crud( $faq ) {
	if ( ! is_array( $faq ) || empty( $faq ) ) {
		$faq = array(
			array(
				'q' => '',
				'a' => '',
			),
		);
	}
	?>
	<div class="vbx-crud" style="margin-top:1.25rem">
		<h3 style="margin:0 0 0.5rem;font-size:14px"><?php esc_html_e( 'Câu hỏi thường gặp', 'vbx-theme' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Thêm, sửa hoặc xóa từng câu hỏi. Tối đa 8 mục.', 'vbx-theme' ); ?></p>
		<div class="vbx-crud__list" id="vbx-faq-list" data-max="8" data-min="0">
			<?php foreach ( array_values( $faq ) as $i => $row ) : ?>
				<?php
				vbx_site_copy_render_faq_row(
					$i,
					isset( $row['q'] ) ? (string) $row['q'] : '',
					isset( $row['a'] ) ? (string) $row['a'] : ''
				);
				?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button vbx-crud__add" id="vbx-faq-add"><?php esc_html_e( 'Thêm câu hỏi', 'vbx-theme' ); ?></button>
	</div>
	<script type="text/template" id="vbx-faq-row-template">
		<div class="vbx-crud__row">
			<div class="vbx-crud__row-head">
				<p class="vbx-crud__row-title"><?php esc_html_e( 'Câu hỏi', 'vbx-theme' ); ?></p>
				<button type="button" class="button-link-delete vbx-crud__remove"><?php esc_html_e( 'Xóa', 'vbx-theme' ); ?></button>
			</div>
			<div class="vbx-crud__field">
				<label><?php esc_html_e( 'Câu hỏi', 'vbx-theme' ); ?></label>
				<input type="text" name="vbx_site[solutions_faq][__INDEX__][q]" value="">
			</div>
			<div class="vbx-crud__field">
				<label><?php esc_html_e( 'Trả lời', 'vbx-theme' ); ?></label>
				<textarea rows="3" name="vbx_site[solutions_faq][__INDEX__][a]"></textarea>
			</div>
		</div>
	</script>
	<?php
}

/**
 * Renders one feature row.
 *
 * @param string $slug  Product line slug.
 * @param int    $index Index.
 * @param string $text  Feature text.
 */
function vbx_site_copy_render_feature_row( $slug, $index, $text = '' ) {
	?>
	<div class="vbx-crud__row">
		<div class="vbx-crud__row-head">
			<p class="vbx-crud__row-title"><?php echo esc_html( sprintf( __( 'Điểm nổi bật %d', 'vbx-theme' ), $index + 1 ) ); ?></p>
			<button type="button" class="button-link-delete vbx-crud__remove"><?php esc_html_e( 'Xóa', 'vbx-theme' ); ?></button>
		</div>
		<input type="text" name="<?php echo esc_attr( "vbx_site[product_lines][$slug][features][$index]" ); ?>" value="<?php echo esc_attr( $text ); ?>">
	</div>
	<?php
}

/**
 * Renders product-lines CRUD forms.
 *
 * @param array $lines Product lines.
 */
function vbx_site_copy_render_product_lines_crud( $lines ) {
	$labels = vbx_site_copy_product_line_labels();
	foreach ( $labels as $slug => $label ) {
		$line = isset( $lines[ $slug ] ) && is_array( $lines[ $slug ] ) ? $lines[ $slug ] : array();
		$intro = isset( $line['intro'] ) ? (string) $line['intro'] : '';
		$frame = isset( $line['frame_title'] ) ? (string) $line['frame_title'] : '';
		$features = isset( $line['features'] ) && is_array( $line['features'] ) ? array_values( $line['features'] ) : array( '' );
		if ( empty( $features ) ) {
			$features = array( '' );
		}
		?>
		<div class="vbx-product-line">
			<h3><?php echo esc_html( $label ); ?></h3>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( "vbx_line_{$slug}_intro" ); ?>"><?php esc_html_e( 'Giới thiệu', 'vbx-theme' ); ?></label></th>
					<td>
						<textarea class="large-text" rows="3" id="<?php echo esc_attr( "vbx_line_{$slug}_intro" ); ?>" name="<?php echo esc_attr( "vbx_site[product_lines][$slug][intro]" ); ?>"><?php echo esc_textarea( $intro ); ?></textarea>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( "vbx_line_{$slug}_frame" ); ?>"><?php esc_html_e( 'Tiêu đề khung', 'vbx-theme' ); ?></label></th>
					<td>
						<input class="regular-text" type="text" id="<?php echo esc_attr( "vbx_line_{$slug}_frame" ); ?>" name="<?php echo esc_attr( "vbx_site[product_lines][$slug][frame_title]" ); ?>" value="<?php echo esc_attr( $frame ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Điểm nổi bật', 'vbx-theme' ); ?></th>
					<td>
						<div class="vbx-crud vbx-features">
							<div class="vbx-crud__list vbx-features-list" data-slug="<?php echo esc_attr( $slug ); ?>" data-max="8" data-min="0">
								<?php foreach ( $features as $i => $feat ) : ?>
									<?php vbx_site_copy_render_feature_row( $slug, $i, (string) $feat ); ?>
								<?php endforeach; ?>
							</div>
							<button type="button" class="button vbx-crud__add vbx-features-add" data-slug="<?php echo esc_attr( $slug ); ?>"><?php esc_html_e( 'Thêm điểm nổi bật', 'vbx-theme' ); ?></button>
						</div>
					</td>
				</tr>
			</table>
		</div>
		<?php
	}
	?>
	<script type="text/template" id="vbx-feature-row-template">
		<div class="vbx-crud__row">
			<div class="vbx-crud__row-head">
				<p class="vbx-crud__row-title"><?php esc_html_e( 'Điểm nổi bật', 'vbx-theme' ); ?></p>
				<button type="button" class="button-link-delete vbx-crud__remove"><?php esc_html_e( 'Xóa', 'vbx-theme' ); ?></button>
			</div>
			<input type="text" name="vbx_site[product_lines][__SLUG__][features][__INDEX__]" value="">
		</div>
	</script>
	<?php
}

/**
 * Renders one site-copy tab panel body.
 *
 * @param string $tab_id Tab id.
 */
function vbx_site_copy_render_tab( $tab_id ) {
	$copy   = vbx_get_site_copy();
	$groups = vbx_site_copy_tab_fields();

	if ( isset( $groups[ $tab_id ] ) ) {
		vbx_site_copy_render_scalar_fields( $groups[ $tab_id ], $copy );
	}

	if ( 'solutions' === $tab_id ) {
		vbx_site_copy_render_faq_crud( isset( $copy['solutions_faq'] ) ? $copy['solutions_faq'] : array() );
	}

	if ( 'products' === $tab_id ) {
		vbx_site_copy_render_product_lines_crud( isset( $copy['product_lines'] ) ? $copy['product_lines'] : array() );
	}
}

/**
 * Saves site-copy fields from Theme Options form (array POST, no JSON).
 */
function vbx_site_copy_handle_admin_save() {
	if ( ! isset( $_POST['vbx_site'] ) || ! is_array( $_POST['vbx_site'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}
	$raw = wp_unslash( $_POST['vbx_site'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	// Ensure FAQ key exists when solutions tab fields are present so emptying the list persists.
	if ( ! isset( $raw['solutions_faq'] ) && ( isset( $raw['solutions_title'] ) || isset( $raw['solutions_faq_title'] ) ) ) {
		$raw['solutions_faq'] = array();
	}

	vbx_update_site_copy( $raw );
}
add_action( 'admin_post_vbx_theme_options_save', 'vbx_site_copy_handle_admin_save', 5 );
