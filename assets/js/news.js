/* News archive — WP REST API fetch, country/topic filters, archive detection,
   drag-order pin-to-top, load-more pagination, scroll reveal.
   Enqueued only on the news page template. */

// ─── Config ────────────────────────────────────────────────────────
// REST endpoint injected by functions.php via window.FIOH_NEWS.apiUrl.
// Fallback to the live site if the inline-script hand-off ever fails.
const WP_API_BASE = (window.FIOH_NEWS && window.FIOH_NEWS.apiUrl)
  || 'https://fiohnetwork.org/wp-json/wp/v2/posts';
const WP_API = WP_API_BASE + (WP_API_BASE.includes('?') ? '&' : '?') + '_embed&per_page=20';
const PAGE_SIZE = 9;

const COUNTRY_MAP = {
  'sierra leone': { label: 'Sierra Leone', color: '#5aad8a', filter: 'sierra-leone' },
  'cameroon':     { label: 'Cameroon',     color: '#5aad8a', filter: 'cameroon'     },
  'india':        { label: 'India',        color: '#d4806a', filter: 'india'        },
  'kenya':        { label: 'Kenya',        color: '#7a9a50', filter: 'kenya'        },
  'malawi':       { label: 'Malawi',       color: '#a09070', filter: 'malawi'       },
  'pakistan':     { label: 'Pakistan',     color: '#4a7898', filter: 'pakistan'     },
};
const TOPIC_KEYWORDS = ['education','health','agriculture','water','climate','gender'];

// ─── State ────────────────────────────────────────────────────────
let allPosts = [];
let activeCountry = 'all';
let activeTopic   = null;
let activeArchive = false;
let displayedCount = 0;

// ─── Fetch ────────────────────────────────────────────────────────
async function fetchPosts() {
  try {
    const res = await fetch(WP_API);
    if (!res.ok) throw new Error('API error');
    return await res.json();
  } catch (e) {
    return null;
  }
}

function detectCountry(post) {
  const text = ((post.title?.rendered || '') + ' ' + (post.excerpt?.rendered || '') + ' ' +
    (post.content?.rendered || '') + ' ' + (post.tags_data || []).join(' ')).toLowerCase();
  for (const [key, val] of Object.entries(COUNTRY_MAP)) {
    if (text.includes(key)) return val;
  }
  return null;
}

function detectTopic(post) {
  const text = ((post.title?.rendered || '') + ' ' + (post.excerpt?.rendered || '')).toLowerCase();
  for (const t of TOPIC_KEYWORDS) {
    if (text.includes(t)) return t;
  }
  return null;
}

function detectArchived(post) {
  const terms = (post._embedded?.['wp:term'] || []).flat();
  return terms.some(t => {
    const n = t.name?.toLowerCase();
    return n === 'archive' || n === 'archived';
  });
}

function stripHtml(html) {
  return html ? html.replace(/<[^>]+>/g, '').replace(/&[^;]+;/g, ' ').trim() : '';
}

function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
}

function buildCard(post) {
  const country = detectCountry(post);
  const topic   = detectTopic(post);
  const title   = stripHtml(post.title?.rendered || 'Untitled');
  const excerpt = stripHtml(post.excerpt?.rendered || '').slice(0, 200) + '…';
  const date    = formatDate(post.date);
  const link    = post.link || '#';

  const imgUrl  = post._embedded?.['wp:featuredmedia']?.[0]?.source_url || null;
  const imgHtml = imgUrl
    ? `<img class="card-img" src="${imgUrl}" alt="${title}" loading="lazy" onerror="this.parentElement.innerHTML='<div class=\\'card-img-placeholder\\'></div>'">`
    : `<div class="card-img-placeholder"></div>`;

  const countryBadge = country
    ? `<span class="country-badge" style="background:${country.color};">${country.label}</span>` : '';
  const topicChip    = topic
    ? `<span class="tag-chip">${topic.charAt(0).toUpperCase() + topic.slice(1)}</span>` : '';
  const archivedChip = post._archived
    ? `<span class="tag-chip archived-chip">Archived</span>` : '';

  const filterAttrs = [
    country ? `data-country="${country.filter}"` : 'data-country="other"',
    topic   ? `data-topic="${topic}"` : ''
  ].join(' ');

  return `
    <article class="news-card" ${filterAttrs}>
      <a href="${link}">${imgHtml}</a>
      <div class="card-body">
        <div class="card-meta">
          ${countryBadge}${topicChip}${archivedChip}
          <span class="card-date">${date}</span>
        </div>
        <h2 class="card-title">
          <a href="${link}">${title}</a>
        </h2>
        <p class="card-excerpt">${excerpt}</p>
        <a href="${link}" class="read-more">Read More <span>→</span></a>
      </div>
    </article>`;
}

