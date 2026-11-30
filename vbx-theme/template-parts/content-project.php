<?php
/**
 * Project card for archives.
 *
 * @package VBX_Theme
 */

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
		<h2 class="project-card__title" style="font-size: 1.15rem;">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<div class="project-card__excerpt"><?php the_excerpt(); ?></div>
		<a class="card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Xem chi tiết', 'vbx-theme' ); ?></a>
	</div>
</article>
