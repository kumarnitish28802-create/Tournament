<?php
require_once __DIR__ . '/includes/bootstrap.php';
booyah_gate_check();
$s = booyah_settings();
$base = booyah_base_url();

ob_start(); ?>
<section class="pagehead pagehead--slim">
  <div class="wrap">
    <span class="eyebrow"><?= booyah_icon('shield') ?>Legal</span>
    <h1 class="sec__title">Terms of Use</h1>
    <span class="legal__updated">Last updated: <?= date('F j, Y') ?></span>
  </div>
</section>
<div class="wrap wrap--narrow legal__body">
  <p>These Terms govern your use of the <?= e(booyah_setting('siteName')) ?> website and mobile application ("the platform"). By using the platform you accept these Terms.</p>

  <h2>1. Eligibility</h2>
  <ul>
    <li>Accounts require users to be at least 16 years old</li>
    <li>Paid tournaments (entry fee) are open only to users aged 18 and above residing in India</li>
    <li>Residents of Indian states that prohibit participation in paid skill-based contests cannot join paid tournaments</li>
    <li>One person may hold only one account</li>
  </ul>

  <h2>2. Nature of contests</h2>
  <p>Tournaments hosted on the platform are games of skill. Outcomes depend on player ability, practice and decision-making — not on chance.</p>

  <h2>3. Accounts</h2>
  <ul>
    <li>Register with a valid mobile number you own</li>
    <li>Your in-game ID must belong to you</li>
    <li>Keep your credentials confidential — you are responsible for activity on your account</li>
  </ul>

  <h2>4. Fair play</h2>
  <ul>
    <li>Hacks, modded clients, macros, emulators (where not allowed) and any third-party advantage tool are banned</li>
    <li>Teaming with opponents, intentional feeding or result manipulation is banned</li>
    <li>Violations lead to suspension, forfeiture of results and prizes</li>
  </ul>

  <h2>5. Entries &amp; refunds</h2>
  <ul>
    <li>Entry fees, when applicable, are shown before you confirm a slot</li>
    <li>Failed payments are auto-refunded by the payment provider</li>
    <li>Tournaments cancelled by us are fully refunded</li>
    <li>Once a match starts, entry fees are non-refundable</li>
  </ul>

  <h2>6. Prizes</h2>
  <ul>
    <li>Verified prizes are distributed per the rules published on each tournament</li>
    <li>Prizes may be withheld while a dispute or cheat report is open</li>
    <li>Applicable taxes on winnings are the recipient's responsibility and will be deducted where required by law</li>
  </ul>

  <h2>7. Acceptable use</h2>
  <ul>
    <li>Do not disrupt, scrape or reverse-engineer the platform</li>
    <li>Do not harass players, staff or support agents</li>
    <li>Report bugs instead of exploiting them</li>
  </ul>

  <h2>8. Availability</h2>
  <p>We aim for high availability but cannot guarantee uninterrupted service. Affected paid tournaments are cancelled with full refunds.</p>

  <h2>9. Intellectual property</h2>
  <p>The platform, its branding and this website are our intellectual property. Referenced game titles are trademarks of their respective owners; the platform is not affiliated with or endorsed by them.</p>

  <h2>10. Liability &amp; governing law</h2>
  <p>Our liability for any claim is limited to the entry fee of the affected tournament. These Terms are governed by the laws of India.</p>

  <h2>11. Changes</h2>
  <p>We may update these Terms; continued use after an update means acceptance. Questions? Use the <a href="/contact.php">contact form</a>.</p>
</div>
<?php
$html = ob_get_clean();
booyah_legal_page(
    'Terms of Use — Booyah Esports',
    'The official rules for using the Booyah Esports website and app — eligibility, fair play, entries, prizes and more.',
    $base . '/terms.php',
    $html,
    ''
);
