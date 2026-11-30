<?php
/**
 * Product line taxonomy archive.
 *
 * @package VBX_Theme
 */

get_header();

$term  = get_queried_object();
$terms = get_terms(
	array(
		'taxonomy'   => 'product_line',
		'hide_empty' => false,
	)
);

$slug       = ( $term && ! is_wp_error( $term ) ) ? $term->slug : '';
$line_copy  = $slug ? vbx_get_product_line_copy( $slug ) : array( 'intro' => '', 'frame_title' => '', 'features' => array() );
$is_consumer = ( 'dan-dung' === $slug );
$is_business = ( 'doanh-nghiep' === $slug );

$banner_lead = '';
if ( ! empty( $term->description ) ) {
	$banner_lead = wp_strip_all_tags( $term->description );
} elseif ( ! empty( $line_copy['intro'] ) ) {
	$banner_lead = $line_copy['intro'];
}
?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<h1><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
			<?php if ( $banner_lead ) : ?>
				<p><?php echo esc_html( $banner_lead ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
				<nav class="filter-tabs reveal" aria-label="<?php esc_attr_e( 'Lọc dòng sản phẩm', 'vbx-theme' ); ?>">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>">
						<?php esc_html_e( 'Tất cả', 'vbx-theme' ); ?>
					</a>
					<?php foreach ( $terms as $item ) : ?>
						<a class="<?php echo ( $term && $item->term_id === $term->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $item ) ); ?>">
							<?php echo esc_html( $item->name ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<?php if ( ( $is_consumer || $is_business ) && ! empty( $line_copy['frame_title'] ) ) : ?>
				<?php
				$media_image = $is_consumer
					? 'product-band-home.png'
					: 'product-band-biz.png';
				$media_size  = $is_consumer
					? array( 800, 457 )
					: array( 800, 452 );
				?>
				<div class="media-block reveal" style="margin-bottom: 2.5rem;">
					<div class="media-block__visual" aria-hidden="true">
						<img
							src="<?php echo esc_url( VBX_THEME_URI . '/assets/images/' . $media_image ); ?>"
							alt=""
							width="<?php echo esc_attr( (string) $media_size[0] ); ?>"
							height="<?php echo esc_attr( (string) $media_size[1] ); ?>"
							loading="lazy"
							decoding="async"
						/>
					</div>
					<div>
						<span class="section__eyebrow"><?php esc_html_e( 'Khung sản phẩm', 'vbx-theme' ); ?></span>
						<h2 class="section__title"><?php echo esc_html( $line_copy['frame_title'] ); ?></h2>
						<?php if ( ! empty( $line_copy['features'] ) ) : ?>
							<ul class="feature-list">
								<?php foreach ( $line_copy['features'] as $feature ) : ?>
									<li><?php echo esc_html( $feature ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<a class="btn btn--primary" href="<?php echo esc_url( vbx_get_contact_url() ); ?>">
							<?php echo esc_html( vbx_site_copy( 'solutions_cta_label', __( 'Nhận tư vấn', 'vbx-theme' ) ) ); ?>
						</a>
					</div>
				</div>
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
					<p><?php esc_html_e( 'Chưa có sản phẩm trong dòng này. Thêm sản phẩm và gán taxonomy tương ứng.', 'vbx-theme' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
