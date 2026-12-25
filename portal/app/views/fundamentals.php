<?php /** @var array $principles */ ?>
<section class="page-head">
  <div class="eyebrow">Principles &amp; Etiquette · 道 · Starter Template</div>
  <h1>Club Principles, Etiquette &amp; Safety</h1>
  <p class="lede">
    Edit <code>club_principles_and_etiquette()</code> in <code>portal/app/curriculum_extra.php</code> to reflect your school's oath, rules, and culture.
  </p>
</section>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <div class="card">
    <h2>Core Precepts (Placeholder)</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['precepts'] as $p): ?>
        <li style="margin-bottom:8px;">
          <strong><?= e($p['title']) ?>:</strong> <?= e($p['desc']) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card">
    <h2>Floor &amp; Training Etiquette</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['etiquette'] as $rule): ?>
        <li style="margin-bottom:8px;"><?= e($rule) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
