<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Borrower-Lender Agreement — Borrow'd</title>
  <meta name="description" content="The agreement between Lender and Borrower for item sharing facilitated by Borrow'd.">
  <link rel="icon" href="../assets/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
  <!-- Plausible Analytics (privacy-friendly, cookieless). If you self-host, change the src to your instance, e.g. https://analytics.borrowd.org/js/script.js -->
  <script defer data-domain="borrowd.org" src="https://plausible.io/js/script.js"></script>
</head>
<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main id="main">
    <section class="section">
      <div class="container prose">
        <h1>Borrower-Lender Agreement for Item Sharing via Borrow'd</h1>
        <?php i18n_english_only_notice(); ?>
        <p>This agreement ("Agreement") is entered into between the individual lending the item ("Lender") and the individual borrowing the item ("Borrower") in connection with the Borrow'd platform.</p>
        <p>Borrow'd, Inc. ("Borrow'd") is a neutral online platform that facilitates community-based item sharing. <strong>Borrow'd is not a party to this Agreement and disclaims all liability arising from any transactions, use, or disputes between Borrower and Lender.</strong></p>

        <h2>1. Item Description</h2>
        <p>Lender agrees to lend the following item to Borrower:</p>
        <ul>
          <li><strong>Item:</strong> [#item-requested]</li>
        </ul>

        <h2>2. Borrow'd's Limited Role</h2>
        <p>Borrow'd is a third-party platform that does not inspect, certify, guarantee, or oversee any transaction or item shared between users. Borrow'd is not responsible for:</p>
        <ul>
          <li>The functionality or safety of the item,</li>
          <li>Disputes between Borrower and Lender,</li>
          <li>Any resulting injury, damage, or loss.</li>
        </ul>
        <p>Borrow'd shall not be named as a party in any legal action related to this Agreement.</p>

        <h2>3. Code of Conduct and Proper Use</h2>
        <h3>Borrower agrees to:</h3>
        <ul>
          <li>Read and follow all provided manuals, manufacturer instructions, and safety guidelines before using the item.</li>
          <li>Use the item only for its intended purpose and in accordance with applicable laws and safety standards.</li>
          <li>Treat the item with care and respect.</li>
          <li>Refrain from modifying, altering, or disassembling the item unless authorized by the Lender.</li>
          <li>Return the item in the condition in which it was received, excluding reasonable wear and tear.</li>
          <li>Be at least 18 years of age. By signing below, the Borrower affirms they are at least 18 years old and legally capable of entering into this Agreement.</li>
        </ul>
        <h3>Lender agrees to:</h3>
        <ul>
          <li>Accurately describe the condition of the item at the time of lending.</li>
          <li>Refrain from lending any item that is broken, incomplete, missing critical parts, or unsafe for reasonable use.</li>
          <li>Avoid lending items that would be inappropriate or hazardous based on the Borrower's age, experience, or legal qualifications.</li>
          <li>Comply with all applicable laws and safety regulations related to the item.</li>
        </ul>

        <h2>4. Prohibited Uses</h2>
        <p>Borrower and Lender agree not to use, lend, or borrow any of the following items through Borrow'd:</p>
        <ul>
          <li>Controlled substances or illegal drugs</li>
          <li>Firearms, ammunition, explosives, or weapons</li>
          <li>Stolen or counterfeit goods</li>
          <li>Any item whose use or possession is prohibited by law</li>
        </ul>
        <p>Violation of this provision may result in termination of Borrow'd account access and possible legal action.</p>

        <h2>5. Damage, Loss, or Improper Use</h2>
        <p>If the item is damaged, lost, or rendered unusable due to the <strong>Borrower's</strong> negligence, recklessness, or failure to follow proper use guidelines:</p>
        <ul>
          <li>Borrower shall be financially responsible for the cost of repair or replacement.</li>
          <li>If a dispute arises, the parties agree to attempt to resolve the matter in good faith.</li>
        </ul>

        <h2>6. Mutual Release of Liability</h2>
        <p>Each party hereby waives and releases the other, as well as Borrow'd, from any liability or claim for injury, loss, or damage related to the use or lending of the shared item, except where caused by <strong>gross negligence or willful misconduct</strong>.</p>

        <h2>7. Dispute Resolution</h2>
        <p>Any disputes arising from this Agreement shall be resolved directly between Borrower and Lender. Borrow'd shall not participate in or be liable for any such disputes.</p>
        <ul>
          <li>The parties agree to first attempt informal resolution.</li>
          <li>If a dispute cannot be resolved informally, the parties agree to binding arbitration administered by the <strong>American Arbitration Association (AAA)</strong> in accordance with its applicable rules.</li>
          <li>California law shall govern the arbitration proceedings, and the arbitration shall be conducted in a mutually convenient location.</li>
        </ul>

        <h2>8. No Warranties</h2>
        <p>The item is provided "as is" without any warranty, express or implied. Lender does not warrant the fitness, safety, or merchantability of the item.</p>

        <h2>9. Entire Agreement</h2>
        <p>This document represents the full understanding between Borrower and Lender and supersedes all prior communications. Any modification must be in writing and signed by both parties.</p>
      </div>
    </section>
  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
</body>
</html>
