<?php
/**
 * Front page (Trang chủ) editable content via post meta.
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta key for serialized home content.
 */
define( 'VBX_HOME_META_KEY', '_vbx_home' );

/**
 * Default front-page content (fallback when meta empty).
 *
 * @return array
 */
function vbx_home_defaults() {
	return array(
		'hero_badge'              => __( 'VBX // SECURITY & INTELLIGENCE', 'vbx-theme' ),
		'hero_headline_1'         => __( 'Làm chủ công nghệ', 'vbx-theme' ),
		'hero_headline_2'         => __( 'Kiến tạo giải pháp an ninh toàn diện', 'vbx-theme' ),
		'hero_text'               => __( 'VBX mang đến những giải pháp giám sát, kiểm soát ra vào và quản lý tập trung, đáp ứng nhu cầu từ không gian dân dụng đến hệ thống doanh nghiệp.', 'vbx-theme' ),
		'hero_cta_primary'        => __( 'Liên hệ tư vấn', 'vbx-theme' ),
		'hero_cta_primary_url'    => '/lien-he/',
		'hero_cta_secondary'      => __( 'Xem dự án', 'vbx-theme' ),
		'hero_cta_secondary_url'  => '',

		'solutions_eyebrow'       => __( 'Giải pháp', 'vbx-theme' ),
		'solutions_title'         => __( 'Giải pháp an ninh tích hợp', 'vbx-theme' ),
		'solutions_lead'          => __( 'VBX kết hợp công nghệ giám sát thông minh, kiểm soát ra vào và phần mềm quản lý tập trung, mang đến các giải pháp hỗ trợ phát hiện, cảnh báo và quản lý an ninh phù hợp với từng môi trường ứng dụng.', 'vbx-theme' ),
		'solutions_more'          => __( 'Tất cả giải pháp', 'vbx-theme' ),

		'products_eyebrow'        => __( 'Sản phẩm', 'vbx-theme' ),
		'products_title'          => __( 'Các sản phẩm ứng dụng nền tảng công nghệ VBX', 'vbx-theme' ),
		'products_lead'           => __( 'Từ giám sát cá nhân đến quản lý hệ thống quy mô lớn, VBX phát triển các giải pháp phần mềm phù hợp với từng nhu cầu sử dụng và vận hành.', 'vbx-theme' ),
		'products'                => array(
			array(
				'label'    => __( 'Dân dụng', 'vbx-theme' ),
				'title'    => __( 'VBX Dân Dụng', 'vbx-theme' ),
				'text'     => __( 'Ứng dụng VBX giúp người dùng theo dõi và quản lý camera ngay trên thiết bị di động, mang đến trải nghiệm giám sát thuận tiện cho gia đình, cửa hàng và không gian cá nhân.', 'vbx-theme' ),
				'cta'      => __( 'Xem dòng Dân Dụng', 'vbx-theme' ),
				'line'     => 'dan-dung',
				'url'      => '',
				'image_id' => 0,
				'modifier' => 'home',
			),
			array(
				'label'    => __( 'Doanh nghiệp', 'vbx-theme' ),
				'title'    => __( 'VBX Doanh Nghiệp', 'vbx-theme' ),
				'text'     => __( 'Nền tảng phần mềm quản lý an ninh tập trung, hỗ trợ giám sát, quản lý dữ liệu và vận hành hệ thống hiệu quả. Với khả năng tùy biến linh hoạt theo đặc thù từng hệ thống, VBX đáp ứng nhu cầu quản lý và triển khai của doanh nghiệp, tổ chức ở nhiều quy mô khác nhau.', 'vbx-theme' ),
				'cta'      => __( 'Xem dòng Doanh Nghiệp', 'vbx-theme' ),
				'line'     => 'doanh-nghiep',
				'url'      => '',
				'image_id' => 0,
				'modifier' => 'biz',
			),
		),

		'partners_eyebrow'        => __( 'Đối tác', 'vbx-theme' ),
		'partners_title'          => __( 'Đối tác của VBX', 'vbx-theme' ),
		'partners_lead'           => __( 'Các tổ chức và thương hiệu đồng hành cùng VBX.', 'vbx-theme' ),
		'partners'                => array( '', '', '', '', '', '' ),

		'projects_eyebrow'        => __( 'Dự án', 'vbx-theme' ),
		'projects_title'          => __( 'Dự án tiêu biểu', 'vbx-theme' ),
		'projects_lead'           => __( 'Từ hệ thống giám sát an ninh đến các giải pháp quản lý và cảnh báo chuyên ngành, VBX đồng hành cùng khách hàng trong việc triển khai công nghệ phù hợp với đặc thù vận hành của từng công trình, từng lĩnh vực.', 'vbx-theme' ),
		'projects_more'           => __( 'Tất cả dự án', 'vbx-theme' ),

		'why_eyebrow'             => __( 'VBX', 'vbx-theme' ),
		'why_title'               => __( 'Tại sao nên chọn VBX?', 'vbx-theme' ),
		'why_lead'                => __( 'VBX Technology phát triển, cung cấp và tích hợp các giải pháp an ninh thông minh, từ giám sát, kiểm soát ra vào đến quản lý tập trung. Với nền tảng VBX Platform do chính mình phát triển, VBX chủ động tùy biến giải pháp theo đặc thù từng hệ thống, đồng hành cùng khách hàng từ tư vấn, triển khai đến hỗ trợ vận hành lâu dài.', 'vbx-theme' ),
		'why_reasons'             => array(
			__( 'Đồng hành từ tư vấn, thiết kế đến triển khai và hỗ trợ vận hành.', 'vbx-theme' ),
			__( 'Linh hoạt theo quy mô — từ hộ gia đình đến hệ thống doanh nghiệp đa điểm.', 'vbx-theme' ),
			__( 'Ưu tiên giải pháp ổn định, dễ sử dụng và mở rộng lâu dài.', 'vbx-theme' ),
		),
		'why_cta'                 => __( 'Về VBX', 'vbx-theme' ),
		'why_cta_url'             => '/gioi-thieu/',
		'why_tagline'             => __( 'Capture. Intelligence. Everywhere.', 'vbx-theme' ),
	);
}

