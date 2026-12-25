<?php
/**
 * Public Landing Page & Syllabus Overview — Martial Arts Club Manager (Generic Whitelabel)
 */
declare(strict_types=1);

define('ROOT_LANDING', true);
require __DIR__ . '/portal/app/bootstrap.php';

$clubName = club_setting('club_name', 'Your Martial Arts Club');
$clubKanji = club_setting('club_kanji', '道場');
$accentColor = club_setting('accent_color', '#1B2A4A');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($clubName) ?> — Grading Syllabus &amp; Training Portal</title>
  <meta name="description" content="<?= e($clubName) ?> Grading Syllabus and Training Portal. Self-hosted, zero-dependency club management, attendance kiosk, training logs, and QR-verified certificates.">
  <link rel="icon" href="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>" sizes="any">
  <meta name="theme-color" content="<?= e($accentColor) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Noto+Serif+JP:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('style.css')) ?>?v=<?= APP_VERSION ?>">
  <?php if ($accentColor !== '#1B2A4A'): ?>
  <style>:root { --accent: <?= e($accentColor) ?>; }</style>
  <?php endif; ?>
  <style>
    .landing-hero {
      display: grid;
      grid-template-columns: 1.25fr 1fr;
      gap: 40px;
      align-items: center;
      padding: 30px 0 50px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 40px;
    }
    .landing-poster {
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      border: 1px solid var(--border);
    }
    .landing-poster img {
      width: 100%;
      height: auto;
      display: block;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
      margin: 30px 0 48px;
    }
    .feature-box {
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px;
      box-shadow: var(--shadow);
    }
    .feature-box h3 {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 19px;
      margin-bottom: 10px;
    }
    .prose-section {
      max-width: 820px;
      margin: 0 auto 48px;
    }
    .prose-section h2 {
      font-size: 26px;
      margin-top: 36px;
      margin-bottom: 14px;
      color: var(--accent);
    }
    .prose-section ul {
      padding-left: 24px;
      color: var(--text-2);
    }
    .prose-section li { margin: 8px 0; }
    .prose-section li strong { color: var(--text-1); }
    @media (max-width: 820px) {
      .landing-hero { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="topbar" role="banner">
  <div class="topbar-brand">
    <a class="wordmark" href="./">
      <span class="kanji-mark"><?= e($clubKanji) ?></span>
      <span><?= e(club_setting('club_wordmark_main', 'Martial Arts')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Club')) ?></span></span>
    </a>
    <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
  </div>
  <nav>
    <a href="#principles">Principles</a>
    <a href="#curriculum">Syllabus</a>
    <a href="<?= e(url('/documents')) ?>">Documents</a>
    <a href="<?= e(url('/login')) ?>" class="btn primary">Member Sign In &rarr;</a>
  </nav>
</header>

<main id="main-content" role="main" tabindex="-1">
<section id="principles" class="motto-showcase">
  <div class="motto-card">
    <div class="motto-kanji">礼節</div>
    <div class="motto-romaji">Respect &amp; Courtesy</div>
    <div class="motto-trans">Safety and Mutual Respect on the Mat</div>
    <div class="motto-sub">Customise in portal/app/syllabus.php</div>
  </div>
  <div class="motto-card">
    <div class="motto-kanji">鍛錬</div>
    <div class="motto-romaji">Consistent Practice</div>
    <div class="motto-trans">Steady Improvement Over Shortcuts</div>
    <div class="motto-sub">Your Club Philosophy</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">道</div>
    <div class="motto-romaji">The Way</div>
    <div class="motto-trans">Discipline, Humility &amp; Growth</div>
    <div class="motto-sub">MIT Whitelabel Starter</div>
  </div>
</section>

<!-- Landing Hero -->
<section class="landing-hero">
  <div>
    <div class="eyebrow"><?= e(club_setting('hero_eyebrow', 'Martial Arts · Grading & Training Portal')) ?></div>
    <h1><?= e(club_setting('hero_headline', 'Structured Progression, Attendance & Club Records.')) ?></h1>
    <p class="lede"><?= e(club_setting('hero_lede', 'A self-contained, zero-dependency grading syllabus, kiosk attendance, and training portal ready to customise for any martial art.')) ?></p>
    <p>
      <a href="<?= e(url('/login')) ?>" class="btn primary" style="padding: 12px 22px; font-size: 16px;">Enter Club Portal &rarr;</a>
      <a href="<?= e(url('/store')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Club Store</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Entrance Kiosk</a>
    </p>
  </div>
  <div class="landing-poster">
    <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Hero Image" loading="lazy">
  </div>
</section>

<!-- Feature Boxes -->
<section class="feature-grid">
  <div class="feature-box">
    <h3>🥋 Customisable Rank Syllabus</h3>
    <p>Ships with clean placeholder Levels 1–5 and a Black Belt / Senior Instructor track. Edit <code>portal/app/syllabus.php</code> to match your sashes, belts, or grades.</p>
  </div>
  <div class="feature-box">
    <h3>📱 Tablet Kiosk &amp; Training Logs</h3>
    <p>1-tap entrance sign-in kiosk with bcrypt-hashed Instructor PIN unlock, plus mat attendance, conditioning, and sparring/bout logs.</p>
  </div>
  <div class="feature-box">
    <h3>♿ Adaptive &amp; Inclusive</h3>
    <p>Built-in accessibility controls (contrast, text size, spacing, reduced motion) and adaptive training guidelines.</p>
  </div>
  <div class="feature-box">
    <h3>🪪 Club Seals &amp; QR Certificates</h3>
    <p>Upload your club's emblem and seal in Admin Settings to issue printable grading slips and QR-verified certificates.</p>
  </div>
</section>

<!-- Overview Content -->
<section id="curriculum" class="prose-section">
  <h2>Starter Level Progression</h2>
  <p>Rename these placeholder levels to fit Kung Fu, Muay Thai, Hapkido, Krav Maga, Boxing, or any hybrid curriculum:</p>
  <ul>
    <li><strong>Foundations (White / Beginner)</strong>: Club etiquette, safety, warm-up discipline, and basic posture.</li>
    <li><strong>Level 1 – Level 5</strong>: Progressive fundamentals, forms/patterns, partner drills, conditioning, and applied self-defence.</li>
    <li><strong>Black Belt / Senior Instructor</strong>: Full curriculum mastery, leadership, and coaching responsibilities.</li>
  </ul>
</section>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-legal">
    <div class="footer-hanko">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Club Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
      <span><?= e(club_setting('kakuin_label', 'Official Club Seal · 道場印')) ?></span>
    </div>
    <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
    <span style="margin-left:auto; font-weight:500;">Martial Arts Club Manager v<?= e(APP_VERSION) ?></span>
  </div>
</footer>
</body>
</html>
