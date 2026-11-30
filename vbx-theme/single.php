<?php
/**
 * The template for displaying all single posts.
 *
 * @package VBX_Theme
 */

get_header();

$posts_url = get_permalink( get_option( 'page_for_posts' ) );
if ( ! $posts_url ) {
	$posts_url = home_url( '/tin-tuc/' );
}
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$categories = get_the_category();
		?>
		<section class="page-banner">
			<div class="container">
				<p class="page-banner__crumb">
					<a href="<?php echo esc_url( $posts_url ); ?>"><?php esc_html_e( 'Tin tức', 'vbx-theme' ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</p>
				<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
					<p class="news-detail__cat"><?php echo esc_html( $categories[0]->name ); ?></p>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<p class="entry-meta" style="opacity:0.85; color:#fff;">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<?php if ( get_the_author() ) : ?>
						· <?php the_author(); ?>
					<?php endif; ?>
				</p>
			</div>
		</section>

		<section class="section">
			<div class="container news-detail">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="news-detail__hero reveal">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content prose-block reveal">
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

				<p class="section__more reveal">
					<a class="btn btn--outline" href="<?php echo esc_url( $posts_url ); ?>">
						<?php esc_html_e( '← Tất cả tin tức', 'vbx-theme' ); ?>
					</a>
					<a class="btn btn--primary" href="<?php echo esc_url( vbx_get_contact_url() ); ?>">
						<?php esc_html_e( 'Liên hệ VBX', 'vbx-theme' ); ?>
					</a>
				</p>

				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Trước', 'vbx-theme' ) . '</span> <span class="nav-title">%title</span>',
						'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Sau', 'vbx-theme' ) . '</span> <span class="nav-title">%title</span>',
					)
				);
				?>
			</div>
		</section>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
