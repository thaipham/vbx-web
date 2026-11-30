<?php
/**
 * Blog posts index (Tin tức).
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<h1>
				<?php
				if ( get_option( 'page_for_posts' ) ) {
					echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) );
				} else {
					esc_html_e( 'Tin tức', 'vbx-theme' );
				}
				?>
			</h1>
			<p><?php echo esc_html( vbx_site_copy( 'news_lead' ) ); ?></p>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="news-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'news' );
					endwhile;
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => __( '← Trước', 'vbx-theme' ),
						'next_text' => __( 'Sau →', 'vbx-theme' ),
					)
				);
				?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
