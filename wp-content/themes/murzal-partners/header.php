<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ===== NAVBAR ===== -->
<header class="navbar" id="navbar">
  <div class="container nav-inner">

    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php bloginfo( 'name' ); ?> – Home">
      <?php if ( has_custom_logo() ) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <svg class="logo-icon" viewBox="0 0 36 36" fill="none" aria-hidden="true">
          <rect x="2"  y="10" width="7" height="22" rx="1.5" fill="#C9A84C"/>
          <rect x="14" y="2"  width="7" height="30" rx="1.5" fill="#C9A84C"/>
          <rect x="26" y="10" width="7" height="22" rx="1.5" fill="#C9A84C"/>
          <rect x="0"  y="30" width="35" height="3" rx="1.5"  fill="#C9A84C"/>
        </svg>
        <span class="logo-text">
          <?php bloginfo( 'name' ); ?>
        </span>
      <?php endif; ?>
    </a>

    <nav class="nav-links" id="navLinks" aria-label="<?php esc_attr_e( 'Primary', 'murzal-partners' ); ?>">
      <?php
      wp_nav_menu( [
        'theme_location'  => 'primary',
        'container'       => false,
        'items_wrap'      => '%3$s',
        'depth'           => 1,
        'fallback_cb'     => function () {
          // Fallback when no menu is assigned
          echo '<a href="' . esc_url( home_url( '#practices' ) ) . '">' . esc_html__( 'Practices',  'murzal-partners' ) . '</a>';
          echo '<a href="' . esc_url( home_url( '#about' ) )     . '">' . esc_html__( 'About Us',   'murzal-partners' ) . '</a>';
          echo '<a href="' . esc_url( home_url( '#services' ) )  . '">' . esc_html__( 'Services',   'murzal-partners' ) . '</a>';
          echo '<a href="' . esc_url( home_url( '#team' ) )      . '">' . esc_html__( 'Our Team',   'murzal-partners' ) . '</a>';
          echo '<a href="' . esc_url( home_url( '#blog' ) )      . '">' . esc_html__( 'Blog',       'murzal-partners' ) . '</a>';
          echo '<a href="' . esc_url( home_url( '#contact' ) )   . '">' . esc_html__( 'Contact Us', 'murzal-partners' ) . '</a>';
        },
      ] );
      ?>
    </nav>

    <div class="nav-actions">
      <a href="<?php echo esc_url( home_url( '#contact' ) ); ?>" class="btn btn-primary">
        <?php esc_html_e( 'Get Consultation', 'murzal-partners' ); ?>
      </a>
      <button class="hamburger" id="hamburger" aria-label="<?php esc_attr_e( 'Toggle menu', 'murzal-partners' ); ?>" aria-expanded="false" aria-controls="navLinks">
        <span></span><span></span><span></span>
      </button>
    </div>

  </div>
</header>
