<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

<?php
$content    = get_the_content();
$word_count = str_word_count( strip_tags( $content ) );
$read_time  = max( 1, round( $word_count / 200 ) );
$all_cats   = get_the_category();
// Exclude the Archive/Archived category from country displays + related-posts query.
$cats = array_values( array_filter( $all_cats, function ( $c ) {
    $n = strtolower( $c->name );
    return $n !== 'archive' && $n !== 'archived';
} ) );
$cat_ids_no_archive = wp_list_pluck( $cats, 'term_id' );
$tags       = get_the_tags();
$thumb_url  = get_the_post_thumbnail_url( null, 'full' ) ?: '';
$share_url  = urlencode( get_permalink() );
$share_title = urlencode( get_the_title() );
?>

<main id="main-content">

  <!-- Article Banner -->
  <header class="article-banner" style="background-image: url('<?php echo esc_url( $thumb_url ); ?>');">
    <div class="article-banner-inner">
      <div class="article-meta-chips">
        <?php if ( $cats ) : ?>
          <span class="country-chip"><?php echo esc_html( $cats[0]->name ); ?></span>
        <?php endif; ?>
        <span class="date-chip"><?php echo get_the_date( 'j F Y' ); ?></span>
        <span class="reading-chip"><?php echo $read_time; ?> min read</span>
      </div>
      <h1 class="article-title"><?php the_title(); ?></h1>
    </div>
  </header>

  <!-- Body grid -->
  <div class="article-body-grid">

    <article class="entry-content">
      <?php the_content(); ?>
    </article>

    <!-- Sticky sidebar -->
    <aside class="entry-meta">

      <div class="meta-block">
        <div class="meta-label">By</div>
        <div class="meta-author-name"><?php the_author(); ?></div>
        <div class="meta-author-role">In partnership with FIOH</div>
      </div>

      <div class="meta-block">
        <div class="meta-label">Published</div>
        <div><?php echo get_the_date( 'j F Y' ); ?> · <?php echo $read_time; ?> min read</div>
      </div>

      <?php if ( $cats ) : ?>
      <div class="meta-block">
        <div class="meta-label">Country</div>
        <span class="meta-chip"><?php echo esc_html( $cats[0]->name ); ?></span>
      </div>
      <?php endif; ?>

      <?php if ( $tags ) : ?>
      <div class="meta-block">
        <div class="meta-label">Topics</div>
        <?php foreach ( $tags as $tag ) : ?>
          <a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" class="meta-tag"><?php echo esc_html( $tag->name ); ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <div class="meta-block">
        <div class="meta-label">Share</div>
        <div class="share-row">
          <a class="share-btn" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . $share_title ); ?>"
            target="_blank" rel="noopener noreferrer" aria-label="Share on X (Twitter)">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.93 3H21l-7.05 7.95L22.5 21h-6.43l-5.04-6.56L5.4 21H2.32l7.55-8.5L1.5 3h6.6l4.55 5.99L17.93 3zm-1.13 16.16h1.78L7.32 4.74H5.41L16.8 19.16z"/></svg>
          </a>
          <a class="share-btn" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>"
            target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.86.27-1.45 1.5-1.45h1.6V4.5c-.78-.08-1.56-.13-2.34-.13-2.32 0-3.91 1.4-3.91 3.99V10.5h-2.6v3h2.6V21h2.85z"/></svg>
          </a>
          <a class="share-btn" href="<?php echo esc_attr( 'mailto:?subject=' . $share_title . '&body=' . $share_url ); ?>"
            aria-label="Share by email">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16v12H4z"/><path d="M4 6l8 7 8-7"/></svg>
          </a>
        </div>
      </div>

      <div class="meta-block">
        <div class="donate-cta-card">
          <h4>Support this work.</h4>
          <p>Every pound you give reaches the partner organisation directly.</p>
          <a class="donate-link" href="<?php echo esc_url( home_url( '/#donate' ) ); ?>">Donate now →</a>
        </div>
      </div>

      <?php
      $related = get_posts( [
          'post_type'      => 'post',
          'posts_per_page' => 2,
          'post__not_in'   => [ get_the_ID() ],
          'category__in'   => ! empty( $cat_ids_no_archive ) ? $cat_ids_no_archive : wp_get_post_categories( get_the_ID() ),
          'orderby'        => 'date',
          'order'          => 'DESC',
      ] );
      if ( $related ) :
      ?>
      <div class="meta-block">
        <div class="meta-label spaced">Related stories</div>
        <?php foreach ( $related as $rel ) : ?>
          <a href="<?php echo esc_url( get_permalink( $rel ) ); ?>" class="related-card">
            <?php if ( has_post_thumbnail( $rel ) ) : ?>
              <div class="related-thumb" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $rel, 'thumbnail' ) ); ?>');"></div>
            <?php else : ?>
              <div class="related-thumb"></div>
            <?php endif; ?>
            <div class="related-content">
              <?php $rel_cats = get_the_category( $rel->ID ); ?>
              <?php if ( $rel_cats ) : ?>
                <div class="related-country"><?php echo esc_html( $rel_cats[0]->name ); ?></div>
              <?php endif; ?>
              <div class="related-title"><?php echo esc_html( $rel->post_title ); ?></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    </aside>

  </div>

</main>

<?php endwhile; ?>
<?php get_footer(); ?>