/**
 * Whether a page is the Reading Settings front page.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function vbx_is_home_page( $post_id ) {
	return 'page' === get_option( 'show_on_front' )
		&& (int) get_option( 'page_on_front' ) === (int) $post_id;
}

/**
 * Front page ID from Reading Settings (0 if not set).
 *
 * @return int
 */
function vbx_get_front_page_id() {
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		return 0;
	}
	return (int) get_option( 'page_on_front' );
}

/**
 * Resolves a stored URL/path (relative → home_url). Empty uses $fallback.
 *
 * @param string $url      URL or path.
 * @param string $fallback Absolute URL when empty.
 * @return string
 */
function vbx_home_resolve_url( $url, $fallback = '' ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return $fallback ? $fallback : home_url( '/' );
	}
	if ( preg_match( '#^https?://#i', $url ) ) {
		return $url;
	}
	return home_url( '/' . ltrim( $url, '/' ) );
}

/**
 * Default product-band image URL for a CSS modifier.
 *
 * @param string $modifier home|biz.
 * @return string
 */
function vbx_home_default_product_image( $modifier ) {
	$file = ( 'biz' === $modifier ) ? 'product-band-biz.png' : 'product-band-home.png';
	return VBX_THEME_URI . '/assets/images/' . $file;
}

/**
 * Product band image URL (attachment override or theme default).
 *
 * @param array $band Band row.
 * @return string
 */
function vbx_home_product_image_url( $band ) {
	$image_id = isset( $band['image_id'] ) ? (int) $band['image_id'] : 0;
	if ( $image_id > 0 ) {
		$url = wp_get_attachment_image_url( $image_id, 'large' );
		if ( $url ) {
			return $url;
		}
	}
	$modifier = isset( $band['modifier'] ) ? (string) $band['modifier'] : 'home';
	return vbx_home_default_product_image( $modifier );
}

/**
 * Product band CTA URL.
 *
 * @param array $band Band row.
 * @return string
 */
function vbx_home_product_url( $band ) {
	if ( ! empty( $band['url'] ) && is_string( $band['url'] ) ) {
		return vbx_home_resolve_url( $band['url'] );
	}
	$line = isset( $band['line'] ) ? (string) $band['line'] : '';
	if ( $line && function_exists( 'vbx_get_product_line_url' ) ) {
		return vbx_get_product_line_url( $line );
	}
	return home_url( '/san-pham/' );
}

