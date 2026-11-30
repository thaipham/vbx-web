<?php
/**
 * Template part when no posts are found.
 *
 * @package VBX_Theme
 */
?>

<section class="no-results not-found empty-state">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Không tìm thấy', 'vbx-theme' ); ?></h1>
	</header>

	<div class="page-content">
		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p>
				<?php
				printf(
					wp_kses(
						/* translators: 1: link to WP admin new post page. */
						__( 'Sẵn sàng đăng bài đầu tiên? <a href="%1$s">Bắt đầu tại đây</a>.', 'vbx-theme' ),
						array( 'a' => array( 'href' => array() ) )
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>
		<?php elseif ( is_search() ) : ?>
			<p><?php esc_html_e( 'Không có kết quả phù hợp. Thử từ khóa khác.', 'vbx-theme' ); ?></p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Không tìm thấy nội dung. Bạn có thể thử tìm kiếm.', 'vbx-theme' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
