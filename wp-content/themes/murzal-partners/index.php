<?php get_header(); ?>

<main class="inner-page" id="main-content">
  <div class="container inner-wrap">
    <div class="inner-header">
      <h1 class="page-title">
        <?php
        if ( is_home() )              esc_html_e( 'Blog', 'murzal-partners' );
        elseif ( is_archive() )       the_archive_title();
        elseif ( is_search() )        printf( esc_html__( 'Search results for: "%s"', 'murzal-partners' ), get_search_query() );
        else                          esc_html_e( 'Latest Articles', 'murzal-partners' );
        ?>
      </h1>
    </div>

    <div class="posts-grid">
      <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
            <?php if ( has_post_thumbnail() ) : ?>
              <a href="<?php the_permalink(); ?>" class="post-thumb" tabindex="-1" aria-hidden="true">
                <?php the_post_thumbnail( 'medium_large' ); ?>
              </a>
            <?php endif; ?>
            <div class="post-body">
              <span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
              <h2 class="post-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <p class="post-excerpt"><?php the_excerpt(); ?></p>
              <a href="<?php the_permalink(); ?>" class="card-link"><?php esc_html_e( 'Read More', 'murzal-partners' ); ?> →</a>
            </div>
          </article>
        <?php endwhile; ?>
      <?php else : ?>
        <p class="no-posts"><?php esc_html_e( 'No posts found.', 'murzal-partners' ); ?></p>
      <?php endif; ?>
    </div>

    <div class="pagination">
      <?php the_posts_pagination( [
        'mid_size'  => 2,
        'prev_text' => '← ' . __( 'Previous', 'murzal-partners' ),
        'next_text' => __( 'Next', 'murzal-partners' ) . ' →',
      ] ); ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>
