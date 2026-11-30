<?php
/**
 * The template for displaying all pages.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="page-banner">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="section">
			<div class="container" style="max-width: 860px;">
				<div class="entry-content reveal">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Trang:', 'vbx-theme' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</section>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
