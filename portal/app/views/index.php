<?php
/** @var array $user @var array $progress @var array $stats @var array $gradeCtx @var array $currentGradeStats @var array $nextGradeStats @var array $readiness @var array $mottos @var array $grades */
$firstName = explode(' ', $user['name'])[0];
$beltRank = $user['belt_rank'];
$curGrade = $gradeCtx['current_grade'];
$nextGrade = $gradeCtx['next_grade'];
$discRanks = user_discipline_ranks($user);
$bday = user_birthday_status($user);
?>

<!-- Core Club Principles in Prominent Calligraphy -->
<section class="motto-showcase">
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

<!-- Hero Section -->
<?php if ($bday['is_birthday_window']): ?>
  <div class="callout" style="margin-bottom:16px; background:#fef3c7; border-left:4px solid #f59e0b; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
      <strong>🎂 Happy Birthday, <?= e($firstName) ?>!</strong>
      <?php if ($bday['fulfilled']): ?>
        <span>🎂🥋 Birthday Throws Tradition fulfilled for <?= (int)$bday['year'] ?> (<strong><?= (int)$bday['age'] ?> throws</strong>)!</span>
      <?php else: ?>
        <span>Club birthday tradition: complete <strong><?= (int)$bday['age'] ?> reps</strong> (push-ups, kicks, or drills — one for each year of your age)!</span>
      <?php endif; ?>
    </div>
    <?php if (!$bday['fulfilled']): ?>
      <form method="post" action="<?= e(url('/birthday-fulfill')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="target_user_id" value="<?= (int)$user['id'] ?>">
        <input type="hidden" name="return_to" value="/">
        <button type="submit" class="btn-sm primary">🎂🥋 Mark <?= (int)$bday['age'] ?> Throws Fulfilled</button>
      </form>
    <?php endif; ?>
  </div>
