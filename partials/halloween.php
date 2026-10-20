<?php
/*
 * Halloween 2026 campaign: palette, banner, and home-page promo card.
 * Ends at midnight on Nov 1 in the visitor's timezone (checked in the
 * browser). The server turns it off at midnight Nov 1 Hawaii time.
 * Set $halloween_on = false to turn it off early.
 */
$halloween_on        = true;
$halloween_end_local = '2026-11-01';           // visitor's local end date
$halloween_end_utc   = '2026-11-01 10:00:00';  // server end: midnight Nov 1 in Hawaii

$utc = new DateTimeZone('UTC');
$halloween_active = $halloween_on
  && new DateTime('now', $utc) < new DateTime($halloween_end_utc, $utc);  // also used by index.php

if ($halloween_active):
  $hw_css = $_SERVER['DOCUMENT_ROOT'] . '/css/halloween.css';
?>
  <link rel="stylesheet" id="halloween-css" href="/css/halloween.css?v=<?= @filemtime($hw_css) ?>">
  <style>.hw-off .promo-banner, .hw-off .promo-card-section { display: none !important; }</style>
  <script>
  // Turn off once it is Nov 1 on the visitor's device (no "Z" = local time).
  if (new Date() >= new Date('<?= $halloween_end_local ?>T00:00:00')) {
    document.documentElement.classList.add('hw-off');
    document.getElementById('halloween-css').disabled = true;
  }
  </script>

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
