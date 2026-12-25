<?php
require_once __DIR__ . '/includes/bootstrap.php';
booyah_gate_check();

$s = booyah_settings();
$base = booyah_base_url();

/* Handle real form submission */
$done = false;
$errors = array();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['c_name'])) {
    if (!booyah_csrf_valid()) {
        $errors[] = 'Security check failed — please try again.';
    }
    if (!empty($_POST['c_website'])) {
        $errors[] = 'Spam detected.'; // honeypot
    }
    $name = trim((string) ($_POST['c_name'] ?? ''));
    $email = trim((string) ($_POST['c_email'] ?? ''));
    $topic = trim((string) ($_POST['c_topic'] ?? 'General'));
    $message = trim((string) ($_POST['c_message'] ?? ''));
    $validTopics = array('General', 'Tournament Support', 'Payment & Prizes', 'Business', 'Report an Issue');
    if (!in_array($topic, $validTopics, true)) { $topic = 'General'; }

    if ($name === '' || mb_strlen($name) > 80) $errors[] = 'Please enter your name (max 80 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($message) < 10 || mb_strlen($message) > 3000) $errors[] = 'Message must be 10–3000 characters.';

    // simple session rate limit
    $last = isset($_SESSION['last_contact']) ? (int) $_SESSION['last_contact'] : 0;
    if (time() - $last < 20) $errors[] = 'Please wait a few seconds before sending another message.';

    if (!$errors) {
        booyah_store_update('messages', function ($msgs) use ($name, $email, $topic, $message) {
            $msgs[] = array(
                'id' => booyah_id('msg'), 'name' => $name, 'email' => $email,
                'topic' => $topic, 'message' => $message,
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                'read' => false, 'time' => time(),
            );
            return $msgs;
        });
        $_SESSION['last_contact'] = time();
        $done = true;
    }
}

ob_start(); ?>
<section class="pagehead">
  <div class="hero__bg" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--3"></span><div class="hero__grid"></div></div>
  <div class="wrap">
    <span class="eyebrow reveal"><?= booyah_icon('headset') ?>Support</span>
    <h1 class="sec__title reveal" data-d="1">Talk to the <span class="grad">team</span></h1>
    <p class="sec__sub reveal" data-d="2"><?= e($s['supportNote']) ?></p>
  </div>
</section>

<section class="sec">
  <div class="wrap contact__grid2">
    <div class="reveal">
      <?php if ($done): ?>
      <div class="panel panel--ok">
        <div class="panel__okic"><?= booyah_icon('check') ?></div>
        <h3>Message received</h3>
        <p>Thanks — your message is with our support team. We will reply to your email shortly.</p>
        <a class="btn btn--ghost btn--sm" href="/contact.php"><?= booyah_icon('refresh') ?><span>Send another</span></a>
      </div>
      <?php else: ?>
      <form class="panel cform" method="post" action="/contact.php" novalidate>
        <?php if ($errors): ?>
        <div class="form-err"><?= booyah_icon('warning') ?><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
        <input type="text" name="c_website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="field">
          <label for="c_name">Your name</label>
          <input class="control" id="c_name" name="c_name" type="text" maxlength="80" required value="<?= e($_POST['c_name'] ?? '') ?>" placeholder="e.g. Rahul Sharma">
        </div>
        <div class="field">
          <label for="c_email">Email address</label>
          <input class="control" id="c_email" name="c_email" type="email" required value="<?= e($_POST['c_email'] ?? '') ?>" placeholder="you@example.com">
        </div>
        <div class="field">
          <label for="c_topic">Topic</label>
          <select class="control" id="c_topic" name="c_topic">
            <?php foreach (array('General', 'Tournament Support', 'Payment & Prizes', 'Business', 'Report an Issue') as $tp): ?>
            <option<?= ($_POST['c_topic'] ?? '') === $tp ? ' selected' : '' ?>><?= e($tp) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="c_message">Message</label>
          <textarea class="control" id="c_message" name="c_message" rows="6" required placeholder="Tell us what you need help with…"><?= e($_POST['c_message'] ?? '') ?></textarea>
        </div>
        <button class="btn btn--primary btn--lg" type="submit"><?= booyah_icon('mail') ?><span>Send Message</span></button>
        <p class="panel__note"><?= booyah_icon('shield') ?> Your details are used only to answer this query — see our <a href="/privacy.php">Privacy Policy</a>.</p>
      </form>
      <?php endif; ?>
    </div>

    <div class="reveal" data-d="2">
      <div class="panel">
        <h3><?= booyah_icon('mail') ?> Direct email</h3>
        <a class="cmail" href="mailto:<?= e($s['contactEmail']) ?>"><?= e($s['contactEmail']) ?></a>
        <p class="panel__note"><?= booyah_icon('clock') ?> <?= e($s['supportNote']) ?></p>
      </div>
      <div class="panel">
        <h3><?= booyah_icon('info') ?> Before you write</h3>
        <p class="panel__note">For match or payment issues, include your player ID and tournament name — it helps us solve it in the first reply. Check the <a href="/#faq">FAQ</a> for the quickest answers.</p>
      </div>
      <?php
      $socials = array();
      foreach (array('instagram', 'telegram', 'youtube', 'discord', 'whatsapp') as $net) {
          $u = booyah_social_url($net);
          if ($u) $socials[] = array($net, $u);
      }
      if ($socials): ?>
      <div class="panel">
        <h3><?= booyah_icon('users') ?> Community</h3>
        <div class="ftr__soc">
          <?php foreach ($socials as $so): ?>
          <a class="soc" href="<?= e($so[1]) ?>" target="_blank" rel="noopener" aria-label="<?= e($so[0]) ?>"><?= booyah_icon($so[0]) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
$page = ob_get_clean();

booyah_page_head(array(
    'title'       => 'Support & Contact — Booyah Esports',
    'description' => 'Contact the Booyah Esports team for tournament support, payment questions or general queries. We usually reply within 24–48 hours.',
    'canonical'   => $base . '/contact.php',
    'jsonld'      => array(booyah_jsonld_breadcrumb(array('Home' => $base . '/', 'Support' => $base . '/contact.php'))),
    'active'      => 'contact',
));
booyah_site_header('contact');
echo $page;
booyah_site_footer();