<?php endif; ?>
<section class="hero">
  <div>
    <div style="display:flex; align-items:center; gap:16px; margin-bottom:10px; flex-wrap:wrap;">
      <?= user_avatar_html($user, 64) ?>
      <div>
        <div class="eyebrow" style="margin-bottom:4px;"><?= e(club_setting('hero_eyebrow')) ?></div>
        <h1 style="margin:0;"><?= e(t('home.welcome', ['name' => $firstName])) ?></h1>
      </div>
    </div>
    <p class="lede">
      Track your technical progression through the Kyu and Dan syllabus.
      Check off each throw, sequential Japanese recitation, pin, turnover, armlock, strangle, and kata set as you master it on the mat.
    </p>

    <div class="user-status-strip">
      <div class="status-item">
        <span class="muted small">Current Grade Held</span>
        <strong>
          <?= e($curGrade['belt'] ?? ucfirst($beltRank)) ?>
          <?= !empty($user['mon_rank']) ? ' · ' . e($user['mon_rank']) : '' ?>
          <?= !empty($user['advanced_track']) ? ' ★ (Advanced)' : '' ?>
        </strong>
      </div>
      <div class="status-item">
        <span class="muted small">Current Grade (<?= e($curGrade['name']) ?>)</span>
        <strong><?= $currentGradeStats['done'] ?> of <?= $currentGradeStats['total'] ?> requirements (<?= $currentGradeStats['pct'] ?>%)</strong>
      </div>
      <?php if ($gradeCtx['next_slug'] !== $gradeCtx['current_slug']): ?>
      <div class="status-item">
        <span class="muted small">Target Next Grade (<?= e($nextGrade['name']) ?>)</span>
        <strong><?= $nextGradeStats['done'] ?> of <?= $nextGradeStats['total'] ?> requirements (<?= $nextGradeStats['pct'] ?>%)</strong>
      </div>
      <?php endif; ?>
      <div class="status-item">
        <span class="muted small">Overall to Shodan (1st Dan)</span>
        <strong><?= $stats['done'] ?> of <?= $stats['total'] ?> requirements (<?= $stats['pct'] ?>%)</strong>
      </div>
      <div class="status-item">
        <span class="muted small">Next Grading Readiness</span>
        <strong>
          <?php if ($readiness['ready']): ?>
            <span class="status done">✓ Eligible for Assessment</span>
          <?php else: ?>
            <span class="status active"><?= $readiness['months_in_grade'] ?>/<?= $readiness['req_months'] ?> mo · <?= $readiness['hours_since_grade'] ?>h mat</span>
          <?php endif; ?>
        </strong>
      </div>
    </div>

    <?php if (!empty($discRanks)): ?>
    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
      <?php foreach ($discRanks as $dk => $dr):
        $dName = supported_disciplines()[$dk] ?? strtoupper($dk);
      ?>
        <span class="badge"><?= e($dName) ?>: <strong><?= e($dr) ?></strong></span>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
      <div>
        <?= progress_bar($currentGradeStats['done'], $currentGradeStats['total'], "Current Grade (" . $curGrade['belt'] . "): " . $currentGradeStats['done'] . " of " . $currentGradeStats['total']) ?>
      </div>
      <?php if ($gradeCtx['next_slug'] !== $gradeCtx['current_slug']): ?>
      <div>
        <?= progress_bar($nextGradeStats['done'], $nextGradeStats['total'], "Next Grade (" . $nextGrade['belt'] . "): " . $nextGradeStats['done'] . " of " . $nextGradeStats['total']) ?>
      </div>
      <?php endif; ?>
      <div>
        <?= progress_bar($stats['done'], $stats['total'], "Overall Shodan Syllabus: " . $stats['done'] . " of " . $stats['total']) ?>
      </div>
    </div>

    <div class="hero-actions">
      <a href="<?= e(url('/grade/' . $gradeCtx['next_slug'])) ?>" class="btn primary">Continue <?= e($nextGrade['name']) ?> &rarr;</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn">🥋 <?= e(t('home.kiosk_btn')) ?></a>
      <a href="<?= e(url('/fights')) ?>" class="btn">Fight Record</a>
      <a href="<?= e(url('/training')) ?>" class="btn">Training Log</a>
      <a href="<?= e(url('/certificate')) ?>" class="btn">Grading Slip</a>
    </div>
  </div>

  <aside class="hero-side">
    <div class="hanko-header">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e(club_setting('club_name')) ?> Kaku-in Seal" width="62" height="62" class="hanko-seal">
      <div>
        <h3><?= e(club_setting('exam_card_title', 'Dojo Examination Standards')) ?></h3>
        <small class="muted"><?= e(club_setting('club_affiliation')) ?></small>
      </div>
    </div>
    <div class="pathway-box">
      <strong>1. Rank &amp; Level Progression</strong>
      <ul>
        <li>Edit <code>grades()</code> and <code>all_belt_ranks()</code> in <code>portal/app/syllabus.php</code> to match your sashes, belts, or levels.</li>
        <li>Each level tracks self-checked practice items and instructor-verified sign-offs.</li>
      </ul>
    </div>
    <div class="pathway-box">
      <strong>2. Forms, Techniques &amp; Sparring</strong>
      <ul>
        <li>Customise <code>portal/app/curriculum_extra.php</code> for your art's techniques, forms/patterns, and sparring benchmarks.</li>
      </ul>
    </div>
    <div class="pathway-box" style="margin-bottom:0;">
      <strong>3. Training Hours &amp; Readiness</strong>
      <ul>
        <li>Log mat sessions, conditioning, and competition bouts to track readiness for your next grading.</li>
      </ul>
      <div class="small muted" style="margin-top:8px; padding-top:8px; border-top:1px solid var(--border);">
        <strong>Your Readiness (<?= e($nextGrade['name']) ?>):</strong>
        <?= $readiness['months_in_grade'] ?>/<?= $readiness['req_months'] ?> mo <?= $readiness['time_met'] ? '✓' : '' ?> ·
        <?= $readiness['sessions_since_grade'] ?> sess (<?= $readiness['hours_since_grade'] ?>h)
        <?php if ($readiness['req_points'] > 0): ?>
          · <?= $readiness['points'] ?>/<?= $readiness['req_points'] ?> pts <?= $readiness['points_met'] ? '✓' : '' ?>
        <?php endif; ?>
      </div>
    </div>
  </aside>