/**
 * Gets merged home content for the front page.
 *
 * @param int $post_id Post ID (defaults to page_on_front).
 * @return array
 */
function vbx_get_home_content( $post_id = 0 ) {
	static $cache = array();

	$post_id = $post_id ? (int) $post_id : vbx_get_front_page_id();
	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}

	$defaults = vbx_home_defaults();
	$saved    = $post_id ? get_post_meta( $post_id, VBX_HOME_META_KEY, true ) : array();

	if ( ! is_array( $saved ) || empty( $saved ) ) {
		$cache[ $post_id ] = $defaults;
		return $defaults;
	}

	$data = $defaults;

	$scalars = array(
		'hero_badge',
		'hero_headline_1',
		'hero_headline_2',
		'hero_text',
		'hero_cta_primary',
		'hero_cta_primary_url',
		'hero_cta_secondary',
		'hero_cta_secondary_url',
		'solutions_eyebrow',
		'solutions_title',
		'solutions_lead',
		'solutions_more',
		'products_eyebrow',
		'products_title',
		'products_lead',
		'partners_eyebrow',
		'partners_title',
		'partners_lead',
		'projects_eyebrow',
		'projects_title',
		'projects_lead',
		'projects_more',
		'why_eyebrow',
		'why_title',
		'why_lead',
		'why_cta',
		'why_cta_url',
		'why_tagline',
	);

	foreach ( $scalars as $key ) {
		if ( isset( $saved[ $key ] ) && is_string( $saved[ $key ] ) && '' !== trim( $saved[ $key ] ) ) {
			$data[ $key ] = $saved[ $key ];
		}
	}

	// Secondary CTA URL and partners may intentionally be empty — allow blank override.
	if ( array_key_exists( 'hero_cta_secondary_url', $saved ) && is_string( $saved['hero_cta_secondary_url'] ) ) {
		$data['hero_cta_secondary_url'] = $saved['hero_cta_secondary_url'];
	}

	if ( ! empty( $saved['products'] ) && is_array( $saved['products'] ) ) {
		foreach ( array_values( $saved['products'] ) as $i => $row ) {
			if ( $i > 1 || ! is_array( $row ) ) {
				continue;
			}
			foreach ( array( 'label', 'title', 'text', 'cta', 'line', 'url', 'modifier' ) as $field ) {
				if ( isset( $row[ $field ] ) && is_string( $row[ $field ] ) && '' !== trim( $row[ $field ] ) ) {
					$data['products'][ $i ][ $field ] = $row[ $field ];
				}
			}
			if ( isset( $row['image_id'] ) ) {
				$data['products'][ $i ]['image_id'] = absint( $row['image_id'] );
			}
		}
	}

	if ( isset( $saved['partners'] ) && is_array( $saved['partners'] ) ) {
		$partners = array();
		foreach ( array_slice( array_values( $saved['partners'] ), 0, 12 ) as $name ) {
			if ( is_string( $name ) ) {
				$partners[] = $name;
			}
		}
		// Pad to at least 6 admin slots.
		while ( count( $partners ) < 6 ) {
			$partners[] = '';
		}
		$data['partners'] = $partners;
	}

	if ( ! empty( $saved['why_reasons'] ) && is_array( $saved['why_reasons'] ) ) {
		foreach ( array_values( $saved['why_reasons'] ) as $i => $reason ) {
			if ( $i > 2 || ! is_string( $reason ) || '' === trim( $reason ) ) {
				continue;
			}
			$data['why_reasons'][ $i ] = $reason;
		}
	}

	$cache[ $post_id ] = $data;
	return $data;
}

/**
 * Non-empty partner names for the front page (meta + filter).
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function vbx_get_home_partners( $post_id = 0 ) {
	$data     = vbx_get_home_content( $post_id );
	$partners = array();
	foreach ( (array) $data['partners'] as $name ) {
		$name = trim( (string) $name );
		if ( '' !== $name ) {
			$partners[] = $name;
		}
	}
	/**
	 * Filter partner names shown on the homepage.
	 *
	 * @param string[] $partners Partner names.
	 */
	return array_values( apply_filters( 'vbx_home_partners', $partners ) );
}

