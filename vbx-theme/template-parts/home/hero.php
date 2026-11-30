<?php
/**
 * Home hero section — split stage with 3D camera showcase.
 *
 * @package VBX_Theme
 */

$home = vbx_get_home_content();

$cta_primary_url = vbx_home_resolve_url( $home['hero_cta_primary_url'], vbx_get_contact_url() );

$projects_fallback = get_post_type_archive_link( 'project' );
if ( ! $projects_fallback ) {
	$projects_fallback = home_url( '/du-an/' );
}
$cta_secondary_url = vbx_home_resolve_url( $home['hero_cta_secondary_url'], $projects_fallback );
?>

<section class="hero" aria-label="<?php esc_attr_e( 'Giới thiệu VBX', 'vbx-theme' ); ?>">
	<div class="hero__atmosphere" aria-hidden="true">
		<span class="hero__fold hero__fold--1"></span>
		<span class="hero__fold hero__fold--2"></span>
		<span class="hero__fold hero__fold--3"></span>
		<span class="hero__grid"></span>
		<span class="hero__bloom"></span>
	</div>

	<div class="hero__inner container">
		<div class="hero__content">
			<div class="hero__badge">
				<span class="hero__badge-mark" aria-hidden="true">
					<img
						src="<?php echo esc_url( vbx_get_brand_logo_uri( 'mark' ) ); ?>"
						alt=""
						width="22"
						height="22"
						decoding="async"
					/>
				</span>
				<span class="hero__badge-text mono"><?php echo esc_html( $home['hero_badge'] ); ?></span>
				<span class="hero__badge-live" aria-hidden="true"></span>
			</div>

			<h2 class="hero__headline">
				<?php
				echo esc_html( $home['hero_headline_1'] );
				echo '<br>';
				echo esc_html( $home['hero_headline_2'] );
				?>
			</h2>
			<p class="hero__title">
				<?php echo esc_html( $home['hero_text'] ); ?>
			</p>
			<div class="hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( $cta_primary_url ); ?>">
					<?php echo esc_html( $home['hero_cta_primary'] ); ?>
				</a>
				<a class="btn btn--ghost" href="<?php echo esc_url( $cta_secondary_url ); ?>">
					<?php echo esc_html( $home['hero_cta_secondary'] ); ?>
				</a>
			</div>
		</div>

		<div class="hero__stage" aria-hidden="true">
			<span class="hero__stage-frame"></span>
			<span class="hero__stage-corner hero__stage-corner--tl"></span>
			<span class="hero__stage-corner hero__stage-corner--tr"></span>
			<span class="hero__stage-corner hero__stage-corner--bl"></span>
			<span class="hero__stage-corner hero__stage-corner--br"></span>
			<span class="hero__stage-glow"></span>
			<div id="vbx-hero-camera" class="hero__camera"></div>
			<p class="hero__stage-label mono">OPTICAL // LIVE TRACK</p>
		</div>
	</div>
</section>
