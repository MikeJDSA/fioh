<?php
// Generic page fallback. Named page templates (page-about.php, page-news.php, etc.)
// load first; this only fires if no matching template is found.
get_header();
?>
<main id="main-content">
  <div class="container" style="padding:80px 0;">
    <?php while ( have_posts() ) : the_post(); ?>
      <h1><?php the_title(); ?></h1>
      <?php the_content(); ?>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
