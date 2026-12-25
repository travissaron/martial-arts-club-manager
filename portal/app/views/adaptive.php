<?php /** @var array $adaptiveDescs */ ?>
<?php $meta = $adaptiveDescs['meta'] ?? []; $pathways = $adaptiveDescs['pathways'] ?? []; ?>
<section class="page-head">
  <div class="eyebrow">Adaptive Training · Inclusive Guidelines</div>
  <h1><?= e($meta['title'] ?? 'Adaptive & Inclusive Martial Arts Guidelines') ?></h1>
  <p class="lede"><?= e($meta['note'] ?? '') ?></p>
</section>

<div class="stack" style="display:grid; gap:16px;">
  <?php foreach ($pathways as $p): ?>
    <article class="card">
      <h2><?= e($p['title']) ?></h2>
      <p class="muted"><?= e($p['summary']) ?></p>
      <div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:12px; margin-top:12px;">
        <div>
          <strong>Fundamentals</strong>
          <p class="small"><?= e($p['fundamentals']) ?></p>
        </div>
        <div>
          <strong>Forms &amp; Patterns</strong>
          <p class="small"><?= e($p['forms']) ?></p>
        </div>
        <div>
          <strong>Sparring &amp; Conditioning</strong>
          <p class="small"><?= e($p['sparring_conditioning']) ?></p>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
