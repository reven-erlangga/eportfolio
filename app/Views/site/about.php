<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php
$site = $settings['site-settings'] ?? [];
$grouped = [];
foreach ($skills as $s) { $grouped[$s['category'] ?? 'other'][] = $s; }
?>
<div class="container narrow pt-page">
  <h1 class="h-page"><?= esc(lang('Site.about_title')) ?></h1>
  <div style="margin-top:1.5rem;max-width:42rem">
    <p style="font-size:1.125rem;font-weight:500;margin:0"><?= esc($site['role'] ?? '') ?></p>
    <?php if ($site['tagline'] ?? ''): ?>
      <p class="muted" style="margin-top:0.75rem"><?= esc($site['tagline'] ?? '') ?></p>
    <?php endif; ?>
  </div>
  <?php if (!empty($experiences)): ?>
  <section style="margin-top:3.5rem">
    <div class="sec-head"><div><span class="sec-no">01</span><h2 class="sec-title"><?= esc(lang('Site.experience')) ?></h2></div></div>
    <div>
    <?php foreach ($experiences as $e): ?>
      <div class="rowline">
        <div style="display:flex;gap:1rem;justify-content:space-between;flex-wrap:wrap;align-items:baseline">
          <p style="margin:0;font-weight:600"><?= esc($e['role']) ?> <span class="muted" style="font-weight:400">@ <?= esc($e['company']) ?></span></p>
          <p class="mono muted" style="margin:0"><?= esc(substr($e['start_date'] ?? '', 0, 7)) ?> — <?= !empty($e['is_current']) ? esc(lang('Site.present')) : esc(substr($e['end_date'] ?? '', 0, 7)) ?></p>
        </div>
        <?php if ($e['description']): ?>
          <p class="muted" style="margin:0.5rem 0 0;font-size:15px;max-width:42rem"><?= esc($e['description']) ?></p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
  <?php if (!empty($skills)): ?>
  <section style="margin-top:3.5rem">
    <div class="sec-head"><div><span class="sec-no">02</span><h2 class="sec-title"><?= esc(lang('Site.skills')) ?></h2></div></div>
    <div>
    <?php foreach ($grouped as $cat => $list): ?>
      <div class="rowline" style="display:flex;gap:1.5rem">
        <p class="muted" style="width:8rem;flex-shrink:0;font-size:0.875rem;text-transform:capitalize;margin:0"><?= esc($cat) ?></p>
        <p style="margin:0;font-size:15px"><?= esc(implode(',  ', array_map(fn($s) => $s['name'] . ' (' . $s['level'] . ')', $list))) ?></p>
      </div>
    <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
