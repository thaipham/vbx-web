<?php
/**
 * Single solution template.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$solution = vbx_get_solution_data( get_post() );
		if ( ! $solution ) {
			continue;
		}
		?>

		<section class="page-banner">
			<div class="container">
				<p class="page-banner__crumb">
					<a href="<?php echo esc_url( vbx_get_solutions_archive_url() ); ?>"><?php esc_html_e( 'Giải pháp', 'vbx-theme' ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( $solution['title'] ); ?></span>
				</p>
				<h1><?php echo esc_html( $solution['title'] ); ?></h1>
				<?php if ( ! empty( $solution['banner'] ) ) : ?>
					<p><?php echo esc_html( $solution['banner'] ); ?></p>
				<?php elseif ( ! empty( $solution['short'] ) ) : ?>
					<p><?php echo esc_html( $solution['short'] ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( ! empty( $solution['has_image'] ) ) : ?>
			<section class="section solution-hero-media">
				<div class="container">
					<figure class="solution-hero-media__frame reveal">
						<?php echo get_the_post_thumbnail( $solution['id'], 'large' ); ?>
					</figure>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $solution['problems'] ) ) : ?>
			<section class="section<?php echo empty( $solution['has_image'] ) ? '' : ' section--tight-top'; ?>">
				<div class="container">
					<header class="section__header reveal">
						<span class="section__eyebrow"><?php esc_html_e( 'Vấn đề thường gặp', 'vbx-theme' ); ?></span>
						<h2 class="section__title"><?php esc_html_e( 'Vấn đề thường gặp', 'vbx-theme' ); ?></h2>
						<?php if ( ! empty( $solution['problems_intro'] ) ) : ?>
							<p class="section__lead"><?php echo esc_html( $solution['problems_intro'] ); ?></p>
						<?php endif; ?>
					</header>

					<div class="grid grid--2">
						<?php foreach ( $solution['problems'] as $index => $item ) : ?>
							<?php
							$title = isset( $item['title'] ) ? $item['title'] : '';
							$icon  = vbx_resolve_solution_icon( $title, $index, 'problem', isset( $item['icon'] ) ? $item['icon'] : '' );
							?>
							<article class="info-card reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.06 ) ); ?>s">
								<?php vbx_the_solution_icon( $icon ); ?>
								<div class="info-card__body">
									<h3 class="info-card__title"><?php echo esc_html( $title ); ?></h3>
									<p class="info-card__text"><?php echo esc_html( isset( $item['text'] ) ? $item['text'] : '' ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="section section--alt">
			<div class="container">
				<header class="section__header reveal">
					<span class="section__eyebrow"><?php esc_html_e( 'Giải pháp', 'vbx-theme' ); ?></span>
					<h2 class="section__title">
						<?php echo esc_html( $solution['solution_title'] ? $solution['solution_title'] : $solution['title'] ); ?>
					</h2>
					<?php if ( ! empty( $solution['solution_lead'] ) ) : ?>
						<p class="section__lead"><?php echo esc_html( $solution['solution_lead'] ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( ! empty( $solution['solution_intro'] ) ) : ?>
					<div class="prose-block reveal entry-content solution-intro" style="max-width: 52rem; margin-bottom: 2rem;">
						<?php echo wp_kses_post( wpautop( $solution['solution_intro'] ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $solution['features'] ) ) : ?>
					<div class="grid grid--2">
						<?php foreach ( $solution['features'] as $index => $feature ) : ?>
							<?php
							$title = isset( $feature['title'] ) ? $feature['title'] : '';
							$icon  = vbx_resolve_solution_icon( $title, $index, 'feature', isset( $feature['icon'] ) ? $feature['icon'] : '' );
							?>
							<article class="info-card info-card--accent reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.06 ) ); ?>s">
								<?php vbx_the_solution_icon( $icon ); ?>
								<div class="info-card__body">
									<h3 class="info-card__title"><?php echo esc_html( $title ); ?></h3>
									<p class="info-card__text"><?php echo esc_html( isset( $feature['text'] ) ? $feature['text'] : '' ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( ! empty( $solution['faqs'] ) ) : ?>
			<section class="section section--alt">
				<div class="container">
					<header class="section__header reveal">
						<span class="section__eyebrow"><?php esc_html_e( 'FAQ', 'vbx-theme' ); ?></span>
						<h2 class="section__title"><?php esc_html_e( 'Câu hỏi thường gặp', 'vbx-theme' ); ?></h2>
					</header>

					<div class="faq-list reveal">
						<?php foreach ( $solution['faqs'] as $faq ) : ?>
							<details class="faq-item">
								<summary><?php echo esc_html( isset( $faq['q'] ) ? $faq['q'] : '' ); ?></summary>
								<p><?php echo esc_html( isset( $faq['a'] ) ? $faq['a'] : '' ); ?></p>
							</details>
						<?php endforeach; ?>
					</div>

					<p class="section__more reveal">
						<a class="btn btn--outline" href="<?php echo esc_url( vbx_get_solutions_archive_url() ); ?>">
							<?php esc_html_e( '← Tất cả giải pháp', 'vbx-theme' ); ?>
						</a>
						<a class="btn btn--primary" href="<?php echo esc_url( vbx_get_contact_url() ); ?>">
							<?php esc_html_e( 'Liên hệ tư vấn', 'vbx-theme' ); ?>
						</a>
					</p>
				</div>
			</section>
		<?php endif; ?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
