<?php get_header(); ?>
<?php
// News archive is driven entirely by assets/js/news.js (WP REST API).
// No WP loop needed — news.js fetches, filters, and renders all cards.
// filter buttons call setFilter() and loadMore() defined in news.js.
?>

<!-- Page Hero — outside <main> so the dark hero spans full width above the grid -->
<section class="news-hero">
  <div class="news-hero-inner">
    <div class="section-label page-hero-eyebrow">Latest Stories</div>
    <h1>News from the Network</h1>
    <p class="news-hero-lede">
      Stories, updates and impact from our partner communities across Sierra Leone, Cameroon, India, Kenya, Malawi and Pakistan.
    </p>
  </div>
</section>

<!-- Filter Bar -->
<section class="filter-bar">
  <div class="filter-bar-inner">

    <span class="filter-label">Country</span>

    <button class="filter-btn active" data-filter="all"          onclick="setFilter('country','all',this)">All</button>
    <button class="filter-btn"        data-filter="sierra-leone" onclick="setFilter('country','sierra-leone',this)">Sierra Leone</button>
    <button class="filter-btn"        data-filter="cameroon"     onclick="setFilter('country','cameroon',this)">Cameroon</button>
    <button class="filter-btn"        data-filter="india"        onclick="setFilter('country','india',this)">India</button>
    <button class="filter-btn"        data-filter="kenya"        onclick="setFilter('country','kenya',this)">Kenya</button>
    <button class="filter-btn"        data-filter="malawi"       onclick="setFilter('country','malawi',this)">Malawi</button>
    <button class="filter-btn"        data-filter="pakistan"     onclick="setFilter('country','pakistan',this)">Pakistan</button>

    <div class="filter-separator"></div>

    <span class="filter-label">Topic</span>

    <button class="filter-btn" data-filter="education"  onclick="setFilter('topic','education',this)">Education</button>
    <button class="filter-btn" data-filter="health"     onclick="setFilter('topic','health',this)">Health</button>
    <button class="filter-btn" data-filter="agriculture"onclick="setFilter('topic','agriculture',this)">Agriculture</button>
    <button class="filter-btn" data-filter="water"      onclick="setFilter('topic','water',this)">Water</button>
    <button class="filter-btn" data-filter="climate"    onclick="setFilter('topic','climate',this)">Climate</button>
    <button class="filter-btn" data-filter="gender"     onclick="setFilter('topic','gender',this)">Gender</button>

    <div class="filter-separator"></div>

    <span class="filter-label">Archive</span>

    <button class="filter-btn" data-filter="archived" onclick="setFilter('archive','archived',this)">Archived posts</button>
  </div>
</section>

<!-- Articles Grid -->
<main id="main-content" class="news-main">
  <div class="news-main-inner">

    <div id="loading-state" class="loading-row">
      <div class="loading-spinner"></div>
      <span>Loading articles…</span>
    </div>

    <div id="error-state" class="error-state">
      <p>Unable to load articles. Please try again later.</p>
    </div>

    <div id="empty-state" class="empty-state">
      <p>No articles found for this filter.</p>
    </div>

    <div class="news-grid" id="news-grid"></div>

    <div id="load-more-wrap" class="load-more-wrap">
      <button id="load-more-btn" onclick="loadMore()" class="load-more-btn">
        Load More Articles
      </button>
    </div>

  </div>
</main>

<?php get_footer(); ?>
