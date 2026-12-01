<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php'; ?>
<!DOCTYPE html>
<html lang="<?= i18n_lang_tag() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t('Borrow\'d — Together, we have everything') ?></title>
  <meta name="description" content="<?= t('Borrow\'d is an open source, nonprofit platform to help you share within your communities. Borrow more, buy less.') ?>">
  <link rel="icon" href="assets/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/css/styles.css'); ?>">
  <!-- link rel="stylesheet" href="../css/styles.css" -->
  <!-- Plausible Analytics (privacy-friendly, cookieless).  -->
  <script defer data-domain="borrowd.org" src="https://plausible.io/js/script.js"></script>
  <!-- Opens nested FAQ answer when linked to -->
  <script>
  function openFromHash() {
    const el = document.getElementById(location.hash.slice(1));
    if (el && el.tagName === 'DETAILS') el.open = true;
  }
  window.addEventListener('hashchange', openFromHash);
  document.addEventListener('DOMContentLoaded', openFromHash);
</script> 
<?php i18n_hreflang_links(); ?>
</head>
<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main id="main">

    <!-- ================= HERO ================= -->
    <section class="hero">
      <div class="container hero-grid">
        <div>
          <h1>
            <span class="line"><?= t('Share what you have;') ?></span>
            <span class="line"><?= t('Borrow what you need.') ?></span>
          </h1>
          <p class="lead"><?= t('Borrow\'d is an open source nonprofit platform to help you share within your communities.') ?></p> 
          <p class="lead"><?= t('When we borrow more and buy less, we cut waste and strengthen the communities we call home.') ?></p>
          <a class="btn btn--primary btn--lg" href="https://app.borrowd.org/"><?= t('Get started ➞') ?></a>
        </div>
        <div class="hero-art">
          <img src="assets/hero.png" alt="<?= t('Neighbors sharing a bike, a picnic, garden tools, and more') ?>">
        </div>
      </div>
    </section>

    <?php if (!empty($halloween_active)) include $_SERVER['DOCUMENT_ROOT'] . '/partials/halloween-card.php'; /* Halloween 2026 campaign */ ?>

    <!-- ================= HOW IT WORKS ================= -->
    <section class="section section--white" id="how-it-works">
      <div class="container">
        <div class="center">
          <h2><?= t('How it works') ?></h2>
          <p class="lead lead--wide"><?= t('Borrow\'d helps you share with the people already in your life.') ?></p>
        </div>
        <div class="steps">
          <div class="step">
            <div class="art"><img src="assets/step-create.png" alt="<?= t('Three neighbors talking, one holding a basket of vegetables') ?>"></div>
            <span class="num">1</span>
            <h3><?= t('Create or join a group') ?></h3>
            <p><?= t('Groups are made up of people you already know and trust — neighbors, friends, teammates, coworkers, family. Create a group and invite the people you want to share with, or join a group you\'ve been invited to.') ?></p>
          </div>
          <div class="step">
            <div class="art"><img src="assets/step-add.png" alt="<?= t('An open box of items to share, with a soccer ball beside it') ?>"></div>
            <span class="num">2</span>
            <h3><?= t('Add items') ?></h3>
            <p><?= t('Add what you\'re willing to share, and your group members do the same. Together you build a shared inventory of useful things — drills, folding tables, board games, kayaks — without anyone having to own all of it.') ?></p>
          </div>
          <div class="step">
            <div class="art"><img src="assets/step-start.png" alt="<?= t('One neighbor handing a book to another') ?>"></div>
            <span class="num">3</span>
            <h3><?= t('Start borrowing!') ?></h3>
            <p><?= t('Need something you don\'t own? Search your groups, then request it with a tap and message to arrange a pickup. Can\'t find it? Post a Community Request and anyone in your groups who has one can respond.') ?></p>
          </div>
        </div>

        <!-- Product walkthrough. Silent clip; js/walkthrough.js swaps in the square
             mobile cut at <=780px, autoplays once in view (not under reduced motion),
             and drives the pause/play/replay button. Without JS: native controls. -->
        <figure class="walkthrough">
          <video class="walkthrough-video" controls muted playsinline preload="none"
                 poster="assets/video/walkthrough-poster.webp"
                 data-mobile-src="assets/video/walkthrough-mobile.mp4"
                 data-mobile-poster="assets/video/walkthrough-mobile-poster.webp"
                 aria-label="<?= t('Walkthrough of the Borrow\'d app: viewing a group and its members, searching for a drill, and messaging a neighbor to borrow it') ?>">
            <source src="assets/video/walkthrough.mp4" type="video/mp4">
          </video>
          <button class="walkthrough-toggle" type="button" data-state="paused"
                  data-label-playing="<?= t('Pause video') ?>"
                  data-label-paused="<?= t('Play video') ?>"
                  data-label-ended="<?= t('Replay video') ?>"
                  aria-label="<?= t('Play video') ?>" hidden>
            <span class="ico-play"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--! Font Awesome Free 7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2026 Fonticons, Inc. --><path fill="currentColor" d="M91.2 36.9c-12.4-6.8-27.4-6.5-39.6 .7S32 57.9 32 72l0 368c0 14.1 7.5 27.2 19.6 34.4s27.2 7.5 39.6 .7l336-184c12.8-7 20.8-20.5 20.8-35.1s-8-28.1-20.8-35.1l-336-184z"/></svg></span>
            <span class="ico-pause"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--! Font Awesome Free 7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2026 Fonticons, Inc. --><path fill="currentColor" d="M48 32C21.5 32 0 53.5 0 80L0 432c0 26.5 21.5 48 48 48l64 0c26.5 0 48-21.5 48-48l0-352c0-26.5-21.5-48-48-48L48 32zm224 0c-26.5 0-48 21.5-48 48l0 352c0 26.5 21.5 48 48 48l64 0c26.5 0 48-21.5 48-48l0-352c0-26.5-21.5-48-48-48l-64 0z"/></svg></span>
            <span class="ico-replay"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--! Font Awesome Free 7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2026 Fonticons, Inc. --><path fill="currentColor" d="M488 192l-144 0c-9.7 0-18.5-5.8-22.2-14.8s-1.7-19.3 5.2-26.2l46.7-46.7c-75.3-58.6-184.3-53.3-253.5 15.9-75 75-75 196.5 0 271.5s196.5 75 271.5 0c8.2-8.2 15.5-16.9 21.9-26.1 10.1-14.5 30.1-18 44.6-7.9s18 30.1 7.9 44.6c-8.5 12.2-18.2 23.8-29.1 34.7-100 100-262.1 100-362 0S-25 175 75 75c94.3-94.3 243.7-99.6 344.3-16.2L471 7c6.9-6.9 17.2-8.9 26.2-5.2S512 14.3 512 24l0 144c0 13.3-10.7 24-24 24z"/></svg></span>
          </button>
        </figure>

        <p class="center mt-lg"><a class="btn btn--primary btn--lg" href="https://app.borrowd.org/profile/signup/"><?= t('Sign up now ➞') ?></a></p>
      </div>
    </section>

    <!-- ================= FAQ ================= -->
    <section class="section section--purple">
      <div class="container">
        <div class="center"><h2><?= t('FAQ') ?></h2></div>
        <div class="faq">
          <details>
            <summary><?= t('Is it free?') ?></summary>
            <div class="faq-body">
              <p><?= t('Yes! Borrow\'d is a nonprofit, community-first platform. There are no fees, no subscriptions, no ads, and no hidden costs — just neighbors helping neighbors.') ?></p>
              <p><?= t_html('We\'re also fully open source. The entire application is published under the AGPL v3, which means anyone can read the code, audit how their data is handled, contribute a feature, or host their own instance. <a href="https://github.com/borrowd/borrowd">Take a look at the repo</a>.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('Is it in my area?') ?></summary>
            <div class="faq-body">
              <p><?= t_html('Yes! Borrow\'d works anywhere, because it\'s built around groups you create, not a map of strangers. <a href="https://app.borrowd.org/groups/create/">Start a sharing group</a>, invite your friends, neighbours, or coworkers, and you\'re up and running. The app is currently available in English only, with more languages planned.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('What makes Borrow\'d different?') ?></summary>
            <div class="faq-body">
              <p><?= t('Other platforms help you make an ask. Borrow\'d helps you keep track of what happens next.') ?></p>
              <p><?= t('In a Facebook group or on Nextdoor, the post is the product. You message people you don\'t know, negotiate terms on the fly, and hope for the best.') ?> </p>
              <p><?= t('Borrow\'d is different: sharing happens inside private groups you create and control, so you\'re never handing your things to a stranger. Your items aren\'t one-off posts. They live in your inventory, and when you lend something, you see who has it. Lend out seven things and you know where all seven are.') ?> </p>
              <p><?= t('Community requests allow group members to know when their communities need something that isn\'t currently available to them on the platform.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('What kinds of things do people share?') ?></summary>
            <div class="faq-body">
              <p><?= t('Anything you own that sits unused most of the time. Drills, ladders, folding tables, camping gear, kayaks, board games, projectors, kitchen equipment, garden tools.') ?></p>
              <p><?= t('A good rule of thumb: if you use it a few times a year and it lives in a closet, garage, or storage locker, it\'s a strong candidate. Groups also use Borrow\'d to pass things on for good, so items you\'ve outgrown can find a new owner instead of a landfill.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('What if nobody I know is using it yet?') ?></summary>
            <div class="faq-body">
              <p><?= t('That\'s a normal starting point - all you need to do is create a group and share the invitation link with the people you want to share with.') ?></p>
              <p><?= t('Borrow\'d isn\'t a marketplace you join hoping to find strangers with the right stuff. It\'s a tool for a group you already have: a building, a sports team, a community group chat that\'s already active.') ?></p>
              <p><?= t('Create a group, share the invite link, and you\'re up and running. Five or six people adding a few items each is enough to be useful almost immediately.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('Is it safe?') ?></summary>
            <div class="faq-body">
              <p><?= t('Safety on Borrow\'d comes down to two things: who you\'re sharing with, and what you can see about them.') ?></p>
              <p><?= t('You only share within groups you\'ve chosen to join, and you decide which of your items are visible to which groups. There are no public listings and nothing is indexed or shown to people outside your groups.') ?></p>
              <p><?= t('Beyond that, every profile carries transparency metrics drawn from real activity: successful borrows, successful lends, items given away, any outstanding return requests, and any past disputes. We deliberately chose this over a five-star rating system. Stars measure how someone made you feel; this measures what they actually did.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('What if something gets damaged or lost?') ?></summary>
            <div class="faq-body">
              <p><?= t_html('Borrowers are expected to return items in the same (or better) condition, and to make it right if something goes wrong. Users agree to the <a href="/code-of-conduct/">Code of Conduct</a> and <a href="/borrower-lender-agreement/">Borrower-Lender agreement</a> before any request goes through.') ?></p>
              <p><?= t_html('If an item hasn\'t come back after a lender has requested its return, it can be raised as a dispute, and that becomes part of the record on the profiles involved. We want to be clear about what that means: <strong>Borrow\'d doesn\'t insure items or arbitrate between neighbors</strong>.') ?></p>
              <p><?= t('What we do is make track records visible, so accountability is a matter of reputation among people who already know each other. That\'s a big part of why sharing happens inside groups you trust rather than with the general public.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('Why is Borrow\'d a nonprofit?') ?></summary>
            <div class="faq-body">
              <p><?= t('So it can stay free, ad-free, and on your side. There\'s no money in a borrowed drill: no fee worth charging, no cut worth taking, no ads worth selling against a ladder someone needs twice a year. A for-profit company in this space eventually has to reshape the product to find revenue, and that destroys the trust model that sharing depends on.') ?></p>
              <p><?= t('As a registered 501(c)(3), we don\'t have to. Our mission is simple: to make borrowing as easy buying. Borrow\'d is free, open source, and built to stay that way.') ?></p>
              <p><?= t_html('That also means we rely on community support and volunteers to keep running and growing. If that resonates, there are ways to get involved beyond borrowing and lending. <a href="#help">See how you can help</a>.') ?></p>  
            </div>
          </details>
          <details id="help">
            <summary><?= t('How can I help?') ?></summary>
            <div class="faq-body">
              <p><?= t('Start a group. Lend an item. Tell your communities about Borrow\'d. The more people share, the bigger the impact.') ?></p>
              <p><?= t_html('If you write code, Borrow\'d is built in the open. <a href="https://github.com/orgs/borrowd/projects/3">Browse the project board</a> to find something to work on, or see the <a href="/roadmap/">roadmap</a> for where we\'re headed.') ?></p>
              <p><?= t_html('Borrow\'d is <a href="/people/">built by community, for community</a>. If you\'d like to help in another way, <a href="mailto:info@borrowd.org">we\'d love to hear from you</a>.') ?></p>
            </div>
          </details>
        </div>
      </div>
    </section>

    <!-- ================= IMPACT ================= -->
    <section class="section section--sage">
      <div class="container">
        <div class="center"><h2><?= t('When we reach for each other instead of the store, we…') ?></h2></div>
        <div class="impact">
          <div class="card">
            <div class="ico" aria-hidden="true"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--! Font Awesome Free 7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2026 Fonticons, Inc. --><path fill="currentColor" d="M55.7 199.7l30.9 30.9c6 6 14.1 9.4 22.6 9.4l21.5 0c8.5 0 16.6 3.4 22.6 9.4l29.3 29.3c6 6 9.4 14.1 9.4 22.6l0 37.5c0 8.5 3.4 16.6 9.4 22.6l13.3 13.3c6 6 9.4 14.1 9.4 22.6l0 18.7c0 17.7 14.3 32 32 32s32-14.3 32-32l0-2.7c0-8.5 3.4-16.6 9.4-22.6l45.3-45.3c6-6 9.4-14.1 9.4-22.6l0-34.7c0-17.7-14.3-32-32-32l-82.7 0c-8.5 0-16.6-3.4-22.6-9.4l-16-16c-4.2-4.2-6.6-10-6.6-16 0-12.5 10.1-22.6 22.6-22.6l34.7 0c12.5 0 22.6-10.1 22.6-22.6 0-6-2.4-11.8-6.6-16l-19.7-19.7C242 130 240 125.1 240 120s2-10 5.7-13.7l17.3-17.3c5.8-5.8 9.1-13.7 9.1-21.9 0-7.2-2.4-13.7-6.4-18.9-3.2-.1-6.4-.2-9.6-.2-95.4 0-175.7 64.2-200.3 151.7zM464 256c0-34.6-8.4-67.2-23.4-95.8-6.4 .9-12.7 3.9-17.9 9.1l-13.4 13.4c-6 6-9.4 14.1-9.4 22.6l0 34.7c0 17.7 14.3 32 32 32l24.1 0c2.5 0 5-.3 7.3-.8 .4-5 .5-10.1 .5-15.2zM0 256a256 256 0 1 1 512 0 256 256 0 1 1 -512 0z"/></svg></div>
            <h3><?= t('Reduce our impact') ?></h3>
            <p><?= t('Every borrowed item is one less thing bought, stored, or tossed. Borrow\'d helps shrink waste and emissions — one shared ladder at a time.') ?></p>
          </div>
          <div class="card">
            <div class="ico" aria-hidden="true"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--! Font Awesome Free 7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2026 Fonticons, Inc. --><path fill="currentColor" d="M32 64A64 64 0 1 1 160 64 64 64 0 1 1 32 64zM0 224c0-35.3 28.7-64 64-64l64 0c3.2 0 6.4 .2 9.5 .7L93.1 205.1C65 233.2 65 278.8 93.1 306.9l56 56c3.4 3.4 7 6.4 10.9 9l0 92.1c0 26.5-21.5 48-48 48l-32 0c-26.5 0-48-21.5-48-48l0-120.6C12.9 332.4 0 311.7 0 288l0-64zM352 64a64 64 0 1 1 128 0 64 64 0 1 1 -128 0zm66.9 141.1l-44.4-44.4c3.1-.5 6.3-.7 9.5-.7l64 0c35.3 0 64 28.7 64 64l0 64c0 23.7-12.9 44.4-32 55.4L480 464c0 26.5-21.5 48-48 48l-32 0c-26.5 0-48-21.5-48-48l0-92.1c3.9-2.6 7.5-5.6 10.9-9l56-56c28.1-28.1 28.1-73.7 0-101.8zM302.8 177.8c9-3.7 19.3-1.7 26.2 5.2l56 56c9.4 9.4 9.4 24.6 0 33.9l-56 56c-6.9 6.9-17.2 8.9-26.2 5.2S288 321.7 288 312l0-24-64 0 0 24c0 9.7-5.8 18.5-14.8 22.2s-19.3 1.7-26.2-5.2l-56-56c-9.4-9.4-9.4-24.6 0-33.9l56-56c6.9-6.9 17.2-8.9 26.2-5.2S224 190.3 224 200l0 24 64 0 0-24c0-9.7 5.8-18.5 14.8-22.2z"/></svg></div>
            <h3><?= t('Strengthen connections') ?></h3>
            <p><?= t('Borrowing builds more than convenience — it builds trust. From folding chairs to kayaks, sharing helps us connect over the stuff we only need sometimes.') ?></p>
          </div>
          <div class="card">
            <div class="ico" aria-hidden="true"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--! Font Awesome Free 7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2026 Fonticons, Inc. --><path fill="currentColor" d="M152.3 60C198.5-20 314-20 360.2 60l37.3 64.6 27.7-16c8.4-4.9 18.9-4.2 26.6 1.7s11.1 15.9 8.6 25.3L436.9 223c-3.4 12.8-16.6 20.4-29.4 17l-87.4-23.4c-9.4-2.5-16.3-10.4-17.6-20s3.4-19.1 11.8-23.9l27.7-16-37.3-64.6c-21.6-37.3-75.4-37.3-97 0l-5.3 9.1c-8.8 15.3-28.4 20.5-43.7 11.7S138.2 84.5 147 69.1l5.3-9.1zM449.7 279.1c15.3-8.8 34.9-3.6 43.7 11.7l5.3 9.1c46.2 80-11.5 180-103.9 180l-74.6 0 0 32c0 9.7-5.8 18.5-14.8 22.2s-19.3 1.7-26.2-5.2l-64-64c-9.4-9.4-9.4-24.6 0-33.9l64-64c6.9-6.9 17.2-8.9 26.2-5.2s14.8 12.5 14.8 22.2l0 32 74.6 0c43.1 0 70.1-46.7 48.5-84l-5.3-9.1c-8.8-15.3-3.6-34.9 11.7-43.7zM51 235.4l-27.7-16c-8.4-4.9-13.1-14.3-11.8-23.9s8.2-17.5 17.6-20L116.5 152c12.8-3.4 26 4.2 29.4 17l23.4 87.4c2.5 9.4-.9 19.3-8.6 25.3s-18.2 6.6-26.6 1.7l-27.7-16-37.3 64.6c-21.6 37.3 5.4 84 48.5 84l10.6 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-10.6 0C25.3 480-32.4 380 13.8 300L51 235.4z"/></svg></div>
            <h3><?= t('Do more with less') ?></h3>
            <p><?= t('That item you need for your next project? It\'s probably a few doors down. Borrowing keeps things moving — and out of the landfill.') ?></p>
          </div>
        </div>
        <p class="center mt-lg"><a class="btn btn--secondary btn--lg" href="https://app.borrowd.org/profile/signup/"><?= t('Start sharing') ?></a></p>
      </div>
    </section>

    <!-- ================= NEWSLETTER ================= -->
    <section class="section newsletter section--indigo">
      <div class="container newsletter-grid">
        <div class="newsletter-art">
          <img src="assets/community.png" width="1000" height="736" alt="" loading="lazy" decoding="async">
        </div>
        <div class="newsletter-copy">
          <h2><?= t('Join our community') ?></h2>
          <p class="lead"><?= t('We\'ll send occasional updates on the latest in borrowing technology, borrowing tips, and stories from neighbors using Borrow\'d.') ?></p>
          <!-- NEWSLETTER FORM
               Submits to subscribe.php, a small PHP script hosted alongside this
               site which forwards the email to EmailOctopus via their API.
               See README.md > "Newsletter form" for setup (API key + list ID). -->
          <form id="newsletter-form" action="/subscribe.php" method="POST" novalidate>
            <label for="email" class="skip-link"><?= t('Email') ?></label>
            <input type="email" id="email" name="email_address" placeholder="you@example.com" required>
            <button type="submit" class="btn btn--primary"><?= t('Stay in the loop') ?></button>
          </form>
          <p id="newsletter-message" class="fineprint" role="status" aria-live="polite" hidden></p>
          <p id="newsletter-fineprint" class="fineprint"><?= t('We respect inboxes. Unsubscribe at any time.') ?></p>
        </div>
      </div>
    </section>

  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
  <script src="/js/walkthrough.js" defer></script>

  <script>
    // Newsletter form: submit via fetch so the page doesn't reload.
    // Falls back to a normal POST (subscribe.php redirects back with
    // ?subscribed=1/0) if JavaScript is unavailable.
    (function () {
      const form = document.getElementById('newsletter-form');
      const message = document.getElementById('newsletter-message');
      const fineprint = document.getElementById('newsletter-fineprint');
      const subscribedText = <?= t_js("You're on the list. Thanks for signing up!") ?>;
      const failedText = <?= t_js('Something went wrong. Please try again.') ?>;

      function showMessage(text, isError) {
        message.textContent = text;
        message.hidden = false;
        message.classList.toggle('newsletter-message--error', !!isError);
        fineprint.hidden = true;
      }

      // No-JS fallback: read the redirect result from the URL, then clean it up.
      const params = new URLSearchParams(window.location.search);
      if (params.has('subscribed')) {
        const ok = params.get('subscribed') === '1';
        showMessage(
          ok ? subscribedText : failedText,
          !ok
        );
        params.delete('subscribed');
        const newQuery = params.toString();
        const newUrl = window.location.pathname + (newQuery ? '?' + newQuery : '') + '#newsletter-message';
        window.history.replaceState({}, '', newUrl);
      }

      if (form) {
        form.addEventListener('submit', async function (e) {
          e.preventDefault();
          const emailInput = document.getElementById('email');
          const submitBtn = form.querySelector('button[type="submit"]');
          submitBtn.disabled = true;

          try {
            const response = await fetch(form.action, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
              },
              body: new URLSearchParams(new FormData(form))
            });
            const data = await response.json();
            if (response.ok && data.success) {
              showMessage(subscribedText, false);
              form.reset();
            } else {
              showMessage(data.error || failedText, true);
            }
          } catch (err) {
            showMessage(failedText, true);
          } finally {
            submitBtn.disabled = false;
          }
        });
      }
    })();
  </script>
</body>
</html>
