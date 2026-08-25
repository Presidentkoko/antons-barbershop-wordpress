<?php
/** 404 template. */
get_header();
?>
<main id="primary" class="not-found"><div class="shell not-found__inner"><p class="eyebrow">404</p><h1><?php esc_html_e( 'This page missed the chair.', 'anton-barbershop' ); ?></h1><p><?php esc_html_e( 'Head back home or message Anton Barbershop to arrange a haircut.', 'anton-barbershop' ); ?></p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'anton-barbershop' ); ?></a></div></main>
<?php get_footer(); ?>