</section>

<!-- Syllabus Grades Grid -->
<section>
  <div class="section-head">
    <div>
      <h2>The Grading Syllabus</h2>
      <p class="section-note">
        Placeholder Levels 1–5 and Black Belt / Senior Instructor track. Customise every rank, badge, and checklist item in <code>portal/app/syllabus.php</code>.
        Cards clearly indicate your <strong>Previous</strong>, <strong>Current</strong>, and <strong>Next Target</strong> levels.
      </p>
    </div>
  </div>

  <div class="modules">
    <?php foreach ($grades as $slug => $g):
      $gStats = grade_progress_stats((int)$user['id'], $slug);
      $isComplete = ($gStats['total'] > 0 && $gStats['done'] >= $gStats['total']);
      $isCurrent = ($gradeCtx['current_slug'] === $slug);
      $isNext = ($gradeCtx['next_slug'] === $slug && !$isCurrent);
      $isPrev = ($g['level'] < ($curGrade['level'] ?? 0));
    ?>
    <article class="card <?= $isComplete ? 'done' : '' ?> <?= $isCurrent ? 'current-grade' : '' ?>" style="--belt-color: <?= e($g['belt_color']) ?>; --belt-text: <?= e($g['belt_text']) ?>; <?= $isCurrent ? 'outline: 2px solid var(--accent);' : ($isNext ? 'outline: 2px dashed var(--gold);' : '') ?>">
      <div class="belt-bar">
        <span><?= e($g['belt']) ?></span>
        <span class="kanji"><?= e($g['japanese']) ?></span>
      </div>
      <div class="body">
        <div class="num">
          <span>
            Level <?= $g['level'] ?>
            <?php if ($isCurrent): ?>
              · <strong style="color:var(--accent);">Current Grade</strong>
            <?php elseif ($isNext): ?>
              · <strong style="color:var(--warn);">Next Target Grade</strong>
            <?php elseif ($isPrev): ?>
              · <span>Previous Grade</span>
            <?php endif; ?>
          </span>
          <?php if ($isComplete): ?>
            <span class="status done"><?= tick_svg() ?> <?= $gStats['done'] ?>/<?= $gStats['total'] ?> Done</span>
          <?php elseif ($gStats['done'] > 0 || $gStats['failed'] > 0): ?>
            <span class="status active"><?= $gStats['done'] ?> of <?= $gStats['total'] ?> Done<?= $gStats['failed'] > 0 ? ' (' . $gStats['failed'] . ' review)' : '' ?></span>
          <?php else: ?>
            <span class="status">0 of <?= $gStats['total'] ?> requirements</span>
          <?php endif; ?>
        </div>
        <h3><a href="<?= e(url("/grade/$slug")) ?>"><?= e($g['name']) ?></a></h3>
        <?php if (!empty($g['previous_gokyo_plus'])): ?>
          <div class="small" style="font-size:12.5px; font-weight:600; color:var(--accent-mid); background:var(--gold-bg); padding:4px 8px; border-radius:6px;">
            🥋 <?= e($g['previous_gokyo_plus']) ?>
          </div>
        <?php endif; ?>
        <p><?= e($g['purpose']) ?></p>
        <?php if (!empty($g['equivalency'])): ?>
          <div class="small muted" style="font-size:12px;">✓ <?= e($g['equivalency']) ?></div>
        <?php endif; ?>
        <div class="card-meta">
          <small class="muted">⏳ <?= e($g['min_time']) ?></small>
          <?php if ($g['points_required'] > 0): ?>
            <small class="muted">🏆 <?= $g['points_required'] ?> pts (contest)</small>
          <?php endif; ?>
        </div>
        <div class="card-progress">
          <?= progress_bar($gStats['done'], $gStats['total']) ?>
        </div>
        <div class="links">
          <a href="<?= e(url("/grade/$slug")) ?>" class="btn-sm">Open Checklist (<?= $gStats['done'] ?>/<?= $gStats['total'] ?>) &rarr;</a>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- Quick Navigation to Specialized Libraries -->
