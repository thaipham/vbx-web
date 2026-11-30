<?php
/**
 * Home solutions teaser.
 *
 * @package VBX_Theme
 */

$home      = vbx_get_home_content();
$solutions = vbx_get_solutions( 3 );
$archive   = vbx_get_solutions_archive_url();
?>

<section class="section section--alt">
	<div class="container">
		<header class="section__header reveal">
			<span class="section__eyebrow"><?php echo esc_html( $home['solutions_eyebrow'] ); ?></span>
			<h2 class="section__title"><?php echo esc_html( $home['solutions_title'] ); ?></h2>
			<p class="section__lead"><?php echo esc_html( $home['solutions_lead'] ); ?></p>
		</header>

		<?php if ( ! empty( $solutions ) ) : ?>
			<div class="solution-cards solution-cards--home">
				<?php foreach ( $solutions as $index => $item ) : ?>
					<article class="solution-card reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.08 ) ); ?>s">
						<?php if ( ! empty( $item['has_image'] ) ) : ?>
							<a class="solution-card__media" href="<?php echo esc_url( $item['url'] ); ?>">
								<?php echo get_the_post_thumbnail( $item['id'], 'vbx-card' ); ?>
							</a>
						<?php else : ?>
							<a class="solution-card__media solution-card__media--empty" href="<?php echo esc_url( $item['url'] ); ?>" aria-hidden="true"></a>
						<?php endif; ?>
						<div class="solution-card__body">
							<span class="solution-card__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<h3 class="solution-card__title">
								<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
							</h3>
							<p class="solution-card__text"><?php echo esc_html( $item['home_text'] ); ?></p>
							<a class="card__link" href="<?php echo esc_url( $item['url'] ); ?>">
								<?php esc_html_e( 'Chi tiết', 'vbx-theme' ); ?>
								<span aria-hidden="true">→</span>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="empty-state reveal">
				<p><?php esc_html_e( 'Chưa có giải pháp. Thêm bài trong mục Giải pháp trên trang quản trị.', 'vbx-theme' ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( $archive ) : ?>
			<p class="section__more reveal">
				<a class="btn btn--outline" href="<?php echo esc_url( $archive ); ?>">
					<?php echo esc_html( $home['solutions_more'] ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>
