<?php
/**
 * Template Name: Liên hệ
 * Template Post Type: page
 *
 * @package VBX_Theme
 */

get_header();

$company = vbx_get_option( 'vbx_company_name', 'CÔNG TY CỔ PHẦN VBX TECHNOLOGY' );
$address = vbx_get_option( 'vbx_address', 'Số 5, Phố Nguyễn Cao, Phường Hai Bà Trưng, Hà Nội, Việt Nam' );
$tax_id  = vbx_get_option( 'vbx_tax_id', '0111643292' );
$phone   = vbx_get_option( 'vbx_phone', '+84 903251199' );
$email   = vbx_get_option( 'vbx_email', 'managervbx@vbxtech.vn' );
$status  = isset( $_GET['contact'] ) ? sanitize_text_field( wp_unslash( $_GET['contact'] ) ) : '';
$map_q   = rawurlencode( $address );
$copy    = vbx_get_site_copy();
?>

<main id="primary" class="site-main">
	<section class="page-banner">
		<div class="container">
			<h1><?php the_title(); ?></h1>
			<?php if ( ! empty( $copy['contact_banner_lead'] ) ) : ?>
				<p><?php echo esc_html( $copy['contact_banner_lead'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section">
		<div class="container contact-layout">
			<div class="contact-aside reveal">
				<header class="section__header">
					<span class="section__eyebrow"><?php esc_html_e( 'Thông tin', 'vbx-theme' ); ?></span>
					<h2 class="section__title"><?php echo esc_html( $company ); ?></h2>
					<?php if ( ! empty( $copy['contact_aside_lead'] ) ) : ?>
						<p class="section__lead"><?php echo esc_html( $copy['contact_aside_lead'] ); ?></p>
					<?php endif; ?>
				</header>

				<ul class="contact-channels">
					<li class="contact-channel">
						<span class="contact-channel__label"><?php esc_html_e( 'Điện thoại', 'vbx-theme' ); ?></span>
						<a class="contact-channel__value" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ); ?>">
							<?php echo esc_html( $phone ); ?>
						</a>
					</li>
					<li class="contact-channel">
						<span class="contact-channel__label"><?php esc_html_e( 'Email', 'vbx-theme' ); ?></span>
						<a class="contact-channel__value" href="<?php echo esc_url( 'mailto:' . $email ); ?>">
							<?php echo esc_html( $email ); ?>
						</a>
					</li>
					<li class="contact-channel">
						<span class="contact-channel__label"><?php esc_html_e( 'Địa chỉ', 'vbx-theme' ); ?></span>
						<span class="contact-channel__value"><?php echo esc_html( $address ); ?></span>
					</li>
					<li class="contact-channel">
						<span class="contact-channel__label"><?php esc_html_e( 'Mã số thuế', 'vbx-theme' ); ?></span>
						<span class="contact-channel__value"><?php echo esc_html( $tax_id ); ?></span>
					</li>
				</ul>
			</div>

			<div class="contact-form reveal">
				<h2 class="contact-form__title"><?php esc_html_e( 'Gửi yêu cầu tư vấn', 'vbx-theme' ); ?></h2>
				<p class="contact-form__lead"><?php esc_html_e( 'Điền thông tin bên dưới — chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.', 'vbx-theme' ); ?></p>

				<?php if ( 'success' === $status ) : ?>
					<div class="form-notice form-notice--success"><?php esc_html_e( 'Cảm ơn bạn. Chúng tôi đã nhận được liên hệ.', 'vbx-theme' ); ?></div>
				<?php elseif ( 'invalid' === $status || 'error' === $status ) : ?>
					<div class="form-notice form-notice--error"><?php esc_html_e( 'Không gửi được. Vui lòng kiểm tra thông tin và thử lại.', 'vbx-theme' ); ?></div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="vbx_contact">
					<?php wp_nonce_field( 'vbx_contact_form', 'vbx_contact_nonce' ); ?>

					<div class="form-row">
						<label for="vbx_name"><?php esc_html_e( 'Họ và tên', 'vbx-theme' ); ?> *</label>
						<input type="text" id="vbx_name" name="vbx_name" autocomplete="name" required>
					</div>

					<div class="form-row">
						<label for="vbx_email"><?php esc_html_e( 'Email', 'vbx-theme' ); ?> *</label>
						<input type="email" id="vbx_email" name="vbx_email" autocomplete="email" required>
					</div>

					<div class="form-row">
						<label for="vbx_phone"><?php esc_html_e( 'Số điện thoại', 'vbx-theme' ); ?></label>
						<input type="tel" id="vbx_phone" name="vbx_phone" autocomplete="tel">
					</div>

					<div class="form-row">
						<label for="vbx_message"><?php esc_html_e( 'Nội dung', 'vbx-theme' ); ?> *</label>
						<textarea id="vbx_message" name="vbx_message" rows="5" required></textarea>
					</div>

					<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Gửi liên hệ', 'vbx-theme' ); ?></button>
				</form>
			</div>
		</div>
	</section>

	<section class="section section--alt">
		<div class="container">
			<header class="section__header reveal">
				<span class="section__eyebrow"><?php esc_html_e( 'Vị trí', 'vbx-theme' ); ?></span>
				<h2 class="section__title"><?php echo esc_html( $copy['contact_map_title'] ); ?></h2>
				<p class="section__lead"><?php echo esc_html( $address ); ?></p>
			</header>

			<div class="contact-map reveal">
				<iframe
					title="<?php echo esc_attr( $copy['contact_map_iframe_title'] ); ?>"
					src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . $map_q . '&z=16&output=embed' ); ?>"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
					allowfullscreen
				></iframe>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
