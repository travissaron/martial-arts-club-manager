<?php /** @var array $sparring */ ?>
<section class="page-head">
  <div class="eyebrow">Sparring &amp; Conditioning · Starter Template</div>
  <h1>Sparring &amp; Conditioning Guide</h1>
  <p class="lede">
    Placeholder progression for partner drills, sparring rounds, and conditioning benchmarks. Customise in <code>portal/app/curriculum_extra.php</code>.
  </p>
</section>

<div class="card" style="margin-bottom:20px;">
  <h2>Sparring Progression by Level</h2>
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Level</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Sparring Guide</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($sparring['progression'] as $row): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($row['grade']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($row['rounds']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($row['notes']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>Conditioning Note</h2>
  <p><?= e($sparring['conditioning']) ?></p>
</div>
