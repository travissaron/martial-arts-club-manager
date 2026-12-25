<?php /** @var array $forms */ ?>
<section class="page-head">
  <div class="eyebrow">Forms &amp; Patterns · 型 · Starter Template</div>
  <h1>Forms, Kata &amp; Patterns</h1>
  <p class="lede">
    Placeholder forms/patterns library. Replace with your style's Kata, Poomsae, Hyung, or sequence drills in <code>portal/app/curriculum_extra.php</code>.
  </p>
</section>

<div class="card">
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Form / Pattern</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Focus</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Level</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Key Points</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($forms as $form): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($form['name']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><em><?= e($form['meaning']) ?></em></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($form['grade']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($form['focus']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
