<?php
/**
 * Single project template.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		$client   = get_post_meta( get_the_ID(), 'vbx_client', true );
		$location = get_post_meta( get_the_ID(), 'vbx_location', true );
		$scale    = get_post_meta( get_the_ID(), 'vbx_scale', true );
		?>

		<section class="page-banner">
			<div class="container">
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="section">
			<div class="container" style="max-width: 860px;">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="reveal" style="margin-bottom: 2rem; border-radius: var(--vbx-radius); overflow: hidden;">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $client || $location || $scale ) : ?>
					<div class="grid grid--3 reveal" style="margin-bottom: 2rem;">
						<?php if ( $client ) : ?>
							<div class="card">
								<p class="card__text" style="margin:0;"><?php esc_html_e( 'Khách hàng', 'vbx-theme' ); ?></p>
								<h3 class="card__title" style="margin:0.35rem 0 0;"><?php echo esc_html( $client ); ?></h3>
							</div>
						<?php endif; ?>
						<?php if ( $location ) : ?>
							<div class="card">
								<p class="card__text" style="margin:0;"><?php esc_html_e( 'Địa điểm', 'vbx-theme' ); ?></p>
								<h3 class="card__title" style="margin:0.35rem 0 0;"><?php echo esc_html( $location ); ?></h3>
							</div>
						<?php endif; ?>
						<?php if ( $scale ) : ?>
							<div class="card">
								<p class="card__text" style="margin:0;"><?php esc_html_e( 'Quy mô', 'vbx-theme' ); ?></p>
								<h3 class="card__title" style="margin:0.35rem 0 0;"><?php echo esc_html( $scale ); ?></h3>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="entry-content reveal">
					<?php the_content(); ?>
				</div>

				<p style="margin-top: 2rem;">
					<a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">
						<?php esc_html_e( '← Tất cả dự án', 'vbx-theme' ); ?>
					</a>
				</p>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