/**
 * Admin field helper (shared style with About).
 *
 * @param string $name  Input name.
 * @param string $label Label.
 * @param string $value Value.
 * @param string $type  text|textarea|url|number.
 * @param int    $rows  Textarea rows.
 */
function vbx_home_admin_field( $name, $label, $value, $type = 'text', $rows = 2 ) {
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
 * Registers the Home content metabox.
 */
function vbx_home_add_meta_box() {
	add_meta_box(
		'vbx_home_content',
		__( 'Nội dung trang chủ', 'vbx-theme' ),
		'vbx_home_render_meta_box',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'vbx_home_add_meta_box' );

/**
 * Renders Home metabox.
 *
 * @param WP_Post $post Post.
 */
function vbx_home_render_meta_box( $post ) {
	if ( ! vbx_is_home_page( $post->ID ) ) {
		echo '<p>' . esc_html__( 'Chỉ hiện khi trang này được chọn làm Trang chủ (Cài đặt → Đọc).', 'vbx-theme' ) . '</p>';
		return;
	}

	$data = vbx_get_home_content( $post->ID );
	wp_nonce_field( 'vbx_home_save', 'vbx_home_nonce' );
	?>
	<style>
		.vbx-home-meta details { margin: 0 0 1rem; border: 1px solid #dcdcde; padding: 0.5rem 1rem 1rem; background: #fff; }
		.vbx-home-meta summary { cursor: pointer; font-weight: 600; padding: 0.5rem 0; }
		.vbx-home-meta .vbx-home-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; }
		.vbx-home-meta .vbx-home-card { border: 1px solid #eee; padding: 0.75rem 1rem; background: #f6f7f7; }
	</style>
	<div class="vbx-home-meta">
		<details open>
			<summary><?php esc_html_e( 'Hero', 'vbx-theme' ); ?></summary>
			<?php
			vbx_home_admin_field( 'vbx_home[hero_badge]', __( 'Badge', 'vbx-theme' ), $data['hero_badge'] );
			vbx_home_admin_field( 'vbx_home[hero_headline_1]', __( 'Headline dòng 1', 'vbx-theme' ), $data['hero_headline_1'] );
			vbx_home_admin_field( 'vbx_home[hero_headline_2]', __( 'Headline dòng 2', 'vbx-theme' ), $data['hero_headline_2'] );
			vbx_home_admin_field( 'vbx_home[hero_text]', __( 'Mô tả', 'vbx-theme' ), $data['hero_text'], 'textarea', 3 );
			vbx_home_admin_field( 'vbx_home[hero_cta_primary]', __( 'Nút chính', 'vbx-theme' ), $data['hero_cta_primary'] );
			vbx_home_admin_field( 'vbx_home[hero_cta_primary_url]', __( 'URL nút chính', 'vbx-theme' ), $data['hero_cta_primary_url'] );
			vbx_home_admin_field( 'vbx_home[hero_cta_secondary]', __( 'Nút phụ', 'vbx-theme' ), $data['hero_cta_secondary'] );
			vbx_home_admin_field( 'vbx_home[hero_cta_secondary_url]', __( 'URL nút phụ (trống = archive Dự án)', 'vbx-theme' ), $data['hero_cta_secondary_url'] );
			?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Giải pháp (tiêu đề mục)', 'vbx-theme' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Danh sách thẻ giải pháp lấy từ CPT Giải pháp (teaser trang chủ trên từng bài).', 'vbx-theme' ); ?></p>
			<?php
			vbx_home_admin_field( 'vbx_home[solutions_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['solutions_eyebrow'] );
			vbx_home_admin_field( 'vbx_home[solutions_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['solutions_title'] );
			vbx_home_admin_field( 'vbx_home[solutions_lead]', __( 'Lead', 'vbx-theme' ), $data['solutions_lead'], 'textarea', 3 );
			vbx_home_admin_field( 'vbx_home[solutions_more]', __( 'Nút xem tất cả', 'vbx-theme' ), $data['solutions_more'] );
			?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Sản phẩm', 'vbx-theme' ); ?></summary>
			<?php
			vbx_home_admin_field( 'vbx_home[products_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['products_eyebrow'] );
			vbx_home_admin_field( 'vbx_home[products_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['products_title'] );
			vbx_home_admin_field( 'vbx_home[products_lead]', __( 'Lead', 'vbx-theme' ), $data['products_lead'], 'textarea', 3 );
			?>
			<div class="vbx-home-grid">
				<?php foreach ( $data['products'] as $i => $band ) : ?>
					<div class="vbx-home-card">
						<strong><?php echo esc_html( sprintf( __( 'Dòng sản phẩm %d', 'vbx-theme' ), $i + 1 ) ); ?></strong>
						<?php
						vbx_home_admin_field( "vbx_home[products][$i][label]", __( 'Nhãn', 'vbx-theme' ), $band['label'] );
						vbx_home_admin_field( "vbx_home[products][$i][title]", __( 'Tiêu đề', 'vbx-theme' ), $band['title'] );
						vbx_home_admin_field( "vbx_home[products][$i][text]", __( 'Mô tả', 'vbx-theme' ), $band['text'], 'textarea', 4 );
						vbx_home_admin_field( "vbx_home[products][$i][cta]", __( 'Nút CTA', 'vbx-theme' ), $band['cta'] );
						vbx_home_admin_field( "vbx_home[products][$i][line]", __( 'Slug taxonomy (dan-dung / doanh-nghiep)', 'vbx-theme' ), $band['line'] );
						vbx_home_admin_field( "vbx_home[products][$i][url]", __( 'URL tùy chỉnh (trống = theo taxonomy)', 'vbx-theme' ), $band['url'] );
						vbx_home_admin_field( "vbx_home[products][$i][image_id]", __( 'ID ảnh Media (0 = ảnh theme mặc định)', 'vbx-theme' ), (string) (int) $band['image_id'], 'number' );
						printf(
							'<input type="hidden" name="vbx_home[products][%1$d][modifier]" value="%2$s">',
							(int) $i,
							esc_attr( $band['modifier'] )
						);
						?>
					</div>
				<?php endforeach; ?>
			</div>
		</details>

		<details>
			<summary><?php esc_html_e( 'Đối tác', 'vbx-theme' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Để trống toàn bộ thì mục Đối tác ẩn trên trang chủ.', 'vbx-theme' ); ?></p>
			<?php
			vbx_home_admin_field( 'vbx_home[partners_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['partners_eyebrow'] );
			vbx_home_admin_field( 'vbx_home[partners_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['partners_title'] );
			vbx_home_admin_field( 'vbx_home[partners_lead]', __( 'Lead', 'vbx-theme' ), $data['partners_lead'], 'textarea', 2 );
			foreach ( $data['partners'] as $i => $name ) {
				vbx_home_admin_field(
					"vbx_home[partners][$i]",
					sprintf( /* translators: %d: partner slot */ __( 'Đối tác %d', 'vbx-theme' ), $i + 1 ),
					$name
				);
			}
			?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Dự án (tiêu đề mục)', 'vbx-theme' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Danh sách thẻ dự án lấy từ CPT Dự án.', 'vbx-theme' ); ?></p>
			<?php
			vbx_home_admin_field( 'vbx_home[projects_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['projects_eyebrow'] );
			vbx_home_admin_field( 'vbx_home[projects_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['projects_title'] );
			vbx_home_admin_field( 'vbx_home[projects_lead]', __( 'Lead', 'vbx-theme' ), $data['projects_lead'], 'textarea', 3 );
			vbx_home_admin_field( 'vbx_home[projects_more]', __( 'Nút xem tất cả', 'vbx-theme' ), $data['projects_more'] );
			?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Tại sao chọn VBX', 'vbx-theme' ); ?></summary>
			<?php
			vbx_home_admin_field( 'vbx_home[why_eyebrow]', __( 'Eyebrow', 'vbx-theme' ), $data['why_eyebrow'] );
			vbx_home_admin_field( 'vbx_home[why_title]', __( 'Tiêu đề', 'vbx-theme' ), $data['why_title'] );
			vbx_home_admin_field( 'vbx_home[why_lead]', __( 'Lead', 'vbx-theme' ), $data['why_lead'], 'textarea', 4 );
			foreach ( $data['why_reasons'] as $i => $reason ) {
				vbx_home_admin_field(
					"vbx_home[why_reasons][$i]",
					sprintf( /* translators: %d: reason number */ __( 'Lý do %d', 'vbx-theme' ), $i + 1 ),
					$reason,
					'textarea',
					2
				);
			}
			vbx_home_admin_field( 'vbx_home[why_cta]', __( 'Nút CTA', 'vbx-theme' ), $data['why_cta'] );
			vbx_home_admin_field( 'vbx_home[why_cta_url]', __( 'URL CTA', 'vbx-theme' ), $data['why_cta_url'] );
			vbx_home_admin_field( 'vbx_home[why_tagline]', __( 'Tagline panel', 'vbx-theme' ), $data['why_tagline'] );
			?>
		</details>
	</div>
	<?php
}

/**
 * Sanitizes a Home config array (metabox or MCP JSON).
 *
 * @param array $raw Raw config.
 * @return array
 */
function vbx_home_sanitize_config_array( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$clean = array();

	$text_keys = array(
		'hero_badge',
		'hero_headline_1',
		'hero_headline_2',
		'hero_cta_primary',
		'hero_cta_primary_url',
		'hero_cta_secondary',
		'hero_cta_secondary_url',
		'solutions_eyebrow',
		'solutions_title',
		'solutions_more',
		'products_eyebrow',
		'products_title',
		'partners_eyebrow',
		'partners_title',
		'projects_eyebrow',
		'projects_title',
		'projects_more',
		'why_eyebrow',
		'why_title',
		'why_cta',
		'why_cta_url',
		'why_tagline',
	);

	$textarea_keys = array(
		'hero_text',
		'solutions_lead',
		'products_lead',
		'partners_lead',
		'projects_lead',
		'why_lead',
	);

	foreach ( $text_keys as $key ) {
		if ( isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ) {
			$clean[ $key ] = sanitize_text_field( (string) $raw[ $key ] );
		}
	}
	foreach ( $textarea_keys as $key ) {
		if ( isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ) {
			$clean[ $key ] = sanitize_textarea_field( (string) $raw[ $key ] );
		}
	}

	$clean['products'] = array();
	if ( ! empty( $raw['products'] ) && is_array( $raw['products'] ) ) {
		foreach ( array_slice( array_values( $raw['products'] ), 0, 2 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean['products'][] = array(
				'label'    => isset( $row['label'] ) ? sanitize_text_field( (string) $row['label'] ) : '',
				'title'    => isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '',
				'text'     => isset( $row['text'] ) ? sanitize_textarea_field( (string) $row['text'] ) : '',
				'cta'      => isset( $row['cta'] ) ? sanitize_text_field( (string) $row['cta'] ) : '',
				'line'     => isset( $row['line'] ) ? sanitize_title( (string) $row['line'] ) : '',
				'url'      => isset( $row['url'] ) ? sanitize_text_field( (string) $row['url'] ) : '',
				'image_id' => isset( $row['image_id'] ) ? absint( $row['image_id'] ) : 0,
				'modifier' => isset( $row['modifier'] ) ? sanitize_key( (string) $row['modifier'] ) : 'home',
			);
		}
	}

	$clean['partners'] = array();
	if ( isset( $raw['partners'] ) && is_array( $raw['partners'] ) ) {
		foreach ( array_slice( array_values( $raw['partners'] ), 0, 12 ) as $name ) {
			$clean['partners'][] = sanitize_text_field( (string) $name );
		}
	}

	$clean['why_reasons'] = array();
	if ( ! empty( $raw['why_reasons'] ) && is_array( $raw['why_reasons'] ) ) {
		foreach ( array_slice( array_values( $raw['why_reasons'] ), 0, 3 ) as $reason ) {
			$clean['why_reasons'][] = sanitize_textarea_field( (string) $reason );
		}
	}

	return $clean;
}

/**
 * Saves Home meta.
 *
 * @param int $post_id Post ID.
 */
function vbx_home_save_meta( $post_id ) {
	if ( ! isset( $_POST['vbx_home_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vbx_home_nonce'] ) ), 'vbx_home_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'page' !== get_post_type( $post_id ) || ! vbx_is_home_page( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['vbx_home'] ) || ! is_array( $_POST['vbx_home'] ) ) {
		return;
	}

	$raw   = wp_unslash( $_POST['vbx_home'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$clean = vbx_home_sanitize_config_array( $raw );
	update_post_meta( $post_id, VBX_HOME_META_KEY, $clean );
}
add_action( 'save_post_page', 'vbx_home_save_meta' );
