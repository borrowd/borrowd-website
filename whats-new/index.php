<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php'; ?>
<!DOCTYPE html>
<html lang="<?= i18n_lang_tag() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t('What\'s new — Borrow\'d') ?></title>
  <meta name="description" content="<?= t('Community Requests, group-by-group sharing, in-app messaging, giveaways and more. Everything that changed in Borrow\'d ahead of public launch.') ?>">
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

    <!-- ================= INTRO ================= -->
    <section class="section">
      <div class="container">
        <h1><?= t('What\'s new in Borrow\'d') ?></h1>
        <p class="lead"><?= t('Our pilot community spent months telling us what was getting in the way of sharing. We spent the summer building the answers.') ?></p>
        <p><?= t('Here is what changed, in detail, starting with the biggest.') ?></p>
      </div>
    </section>

    <!-- ================= COMMUNITY REQUESTS ================= -->
    <section class="section section--white" id="community-requests">
      <div class="container">
        <h2><?= t('Community Requests') ?></h2>
        <p class="lead lead--wide"><?= t('When you can\'t find what you\'re looking for, you don\'t have to give up or buy new. You can just ask.') ?></p>
        <p><?= t('We built Borrow\'d around a shared inventory owned by your trusted community. But no inventory can anticipate everything a community might need. Someone in your group almost certainly owns the thing you need. They just haven\'t thought to list it yet.') ?></p>

        <div class="steps">
          <div class="step">
            <span class="num">1</span>
            <h3><?= t('Search first') ?></h3>
            <p><?= t('Search your groups for what you need. If it\'s already listed, request it the way you always have.') ?></p>
          </div>
          <div class="step">
            <span class="num">2</span>
            <h3><?= t('Ask if it isn\'t there') ?></h3>
            <p><?= t('Head to Community Requests and fill out a short form: a category, a name, and a sentence or two about what you\'re after. Everyone in your groups sees it.') ?></p>
          </div>
          <div class="step">
            <span class="num">3</span>
            <h3><?= t('Connect and borrow') ?></h3>
            <p><?= t('Anyone who has it can respond, and they\'ll be walked through the same simple flow they\'d use to add any item. Message them, arrange pickup, done.') ?></p>
          </div>
        </div>

        <h3 class="mt-lg"><?= t('The details') ?></h3>
        <ul class="stack-list">
          <li><?= t_html('<strong>Who sees your request:</strong> everyone who shares an active group with you, and nobody else. Requests don\'t go out to the wider internet.') ?></li>
          <li><?= t_html('<strong>Three at a time:</strong> you can have up to three open requests. It keeps the page useful for everyone and keeps requests specific enough that people can actually act on them.') ?></li>
          <li><?= t_html('<strong>Not your thing? Dismiss it.</strong> If you can\'t help with a request, dismiss it and it disappears from your view without notifying anyone.') ?></li>
          <li><?= t_html('<strong>Closing the loop:</strong> when someone comes through, mark the request fulfilled. If you no longer need the item, cancel it.') ?></li>
        </ul>
      </div>
    </section>

    <!-- ================= GROUP SHARING ================= -->
    <section class="section section--tint" id="group-sharing">
      <div class="container">
        <h2><?= t('Trust levels are gone. Sharing is by group.') ?></h2>
        <p class="lead lead--wide"><?= t('Every item you add now has its own sharing setting: all of your groups, or only the ones you pick.') ?></p>
        <p><?= t('Trust levels asked you to sort the people in your life into tiers, then sort your belongings to match. In testing, almost nobody used them the way we expected, and plenty of people told us the tiers felt uncomfortable to assign. Sorting your neighbours into rankings is not how sharing actually works.') ?></p>
        <p><?= t('So we removed trust levels entirely and replaced them with something closer to how people already think: you already chose who\'s in each group, so let the group do the work. When you add an item, you choose whether it goes to all of your groups or just some of them. Your book club doesn\'t need to see your power tools. Now they don\'t have to.') ?></p>

        <h3 class="mt-lg"><?= t('If you were already using Borrow\'d') ?></h3>
        <p><?= t('Your items are still yours and still shared, and nothing was hidden or deleted in the change. But sharing settings that were previously driven by trust levels are now driven by groups, so it\'s worth a few minutes in your inventory to confirm each item is shared where you want it. If you only belong to one group, there\'s nothing to do.') ?></p>
      </div>
    </section>

    <!-- ================= MESSAGING ================= -->
    <section class="section section--white" id="messaging">
      <div class="container">
        <h2><?= t('Messaging, inside Borrow\'d') ?></h2>
        <p class="lead lead--wide"><?= t('Ask a question about an item without leaving the app or trading phone numbers.') ?></p>
        <p><?= t('Borrowing runs on small logistical questions. Does the drill come with bits? Are you around this weekend? Until now, answering those meant taking the conversation somewhere else, which meant handing a neighbour your phone number before you\'d agreed to anything.') ?></p>
        <p><?= t('Conversations now live in Borrow\'d, and each one is attached to the item you\'re discussing. There\'s no guessing which drill someone meant, and when you come back to an item later the history is right there. Start a chat from any item page, and turn it into a borrow request whenever you\'re ready.') ?></p>

        <h3 class="mt-lg"><?= t('The details') ?></h3>
        <ul class="stack-list">
          <li><?= t_html('<strong>You set the terms:</strong> a setting on your profile controls whether people can message you before they\'ve made a request. Turn it off and your inbox stays quiet until someone actually wants to borrow something.') ?></li>
          <li><?= t_html('<strong>Conversations tidy themselves:</strong> when a request is accepted or an item is no longer available, related chats close on their own with a note explaining why, so nobody is left waiting on a reply that isn\'t coming.') ?></li>
          <li><?= t_html('<strong>Group context is built in:</strong> each conversation shows which group and which listing it came from, so you always know how you know someone.') ?></li>
        </ul>
      </div>
    </section>

    <!-- ================= ALSO NEW ================= -->
    <section class="section section--sage" id="also-new">
      <div class="container">
        <div class="center">
          <h2><?= t('Also new') ?></h2>
          <p class="lead lead--wide"><?= t('Smaller changes, mostly drawn from things pilot users told us were missing.') ?></p>
        </div>
        <div class="steps">
          <div class="step">
            <h3><?= t('Giveaways') ?></h3>
            <p><?= t('Some things you don\'t want back. List an item as a giveaway for anyone in your groups to claim, or offer it directly to one person. Ownership transfers in the app, and people who are turned down stay anonymous to each other.') ?></p>
          </div>
          <div class="step">
            <h3><?= t('Returns and disputes') ?></h3>
            <p><?= t('Lenders can now request an item back rather than waiting and hoping. Either side can flag a dispute if something goes wrong, and a lender can confirm a return without needing the borrower to act first.') ?></p>
          </div>
          <div class="step">
            <h3><?= t('Notifications on your terms') ?></h3>
            <p><?= t('A notification bell with unread counts, plus a settings page where you choose exactly which updates you get and whether each one arrives in the app, by email, or both.') ?></p>
          </div>
          <div class="step">
            <h3><?= t('Tell me when it\'s free') ?></h3>
            <p><?= t('Found the right item but someone else has it? Subscribe to it and we\'ll let you know the moment it comes back.') ?></p>
          </div>
          <div class="step">
            <h3><?= t('Profile transparency') ?></h3>
            <p><?= t('Profiles now show borrows and lends completed, items given away, returns requested, and past disputes. Everyone can see the same information about everyone else, including you about yourself.') ?></p>
          </div>
          <div class="step">
            <h3><?= t('Smaller things') ?></h3>
            <p><?= t('Delete your account and your data at any time. The FAQ now lives inside the app. Photo uploads doubled to 10MB. Pending members can cancel their own join requests. Sentence case and spacing fixed app-wide.') ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= FAQ ================= -->
    <section class="section section--purple" id="questions">
      <div class="container">
        <div class="center">
          <h2><?= t('Questions') ?></h2>
        </div>
        <div class="faq">
          <details>
            <summary><?= t('Do I need to redo my sharing settings?') ?></summary>
            <div class="faq-body">
              <p><?= t('Only if you belong to more than one group. Nothing was hidden or deleted when trust levels were removed, but sharing is now decided by group rather than by tier, so it\'s worth opening your inventory and confirming each item is shared where you\'d expect. If you\'re in a single group, everything behaves as it did.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('Can I stop people from messaging me?') ?></summary>
            <div class="faq-body">
              <p><?= t('Yes. There\'s a setting on your profile that controls whether members can start a conversation with you before making a borrow request. With it off, you\'ll only hear from people who are actually asking to borrow something.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('What happens if a borrow goes wrong?') ?></summary>
            <div class="faq-body">
              <p><?= t('If an item isn\'t coming back on time, the lender can send a return request. If either side thinks something has gone wrong, they can raise a dispute, which flags the borrow and records it on both profiles once it\'s resolved.') ?></p>
              <p><?= t_html('Borrow\'d doesn\'t arbitrate. These tools exist to make the situation visible and on the record so the people involved can sort it out, which is why the resolution history is public on profiles. As always, we recommend lending to people you trust, and our <a href="/code-of-conduct/">Code of Conduct</a> sets out what we expect of everyone.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('Which notifications can I turn off?') ?></summary>
            <div class="faq-body">
              <p><?= t('Nearly all of them. The settings page lists every type of update Borrow\'d sends, from borrow requests to group membership changes, and you choose for each one whether it reaches you in the app, by email, or both. A small number tied to active borrows stay on so nobody misses a request they\'ve agreed to.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('Is there a phone app?') ?></summary>
            <div class="faq-body">
              <p><?= t_html('Not yet. Borrow\'d is built mobile-first and works in your phone\'s browser, and downloadable iOS and Android apps are on the roadmap along with location, calendar, and translation into other languages. You can follow that work on our <a href="/roadmap/">roadmap</a>.') ?></p>
            </div>
          </details>
          <details>
            <summary><?= t('Who built all this?') ?></summary>
            <div class="faq-body">
              <p><?= t_html('Volunteers, mostly. Borrow\'d is a nonprofit and the code is open source under AGPL v3. Everything described on this page was built in the open and can be read, audited, or improved by anyone at <a href="https://github.com/borrowd/borrowd" target="_blank" rel="noopener">our GitHub repository</a>. If you\'d like to help, <a href="/roadmap/">the roadmap explains how to get involved</a>.') ?></p>
            </div>
          </details>
        </div>
      </div>
    </section>

    <!-- ================= CTA ================= -->
    <section class="section section--indigo">
      <div class="container center">
        <h2><?= t('Try it with your people') ?></h2>
        <p class="lead lead--wide"><?= t('Borrow\'d is free, nonprofit, and open source. It works best when the people you already trust are on it with you.') ?></p>
        <p><a class="btn btn--primary btn--lg" href="https://app.borrowd.org/"><?= t('Sign in to Borrow\'d ➞') ?></a></p>
        <p class="mt-lg"><a href="/roadmap/"><?= t('See what we\'re building next') ?></a></p>
      </div>
    </section>

  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
</body>
</html>
