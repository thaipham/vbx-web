<?php
/**
 * Home featured projects.
 *
 * @package VBX_Theme
 */

$home = vbx_get_home_content();

$query = new WP_Query(
	array(
		'post_type'      => 'project',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	)
);

$archive = get_post_type_archive_link( 'project' );
?>

<section class="section section--alt">
	<div class="container">
		<header class="section__header reveal">
			<span class="section__eyebrow"><?php echo esc_html( $home['projects_eyebrow'] ); ?></span>
			<h2 class="section__title"><?php echo esc_html( $home['projects_title'] ); ?></h2>
			<p class="section__lead"><?php echo esc_html( $home['projects_lead'] ); ?></p>
		</header>

		<?php if ( $query->have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$location = get_post_meta( get_the_ID(), 'vbx_location', true );
					?>
					<article <?php post_class( 'card project-card reveal' ); ?>>
						<div class="project-card__media">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'vbx-card' ); ?></a>
							<?php endif; ?>
						</div>
						<div class="project-card__body">
							<?php if ( $location ) : ?>
								<p class="project-card__meta"><?php echo esc_html( $location ); ?></p>
							<?php endif; ?>
							<h3 class="project-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<div class="project-card__excerpt"><?php the_excerpt(); ?></div>
							<a class="card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Xem chi tiết', 'vbx-theme' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<div class="empty-state reveal">
				<p><?php esc_html_e( 'Chưa có dự án. Thêm bài trong mục Dự án trên trang quản trị.', 'vbx-theme' ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( $archive ) : ?>
			<p class="section__more reveal">
				<a class="btn btn--outline" href="<?php echo esc_url( $archive ); ?>">
					<?php echo esc_html( $home['projects_more'] ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>