<section class="libraries-section">
  <h2>Technical Reference Libraries &amp; Logs</h2>
  <div class="lib-grid">
    <a href="<?= e(url('/fundamentals')) ?>" class="lib-card">
      <div class="lib-icon">⛩️</div>
      <div class="lib-content">
        <h3>Principles &amp; Etiquette</h3>
        <p>Club precepts, mat etiquette, and safety expectations for students and instructors.</p>
      </div>
    </a>
    <a href="<?= e(url('/techniques')) ?>" class="lib-card">
      <div class="lib-icon">🥋</div>
      <div class="lib-content">
        <h3>Core Techniques &amp; Stances</h3>
        <p>Placeholder technique dictionary ready to be tailored to your martial art.</p>
      </div>
    </a>
    <a href="<?= e(url('/kata')) ?>" class="lib-card">
      <div class="lib-icon">📜</div>
      <div class="lib-content">
        <h3>Forms &amp; Patterns</h3>
        <p>Forms, kata, poomsae, or sequence drills organized by level.</p>
      </div>
    </a>
    <a href="<?= e(url('/sparring')) ?>" class="lib-card">
      <div class="lib-icon">🥊</div>
      <div class="lib-content">
        <h3>Sparring &amp; Conditioning</h3>
        <p>Controlled sparring progression and conditioning benchmarks.</p>
      </div>
    </a>
    <a href="<?= e(url('/adaptive')) ?>" class="lib-card">
      <div class="lib-icon" aria-hidden="true">♿</div>
      <div class="lib-content">
        <h3>Adaptive &amp; Inclusive Training</h3>
        <p>Accessibility guidelines and inclusive training adaptations across all levels.</p>
      </div>
    </a>
    <a href="<?= e(url('/officiating')) ?>" class="lib-card">
      <div class="lib-icon">⚖️</div>
      <div class="lib-content">
        <h3>Rules &amp; Coaching</h3>
        <p>Competition scoring calls and assistant-instructor coaching pathway.</p>
      </div>
    </a>
    <a href="<?= e(url('/terminology')) ?>" class="lib-card">
      <div class="lib-icon">📖</div>
      <div class="lib-content">
        <h3>Terminology Glossary</h3>
        <p>Starter glossary of commands and training terms ready to customise.</p>
      </div>
    </a>
    <a href="<?= e(url('/fights')) ?>" class="lib-card">
      <div class="lib-icon">🏆</div>
      <div class="lib-content">
        <h3>Competition &amp; Bout Record</h3>
        <p>Track tournament bouts, divisions, outcomes, and coaching notes.</p>
      </div>
    </a>
    <a href="<?= e(url('/training')) ?>" class="lib-card">
      <div class="lib-icon">📓</div>
      <div class="lib-content">
        <h3>Training &amp; Conditioning Log</h3>
        <p>Log mat attendance, sparring, forms practice, weights, running, and cross-training hours.</p>
      </div>
    </a>
    <a href="<?= e(url('/kiosk')) ?>" class="lib-card">
      <div class="lib-icon">📱</div>
      <div class="lib-content">
        <h3>Dojo Entrance Sign-In Kiosk</h3>
        <p>Tablet-friendly 1-tap mat sign-in for students arriving at the dojo or gym.</p>
      </div>
    </a>
  </div>
</section>
