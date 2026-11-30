<?php
/**
 * Project archive template.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<h1><?php post_type_archive_title(); ?></h1>
			<p><?php echo esc_html( vbx_site_copy( 'projects_lead' ) ); ?></p>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="grid grid--3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'project' );
					endwhile;
					?>
				</div>
				<?php the_posts_navigation(); ?>
			<?php else : ?>
				<div class="empty-state">
					<p><?php esc_html_e( 'Chưa có dự án nào. Thêm mới trong trang quản trị → Dự án.', 'vbx-theme' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
