<?php
/**
 * Solution custom post type.
 *
 * @package VBX_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the solution CPT.
 */
function vbx_core_register_solution_cpt() {
	$labels = array(
		'name'               => __( 'Giải pháp', 'vbx-core' ),
		'singular_name'      => __( 'Giải pháp', 'vbx-core' ),
		'menu_name'          => __( 'Giải pháp', 'vbx-core' ),
		'name_admin_bar'     => __( 'Giải pháp', 'vbx-core' ),
		'add_new'            => __( 'Thêm mới', 'vbx-core' ),
		'add_new_item'       => __( 'Thêm giải pháp mới', 'vbx-core' ),
		'new_item'           => __( 'Giải pháp mới', 'vbx-core' ),
		'edit_item'          => __( 'Sửa giải pháp', 'vbx-core' ),
		'view_item'          => __( 'Xem giải pháp', 'vbx-core' ),
		'all_items'          => __( 'Tất cả giải pháp', 'vbx-core' ),
		'search_items'       => __( 'Tìm giải pháp', 'vbx-core' ),
		'not_found'          => __( 'Không tìm thấy giải pháp.', 'vbx-core' ),
		'not_found_in_trash' => __( 'Không có giải pháp trong thùng rác.', 'vbx-core' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'giai-phap' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 19,
		'menu_icon'          => 'dashicons-shield',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes' ),
	);

	register_post_type( 'solution', $args );
}
add_action( 'init', 'vbx_core_register_solution_cpt' );

/**
 * Seeds default solutions once when the CPT is empty.
 */
function vbx_core_maybe_seed_solutions() {
	if ( get_option( 'vbx_core_solutions_seeded' ) ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'solution',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		update_option( 'vbx_core_solutions_seeded', 1, false );
		return;
	}

	$items = vbx_core_default_solutions_seed();
	foreach ( $items as $index => $item ) {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'solution',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_excerpt' => $item['short'],
				'post_content' => $item['solution_intro'],
				'menu_order'   => $index + 1,
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		update_post_meta( $post_id, 'vbx_home_text', $item['home_text'] );
		update_post_meta( $post_id, 'vbx_banner', $item['banner'] );
		update_post_meta( $post_id, 'vbx_problems_intro', $item['problems_intro'] );
		update_post_meta( $post_id, 'vbx_solution_title', $item['solution_title'] );
		update_post_meta( $post_id, 'vbx_solution_lead', $item['solution_lead'] );
		update_post_meta( $post_id, 'vbx_problems', wp_json_encode( $item['problems'], JSON_UNESCAPED_UNICODE ) );
		update_post_meta( $post_id, 'vbx_solution_features', wp_json_encode( $item['features'], JSON_UNESCAPED_UNICODE ) );
		update_post_meta( $post_id, 'vbx_faqs', wp_json_encode( $item['faqs'], JSON_UNESCAPED_UNICODE ) );
	}

	update_option( 'vbx_core_solutions_seeded', 1, false );
	flush_rewrite_rules( false );
}
add_action( 'init', 'vbx_core_maybe_seed_solutions', 30 );

/**
 * One-shot copy refresh for home solution cards (titles + teasers + order).
 */
function vbx_core_maybe_refresh_solution_home_copy() {
	$version = '2026-03-20-home-cards';
	if ( get_option( 'vbx_core_solution_home_copy_version' ) === $version ) {
		return;
	}

	$updates = array(
		'camera-giam-sat'  => array(
			'title'     => 'Giám sát và cảnh báo thông minh',
			'home_text' => 'Giải pháp camera thông minh hỗ trợ giám sát, phát hiện và cảnh báo các tình huống bất thường, đáp ứng nhu cầu bảo đảm an ninh, nhận diện phương tiện, theo dõi nhiệt độ, và giám sát chuyên sâu trong nhiều lĩnh vực ứng dụng.',
			'menu_order'=> 1,
		),
		'kiem-soat-ra-vao' => array(
			'title'     => 'Kiểm soát ra vào',
			'home_text' => 'Giải pháp kiểm soát và quản lý hoạt động ra vào, hỗ trợ nâng cao an toàn, thuận tiện trong sử dụng và hiệu quả quản lý tại các công trình, tòa nhà và doanh nghiệp.',
			'menu_order'=> 2,
		),
		'vms'              => array(
			'title'     => 'Phần mềm quản lý tập trung VBX',
			'home_text' => 'Phần mềm VBX hỗ trợ quản lý tập trung hệ thống an ninh, giúp người vận hành theo dõi và quản lý thuận tiện hơn trên một nền tảng thống nhất',
			'menu_order'=> 3,
		),
	);

	foreach ( $updates as $slug => $data ) {
		$posts = get_posts(
			array(
				'post_type'      => 'solution',
				'name'           => $slug,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( empty( $posts ) ) {
			continue;
		}
		$post_id = (int) $posts[0];
		wp_update_post(
			array(
				'ID'         => $post_id,
				'post_title' => $data['title'],
				'menu_order' => $data['menu_order'],
			)
		);
		update_post_meta( $post_id, 'vbx_home_text', $data['home_text'] );
	}

	update_option( 'vbx_core_solution_home_copy_version', $version, false );
}
add_action( 'init', 'vbx_core_maybe_refresh_solution_home_copy', 31 );

/**
 * Default solution seed payload.
 *
 * @return array<int, array<string, mixed>>
 */
function vbx_core_default_solutions_seed() {
	return array(
		array(
			'slug'           => 'camera-giam-sat',
			'title'          => 'Giám sát và cảnh báo thông minh',
			'short'          => 'Hệ thống camera quan sát cho toà nhà, nhà máy và khu vực ngoài trời, hình ảnh sắc nét, ghi hình liên tục và dễ dàng xem lại khi cần.',
			'home_text'      => 'Giải pháp camera thông minh hỗ trợ giám sát, phát hiện và cảnh báo các tình huống bất thường, đáp ứng nhu cầu bảo đảm an ninh, nhận diện phương tiện, theo dõi nhiệt độ, và giám sát chuyên sâu trong nhiều lĩnh vực ứng dụng.',
			'banner'         => 'Hình ảnh rõ, lưu trữ tin cậy và xem lại nhanh khi có sự cố.',
			'problems_intro' => 'Camera có mặt khắp nơi nhưng không phải hệ thống nào cũng đủ dùng khi cần: hình ảnh khó xem, dữ liệu phân tán và việc xem lại mất nhiều công sức.',
			'solution_title' => 'Giải pháp camera giám sát',
			'solution_lead'  => 'Giám sát tập trung đa khu vực',
			'solution_intro' => 'Mọi tín hiệu cảnh báo được đồng bộ về trung tâm điều hành để xử lý kịp thời. Nhờ tích hợp phần mềm quản lý video, người vận hành có thể theo dõi trực tiếp và tra cứu sự kiện của nhiều địa điểm trên cùng một màn hình — bao quát trong nhà lẫn ngoài trời với chất lượng hình ảnh phù hợp từng vị trí lắp đặt.',
			'problems'       => array(
				array(
					'title' => 'Hình ảnh kém',
					'text'  => 'Camera cũ, đặt sai vị trí hay chọn sai loại thiết bị cho ra hình mờ, thiếu góc nhìn, khó làm căn cứ khi cần xác minh sự việc.',
				),
				array(
					'title' => 'Môi trường khắc nghiệt',
					'text'  => 'Ban đêm thiếu sáng, ngoài trời chịu mưa nắng: nếu thiết bị không phù hợp, chất lượng hình ảnh giảm đúng lúc cần quan sát nhất.',
				),
				array(
					'title' => 'Dữ liệu rải rác',
					'text'  => 'Mỗi điểm một đầu ghi riêng, muốn xem hình phải đến tận nơi nên rất khó theo dõi chung nhiều khu vực.',
				),
				array(
					'title' => 'Xem lại mất công',
					'text'  => 'Dò một sự việc trong hàng giờ video ghi hình đòi hỏi nhiều nhân lực và dễ bỏ sót chi tiết quan trọng.',
				),
			),
			'features'       => array(
				array(
					'title' => 'Giám sát trực quan',
					'text'  => 'Cung cấp hình ảnh theo thời gian thực tại các khu vực trọng yếu, giúp nắm bắt tình hình từ xa qua điện thoại hoặc máy tính.',
				),
				array(
					'title' => 'Tăng cường an ninh',
					'text'  => 'Sự xuất hiện của camera làm giảm đáng kể ý định trộm cắp, phá hoại tài sản của các đối tượng xấu.',
				),
				array(
					'title' => 'Lưu trữ và trích xuất',
					'text'  => 'Khi xảy ra sự cố (mất cắp, tranh chấp, tai nạn), dữ liệu video là bằng chứng chính xác và khách quan để phục vụ điều tra.',
				),
				array(
					'title' => 'Tích hợp công nghệ',
					'text'  => 'Các dòng camera hiện đại hỗ trợ nhận diện khuôn mặt, cảnh báo xâm nhập, đếm người và phát hiện hành vi bất thường để gửi cảnh báo ngay.',
				),
			),
			'faqs'           => array(
				array(
					'q' => 'Nên chọn loại camera nào cho công trình của tôi?',
					'a' => 'Tuỳ vị trí lắp đặt (trong nhà, ngoài trời), góc quan sát và yêu cầu hình ảnh. VBX khảo sát rồi đề xuất loại thiết bị phù hợp.',
				),
				array(
					'q' => 'VBX có dùng lại camera đang có không?',
					'a' => 'Giải pháp quản lý video của VBX tích hợp được với hầu hết các dòng camera. Khả năng dùng lại từng thiết bị cụ thể được đánh giá khi khảo sát.',
				),
				array(
					'q' => 'Dữ liệu hình ảnh lưu được bao lâu?',
					'a' => 'Phụ thuộc số lượng camera, độ phân giải và dung lượng lưu trữ theo yêu cầu, được tính toán khi thiết kế hệ thống.',
				),
				array(
					'q' => 'Chi phí và thời gian triển khai là bao nhiêu?',
					'a' => 'Phụ thuộc quy mô và hạng mục của từng công trình. VBX đề xuất phương án và báo giá sau khi khảo sát.',
				),
			),
		),
		array(
			'slug'           => 'kiem-soat-ra-vao',
			'title'          => 'Kiểm soát ra vào',
			'short'          => 'Quản lý ai được vào khu vực nào và vào lúc nào, bằng thẻ, mã PIN hoặc sinh trắc học. Mỗi lượt ra vào đều được ghi lại để tra cứu khi cần.',
			'home_text'      => 'Giải pháp kiểm soát và quản lý hoạt động ra vào, hỗ trợ nâng cao an toàn, thuận tiện trong sử dụng và hiệu quả quản lý tại các công trình, tòa nhà và doanh nghiệp.',
			'banner'         => 'Quản lý quyền truy cập theo khu vực, thời gian và vai trò — trên một hệ thống thống nhất.',
			'problems_intro' => 'Nhiều đơn vị vẫn quản lý ra vào bằng thẻ rời, sổ sách và từng cửa riêng lẻ. Cách làm này tốn công, khó kiểm tra và dễ để lọt những rủi ro không đáng có.',
			'solution_title' => 'Giải pháp kiểm soát truy cập',
			'solution_lead'  => 'Đa dạng nền tảng, tối ưu cho từng mô hình hạ tầng',
			'solution_intro' => 'VBX khảo sát nhu cầu thực tế để đề xuất cấu hình phù hợp, thay vì áp dụng rập khuôn một giải pháp cho mọi dự án. Hệ thống có thể tích hợp thiết bị và phần mềm từ các thương hiệu phổ biến trên thị trường, đồng thời kết nối với nền tảng quản lý của VBX theo quy mô và yêu cầu đặc thù của từng công trình.',
			'problems'       => array(
				array(
					'title' => 'Người lạ ra vào',
					'text'  => 'Khi quyền ra vào không được giới hạn theo khu vực, thời gian và vai trò, tài sản và dữ liệu quan trọng luôn có nguy cơ bị tiếp cận ngoài ý muốn.',
				),
				array(
					'title' => 'Khó tra lịch sử',
					'text'  => 'Sổ ghi tay hay dữ liệu lưu không đầy đủ làm việc xác minh ai đã vào khu vực nào chậm và thiếu chính xác ngay khi cần nhất: lúc có sự cố.',
				),
				array(
					'title' => 'Tốn nhân lực',
					'text'  => 'Bảo vệ trực từng cửa, thu hồi thẻ từng nơi, đối chiếu danh sách bằng tay: mất nhiều thời gian và nhân lực mà vẫn dễ sót.',
				),
				array(
					'title' => 'Quản lý phân tán',
					'text'  => 'Mỗi toà nhà, mỗi cửa một cách quản lý riêng khiến người phụ trách khó nắm tình hình chung và chậm xử lý khi nhiều điểm cùng phát sinh vấn đề.',
				),
			),
			'features'       => array(
				array(
					'title' => 'Tăng cường bảo mật và an ninh',
					'text'  => 'Ngăn chặn sự xâm nhập trái phép vào các khu vực nhạy cảm (phòng server, kho, phòng kế toán), giúp bảo vệ tài sản và thông tin quan trọng.',
				),
				array(
					'title' => 'Phân quyền truy cập linh hoạt',
					'text'  => 'Cho phép quản trị viên cài đặt quyền ra vào theo từng nhóm nhân viên, từng cấp độ hoặc theo khung thời gian cụ thể.',
				),
				array(
					'title' => 'Quản lý thời gian và nhân sự hiệu quả',
					'text'  => 'Tự động ghi lại lịch sử ra vào (ngày, giờ, danh tính, trạng thái) của từng cá nhân, hỗ trợ chấm công, tính lương hoặc kiểm tra hoạt động.',
				),
				array(
					'title' => 'Lưu trữ và xuất báo cáo minh bạch',
					'text'  => 'Mọi dữ liệu về sự kiện đến và đi được lưu trên hệ thống phần mềm, giúp dễ dàng tra cứu, kiểm toán hoặc trích xuất báo cáo khi cần.',
				),
			),
			'faqs'           => array(
				array(
					'q' => 'Dùng được những hình thức xác thực nào?',
					'a' => 'Thẻ, mã PIN, sinh trắc học hoặc kết hợp, tuỳ thiết bị và yêu cầu của từng khu vực.',
				),
				array(
					'q' => 'Có quản lý được nhiều toà nhà cùng lúc không?',
					'a' => 'Có. Hệ thống hỗ trợ mô hình quản lý tập trung cho nhiều địa điểm trên cùng một nền tảng.',
				),
				array(
					'q' => 'Có tích hợp được với camera không?',
					'a' => 'Có. Kiểm soát ra vào có thể tích hợp với camera giám sát và báo động trên cùng một nền tảng quản lý.',
				),
				array(
					'q' => 'Chi phí và thời gian triển khai là bao nhiêu?',
					'a' => 'Phụ thuộc quy mô và hạng mục của từng công trình. VBX đề xuất phương án và báo giá sau khi khảo sát.',
				),
			),
		),
		array(
			'slug'           => 'vms',
			'title'          => 'Phần mềm quản lý tập trung VBX',
			'short'          => 'Phần mềm gom nhiều camera về một màn hình điều hành, hỗ trợ xem trực tiếp, tìm lại video nhanh và quản lý hệ thống tập trung.',
			'home_text'      => 'Phần mềm VBX hỗ trợ quản lý tập trung hệ thống an ninh, giúp người vận hành theo dõi và quản lý thuận tiện hơn trên một nền tảng thống nhất',
			'banner'         => 'Một màn hình điều hành cho toàn bộ camera, ở mọi địa điểm.',
			'problems_intro' => 'Khi hệ thống camera lớn dần, việc quản lý bằng nhiều phần mềm riêng lẻ trở thành gánh nặng cho người vận hành và làm chậm phản ứng khi có sự cố.',
			'solution_title' => 'Giải pháp quản lý video (VMS)',
			'solution_lead'  => 'Tương thích cao, mở rộng linh hoạt',
			'solution_intro' => 'Hệ thống gom toàn bộ dữ liệu về một màn hình điều hành, giúp xem trực tiếp, phát lại và kiểm soát tổng thể mọi khu vực. Nền tảng tích hợp với hầu hết các dòng camera trên thị trường, tận dụng thiết bị sẵn có và dễ dàng lắp thêm khi cần — từ một tòa nhà đến mô hình chuỗi nhiều địa điểm.',
			'problems'       => array(
				array(
					'title' => 'Phần mềm rời rạc',
					'text'  => 'Mỗi dòng camera một phần mềm riêng buộc người vận hành chuyển qua lại giữa nhiều giao diện, dễ nhầm lẫn và chậm xử lý.',
				),
				array(
					'title' => 'Thiếu cái nhìn chung',
					'text'  => 'Không có một màn hình chung cho toàn hệ thống nên khó nắm tình hình của nhiều khu vực cùng lúc.',
				),
				array(
					'title' => 'Tìm video chậm',
					'text'  => 'Tìm lại một sự kiện phải xem thủ công từng camera, mất thời gian đúng lúc cần câu trả lời nhanh.',
				),
				array(
					'title' => 'Khó mở rộng',
					'text'  => 'Thêm camera hay thêm địa điểm mới kéo theo việc cấu hình lại từng phần, làm chi phí và thời gian tăng nhanh.',
				),
			),
			'features'       => array(
				array(
					'title' => 'Quản lý dữ liệu tập trung quy mô lớn',
					'text'  => 'Kết nối, quản lý đồng thời hàng nghìn camera từ nhiều thương hiệu về một trung tâm điều hành, giám sát chi nhánh và nhà xưởng từ xa trên một giao diện.',
				),
				array(
					'title' => 'Tìm kiếm và truy xuất video thông minh',
					'text'  => 'Lọc dữ liệu video theo dòng sự kiện, khu vực có chuyển động hoặc khoảng thời gian cụ thể mà không cần tua lại toàn bộ video thủ công.',
				),
				array(
					'title' => 'Ứng dụng phân tích video AI',
					'text'  => 'Tích hợp thuật toán thông minh để phát hiện xâm nhập, nhận diện khuôn mặt, cảnh báo đám đông, đếm người hoặc nhận diện biển số xe (ANPR).',
				),
				array(
					'title' => 'Lưu trữ an toàn và phân quyền bảo mật',
					'text'  => 'Phân quyền chi tiết: xem lại hoặc xuất video cụ thể cho từng tài khoản vận hành.',
				),
			),
			'faqs'           => array(
				array(
					'q' => 'VMS là gì?',
					'a' => 'VMS (Video Management System) là phần mềm quản lý video tập trung: kết nối nhiều camera, hiển thị trực tiếp, ghi hình, tìm kiếm và cảnh báo trên một giao diện.',
				),
				array(
					'q' => 'VMS hỗ trợ camera của những hãng nào?',
					'a' => 'Tích hợp được với hầu hết các dòng camera. Khả năng hỗ trợ từng model cụ thể được kiểm tra khi khảo sát.',
				),
				array(
					'q' => 'Có mở rộng thêm camera và địa điểm được không?',
					'a' => 'Có. Hệ thống được thiết kế để mở rộng theo nhu cầu của khách hàng, kể cả quản lý nhiều địa điểm.',
				),
				array(
					'q' => 'Chi phí và thời gian triển khai là bao nhiêu?',
					'a' => 'Phụ thuộc quy mô và hạng mục của từng công trình. VBX đề xuất phương án và báo giá sau khi khảo sát.',
				),
			),
		),
	);
}
