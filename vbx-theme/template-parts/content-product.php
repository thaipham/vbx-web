<?php
/**
 * Product card for archives.
 *
 * @package VBX_Theme
 */

$lines = get_the_terms( get_the_ID(), 'product_line' );
?>

<article <?php post_class( 'card reveal' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" style="display:block; margin: -1.5rem -1.5rem 1rem; overflow:hidden; border-radius: var(--vbx-radius) var(--vbx-radius) 0 0;">
			<?php the_post_thumbnail( 'vbx-card' ); ?>
		</a>
	<?php endif; ?>

	<?php if ( $lines && ! is_wp_error( $lines ) ) : ?>
		<p class="section__eyebrow" style="margin-bottom: 0.35rem;"><?php echo esc_html( $lines[0]->name ); ?></p>
	<?php endif; ?>

	<h2 class="card__title" style="font-size: 1.2rem;">
		<a href="<?php the_permalink(); ?>" style="color: inherit;"><?php the_title(); ?></a>
	</h2>
	<div class="card__text"><?php the_excerpt(); ?></div>
	<a class="card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Xem sản phẩm', 'vbx-theme' ); ?></a>
</article>