// ─── Scroll reveal observer ────────────────────────────────────────
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

function observeCards() {
  document.querySelectorAll('.news-card:not(.visible)').forEach((card, i) => {
    card.style.transitionDelay = `${(i % PAGE_SIZE) * 60}ms`;
    observer.observe(card);
  });
}

// ─── Filter logic ─────────────────────────────────────────────────
function getFiltered() {
  return allPosts.filter(post => {
    if (activeArchive) {
      if (!post._archived) return false;
    } else if (post._archived) {
      return false;
    }
    const countryOk = activeCountry === 'all' || (post._country?.filter === activeCountry);
    const topicOk   = !activeTopic  || (post._topic === activeTopic);
    return countryOk && topicOk;
  });
}

function renderGrid(reset = false) {
  const grid     = document.getElementById('news-grid');
  const filtered = getFiltered();

  if (reset) { grid.innerHTML = ''; displayedCount = 0; }

  const slice = filtered.slice(displayedCount, displayedCount + PAGE_SIZE);
  displayedCount += slice.length;

  if (filtered.length === 0) {
    document.getElementById('empty-state').style.display    = 'block';
    document.getElementById('load-more-wrap').style.display = 'none';
    return;
  }
  document.getElementById('empty-state').style.display = 'none';

  slice.forEach(post => { grid.insertAdjacentHTML('beforeend', buildCard(post)); });
  observeCards();

  document.getElementById('load-more-wrap').style.display =
    displayedCount < filtered.length ? 'block' : 'none';
}

function loadMore() { renderGrid(false); }

function setFilter(type, value, btn) {
  if (type === 'country') {
    activeCountry = value;
    document.querySelectorAll('[data-filter]').forEach(b => {
      if (['all','sierra-leone','cameroon','india','kenya','malawi','pakistan'].includes(b.dataset.filter)) {
        b.classList.remove('active');
      }
    });
    btn.classList.add('active');
  } else if (type === 'topic') {
    const same  = activeTopic === value;
    activeTopic = same ? null : value;
    document.querySelectorAll('[data-filter]').forEach(b => {
      if (['education','health','agriculture','water','climate','gender'].includes(b.dataset.filter)) {
        b.classList.remove('active');
      }
    });
    if (!same) btn.classList.add('active');
  } else if (type === 'archive') {
    activeArchive = !activeArchive;
    btn.classList.toggle('active', activeArchive);
  }
  renderGrid(true);
}

// ─── Init ─────────────────────────────────────────────────────────
(async function init() {
  const loading = document.getElementById('loading-state');
  const errorEl = document.getElementById('error-state');

  const posts = await fetchPosts();
  loading.style.display = 'none';

  if (!posts) {
    errorEl.style.display = 'block';
    renderFallback();
    return;
  }

  allPosts = posts.map(post => ({
    ...post,
    _country:  detectCountry(post),
    _topic:    detectTopic(post),
    _archived: detectArchived(post),
  }));

  /* Float pinned posts (menu_order > 0) to top.
     No-op until WP admin installs "Post Types Order" plugin. */
  allPosts.sort((a, b) => {
    const ma = a.menu_order || 0;
    const mb = b.menu_order || 0;
    if (ma > 0 && mb === 0) return -1;
    if (mb > 0 && ma === 0) return  1;
    if (ma > 0 && mb > 0)   return ma - mb;
    return 0;
  });

  renderGrid(true);
})();

