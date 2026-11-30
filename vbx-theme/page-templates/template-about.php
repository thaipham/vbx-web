<?php
/**
 * Template Name: Giới thiệu
 * Template Post Type: page
 *
 * @package VBX_Theme
 */

get_header();

$about = vbx_get_about_content( get_queried_object_id() );

$cta_contact_url = vbx_about_resolve_url( $about['cta_contact_url'], vbx_get_contact_url() );

$solutions_fallback = function_exists( 'vbx_get_solutions_archive_url' ) ? vbx_get_solutions_archive_url() : home_url( '/giai-phap/' );
$cta_solutions_url  = vbx_about_resolve_url( $about['cta_solutions_url'], $solutions_fallback );

$commitment_image = vbx_about_commitment_image_url( $about );
$banner_image     = vbx_about_banner_image_url( $about );
?>

<main id="primary" class="site-main">
	<section
		class="page-banner page-banner--has-image"
		style="--page-banner-image: url('<?php echo esc_url( $banner_image ); ?>')"
	>
		<div class="container">
			<h1><?php echo esc_html( $about['intro_title'] ); ?></h1>
			<?php if ( ! empty( $about['intro_lead'] ) ) : ?>
				<p><?php echo esc_html( $about['intro_lead'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="about-overview about-overview--prose reveal">
				<div class="prose-block about-overview__copy">
					<?php
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;
					?>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--alt">
		<div class="container pillars-layout">
			<header class="section__header pillars-layout__intro reveal">
				<span class="section__eyebrow"><?php echo esc_html( $about['pillars_eyebrow'] ); ?></span>
				<h2 class="section__title"><?php echo esc_html( $about['pillars_title'] ); ?></h2>
				<span class="pillars-layout__rule" aria-hidden="true"></span>
			</header>

			<div class="pillars-layout__cards">
				<?php foreach ( $about['pillars'] as $index => $pillar ) : ?>
					<article class="info-card info-card--accent reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.06 ) ); ?>s">
						<?php vbx_the_solution_icon( $pillar['icon'] ); ?>
						<div class="info-card__body">
							<h3 class="info-card__title"><?php echo esc_html( $pillar['title'] ); ?></h3>
							<p class="info-card__text"><?php echo esc_html( $pillar['text'] ); ?></p>
							<?php if ( ! empty( $pillar['url'] ) ) : ?>
								<a class="card__link" href="<?php echo esc_url( vbx_about_resolve_url( $pillar['url'] ) ); ?>">
									<?php echo esc_html( $about['pillar_link'] ); ?>
									<span aria-hidden="true">→</span>
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section--alt">
		<div class="container about-compass">
			<div class="about-compass__pair">
				<article class="about-compass__statement reveal">
					<h2 class="section__eyebrow"><?php echo esc_html( $about['vision_title'] ); ?></h2>
					<p class="section__lead about-compass__text"><?php echo esc_html( $about['vision_text'] ); ?></p>
				</article>
				<article class="about-compass__statement reveal" style="--reveal-delay: 0.06s">
					<h2 class="section__eyebrow"><?php echo esc_html( $about['mission_title'] ); ?></h2>
					<p class="section__lead about-compass__text"><?php echo esc_html( $about['mission_quote'] ); ?></p>
				</article>
			</div>

			<div class="about-compass__values">
				<header class="section__header reveal">
					<?php if ( ! empty( $about['values_eyebrow'] ) ) : ?>
						<span class="section__eyebrow"><?php echo esc_html( $about['values_eyebrow'] ); ?></span>
					<?php endif; ?>
					<h2 class="section__title"><?php echo esc_html( $about['values_title'] ); ?></h2>
				</header>

				<div class="about-compass__value-grid">
					<?php foreach ( $about['values'] as $index => $value ) : ?>
						<article class="about-compass__value reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $index * 0.05 ) ); ?>s">
							<span class="about-compass__index mono" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<div>
								<h3 class="info-card__title"><?php echo esc_html( $value['title'] ); ?></h3>
								<p class="info-card__text"><?php echo esc_html( $value['text'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<header class="section__header reveal">
				<span class="section__eyebrow"><?php echo esc_html( $about['team_eyebrow'] ); ?></span>
				<h2 class="section__title"><?php echo esc_html( $about['team_title'] ); ?></h2>
				<p class="section__lead"><?php echo esc_html( $about['team_lead'] ); ?></p>
			</header>

			<div class="team-grid">
				<?php foreach ( $about['team'] as $member ) : ?>
					<article class="team-card reveal">
						<div class="team-card__avatar"><?php echo esc_html( $member['init'] ); ?></div>
						<h3 class="team-card__name"><?php echo esc_html( $member['name'] ); ?></h3>
						<p class="team-card__role"><?php echo esc_html( $member['role'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section
		class="section about-commitment"
		style="--about-commitment-image: url('<?php echo esc_url( $commitment_image ); ?>')"
	>
		<div class="container about-commitment__inner">
			<div class="about-commitment__copy reveal">
				<span class="section__eyebrow about-commitment__eyebrow"><?php echo esc_html( $about['certs_eyebrow'] ); ?></span>
				<h2 class="section__title about-commitment__title"><?php echo wp_kses( preg_replace( '/,\s+/u', ',<br> ', $about['certs_title'], 1 ), array( 'br' => array() ) ); ?></h2>
				<?php if ( ! empty( $about['certs_lead'] ) ) : ?>
					<p class="about-commitment__lead"><?php echo esc_html( $about['certs_lead'] ); ?></p>
				<?php endif; ?>

				<p class="about-commitment__cta">
					<a class="btn btn--primary" href="<?php echo esc_url( $cta_contact_url ); ?>">
						<?php echo esc_html( $about['cta_contact'] ); ?>
					</a>
					<a class="btn btn--ghost" href="<?php echo esc_url( $cta_solutions_url ); ?>">
						<?php echo esc_html( $about['cta_solutions'] ); ?>
					</a>
				</p>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
