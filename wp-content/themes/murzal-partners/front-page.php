<?php
/**
 * Template Name: Homepage
 * Front page template — all homepage sections
 */
get_header();
?>

<!-- ===== HERO ===== -->
<section class="hero" id="home">
  <div class="hero-bg" aria-hidden="true"></div>
  <div class="container hero-content">
    <p class="hero-eyebrow"><?php esc_html_e( 'TRUSTED LEGAL COUNSEL', 'murzal-partners' ); ?></p>
    <h1 class="hero-title">
      <?php esc_html_e( 'Legal solutions for businesses that you can rely on', 'murzal-partners' ); ?>
    </h1>
    <p class="hero-subtitle">
      <?php esc_html_e( 'We provide strategic, client-focused legal services across corporate, commercial, and dispute resolution practice areas.', 'murzal-partners' ); ?>
    </p>
    <div class="hero-actions">
      <a href="#practices" class="btn btn-gold"><?php esc_html_e( 'Our Practices', 'murzal-partners' ); ?></a>
      <a href="#contact"   class="btn btn-outline-white"><?php esc_html_e( 'Get Started', 'murzal-partners' ); ?></a>
    </div>
  </div>

  <div class="hero-images container" aria-hidden="true">
    <div class="hero-img-wrap hero-img-left">
      <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=620&q=80&auto=format&fit=crop"
           alt="<?php esc_attr_e( 'Legal documents and scales of justice', 'murzal-partners' ); ?>"
           loading="eager" width="620" height="340"/>
    </div>
    <div class="hero-img-wrap hero-img-right">
      <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?w=620&q=80&auto=format&fit=crop"
           alt="<?php esc_attr_e( 'Lawyers in consultation', 'murzal-partners' ); ?>"
           loading="lazy" width="620" height="300"/>
    </div>
  </div>
</section>

<!-- ===== ABOUT ===== -->
<section class="about section-light" id="about">
  <div class="container about-inner">
    <span class="section-badge"><?php esc_html_e( 'ABOUT US', 'murzal-partners' ); ?></span>
    <h2 class="section-title"><?php esc_html_e( 'Who are we', 'murzal-partners' ); ?></h2>
    <p class="section-desc">
      <?php esc_html_e( 'Our legal team is committed to providing expert, client-focused legal services across a range of practice areas. With deep experience and a results-driven approach, we deliver strategic solutions tailored to each client\'s needs.', 'murzal-partners' ); ?>
    </p>

    <div class="stats-grid">
      <div class="stat-card stat-gold">
        <div class="stat-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-info">
          <span class="stat-label"><?php esc_html_e( 'NUMBER OF CLIENTS', 'murzal-partners' ); ?></span>
          <span class="stat-number">235</span>
        </div>
      </div>
      <div class="stat-card stat-dark">
        <div class="stat-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="stat-info">
          <span class="stat-label"><?php esc_html_e( 'YEARS OF EXPERIENCE', 'murzal-partners' ); ?></span>
          <span class="stat-number">12+</span>
        </div>
      </div>
      <div class="stat-card stat-navy">
        <div class="stat-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <div class="stat-info">
          <span class="stat-label"><?php esc_html_e( 'TEAM MEMBERS', 'murzal-partners' ); ?></span>
          <span class="stat-number">19</span>
        </div>
      </div>
    </div><!-- /.stats-grid -->
  </div>
</section>

