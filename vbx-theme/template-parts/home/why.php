<?php
/**
 * Home why choose VBX.
 *
 * @package VBX_Theme
 */

$home    = vbx_get_home_content();
$cta_url = vbx_home_resolve_url( $home['why_cta_url'], home_url( '/gioi-thieu/' ) );
?>

<section class="section section--why">
	<div class="container why-layout">
		<div class="why-copy reveal">
			<span class="section__eyebrow"><?php echo esc_html( $home['why_eyebrow'] ); ?></span>
			<h2 class="section__title"><?php echo esc_html( $home['why_title'] ); ?></h2>
			<p class="section__lead">
				<?php echo esc_html( $home['why_lead'] ); ?>
			</p>
			<ul class="why-list">
				<?php foreach ( $home['why_reasons'] as $reason ) : ?>
					<?php if ( '' === trim( (string) $reason ) ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<li>
						<span class="why-list__mark" aria-hidden="true"></span>
						<span><?php echo esc_html( $reason ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="why-cta">
				<a class="btn btn--primary" href="<?php echo esc_url( $cta_url ); ?>">
					<?php echo esc_html( $home['why_cta'] ); ?>
				</a>
			</p>
		</div>

		<aside class="why-panel reveal" style="--reveal-delay: 0.1s" aria-hidden="true">
			<div class="why-panel__glow"></div>
			<div class="why-panel__logo-plate">
				<img
					class="why-panel__logo"
					src="<?php echo esc_url( vbx_get_brand_logo_uri( 'dark' ) ); ?>"
					alt=""
					width="220"
					loading="lazy"
					decoding="async"
				/>
			</div>
			<p class="why-panel__tagline mono"><?php echo esc_html( $home['why_tagline'] ); ?></p>
		</aside>
	</div>
</section>
