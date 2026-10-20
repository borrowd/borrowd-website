<?php
/*
 * Shared site header. Included at the top of <body> on every page:
 *   include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php';
 * All paths are root-relative so this works at any directory depth.
 */
$donate_url = 'https://www.every.org/borrowd?code=5d4801ab#/donate';
?>
  <a class="skip-link" href="#main">Skip to content</a>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/halloween.php'; /* Halloween 2026 campaign — remove after Oct 31 */ ?>

  <header class="site-header">
    <div class="container">
      <nav class="nav" aria-label="Primary">
        <a class="logo" href="/"><img src="/assets/logo.png" alt="Borrow'd"></a>

        <button class="nav-toggle" aria-expanded="false" aria-controls="nav-menu" aria-label="Menu">☰</button>

        <div class="nav-menu" id="nav-menu">
          <ul class="nav-links">
            <li class="has-dropdown">
              <a href="/#how-it-works" aria-haspopup="true">About</a>
              <ul class="dropdown">
                <li><a href="/#how-it-works">How it works</a></li>
                <li><a href="/people/">About Borrow'd</a></li>
                <li><a href="/roadmap/">Roadmap</a></li>
                <!-- li class="dropdown-donate"><a class="btn btn--donate" href="<?= htmlspecialchars($donate_url) ?>" target="_blank" rel="noopener">Donate</a></li !--> 
              </ul>
            </li>
          </ul>
          <div class="nav-cta">
           <a class="btn btn--primary" href="https://app.borrowd.org/">Sign in</a> 
          </div>
        </div>
      </nav>
    </div>
  </header>
