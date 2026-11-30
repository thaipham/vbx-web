<?php
/**
 * The header for our theme.
 *
 * @package VBX_Theme
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
		(function () {
			try {
				var stored = localStorage.getItem('vbx-theme');
				var preferDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
				var theme = stored === 'dark' || stored === 'light' ? stored : preferDark ? 'dark' : 'light';
				if (theme === 'dark') {
					document.documentElement.setAttribute('data-theme', 'dark');
				} else {
					document.documentElement.removeAttribute('data-theme');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Chuyển đến nội dung', 'vbx-theme' ); ?></a>

	<div class="top-bar">
		<div class="container">
			<span><?php esc_html_e( 'Hotline:', 'vbx-theme' ); ?> <?php vbx_the_phone(); ?></span>
			<span><?php esc_html_e( 'Email:', 'vbx-theme' ); ?> <?php vbx_the_email(); ?></span>
		</div>
	</div>

	<header id="masthead" class="site-header">
		<div class="site-header__inner">
			<div class="site-branding">
				<?php if ( is_front_page() && ! is_paged() ) : ?>
					<h1 class="site-branding__title screen-reader-text">
						<?php bloginfo( 'name' ); ?>
					</h1>
				<?php endif; ?>
				<?php
				vbx_the_logo(
					'light',
					array(
						'class' => 'site-logo--header',
						'width' => 148,
						'badge' => true,
					)
				);
				?>
			</div>

			<button
				class="menu-toggle"
				type="button"
				aria-controls="site-navigation"
				aria-expanded="false"
			>
				<?php esc_html_e( 'Menu', 'vbx-theme' ); ?>
			</button>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Menu chính', 'vbx-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => 'vbx_theme_fallback_menu',
					)
				);
				?>
			</nav>

			<div class="header-actions">
				<button
					class="theme-toggle"
					type="button"
					aria-label="<?php esc_attr_e( 'Chuyển giao diện sáng / tối', 'vbx-theme' ); ?>"
					aria-pressed="false"
					data-theme-toggle
				>
					<span class="theme-toggle__icon theme-toggle__icon--moon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
							<path d="M21 14.3A8.5 8.5 0 0 1 9.7 3a7 7 0 1 0 11.3 11.3Z" />
						</svg>
					</span>
					<span class="theme-toggle__icon theme-toggle__icon--sun" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="12" cy="12" r="4" />
							<path d="M12 2.5v2.2M12 19.3v2.2M4.7 4.7l1.6 1.6M17.7 17.7l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.7 19.3l1.6-1.6M17.7 6.3l1.6-1.6" />
						</svg>
					</span>
				</button>
				<a class="header-cta btn btn--primary" href="<?php echo esc_url( vbx_get_contact_url() ); ?>">
					<span class="header-cta__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
							<path d="M21 12a8.5 8.5 0 0 1-8.5 8.5H7l-4 3V12A8.5 8.5 0 1 1 21 12Z" />
							<path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01" />
						</svg>
					</span>
					<?php echo esc_html( vbx_site_copy( 'header_cta_label', __( 'Tư vấn', 'vbx-theme' ) ) ); ?>
				</a>
			</div>
		</div>
	</header>
