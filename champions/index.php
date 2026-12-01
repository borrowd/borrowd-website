<?php
/*
 * Climate champions sign-up page.
 *
 * Responses go to a Google Sheet through a Google Apps Script web app
 * (see apps-script/Code.gs). Paste the web app URL below after deploying.
 * After a successful submit, the visitor is sent to group creation.
 */
require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php';

$sheet_endpoint = 'https://script.google.com/macros/s/AKfycbzAPtI9qegQv10J71ia8i-ybb2uZzUz69BdnpV07hm8jnsR7rVGgCANfWe_FuHU0QBEEQ/exec';
$redirect_url   = 'https://app.borrowd.org/groups/create/';
?>
<!DOCTYPE html>
<html lang="<?= i18n_lang_tag() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t('Sustainability champions — Borrow\'d') ?></title>
  <meta name="description" content="<?= t('Start a Borrow\'d group for a community you\'re already part of and help shape how local sharing grows.') ?>">
  <link rel="icon" href="/assets/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/css/styles.css'); ?>">
  <!-- Plausible Analytics (privacy-friendly, cookieless). -->
  <script defer data-domain="borrowd.org" src="https://plausible.io/js/script.js"></script>
  <?php i18n_hreflang_links(); ?>
</head>
<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main id="main">

    <!-- ================= HERO ================= -->
    <section class="hero">
      <div class="container hero-grid">
        <div>
          <h1><?= t('Become a sustainability champion') ?></h1>
          <p class="lead"><?= t('Start a Borrow\'d group for a community you\'re already part of, and help us learn what makes local sharing take off.') ?></p>
          <p class="lead"><?= t('The web app is live and fully featured. Mobile apps are on the way, and champions shape how everyone after them gets started.') ?></p>
          <a class="btn btn--primary btn--lg" href="#signup">Sign up</a>
        </div>
        <div class="hero-art">
          <img src="/assets/community.png" width="1000" height="736" alt="" decoding="async">
        </div>
      </div>
    </section>

    <!-- ================= ABOUT + FORM ================= -->
    <section class="section">
      <div class="container champion-grid">

        <div class="champion-copy">
          <h2><?= t('What champions do') ?></h2>
          <ul class="champion-list">
            <li><?= t('Start a group for your building, workplace, campus, neighborhood, or club') ?></li>
            <li><?= t('List a few things you\'re happy to lend') ?></li>
            <li><?= t('Invite the people around you') ?></li>
            <li><?= t('Tell us honestly what works and what doesn\'t') ?></li>
          </ul>

          <h2><?= t('What you get') ?></h2>
          <ul class="champion-list">
            <li><?= t('A direct line to the Borrow\'d team') ?></li>
            <li><?= t('Hands-on help getting your group going') ?></li>
            <li><?= t('A real say in what we build next') ?></li>
            <li><?= t_html('A Founding sharer badge on your Borrow\'d profile<br><i>*when profile badge feature complete</i>') ?></li>

          </ul>

          <figure class="champion-badge">
            <img src="/assets/trophy.png" width="166" alt="<?= t('Founding sharer badge: a gold trophy with a bee') ?>" decoding="async" align:center>
            <figcaption>
              <strong><?= t('Founding sharer') ?></strong>
              <span class="champion-badge__credit"><?= t_html('Badge adapted from an icon by <a href="https://thenounproject.com/creator/latyshevaoksana/" rel="noopener">Oksana Latysheva</a> from Noun Project, licensed under <a href="https://creativecommons.org/licenses/by/3.0/" rel="license noopener">CC BY 3.0</a>.') ?></span>
            </figcaption>
          </figure>
        </div>

        <div class="champion-form-card" id="signup">
          <h2><?= t('Sign up') ?></h2>
          <p class="champion-form-intro"><?= t('After you sign up, you\'ll go straight to creating your group. If you don\'t have a Borrow\'d account yet, you\'ll make one first.') ?></p>

          <form id="champion-form" class="champion-form"
                action="<?= htmlspecialchars($sheet_endpoint) ?>" method="POST"
                data-endpoint="<?= htmlspecialchars($sheet_endpoint) ?>"
                data-redirect="<?= htmlspecialchars($redirect_url) ?>">

            <div class="field-row">
              <div class="field">
                <label for="cf-name"><?= t('Name') ?></label>
                <input type="text" id="cf-name" name="name" autocomplete="name" required maxlength="120">
              </div>
              <div class="field">
                <label for="cf-email"><?= t('Email') ?></label>
                <input type="email" id="cf-email" name="email" autocomplete="email" required maxlength="200">
              </div>
            </div>

            <div class="field-row">
              <div class="field">
                <label for="cf-city"><?= t('City') ?></label>
                <input type="text" id="cf-city" name="city" autocomplete="address-level2"  maxlength="120">
              </div>
              <div class="field">
                <label for="cf-country"><?= t('Country') ?></label>
                <input type="text" id="cf-country" name="country" autocomplete="country-name"  maxlength="120">
              </div>
            </div>

            <fieldset class="field choice-group">
              <legend><?= t('What kind of community is it?') ?></legend>
              <div class="choices">
                <label class="choice"><input type="radio" name="community_type" value="Apartment building or co-op" required><span><?= t('Apartment building or co-op') ?></span></label>
                <label class="choice"><input type="radio" name="community_type" value="Workplace"><span><?= t('Workplace') ?></span></label>
                <label class="choice"><input type="radio" name="community_type" value="Campus"><span><?= t('Campus') ?></span></label>
                <label class="choice"><input type="radio" name="community_type" value="Neighborhood"><span><?= t('Neighborhood') ?></span></label>
                <label class="choice"><input type="radio" name="community_type" value="Club or organization"><span><?= t('Club or organization') ?></span></label>
                <label class="choice"><input type="radio" name="community_type" value="Other"><span><?= t('Other') ?></span></label>
              </div>
            </fieldset>

            <div class="field">
              <label for="cf-community"><?= t('Which community?') ?></label>
              <input type="text" id="cf-community" name="community"  maxlength="200" placeholder="<?= t('For example, my housing co-op or our office green team') ?>">
            </div>

            <fieldset class="field choice-group">
              <legend><?= t('Roughly how many people are in it?') ?></legend>
              <div class="choices">
                <label class="choice"><input type="radio" name="community_size" value="Under 6" required><span><?= t('Under 6') ?></span></label>
                <label class="choice"><input type="radio" name="community_size" value="6 to 20"><span>6-20</span></label>
                <label class="choice"><input type="radio" name="community_size" value="Over 20"><span><?= t('Over 20') ?></span></label>
              </div>
            </fieldset>

            <div class="field">
              <label for="cf-why"><?= t_html('Why are you interested? <span class="optional">Optional</span>') ?></label>
              <textarea id="cf-why" name="why" rows="3" maxlength="1000"></textarea>
            </div>

            <div class="field">
              <label for="cf-source"><?= t('How did you hear about Borrow\'d?') ?></label>
              <select id="cf-source" name="source" required>
                <option value="" selected disabled><?= t('Choose one') ?></option>
                <option>LinkedIn</option>
                <option>Climatebase</option>
                <option value="A friend or colleague"><?= t('A friend or colleague') ?></option>
                <option value="Other"><?= t('Other') ?></option>
              </select>
            </div>

            <label class="checkbox">
              <input type="checkbox" name="onboarding_session" value="Yes">
              <span><?= t('I\'d like to join a live onboarding session') ?></span>
            </label>

            <!-- Spam trap: hidden from people, filled in by bots. -->
            <div class="hp-field" aria-hidden="true">
              <label for="cf-website"><?= t('Leave this empty') ?></label>
              <input type="text" id="cf-website" name="website" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="utm_source" id="cf-utm">

            <p class="fineprint"><?= t_html('We\'ll use your answers to follow up about your group and to learn how communities use Borrow\'d. We won\'t share them. See our <a href="/privacy-policy/">Privacy Policy</a>.') ?></p>

            <button type="submit" class="btn btn--primary btn--lg"><?= t('Sign up and create your group') ?></button>
            <p id="champion-status" class="form-status" role="status" aria-live="polite" hidden></p>
          </form>
        </div>

      </div>
    </section>

  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>

  <script>
    // Champion form: send responses to the Google Sheet in the background,
    // then redirect to group creation. The Apps Script response can't be read
    // from this page (no-cors), so success means "the request was sent".
    (function () {
      const form = document.getElementById('champion-form');
      if (!form) return;
      const endpoint = form.dataset.endpoint;
      const redirect = form.dataset.redirect;
      const status = document.getElementById('champion-status');
      const button = form.querySelector('button[type="submit"]');

      // Record campaign links like /climatechampions/?utm_source=linkedin
      const utm = new URLSearchParams(window.location.search).get('utm_source');
      if (utm) document.getElementById('cf-utm').value = utm.slice(0, 100);

      function showStatus(text, isError) {
        status.textContent = text;
        status.hidden = false;
        status.classList.toggle('form-status--error', !!isError);
      }

      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (!form.checkValidity()) { form.reportValidity(); return; }

        if (!endpoint || endpoint.indexOf('PASTE_') === 0) {
          showStatus(<?= t_js('This form is not connected yet. Please email info@borrowd.org to sign up.') ?>, true);
          console.error('Champion form: set $sheet_endpoint in climatechampions/index.php');
          return;
        }

        button.disabled = true;
        showStatus(<?= t_js('Sending...') ?>, false);

        try {
          await fetch(endpoint, {
            method: 'POST',
            mode: 'no-cors',
            body: new URLSearchParams(new FormData(form))
          });
          showStatus(<?= t_js('Thanks! Taking you to create your group...') ?>, false);
          window.location.href = redirect;
        } catch (err) {
          showStatus(<?= t_js('We couldn\'t send your sign-up. Check your connection and try again, or email info@borrowd.org.') ?>, true);
          button.disabled = false;
        }
      });
    })();
  </script>
</body>
</html>
