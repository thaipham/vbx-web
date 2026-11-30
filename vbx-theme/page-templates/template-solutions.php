<?php
/**
 * Template Name: Giải pháp
 * Template Post Type: page
 *
 * @package VBX_Theme
 */

get_header();

$solutions = vbx_get_solutions();
$copy      = vbx_get_site_copy();
?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<header class="section__header section__header--banner">
				<?php if ( ! empty( $copy['solutions_eyebrow'] ) ) : ?>
					<span class="section__eyebrow"><?php echo esc_html( $copy['solutions_eyebrow'] ); ?></span>
				<?php endif; ?>
				<h1 class="section__title"><?php echo esc_html( $copy['solutions_title'] ); ?></h1>
				<?php if ( ! empty( $copy['solutions_lead'] ) ) : ?>
					<p class="section__lead"><?php echo esc_html( $copy['solutions_lead'] ); ?></p>
				<?php endif; ?>
			</header>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="solution-cards">
				<?php foreach ( $solutions as $index => $solution ) : ?>
					<article class="solution-card reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.08 ) ); ?>s">
						<span class="solution-card__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h3 class="solution-card__title"><?php echo esc_html( $solution['title'] ); ?></h3>
						<p class="solution-card__text"><?php echo esc_html( $solution['short'] ); ?></p>
						<a class="card__link" href="<?php echo esc_url( vbx_get_solution_url( $solution['slug'] ) ); ?>">
							<?php esc_html_e( 'Tìm hiểu giải pháp', 'vbx-theme' ); ?>
							<span aria-hidden="true">→</span>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php if ( ! empty( $copy['solutions_faq'] ) ) : ?>
		<section class="section section--alt">
			<div class="container">
				<header class="section__header reveal">
					<?php if ( ! empty( $copy['solutions_faq_eyebrow'] ) ) : ?>
						<span class="section__eyebrow"><?php echo esc_html( $copy['solutions_faq_eyebrow'] ); ?></span>
					<?php endif; ?>
					<h2 class="section__title"><?php echo esc_html( $copy['solutions_faq_title'] ); ?></h2>
				</header>

				<div class="faq-list reveal">
					<?php foreach ( $copy['solutions_faq'] as $faq ) : ?>
						<details class="faq-item">
							<summary><?php echo esc_html( $faq['q'] ); ?></summary>
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>

				<p class="section__more reveal">
					<a class="btn btn--primary" href="<?php echo esc_url( vbx_get_contact_url() ); ?>">
						<?php echo esc_html( $copy['solutions_cta_label'] ); ?>
					</a>
				</p>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
