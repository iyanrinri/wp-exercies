  <!-- ===== FOOTER ===== -->
  <footer class="footer">
    <div class="container footer-inner">

      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php bloginfo( 'name' ); ?>">
          <svg class="logo-icon" viewBox="0 0 36 36" fill="none" aria-hidden="true">
            <rect x="2"  y="10" width="7" height="22" rx="1.5" fill="#C9A84C"/>
            <rect x="14" y="2"  width="7" height="30" rx="1.5" fill="#C9A84C"/>
            <rect x="26" y="10" width="7" height="22" rx="1.5" fill="#C9A84C"/>
            <rect x="0"  y="30" width="35" height="3" rx="1.5"  fill="#C9A84C"/>
          </svg>
          <span class="logo-text"><?php bloginfo( 'name' ); ?></span>
        </a>
        <p><?php bloginfo( 'description' ); ?></p>
      </div>

      <div class="footer-links">
        <h4><?php esc_html_e( 'Practices', 'murzal-partners' ); ?></h4>
        <?php
        $practices = new WP_Query( [
          'post_type'      => 'practice_area',
          'posts_per_page' => 4,
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
          'no_found_rows'  => true,
        ] );
        if ( $practices->have_posts() ) : ?>
          <ul>
            <?php while ( $practices->have_posts() ) : $practices->the_post(); ?>
              <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
            <?php endwhile; wp_reset_postdata(); ?>
          </ul>
        <?php else : ?>
          <ul>
            <li><a href="<?php echo esc_url( home_url( '#practices' ) ); ?>"><?php esc_html_e( 'Corporate Law',           'murzal-partners' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '#practices' ) ); ?>"><?php esc_html_e( 'Commercial Contracts',    'murzal-partners' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '#practices' ) ); ?>"><?php esc_html_e( 'Property & Real Estate',  'murzal-partners' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '#practices' ) ); ?>"><?php esc_html_e( 'Dispute Resolution',      'murzal-partners' ); ?></a></li>
          </ul>
        <?php endif; ?>
      </div>

      <div class="footer-links">
        <h4><?php esc_html_e( 'Company', 'murzal-partners' ); ?></h4>
        <ul>
          <li><a href="<?php echo esc_url( home_url( '#about' ) ); ?>"><?php esc_html_e( 'About Us',  'murzal-partners' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '#team' ) );  ?>"><?php esc_html_e( 'Our Team',  'murzal-partners' ); ?></a></li>
          <li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Blog', 'murzal-partners' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'murzal-partners' ); ?></a></li>
        </ul>
      </div>

      <div class="footer-links">
        <h4><?php esc_html_e( 'Contact', 'murzal-partners' ); ?></h4>
        <ul>
          <li><a href="tel:+622112345678">+62 21 1234 5678</a></li>
          <li><a href="mailto:info@murzalpartners.com">info@murzalpartners.com</a></li>
          <li>Jakarta, Indonesia</li>
        </ul>
      </div>

    </div><!-- /.footer-inner -->

    <div class="footer-bottom">
      <p>
        &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
        <?php bloginfo( 'name' ); ?>.
        <?php esc_html_e( 'All rights reserved.', 'murzal-partners' ); ?>
      </p>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>
