<?php
/*
 * Halloween 2026 costume-swap campaign: seasonal palette + top banner.
 * Included from partials/header.php, so it appears on every page.
 *
 * Turns itself off automatically on $halloween_end (site server time).
 * To turn it off sooner, set $halloween_on = false.
 * To remove it for good: delete this file, partials/halloween-card.php,
 * css/halloween.css, the include line in partials/header.php, and the
 * promo-card include line in index.php.
 */
$halloween_on  = true;
$halloween_end = '2026-11-01';

$halloween_active = $halloween_on && date('Y-m-d') < $halloween_end;  // also used by index.php for the promo card

if ($halloween_active):
  $hw_css = $_SERVER['DOCUMENT_ROOT'] . '/css/halloween.css';
?>
  <link rel="stylesheet" href="/css/halloween.css?v=<?= @filemtime($hw_css) ?>">

  <div class="promo-banner" id="promo-banner" role="region" aria-label="Halloween costume swap">
    <div class="container promo-banner__inner">
      <svg class="promo-banner__icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 7c-4.5 0-8 2.7-8 6.5S7.5 20 12 20s8-2.7 8-6.5S16.5 7 12 7z"/><path d="M12 7c-1.8 0-3 2.9-3 6.5S10.2 20 12 20s3-2.9 3-6.5S13.8 7 12 7z"/><path d="M12 7V4.5c0-.8.6-1.5 1.5-1.5"/></svg>
      <p class="promo-banner__text"><strong>Halloween costume swap.</strong> Start a group with your neighbors and borrow a costume this year.</p>
      <a class="promo-banner__cta" href="https://app.borrowd.org/groups/create/">Start a group &rarr;</a>
      <button class="promo-banner__close" type="button" aria-label="Dismiss banner">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
  </div>
  <script>
  (function () {
    var key = 'borrowd-halloween-2026-dismissed';
    var banner = document.getElementById('promo-banner');
    try { if (localStorage.getItem(key)) { banner.hidden = true; return; } } catch (e) {}
    banner.querySelector('.promo-banner__close').addEventListener('click', function () {
      banner.hidden = true;
      try { localStorage.setItem(key, '1'); } catch (e) {}
    });
  })();
  </script>
<?php endif; ?>
