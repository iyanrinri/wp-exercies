<?php get_header(); ?>

<main class="inner-page" id="main-content">
  <div class="container inner-wrap">
    <?php while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <header class="post-header">
          <span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
          <h1 class="page-title"><?php the_title(); ?></h1>
          <p class="post-meta">
            <?php esc_html_e( 'By', 'murzal-partners' ); ?>
            <strong><?php the_author(); ?></strong>
            <?php
            $cats = get_the_category_list( ', ' );
            if ( $cats ) {
              echo ' &mdash; ' . $cats; // phpcs:ignore
            }
            ?>
          </p>
          <?php if ( has_post_thumbnail() ) : ?>
            <div class="post-featured-image">
              <?php the_post_thumbnail( 'large' ); ?>
            </div>
          <?php endif; ?>
        </header>

        <div class="post-content content">
          <?php the_content(); ?>
        </div>

        <footer class="post-footer">
          <?php
          the_post_navigation( [
            'prev_text' => '← ' . __( 'Previous Post', 'murzal-partners' ),
            'next_text' => __( 'Next Post', 'murzal-partners' ) . ' →',
          ] );
          ?>
        </footer>
      </article>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
