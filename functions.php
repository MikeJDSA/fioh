<?php
// ─── Theme setup ──────────────────────────────────────────────────────────────
function fioh_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menus( [ 'primary' => 'Primary Navigation' ] );
}
add_action( 'after_setup_theme', 'fioh_setup' );

// ─── Default Gutenberg block template for new posts ───────────────────────────
// Pre-fills the editor with the FIOH article structure (lede → body → H2 →
// image+caption → quote → signature) so every post starts standardised. Authors
// can still add, remove, or reorder blocks freely — no template_lock.
function fioh_post_block_template() {
    $post_type = get_post_type_object( 'post' );
    if ( ! $post_type ) return;
    $post_type->template = [
        [ 'core/paragraph', [ 'placeholder' => 'Opening lede paragraph — sets the scene in 40–60 words.', 'className' => 'lede' ] ],
        [ 'core/paragraph', [ 'placeholder' => 'First body paragraph.' ] ],
        [ 'core/paragraph', [ 'placeholder' => 'Second body paragraph.' ] ],
        [ 'core/heading',   [ 'level' => 2, 'placeholder' => 'Section heading' ] ],
        [ 'core/paragraph', [ 'placeholder' => 'Body paragraph under the heading.' ] ],
        [ 'core/image',     [] ],
        [ 'core/paragraph', [ 'placeholder' => 'Body paragraph after the image.' ] ],
        [ 'core/quote',     [ 'placeholder' => 'Pull quote from the partner / community voice.' ] ],
        [ 'core/paragraph', [ 'placeholder' => 'Closing body paragraph.' ] ],
        [ 'core/paragraph', [ 'placeholder' => 'Reporting by FIOH editorial, with photographs courtesy of …', 'className' => 'signature' ] ],
    ];
}
add_action( 'init', 'fioh_post_block_template' );

// ─── Enqueue styles & scripts ─────────────────────────────────────────────────
function fioh_assets() {
    $v   = wp_get_theme()->get( 'Version' );
    $uri = get_template_directory_uri();

    // Styles — loaded on every page
    wp_enqueue_style( 'fioh-tokens',     $uri . '/assets/css/tokens.css',     [],                $v );
    wp_enqueue_style( 'fioh-main',       $uri . '/assets/css/main.css',       [ 'fioh-tokens' ], $v );
    wp_enqueue_style( 'fioh-responsive', $uri . '/assets/css/responsive.css', [ 'fioh-main' ],   $v );

    // Mobile nav — every page
    wp_enqueue_script( 'fioh-nav', $uri . '/assets/js/nav.js', [], $v, true );

    // Scroll reveal (.fade-up / .slide-l / .slide-r) — only pages that use it
    if ( is_front_page() || is_page( [ 'about', 'our-work' ] ) ) {
        wp_enqueue_script( 'fioh-animations', $uri . '/assets/js/animations.js', [], $v, true );
    }

    // ── Homepage ──────────────────────────────────────────────────────────────
    if ( is_front_page() ) {

        // D3 world map
        wp_enqueue_script( 'd3',       'https://d3js.org/d3.v7.min.js',                                              [], null, true );
        wp_enqueue_script( 'topojson', 'https://cdn.jsdelivr.net/npm/topojson-client@3/dist/topojson-client.min.js', [ 'd3' ], null, true );
        wp_enqueue_script( 'fioh-map', $uri . '/assets/js/map.js', [ 'd3', 'topojson' ], $v, true );

        // Featured campaign — read from the ACF "Featured Campaign" field group
        // attached to the front page. Hardcoded defaults below mirror the original
        // Kenya borehole campaign and act as a graceful fallback if ACF is ever
        // disabled or the fields are emptied — the card still renders.
        wp_enqueue_script( 'fioh-campaign', $uri . '/assets/js/campaign.js', [], $v, true );

        $fp_id    = (int) get_option( 'page_on_front' );
        $campaign = [
            'badge'      => 'Primary Focus · Kenya',
            'partner'    => 'Community Development Kenya',
            'headline'   => 'Borehole for Mama Magdaline Primary School',
            'story'      => '450 children and their teachers walk over 3km daily to fetch water — losing hours of learning and putting girls especially at risk. With your support, our partners on the ground will install a community borehole, bringing safe drinking water and giving every child the chance to attend full school days.',
            'image'      => 'https://fiohnetwork.org/wp-content/uploads/2016/11/Donated-water-tank-Mama-Magdaline-Primary-schoolX.jpg',
            'raised'     => 2840,
            'target'     => 4500,
            'currency'   => '£',
            'daysLeft'   => 23,
            'supporters' => 64,
        ];

        if ( function_exists( 'get_field' ) && $fp_id ) {
            $campaign['badge']      = get_field( 'badge',      $fp_id ) ?: $campaign['badge'];
            $campaign['partner']    = get_field( 'partner',    $fp_id ) ?: $campaign['partner'];
            $campaign['headline']   = get_field( 'headline',   $fp_id ) ?: $campaign['headline'];
            $campaign['story']      = get_field( 'story',      $fp_id ) ?: $campaign['story'];
            $campaign['image']      = get_field( 'image',      $fp_id ) ?: $campaign['image'];
            $campaign['currency']   = get_field( 'currency',   $fp_id ) ?: $campaign['currency'];
            $campaign['raised']     = (int) get_field( 'raised',     $fp_id );
            $campaign['target']     = (int) get_field( 'target',     $fp_id );
            $campaign['daysLeft']   = (int) get_field( 'days_left',  $fp_id );
            $campaign['supporters'] = (int) get_field( 'supporters', $fp_id );
        }
        $campaign['donateHref'] = home_url( '/#donate' );

        wp_add_inline_script( 'fioh-campaign', 'window.FIOH_CAMPAIGN = ' . wp_json_encode( $campaign ) . ';', 'before' );
    }

    // ── Our Work — interactive finance charts ─────────────────────────────────
    if ( is_page( 'our-work' ) ) {
        wp_enqueue_script( 'fioh-our-work', $uri . '/assets/js/our-work.js', [], $v, true );
    }

    // ── Partners — expanding panels ───────────────────────────────────────────
    if ( is_page( 'partners' ) ) {
        wp_enqueue_script( 'fioh-partners', $uri . '/assets/js/partners.js', [], $v, true );
    }

    // ── News archive — REST API fetch + filter + render ───────────────────────
    if ( is_page( 'news' ) ) {
        wp_enqueue_script( 'fioh-news', $uri . '/assets/js/news.js', [], $v, true );
        wp_add_inline_script( 'fioh-news', 'window.FIOH_NEWS = ' . wp_json_encode( [
            'apiUrl' => rest_url( 'wp/v2/posts' ),
        ] ) . ';', 'before' );
    }
}
add_action( 'wp_enqueue_scripts', 'fioh_assets' );
