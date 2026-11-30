<?php
/**
 * News card for archive / blog index.
 *
 * @package VBX_Theme
 */

$categories = get_the_category();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'news-card reveal' ); ?>>
	<a class="news-card__media<?php echo has_post_thumbnail() ? '' : ' news-card__media--empty'; ?>" href="<?php the_permalink(); ?>">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'vbx-card' );
		}
		?>
	</a>

	<div class="news-card__body">
		<div class="news-card__meta">
			<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
				<span class="news-card__cat"><?php echo esc_html( $categories[0]->name ); ?></span>
				<span aria-hidden="true">·</span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</div>

		<h2 class="news-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<div class="news-card__excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a class="card__link" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Đọc tiếp', 'vbx-theme' ); ?>
			<span aria-hidden="true">→</span>
		</a>
	</div>
</article>
