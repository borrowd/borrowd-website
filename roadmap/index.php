<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php'; ?>
<!DOCTYPE html>
<html lang="<?= i18n_lang_tag() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t('Roadmap — Borrow\'d') ?></title>
  <meta name="description" content="<?= t('The Borrow\'d application roadmap: what\'s live, what\'s next, and how to contribute to our open-source project.') ?>">
  <link rel="icon" href="../assets/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
  <!-- Plausible Analytics (privacy-friendly, cookieless). -->
  <script defer data-domain="borrowd.org" src="https://plausible.io/js/script.js"></script>
<?php i18n_hreflang_links(); ?>
</head>
<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <h1><?= t('Application roadmap') ?></h1>
        <p class="lead"><?= t('Borrow\'d is an open-source, nonprofit project making it easy for people to share what they already have instead of buying more. We\'re building trust-based tools that strengthen community resilience, reduce waste, and make access more equitable.') ?></p>
        <p><?= t_html('We\'ve moved through a few rounds of user testing and pushing toward our public launch, and we\'d love your help getting there. <a href="https://github.com/orgs/borrowd/projects/3" target="_blank" rel="noopener">Pick up a \'ready for dev issue\' or join the conversation.</a> Every commit moves us closer to a world with less stuff and more sharing — <a href="mailto:info@borrowd.org">let us know you\'re interested</a> or <a href="http://meet.google.com/mff-gxpp-gsb" target="_blank" rel="noopener">join us at our weekly development session on Mondays at 18:30 EST (UTC-05:00)</a>.') ?></p>
        <ul class="stack-list">
          <li><strong><?= t('Backend:') ?></strong> Django (Python)</li>
          <li><strong><?= t('Frontend:') ?></strong> Figma / daisyUI components + TailwindCSS</li>
          <li><strong><?= t('Database:') ?></strong> PostgreSQL</li>
          <li><strong><?= t('Hosting / Storage:') ?></strong> Upsun, Wasabi</li>
          <li><strong><?= t('License:') ?></strong> <?= t('AGPL v3 (fully open-source, contributions welcome)') ?></li>
          <li><strong><?= t('Repo:') ?></strong> <a href="https://github.com/borrowd/borrowd" target="_blank" rel="noopener">GitHub</a></li>
        </ul>

        <div class="road-card">
          <h3><?= t('Currently under development') ?></h3>
          <p><?= t_html('Current work is tracked live on our <a href="https://github.com/orgs/borrowd/projects/3" target="_blank" rel="noopener">GitHub project board</a>.') ?></p>
          <h4><?= t('In progress') ?></h4>
          <ul>
            <li><?= t('iOS and Android downloadable applications') ?></li>
            <li><?= t('Site / content internationalization') ?></li>
          </ul>
          <h4><?= t('On radar features') ?></h4> 
          <ul>
            <li><?= t('Location') ?></li>
            <li><?= t('Calendar') ?></li>
          </ul>
        </div>
        <div class="releases">
          <h2><?= t('Progress so far') ?></h2>
          <p><?= t('Everything below has already shipped.') ?></p>
          <div class="timeline">
            <div class="release">
              <div class="release-marker"></div>
              <div class="release-card">
                <div class="release-head"><h3><?= t('Pilot Feedback & Redesign') ?></h3><span class="badge"><?= t('33 issues') ?></span></div>
                <ul>
                  <li><?= t('Trust levels removed entirely, replaced by per-group item sharing') ?></li>
                  <li><?= t('In-application notifications') ?></li>
                  <li><?= t('Ownership transfer / item giveaway') ?></li>
                  <li><?= t('New user profile transparency metrics') ?></li>
                  <li><?= t('Community requests feature') ?></li>
                  <li><?= t('In-application messaging & settings update') ?> </li>
                </ul>
              </div>
            </div>
            <div class="release">
              <div class="release-marker"></div>
              <div class="release-card">
                <div class="release-head"><h3><?= t('Community Pilot') ?></h3><span class="badge"><?= t('137 issues') ?></span></div>
                <ul>
                  <li><?= t('Full mobile-first redesign across Search, Inventory, Item, and Group pages') ?></li>
                  <li><?= t('Onboarding flow rebuilt') ?></li>
                  <li><?= t('Privacy hardening') ?></li>
                  <li><?= t('Security pass (SQL-injection, secure cookies)') ?></li>
                  <li><?= t('"Return of Item" flow shipped') ?></li>
                  <li><?= t('Search/pagination stabilized') ?></li>
                </ul>
              </div>
            </div>
            <div class="release">
              <div class="release-marker"></div>
              <div class="release-card">
                <div class="release-head"><h3><?= t('Beta') ?></h3><span class="badge"><?= t('72 issues') ?></span></div>
                <ul>
                  <li><?= t('Access-code gate ahead of the marketing-site launch') ?></li>
                  <li><?= t('Object-level permissions locking down Group and Item access') ?></li>
                  <li><?= t('Borrowing flow MVP') ?></li>
                  <li><?= t('Profile and auth flows rebuilt') ?></li>
                  <li><?= t('Inventory page created') ?></li>
                  <li><?= t('Member management and moderator tooling') ?></li>
                </ul>
              </div>
            </div>
            <div class="release">
              <div class="release-marker"></div>
              <div class="release-card">
                <div class="release-head"><h3><?= t('Alpha') ?></h3><span class="badge"><?= t('46 issues') ?></span></div>
                <ul>
                  <li><?= t('Groups and Items built from scratch, with search and filtering') ?></li>
                  <li><?= t('Group invites and moderator-approval join flow') ?></li>
                  <li><?= t('Media storage and production hosting stood up') ?></li>
                  <li><?= t('Email notifications') ?></li>
                  <li><?= t('app.borrowd.org opened for the alpha') ?></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
</body>
</html>
