<?php
require_once __DIR__ . '/includes/bootstrap.php';
booyah_gate_check();
$s = booyah_settings();
$base = booyah_base_url();

ob_start(); ?>
<section class="pagehead pagehead--slim">
  <div class="wrap">
    <span class="eyebrow"><?= booyah_icon('shield') ?>Legal</span>
    <h1 class="sec__title">Privacy Policy</h1>
    <span class="legal__updated">Last updated: <?= date('F j, Y') ?></span>
  </div>
</section>
<div class="wrap wrap--narrow legal__body">
  <p><?= e(booyah_setting('siteName')) ?> ("we", "our", "the platform") operates the website you are visiting and the <?= e(booyah_setting('siteName')) ?> mobile application. This policy explains what information we collect, why, and the choices you have.</p>

  <h2>1. Information we collect</h2>
  <h3>Account information (app)</h3>
  <ul>
    <li>Mobile number used for registration and verification</li>
    <li>Display name and in-game IDs you add to your profile</li>
  </ul>
  <h3>Contact form (website)</h3>
  <ul>
    <li>Name, email address and message content you submit voluntarily</li>
  </ul>
  <h3>Technical data</h3>
  <ul>
    <li>Standard server logs (IP address, browser type, pages visited) for security and troubleshooting</li>
    <li>Device and app version information needed for compatibility and fair-play screening</li>
  </ul>
  <p>We do not store payment card credentials. Payments, when a tournament has an entry fee, are processed through third-party payment providers.</p>

  <h2>2. How we use information</h2>
  <ul>
    <li>Create and secure your player account</li>
    <li>Place you in tournament rooms and verify match results</li>
    <li>Answer your support queries sent through the contact form</li>
    <li>Prevent cheating, multi-accounting and abuse</li>
  </ul>
  <p>We do not sell your personal data and we do not share your mobile number with other players.</p>

  <h2>3. Data sharing</h2>
  <ul>
    <li><b>Payment partners</b> — only the details required to process an entry fee or prize payout</li>
    <li><b>Law enforcement</b> — when legally required by an Indian court or competent authority</li>
  </ul>

  <h2>4. Storage &amp; security</h2>
  <ul>
    <li>Data is transmitted over encrypted HTTPS connections</li>
    <li>Access to player data is limited to authorised team members</li>
    <li>We retain records only as long as needed for operations and legal compliance</li>
  </ul>

  <h2>5. Your rights</h2>
  <ul>
    <li>Ask for a copy of the data we hold about you</li>
    <li>Ask us to correct or delete your data (subject to legal record-keeping)</li>
    <li>Withdraw consent for any communication at any time</li>
  </ul>
  <p>To exercise these rights, use the <a href="/contact.php">contact form</a> or email <b><?= e(booyah_setting('contactEmail')) ?></b>.</p>

  <h2>6. Children</h2>
  <p>Users below 16 are not permitted to create accounts. Paid tournaments are restricted to users aged 18 and above where applicable.</p>

  <h2>7. Cookies &amp; local storage</h2>
  <p>This website uses PHP sessions (a technical cookie) only to keep forms secure during your visit and to keep administrators logged in. We do not use advertising or third-party tracking cookies.</p>

  <h2>8. Changes</h2>
  <p>If this policy changes, the updated version will be published on this page with a new "Last updated" date.</p>
</div>
<?php
$html = ob_get_clean();
booyah_legal_page(
    'Privacy Policy — Booyah Esports',
    'How Booyah Esports collects, uses and protects your information.',
    $base . '/privacy.php',
    $html,
    ''
);
