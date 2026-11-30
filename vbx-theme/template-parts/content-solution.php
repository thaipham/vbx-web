<?php
/**
 * Solution card for archive / listings.
 *
 * @package VBX_Theme
 */

$index    = isset( $args['index'] ) ? (int) $args['index'] : 0;
$solution = vbx_get_solution_data( get_post() );
if ( ! $solution ) {
	return;
}
?>

<article <?php post_class( 'solution-card reveal' ); ?> style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.08 ) ); ?>s">
	<?php if ( ! empty( $solution['has_image'] ) ) : ?>
		<a class="solution-card__media" href="<?php echo esc_url( $solution['url'] ); ?>">
			<?php echo get_the_post_thumbnail( $solution['id'], 'vbx-card' ); ?>
		</a>
	<?php else : ?>
		<a class="solution-card__media solution-card__media--empty" href="<?php echo esc_url( $solution['url'] ); ?>" aria-hidden="true"></a>
	<?php endif; ?>

	<div class="solution-card__body">
		<span class="solution-card__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
		<h3 class="solution-card__title">
			<a href="<?php echo esc_url( $solution['url'] ); ?>"><?php echo esc_html( $solution['title'] ); ?></a>
		</h3>
		<p class="solution-card__text">
			<?php echo esc_html( $solution['short'] ? $solution['short'] : $solution['home_text'] ); ?>
		</p>
		<a class="card__link" href="<?php echo esc_url( $solution['url'] ); ?>">
			<?php esc_html_e( 'Tìm hiểu giải pháp', 'vbx-theme' ); ?>
			<span aria-hidden="true">→</span>
		</a>
	</div>
</article>
