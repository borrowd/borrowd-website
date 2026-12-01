<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php'; ?>
<!DOCTYPE html>
<html lang="<?= i18n_lang_tag() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t('Code of Conduct — Borrow\'d') ?></title>
  <meta name="description" content="<?= t('The shared commitments that keep sharing on Borrow\'d built on trust, respect, and responsibility.') ?>">
  <link rel="icon" href="../assets/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
  <!-- Plausible Analytics (privacy-friendly, cookieless). If you self-host, change the src to your instance, e.g. https://analytics.borrowd.org/js/script.js -->
  <script defer data-domain="borrowd.org" src="https://plausible.io/js/script.js"></script>
<?php i18n_hreflang_links(); ?>
</head>
<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main id="main">
    <section class="section">
      <div class="container prose">
        <h1><?= t('Code of Conduct') ?></h1>
        <p><?= t('Borrow\'d is built on trust, respect, and responsibility. By using the platform, you\'re helping to create a culture where sharing works for everyone.') ?></p>

        <h2><?= t('As a Borrow\'d member, I agree to:') ?></h2>
        <ol>
          <li><?= t_html('<strong>Communicate respectfully.</strong> Treat others with courtesy and kindness in all interactions.') ?></li>
          <li><?= t_html('<strong>Return items on time.</strong> Honor the timeline agreed with the item owner.') ?></li>
          <li><?= t_html('<strong>Care for items responsibly.</strong> Return what I borrow in the same condition I received it — or better.') ?></li>
          <li><?= t_html('<strong>Be accountable.</strong> If something goes wrong, I will communicate promptly and work toward a fair resolution.') ?></li>
        </ol>
      </div>
    </section>
  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
</body>
</html>
