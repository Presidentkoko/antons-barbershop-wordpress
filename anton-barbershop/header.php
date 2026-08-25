<?php
/** Site header. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$messenger = anton_mod( 'anton_messenger', 'https://m.me/61558726857451' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#11100e">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'anton-barbershop' ); ?></a>
<div class="site-loader" aria-hidden="true"><span class="site-loader__mark">A</span><span class="site-loader__line"></span></div>

<header class="site-header" data-header>
	<div class="site-header__inner shell">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Anton Barbershop home', 'anton-barbershop' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'thumbnail', false, array( 'class' => 'custom-logo', 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<span class="brand__monogram" aria-hidden="true">A</span>
				<span class="brand__text"><strong>ANTON</strong><small><?php esc_html_e( 'Barbershop', 'anton-barbershop' ); ?></small></span>
			<?php endif; ?>
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
			<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'anton-barbershop' ); ?></span>
			<span></span><span></span>
		</button>

		<nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'anton-barbershop' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'anton_menu_fallback' ) ); ?>
			<a class="button button--small nav-book" href="<?php echo esc_url( $messenger ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Book a cut', 'anton-barbershop' ); ?></a>
		</nav>
	</div>
</header>
