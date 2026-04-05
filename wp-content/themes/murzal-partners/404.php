<?php
header( 'HTTP/1.1 404 Not Found' );
get_header();
?>

<main class="inner-page error-page" id="main-content">
  <div class="container" style="text-align:center; padding: 120px 24px;">
    <span class="section-badge">404</span>
    <h1 class="section-title" style="margin-top:16px;">
      <?php esc_html_e( 'Page Not Found', 'murzal-partners' ); ?>
    </h1>
    <p class="section-desc" style="margin-bottom:32px;">
      <?php esc_html_e( 'The page you are looking for may have been moved, deleted, or does not exist.', 'murzal-partners' ); ?>
    </p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-gold">
      <?php esc_html_e( 'Back to Home', 'murzal-partners' ); ?>
    </a>
  </div>
</main>

<?php get_footer(); ?>
