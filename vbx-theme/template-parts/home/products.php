<?php
/**
 * Home products section.
 *
 * @package VBX_Theme
 */

$home = vbx_get_home_content();
?>

<section class="section">
	<div class="container">
		<header class="section__header reveal">
			<span class="section__eyebrow"><?php echo esc_html( $home['products_eyebrow'] ); ?></span>
			<h2 class="section__title"><?php echo esc_html( $home['products_title'] ); ?></h2>
			<p class="section__lead"><?php echo esc_html( $home['products_lead'] ); ?></p>
		</header>

		<div class="product-bands">
			<?php foreach ( $home['products'] as $index => $band ) : ?>
				<?php
				$modifier = ! empty( $band['modifier'] ) ? $band['modifier'] : 'home';
				$style    = $index > 0 ? '--reveal-delay: ' . ( $index * 0.1 ) . 's' : '';
				?>
				<article
					class="product-band product-band--<?php echo esc_attr( $modifier ); ?> reveal"
					<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>
				>
					<div class="product-band__visual" aria-hidden="true">
						<img
							src="<?php echo esc_url( vbx_home_product_image_url( $band ) ); ?>"
							alt=""
							width="800"
							height="457"
							loading="lazy"
							decoding="async"
						/>
					</div>
					<div class="product-band__content">
						<p class="product-band__label"><?php echo esc_html( $band['label'] ); ?></p>
						<h3 class="product-band__title"><?php echo esc_html( $band['title'] ); ?></h3>
						<p class="product-band__text"><?php echo esc_html( $band['text'] ); ?></p>
						<a class="btn btn--primary" href="<?php echo esc_url( vbx_home_product_url( $band ) ); ?>">
							<?php echo esc_html( $band['cta'] ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