// ─── Fallback content (offline / file:// testing) ─────────────────
function renderFallback() {
  const fallback = [
    { title: 'Building Digital Futures in Sierra Leone',       country: 'sierra-leone', countryLabel: 'Sierra Leone', countryColor: '#5aad8a', topic: 'Education', date: '12 April 2026',    excerpt: 'Students at YLTW Academy are gaining confidence with computers and internet skills as part of FIOH\'s digital literacy initiative.' },
    { title: 'Clean Water Project Reaches 500 Families',        country: 'cameroon',     countryLabel: 'Cameroon',     countryColor: '#5aad8a', topic: 'Water',     date: '3 March 2026',     excerpt: 'IAA\'s latest borehole project has brought clean drinking water to rural communities across three villages.' },
    { title: 'Girls\' Education Drive in Andhra Pradesh',       country: 'india',        countryLabel: 'India',        countryColor: '#d4806a', topic: 'Gender',    date: '18 February 2026', excerpt: 'HEARTS\' scholarship programme has supported 140 girls in completing secondary school this year.' },
    { title: 'Nursery Schools Expanding in Malawi',             country: 'malawi',       countryLabel: 'Malawi',       countryColor: '#a09070', topic: 'Education', date: '10 January 2026',  excerpt: 'Lasallian Outreach Projects have opened two new early-childhood learning centres.' },
    { title: 'Agriculture Training in Kenya',                  country: 'kenya',        countryLabel: 'Kenya',        countryColor: '#7a9a50', topic: 'Agriculture',date: '5 December 2025',  excerpt: 'Earlier FIOH programmes in rural Kenya trained smallholder farmers in climate-resilient techniques — work we hope to renew with a new local partner.' },
    { title: 'School Infrastructure Grants Awarded in Pakistan',country: 'pakistan',     countryLabel: 'Pakistan',     countryColor: '#4a7898', topic: 'Education', date: '22 November 2025', excerpt: 'FIOH\'s Pakistan partner has rebuilt three classrooms damaged by flooding.' },
  ];

  document.getElementById('error-state').style.display = 'none';

  allPosts = fallback.map((f, i) => ({
    id: i, title: { rendered: f.title }, excerpt: { rendered: f.excerpt },
    date: f.date, link: '#',
    _country: f.country ? { label: f.countryLabel, color: f.countryColor, filter: f.country } : null,
    _topic: f.topic.toLowerCase(), _fallback: true, _fallbackData: f,
  }));

  renderGrid(true);
}

/* Override buildCard for fallback posts */
const _origBuildCard = buildCard;
window.buildCard = function (post) {
  if (!post._fallback) return _origBuildCard(post);
  const f = post._fallbackData;
  const countryBadge = f.countryColor ? `<span class="country-badge" style="background:${f.countryColor};">${f.countryLabel}</span>` : '';
  const topicChip    = f.topic ? `<span class="tag-chip">${f.topic}</span>` : '';
  const filterAttrs  = [f.country ? `data-country="${f.country}"` : 'data-country="other"', f.topic ? `data-topic="${f.topic.toLowerCase()}"` : ''].join(' ');
  return `
    <article class="news-card" ${filterAttrs}>
      <div class="card-img-placeholder"></div>
      <div class="card-body">
        <div class="card-meta">${countryBadge}${topicChip}<span class="card-date">${f.date}</span></div>
        <h2 class="card-title">${f.title}</h2>
        <p class="card-excerpt">${f.excerpt}</p>
        <a href="#" class="read-more">Read More <span>→</span></a>
      </div>
    </article>`;
};
