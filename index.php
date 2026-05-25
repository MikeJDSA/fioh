<?php
// WordPress requires this file. It is the last-resort fallback — no page
// should hit it if all named page templates are in place.
get_header();
?>
<main id="main-content">
  <div class="container" style="padding:80px 0;">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <h1><?php the_title(); ?></h1>
      <?php the_content(); ?>
    <?php endwhile; else : ?>
      <p>Nothing found.</p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
