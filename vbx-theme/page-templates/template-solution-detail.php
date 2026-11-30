<?php
/**
 * Template Name: Chi tiết giải pháp
 * Template Post Type: page
 *
 * @package VBX_Theme
 */

get_header();

$slug     = get_post_field( 'post_name', get_queried_object_id() );
$solution = vbx_get_solution_by_slug( $slug );

if ( ! $solution ) {
	$solution = array(
		'title'          => get_the_title(),
		'banner'         => '',
		'problems_intro' => '',
		'problems'       => array(),
		'solution_title' => '',
		'solution_lead'  => '',
		'solution_intro' => '',
		'features'       => array(),
		'faqs'           => array(),
	);
}

?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<p class="page-banner__crumb">
				<a href="<?php echo esc_url( home_url( '/giai-phap/' ) ); ?>"><?php esc_html_e( 'Giải pháp', 'vbx-theme' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( $solution['title'] ); ?></span>
			</p>
			<h1><?php echo esc_html( $solution['title'] ); ?></h1>
			<?php if ( ! empty( $solution['banner'] ) ) : ?>
				<p><?php echo esc_html( $solution['banner'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $solution['problems'] ) ) : ?>
		<section class="section">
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
						<article class="info-card reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.06 ) ); ?>s">
							<h3 class="info-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
							<p class="info-card__text"><?php echo esc_html( $item['text'] ); ?></p>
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
				<h2 class="section__title"><?php echo esc_html( $solution['solution_title'] ? $solution['solution_title'] : $solution['title'] ); ?></h2>
				<?php if ( ! empty( $solution['solution_lead'] ) ) : ?>
					<p class="section__lead"><?php echo esc_html( $solution['solution_lead'] ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( ! empty( $solution['solution_intro'] ) ) : ?>
				<div class="prose-block reveal" style="max-width: 52rem; margin-bottom: 2rem;">
					<p><?php echo esc_html( $solution['solution_intro'] ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $solution['features'] ) ) : ?>
				<div class="grid grid--2">
					<?php foreach ( $solution['features'] as $index => $feature ) : ?>
						<article class="info-card info-card--accent reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.06 ) ); ?>s">
							<h3 class="info-card__title"><?php echo esc_html( $feature['title'] ); ?></h3>
							<p class="info-card__text"><?php echo esc_html( $feature['text'] ); ?></p>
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
							<summary><?php echo esc_html( $faq['q'] ); ?></summary>
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>

				<p class="section__more reveal">
					<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/giai-phap/' ) ); ?>">
						<?php esc_html_e( '← Tất cả giải pháp', 'vbx-theme' ); ?>
					</a>
					<a class="btn btn--primary" href="<?php echo esc_url( vbx_get_contact_url() ); ?>">
						<?php esc_html_e( 'Liên hệ tư vấn', 'vbx-theme' ); ?>
					</a>
				</p>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