<!-- ===== PRACTICES ===== -->
<section class="practices section-dark" id="practices">
  <div class="container">
    <span class="section-badge"><?php esc_html_e( 'WHAT WE DO', 'murzal-partners' ); ?></span>
    <h2 class="section-title white"><?php esc_html_e( 'Our Practice Areas', 'murzal-partners' ); ?></h2>
    <p class="section-desc white">
      <?php esc_html_e( 'Comprehensive legal services tailored to the needs of businesses and individuals.', 'murzal-partners' ); ?>
    </p>

    <div class="practices-grid">
      <?php
      $practices_query = new WP_Query( [
        'post_type'      => 'practice_area',
        'posts_per_page' => 6,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'no_found_rows'  => true,
      ] );

      if ( $practices_query->have_posts() ) :
        while ( $practices_query->have_posts() ) : $practices_query->the_post();
          $icon = get_post_meta( get_the_ID(), '_mnp_practice_icon', true );
          ?>
          <div class="practice-card">
            <?php if ( $icon ) : ?>
              <div class="practice-icon" aria-hidden="true"><?php echo wp_kses_post( $icon ); ?></div>
            <?php else : ?>
              <div class="practice-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
              </div>
            <?php endif; ?>
            <h3><?php the_title(); ?></h3>
            <p><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
            <a href="<?php the_permalink(); ?>" class="card-link"><?php esc_html_e( 'Learn More', 'murzal-partners' ); ?> →</a>
          </div>
          <?php
        endwhile;
        wp_reset_postdata();

      else :
        // Fallback hardcoded practice cards
        $default_practices = [
          [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
            'title' => __( 'Corporate Law', 'murzal-partners' ),
            'desc'  => __( 'Company establishment, restructuring, M&A transactions, and corporate governance advisory.', 'murzal-partners' ),
          ],
          [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
            'title' => __( 'Commercial Contracts', 'murzal-partners' ),
            'desc'  => __( 'Drafting, reviewing, and negotiating commercial agreements, partnerships, and business contracts.', 'murzal-partners' ),
          ],
          [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
            'title' => __( 'Property & Real Estate', 'murzal-partners' ),
            'desc'  => __( 'Property transactions, land acquisition, lease agreements, and real estate dispute resolution.', 'murzal-partners' ),
          ],
          [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
            'title' => __( 'Dispute Resolution', 'murzal-partners' ),
            'desc'  => __( 'Litigation, arbitration, and mediation services for business and civil disputes.', 'murzal-partners' ),
          ],
          [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
            'title' => __( 'Employment Law', 'murzal-partners' ),
            'desc'  => __( 'Employment contracts, termination procedures, workplace disputes, and HR compliance.', 'murzal-partners' ),
          ],
          [
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
            'title' => __( 'Banking & Finance', 'murzal-partners' ),
            'desc'  => __( 'Financing transactions, loan agreements, security arrangements, and regulatory compliance.', 'murzal-partners' ),
          ],
        ];

        foreach ( $default_practices as $p ) : ?>
          <div class="practice-card">
            <div class="practice-icon" aria-hidden="true"><?php echo wp_kses_post( $p['icon'] ); ?></div>
            <h3><?php echo esc_html( $p['title'] ); ?></h3>
            <p><?php echo esc_html( $p['desc'] ); ?></p>
            <a href="#contact" class="card-link"><?php esc_html_e( 'Learn More', 'murzal-partners' ); ?> →</a>
          </div>
        <?php endforeach;
      endif; ?>
    </div><!-- /.practices-grid -->
  </div>
</section>

<!-- ===== WHY US ===== -->
<section class="why-us section-light" id="services">
  <div class="container why-inner">
    <div class="why-text">
      <span class="section-badge"><?php esc_html_e( 'WHY CHOOSE US', 'murzal-partners' ); ?></span>
      <h2 class="section-title"><?php esc_html_e( 'A firm built on trust, expertise & results', 'murzal-partners' ); ?></h2>
      <p class="section-desc left">
        <?php esc_html_e( 'We combine deep legal expertise with a practical, business-minded approach to deliver outcomes that matter.', 'murzal-partners' ); ?>
      </p>
      <ul class="why-list">
        <?php
        $why_items = [
          [
            'title' => __( 'Client-Centered Approach', 'murzal-partners' ),
            'desc'  => __( 'Every strategy is tailored to your unique situation and goals.', 'murzal-partners' ),
          ],
          [
            'title' => __( 'Experienced Legal Team', 'murzal-partners' ),
            'desc'  => __( 'Over 12 years of combined experience across multiple practice areas.', 'murzal-partners' ),
          ],
          [
            'title' => __( 'Transparent Communication', 'murzal-partners' ),
            'desc'  => __( 'We keep you informed at every step of the legal process.', 'murzal-partners' ),
          ],
          [
            'title' => __( 'Results-Driven', 'murzal-partners' ),
            'desc'  => __( 'Our track record speaks — 235+ clients served with measurable results.', 'murzal-partners' ),
          ],
        ];
        foreach ( $why_items as $item ) : ?>
          <li>
            <span class="check-icon" aria-hidden="true">✓</span>
            <div>
              <strong><?php echo esc_html( $item['title'] ); ?></strong>
              <p><?php echo esc_html( $item['desc'] ); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <a href="#contact" class="btn btn-gold"><?php esc_html_e( 'Schedule a Consultation', 'murzal-partners' ); ?></a>
    </div>

    <div class="why-image">
      <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80&auto=format&fit=crop"
           alt="<?php esc_attr_e( 'Senior attorney at Murzal & Partners', 'murzal-partners' ); ?>"
           loading="lazy" width="600" height="500"/>
      <div class="why-badge" aria-hidden="true">
        <span class="badge-number">12+</span>
        <span class="badge-label"><?php esc_html_e( 'Years of Legal Excellence', 'murzal-partners' ); ?></span>
      </div>
    </div>
  </div>
