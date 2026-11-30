<?php
/**
 * The template for displaying the footer.
 *
 * @package VBX_Theme
 */

$company        = vbx_get_option( 'vbx_company_name', 'CÔNG TY CỔ PHẦN VBX TECHNOLOGY' );
$address        = vbx_get_option( 'vbx_address', 'Số 5, Phố Nguyễn Cao, Phường Hai Bà Trưng, Hà Nội, Việt Nam' );
$tax_id         = vbx_get_option( 'vbx_tax_id', '0111643292' );
$representative = vbx_get_option( 'vbx_representative', 'Trần Lê Như' );
$brand_short    = vbx_site_copy( 'brand_short', get_bloginfo( 'name' ) );
$footer_tagline = vbx_site_copy( 'footer_tagline', '' );
?>

	<footer id="colophon" class="site-footer">
		<div class="footer-grid">
			<div class="footer-col">
				<p class="footer-brand-name"><?php echo esc_html( $company ); ?></p>
				<p><?php echo esc_html( $address ); ?></p>
				<?php if ( $tax_id ) : ?>
					<p><?php echo esc_html( sprintf( /* translators: %s: tax ID */ __( 'Mã số thuế: %s', 'vbx-theme' ), $tax_id ) ); ?></p>
				<?php endif; ?>
				<?php if ( $representative ) : ?>
					<p><?php echo esc_html( sprintf( /* translators: %s: legal representative */ __( 'Người đại diện: %s', 'vbx-theme' ), $representative ) ); ?></p>
				<?php endif; ?>
			</div>

			<div class="footer-col">
				<h3><?php esc_html_e( 'Liên hệ', 'vbx-theme' ); ?></h3>
				<ul>
					<li><?php vbx_the_phone(); ?></li>
					<li><?php vbx_the_email(); ?></li>
				</ul>
			</div>

			<div class="footer-col">
				<h3><?php esc_html_e( 'Điều hướng', 'vbx-theme' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_id'        => 'footer-menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'vbx_theme_fallback_footer_menu',
					)
				);
				?>
			</div>
		</div>

		<div class="site-info">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $brand_short ); ?></a>
			<?php if ( $footer_tagline ) : ?>
				· <?php echo esc_html( $footer_tagline ); ?>
			<?php endif; ?>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
