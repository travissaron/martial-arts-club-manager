<?php /** @var array $techniques */ ?>
<section class="page-head">
  <div class="eyebrow">Core Techniques · 技 · Starter Template</div>
  <h1>Core Techniques &amp; Stances</h1>
  <p class="lede">
    Starter technique dictionary. Customise <code>club_core_techniques_library()</code> in <code>portal/app/curriculum_extra.php</code> for your art.
  </p>
</section>

<?php foreach ($techniques as $section): ?>
  <div class="card" style="margin-bottom:20px;">
    <h2><?= e($section['title']) ?></h2>
    <div class="table-wrap" style="overflow-x:auto;">
      <table class="data-table" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Technique</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Description</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Level</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($section['items'] as $item): ?>
            <tr>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($item['name']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($item['en']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($item['grade']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>