</section>

<!-- ===== TEAM ===== -->
<section class="team section-dark" id="team">
  <div class="container">
    <span class="section-badge"><?php esc_html_e( 'OUR PEOPLE', 'murzal-partners' ); ?></span>
    <h2 class="section-title white"><?php esc_html_e( 'Meet the Team', 'murzal-partners' ); ?></h2>
    <p class="section-desc white">
      <?php esc_html_e( 'Dedicated legal professionals committed to your success.', 'murzal-partners' ); ?>
    </p>

    <div class="team-grid">
      <?php
      $team_query = new WP_Query( [
        'post_type'      => 'team_member',
        'posts_per_page' => 6,
        'meta_key'       => '_mnp_team_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
        'no_found_rows'  => true,
      ] );

      if ( $team_query->have_posts() ) :
        while ( $team_query->have_posts() ) : $team_query->the_post();
          $role = get_post_meta( get_the_ID(), '_mnp_team_role', true );
          ?>
          <div class="team-card">
            <div class="team-photo">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( [ 88, 88 ], [ 'alt' => get_the_title() ] ); ?>
              <?php else : ?>
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80&auto=format&fit=crop&crop=face"
                     alt="<?php the_title_attribute(); ?>" width="88" height="88" loading="lazy"/>
              <?php endif; ?>
            </div>
            <h3><?php the_title(); ?></h3>
            <?php if ( $role ) : ?>
              <span class="team-role"><?php echo esc_html( $role ); ?></span>
            <?php endif; ?>
            <p><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
          </div>
          <?php
        endwhile;
        wp_reset_postdata();

      else :
        // Fallback team members
        $default_team = [
          [
            'name'  => 'Ahmad Murzal, S.H., M.H.',
            'role'  => __( 'Managing Partner', 'murzal-partners' ),
            'desc'  => __( 'Specializes in corporate law and M&A transactions with over 15 years of experience.', 'murzal-partners' ),
            'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80&auto=format&fit=crop&crop=face',
          ],
          [
            'name'  => 'Siti Rahma, S.H., LL.M.',
            'role'  => __( 'Senior Associate', 'murzal-partners' ),
            'desc'  => __( 'Expert in commercial contracts and dispute resolution with a strong litigation background.', 'murzal-partners' ),
            'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80&auto=format&fit=crop&crop=face',
          ],
          [
            'name'  => 'Budi Santoso, S.H.',
            'role'  => __( 'Associate', 'murzal-partners' ),
            'desc'  => __( 'Focuses on property law, real estate transactions, and banking & finance matters.', 'murzal-partners' ),
            'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80&auto=format&fit=crop&crop=face',
          ],
        ];

        foreach ( $default_team as $member ) : ?>
          <div class="team-card">
            <div class="team-photo">
              <img src="<?php echo esc_url( $member['photo'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" width="88" height="88" loading="lazy"/>
            </div>
            <h3><?php echo esc_html( $member['name'] ); ?></h3>
            <span class="team-role"><?php echo esc_html( $member['role'] ); ?></span>
            <p><?php echo esc_html( $member['desc'] ); ?></p>
          </div>
        <?php endforeach;
      endif; ?>
    </div><!-- /.team-grid -->
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section class="contact section-light" id="contact">
  <div class="container contact-inner">
    <div class="contact-info">
      <span class="section-badge"><?php esc_html_e( 'GET IN TOUCH', 'murzal-partners' ); ?></span>
      <h2 class="section-title"><?php esc_html_e( 'Ready to get legal help?', 'murzal-partners' ); ?></h2>
      <p class="section-desc left">
        <?php esc_html_e( 'Contact us today to schedule a consultation. Our team is ready to assist you with any legal matter.', 'murzal-partners' ); ?>
      </p>
      <ul class="contact-details">
        <li><span class="contact-icon" aria-hidden="true">📍</span><span><?php esc_html_e( 'Jl. Sudirman No. 12, Jakarta Selatan, 12190', 'murzal-partners' ); ?></span></li>
        <li><span class="contact-icon" aria-hidden="true">📞</span><span><a href="tel:+622112345678">+62 21 1234 5678</a></span></li>
        <li><span class="contact-icon" aria-hidden="true">✉️</span><span><a href="mailto:info@murzalpartners.com">info@murzalpartners.com</a></span></li>
        <li><span class="contact-icon" aria-hidden="true">🕐</span><span><?php esc_html_e( 'Mon – Fri, 09:00 – 17:00 WIB', 'murzal-partners' ); ?></span></li>
      </ul>
    </div>

    <div class="contact-form-wrap">
      <?php
      // If Contact Form 7 is active, render its shortcode
      if ( function_exists( 'wpcf7' ) ) :
        $cf7_id = (int) get_option( 'mnp_cf7_contact_form_id', 0 );
        if ( $cf7_id ) {
          echo do_shortcode( '[contact-form-7 id="' . $cf7_id . '" title="Contact Form"]' );
        } else {
          echo '<p style="color:#6B7280">' . esc_html__( 'Contact Form 7: Please set the form ID in Settings → Reading → MNP CF7 Form ID.', 'murzal-partners' ) . '</p>';
        }
      else : // Fallback native form
      ?>
      <form class="contact-form" id="contactForm" method="post" novalidate>
        <?php wp_nonce_field( 'mnp_contact_submit', 'mnp_nonce' ); ?>
        <div class="form-row">
          <div class="form-group">
            <label for="firstName"><?php esc_html_e( 'First Name', 'murzal-partners' ); ?></label>
            <input type="text" id="firstName" name="firstName" placeholder="John" required autocomplete="given-name"/>
          </div>
          <div class="form-group">
            <label for="lastName"><?php esc_html_e( 'Last Name', 'murzal-partners' ); ?></label>
            <input type="text" id="lastName" name="lastName" placeholder="Doe" required autocomplete="family-name"/>
          </div>
        </div>
        <div class="form-group">
          <label for="email"><?php esc_html_e( 'Email Address', 'murzal-partners' ); ?></label>
          <input type="email" id="email" name="email" placeholder="john@example.com" required autocomplete="email"/>
        </div>
        <div class="form-group">
          <label for="phone"><?php esc_html_e( 'Phone Number', 'murzal-partners' ); ?></label>
          <input type="tel" id="phone" name="phone" placeholder="+62 812 3456 7890" autocomplete="tel"/>
        </div>
        <div class="form-group">
          <label for="service"><?php esc_html_e( 'Practice Area', 'murzal-partners' ); ?></label>
          <select id="service" name="service">
            <option value=""><?php esc_html_e( 'Select a practice area', 'murzal-partners' ); ?></option>
            <option><?php esc_html_e( 'Corporate Law', 'murzal-partners' ); ?></option>
            <option><?php esc_html_e( 'Commercial Contracts', 'murzal-partners' ); ?></option>
            <option><?php esc_html_e( 'Property & Real Estate', 'murzal-partners' ); ?></option>
            <option><?php esc_html_e( 'Dispute Resolution', 'murzal-partners' ); ?></option>
            <option><?php esc_html_e( 'Employment Law', 'murzal-partners' ); ?></option>
            <option><?php esc_html_e( 'Banking & Finance', 'murzal-partners' ); ?></option>
          </select>
        </div>
        <div class="form-group">
          <label for="message"><?php esc_html_e( 'Message', 'murzal-partners' ); ?></label>
          <textarea id="message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Briefly describe your legal matter…', 'murzal-partners' ); ?>"></textarea>
        </div>
        <button type="submit" class="btn btn-gold btn-full"><?php esc_html_e( 'Send Message', 'murzal-partners' ); ?></button>
        <div class="form-success" id="formSuccess" role="alert" aria-live="polite">
          <?php esc_html_e( 'Your message has been sent. We\'ll be in touch shortly.', 'murzal-partners' ); ?>
        </div>
      </form>
      <?php endif; ?>
    </div><!-- /.contact-form-wrap -->
  </div>
</section>

<?php get_footer(); ?>
