<?php
/**
 * Product archive template.
 *
 * @package VBX_Theme
 */

get_header();

$terms = get_terms(
	array(
		'taxonomy'   => 'product_line',
		'hide_empty' => false,
	)
);
?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<h1><?php post_type_archive_title(); ?></h1>
			<p><?php echo esc_html( vbx_site_copy( 'products_lead' ) ); ?></p>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
				<nav class="filter-tabs reveal" aria-label="<?php esc_attr_e( 'Lọc dòng sản phẩm', 'vbx-theme' ); ?>">
					<a class="is-active" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>">
						<?php esc_html_e( 'Tất cả', 'vbx-theme' ); ?>
					</a>
					<?php foreach ( $terms as $term ) : ?>
						<a href="<?php echo esc_url( get_term_link( $term ) ); ?>">
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="grid grid--2">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'product' );
					endwhile;
					?>
				</div>
				<?php the_posts_navigation(); ?>
			<?php else : ?>
				<div class="empty-state">
					<p><?php esc_html_e( 'Chưa có sản phẩm. Thêm mới trong trang quản trị → Sản phẩm và gán Dòng sản phẩm.', 'vbx-theme' ); ?></p>
					<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
						<div class="grid grid--2" style="margin-top: 1.5rem; text-align: left;">
							<?php foreach ( $terms as $term ) : ?>
								<?php $line_copy = vbx_get_product_line_copy( $term->slug ); ?>
								<article class="card">
									<h3 class="card__title"><?php echo esc_html( $term->name ); ?></h3>
									<p class="card__text"><?php echo esc_html( $line_copy['intro'] ); ?></p>
									<a class="card__link" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php esc_html_e( 'Xem dòng', 'vbx-theme' ); ?></a>
								</article>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
