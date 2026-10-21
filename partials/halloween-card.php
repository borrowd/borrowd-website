<?php
/*
 * Halloween 2026 promo card, shown on the home page between the hero and
 * "How it works". Included from index.php only while $halloween_active
 * (set in partials/halloween.php) is true.
 */
?>
    <section class="section section--white promo-card-section" aria-labelledby="promo-card-title">
      <div class="container">
        <div class="promo-card">
          <div class="promo-card__art" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7c-4.5 0-8 2.7-8 6.5S7.5 20 12 20s8-2.7 8-6.5S16.5 7 12 7z"/><path d="M12 7c-1.8 0-3 2.9-3 6.5S10.2 20 12 20s3-2.9 3-6.5S13.8 7 12 7z"/><path d="M12 7V4.5c0-.8.6-1.5 1.5-1.5"/></svg>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18h18"/><path d="M6 18c1.5-2 3-7 5-12 .3-.8 1.4-.8 1.7 0 1.6 5 3.1 10 5.3 12"/><path d="M8.2 14h7.6"/></svg>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7a2 2 0 1 1 2-2"/><path d="M12 7v1.5L3 15.5c-.8.6-.4 1.5.5 1.5h17c.9 0 1.3-.9.5-1.5L12 8.5"/></svg>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 20V10a6 6 0 0 1 12 0v10l-2-1.5-2 1.5-2-1.5-2 1.5-2-1.5z"/><circle cx="10" cy="10" r="1"/><circle cx="14" cy="10" r="1"/></svg>
          </div>
          <div class="promo-card__body">
            <p class="promo-card__eyebrow">Halloween 2026</p>
            <h2 id="promo-card-title">Swap costumes with your neighbors</h2>
            <p>Start a group for your street, building, or school. Everyone adds the costumes they already own, and everyone borrows one for October 31. The same group keeps sharing all year.</p>
            <div class="promo-card__actions">
              <a class="btn btn--primary" href="https://app.borrowd.org/groups/create/">Start a costume group ➞</a>
              <a class="promo-card__link" href="#how-it-works">How groups work</a>
            </div>
          </div>
        </div>
      </div>
    </section>
