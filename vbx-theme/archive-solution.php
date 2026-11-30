<?php
/**
 * Solution archive template.
 *
 * @package VBX_Theme
 */

get_header();

$copy = vbx_get_site_copy();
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
			<?php if ( have_posts() ) : ?>
				<div class="solution-cards">
					<?php
					$index = 0;
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'solution', array( 'index' => $index ) );
						++$index;
					endwhile;
					?>
				</div>
				<?php the_posts_navigation(); ?>
			<?php else : ?>
				<div class="empty-state reveal">
					<p><?php esc_html_e( 'Chưa có giải pháp. Thêm mới trong trang quản trị → Giải pháp.', 'vbx-theme' ); ?></p>
				</div>
			<?php endif; ?>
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
