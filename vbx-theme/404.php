<?php
/**
 * 404 template.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<h1><?php esc_html_e( 'Không tìm thấy trang', 'vbx-theme' ); ?></h1>
			<p><?php esc_html_e( 'Đường dẫn không tồn tại hoặc đã được di chuyển.', 'vbx-theme' ); ?></p>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="placeholder-panel">
				<p><?php esc_html_e( 'Thử tìm kiếm hoặc quay về trang chủ.', 'vbx-theme' ); ?></p>
				<?php get_search_form(); ?>
				<p style="margin-top: 1.5rem;">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Về trang chủ', 'vbx-theme' ); ?>
					</a>
				</p>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
