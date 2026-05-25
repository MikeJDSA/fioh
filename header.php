<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class( is_page( 'news' ) ? 'theme-dark' : '' ); ?>>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="sans header-bar">
  <div class="header-inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-link">
      <div class="brand-logo">
        <img src="https://staging.fiohnetwork.org/wp-content/uploads/2026/03/Futue-In-Our-Hands-High-Def.png"
          alt="FIOH Logo"
          onerror="this.parentElement.style.display='none'"/>
      </div>
      <div class="brand-text">
        Future In Our Hands<br><span class="brand-text--accent">International Network</span>
      </div>
    </a>
    <nav class="site-nav" aria-label="Site navigation">
      <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"    class="nav-link<?php echo is_page( 'about' )                           ? ' is-active' : ''; ?>">About</a>
      <a href="<?php echo esc_url( home_url( '/our-work/' ) ); ?>" class="nav-link<?php echo is_page( 'our-work' )                        ? ' is-active' : ''; ?>">Our Work</a>
      <a href="<?php echo esc_url( home_url( '/partners/' ) ); ?>" class="nav-link<?php echo is_page( 'partners' )                        ? ' is-active' : ''; ?>">Partners</a>
      <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"     class="nav-link<?php echo ( is_page( 'news' ) || is_single() )         ? ' is-active' : ''; ?>">News</a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"  class="nav-link<?php echo is_page( 'contact' )                        ? ' is-active' : ''; ?>">Contact</a>
      <a href="<?php echo esc_url( home_url( '/#donate' ) ); ?>" class="donate-btn">Donate</a>
    </nav>
    <button class="nav-toggle" aria-label="Open navigation menu" aria-expanded="false">
      <span class="bar"></span><span class="bar"></span><span class="bar"></span>
    </button>
  </div>
</header>
<div class="nav-backdrop" aria-hidden="true"></div>
