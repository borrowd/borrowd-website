<?php
/*
 * Shared site footer. Included just before page-specific scripts on every page:
 *   include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php';
 * Also loads the mobile-menu script.
 * Uses $donate_url, defined in header.php (always included first).
 */
?>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-logo"><img src="/assets/logo.png" alt="Borrow'd"></div>
      <ul class="footer-links">
        <li><a href="/privacy-policy/"><?= t('Privacy Policy') ?></a></li>
        <li><a href="/terms-of-use/"><?= t('Terms of Use') ?></a></li>
        <li><a href="mailto:info@borrowd.org">info@borrowd.org</a></li>
        <li><a class="btn btn--donate btn--donate-footer" href="<?= htmlspecialchars($donate_url) ?>" target="_blank" rel="noopener"><?= t('Donate') ?></a></li>
      </ul>
      <?php i18n_switcher(); ?>
    </div>
  </footer>

  <script src="/js/nav.js"></script>
