<?php
/**
 * Home partners section — shown only when partner names exist.
 *
 * @package VBX_Theme
 */

$home     = vbx_get_home_content();
$partners = vbx_get_home_partners();

if ( empty( $partners ) ) {
	return;
}
?>

<section class="section section--alt">
	<div class="container">
		<header class="section__header reveal">
			<span class="section__eyebrow"><?php echo esc_html( $home['partners_eyebrow'] ); ?></span>
			<h2 class="section__title"><?php echo esc_html( $home['partners_title'] ); ?></h2>
			<p class="section__lead"><?php echo esc_html( $home['partners_lead'] ); ?></p>
		</header>

		<div class="partner-row reveal">
			<?php foreach ( $partners as $partner ) : ?>
				<span class="partner-pill"><?php echo esc_html( $partner ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</section>
