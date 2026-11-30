<?php
/**
 * Single product template.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		$features  = vbx_get_product_features();
		$platforms = get_post_meta( get_the_ID(), 'vbx_platforms', true );
		$cta_url   = get_post_meta( get_the_ID(), 'vbx_cta_url', true );
		$lines     = get_the_terms( get_the_ID(), 'product_line' );
		?>

		<section class="page-banner">
			<div class="container">
				<?php if ( $lines && ! is_wp_error( $lines ) ) : ?>
					<p class="section__eyebrow"><?php echo esc_html( $lines[0]->name ); ?></p>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="section">
			<div class="container media-block">
				<div class="reveal">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="media-block__thumb">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
					<?php else : ?>
						<div class="media-block__visual" aria-hidden="true"></div>
					<?php endif; ?>
				</div>

				<div class="reveal">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<?php if ( $features ) : ?>
						<h2 style="font-size: 1.2rem;"><?php esc_html_e( 'Tính năng nổi bật', 'vbx-theme' ); ?></h2>
						<ul class="feature-list">
							<?php foreach ( $features as $feature ) : ?>
								<li><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $platforms ) : ?>
						<p><strong><?php esc_html_e( 'Nền tảng:', 'vbx-theme' ); ?></strong> <?php echo esc_html( $platforms ); ?></p>
					<?php endif; ?>

					<p class="product-actions">
						<?php if ( $cta_url ) : ?>
							<a class="btn btn--primary" href="<?php echo esc_url( $cta_url ); ?>">
								<?php esc_html_e( 'Tìm hiểu thêm', 'vbx-theme' ); ?>
							</a>
						<?php endif; ?>
						<a class="btn btn--outline" href="<?php echo esc_url( vbx_get_contact_url() ); ?>">
							<?php esc_html_e( 'Liên hệ tư vấn', 'vbx-theme' ); ?>
						</a>
					</p>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
