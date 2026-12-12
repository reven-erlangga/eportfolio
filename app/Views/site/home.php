<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php
$home = $settings['homepage'] ?? [];
$site = $settings['site-settings'] ?? [];
?>
<section class="container" style="padding-top:4rem;padding-bottom:3.5rem">
  <p class="eyebrow-line"><?= esc($site['role'] ?? '') ?><?= !empty($site['location']) ? ' — ' . esc($site['location']) : '' ?></p>
  <?php if (!empty($home['heroBadge'])): ?>
    <p style="margin:1.25rem 0 0"><span class="pill"><span class="dot"></span><?= esc($home['heroBadge']) ?></span></p>
  <?php endif; ?>
  <h1 class="hero"><?= esc($home['heroTitle'] ?? '') ?></h1>
  <?php if (!empty($home['heroSubtitle'])): ?>
    <p class="lede" style="margin-top:1.25rem"><?= esc($home['heroSubtitle']) ?></p>
  <?php endif; ?>
  <div class="hero-cta">
    <?php if (!empty($home['primaryCTA']['label'])): ?>
      <a class="btn" href="<?= esc($home['primaryCTA']['url'] ?? '/') ?>"><?= esc($home['primaryCTA']['label']) ?></a>
    <?php endif; ?>
    <?php if (!empty($site['email'])): ?>
      <a class="ulink" style="font-size:0.875rem" href="mailto:<?= esc($site['email']) ?>"><?= esc($site['email']) ?></a>
    <?php endif; ?>
    <?php if (!empty($site['availableForWork'])): ?>
      <span class="muted" style="font-size:0.875rem;display:inline-flex;align-items:center;gap:0.5rem">
        <span class="dot"></span><?= esc($site['availableText'] ?? null) ?: lang('Site.available') ?>
      </span>
    <?php endif; ?>
  </div>
  <?php if (!empty($home['stats'])): ?>
    <p class="muted hero-stats"><?= esc(implode('  ·  ', array_map(fn($s) => ($s['value'] ?? '') . ' ' . ($s['label'] ?? ''), $home['stats']))) ?></p>
  <?php endif; ?>
</section>

<?php if (!empty($projects)): ?>
<section class="container sec">
  <div class="sec-head"><div><span class="sec-no">01</span><h2 class="sec-title"><?= esc(lang('Site.featured_projects')) ?></h2></div>
  <a class="sec-link" href="/projects"><?= esc(lang('Site.view_all_projects')) ?></a></div>
  <div>
  <?php foreach ($projects as $p): $stack = array_slice(array_filter(array_map('trim', explode(',', $p['tech_stack'] ?? ''))), 0, 5); ?>
    <div class="rowline hl-hover"><a class="rowlink" href="/projects/<?= esc($p['slug']) ?>">
      <span class="rowyear mono muted"><?= esc($p['year'] ?? '——') ?></span>
      <span class="rowbody">
        <span class="rowtitle"><?= esc($p['title']) ?></span>
        <span class="rowsub"><?= esc($p['summary'] ?? '') ?></span>
        <?php if ($stack): ?><span class="rowtags"><?= esc(implode(' · ', $stack)) ?></span><?php endif; ?>
      </span>
      <span class="rowarrow">↗</span>
    </a></div>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($experiences)): ?>
<section class="container sec">
  <div class="sec-head"><div><span class="sec-no">02</span><h2 class="sec-title"><?= esc(lang('Site.experience')) ?></h2></div></div>
  <div>
  <?php foreach (array_slice($experiences, 0, 4) as $e): ?>
    <div class="rowline">
      <div style="display:flex;gap:1rem;justify-content:space-between;flex-wrap:wrap;align-items:baseline">
        <p style="margin:0;font-weight:600;letter-spacing:-0.01em"><?= esc($e['role']) ?> <span class="muted" style="font-weight:400">@ <?= esc($e['company']) ?></span></p>
        <p class="mono muted" style="margin:0;flex-shrink:0"><?= esc(substr($e['start_date'] ?? '', 0, 7)) ?> — <?= !empty($e['is_current']) ? esc(lang('Site.present')) : esc(substr($e['end_date'] ?? '', 0, 7)) ?></p>
      </div>
      <?php if (!empty($e['description'])): ?>
        <p class="muted" style="margin:0.25rem 0 0;font-size:0.875rem;line-height:1.625;max-width:42rem"><?= esc($e['description']) ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($skills)): ?>
<section class="container sec">
  <div class="sec-head"><div><span class="sec-no">03</span><h2 class="sec-title"><?= esc(lang('Site.skills')) ?></h2></div></div>
  <div>
  <?php
  $grouped = [];
  foreach ($skills as $s) { $grouped[$s['category'] ?? 'other'][] = $s; }
  foreach ($grouped as $cat => $list): ?>
    <div class="rowline" style="display:flex;gap:1.5rem">
      <p class="muted" style="width:8rem;flex-shrink:0;font-size:0.875rem;text-transform:capitalize;margin:0"><?= esc($cat) ?></p>
      <p style="margin:0;font-size:15px"><?= esc(implode(',  ', array_map(fn($s) => $s['name'], $list))) ?></p>
    </div>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($testimonials)): ?>
<section class="container sec">
  <div class="sec-head"><div><span class="sec-no">04</span><h2 class="sec-title"><?= esc(lang('Site.testimonials')) ?></h2></div></div>
  <div>
  <?php foreach ($testimonials as $tm): ?>
    <figure class="rowline" style="margin:0">
      <blockquote class="quote">“<?= esc($tm['message']) ?>”</blockquote>
      <figcaption class="attr">
        <strong><?= esc($tm['name']) ?></strong><?php $who = trim(($tm['role'] ?? '') . ($tm['company'] ? ', ' . $tm['company'] : ''), ', '); echo $who ? ' — ' . esc($who) : ''; ?>
      </figcaption>
    </figure>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($posts)): ?>
<section class="container sec">
  <div class="sec-head"><div><span class="sec-no">05</span><h2 class="sec-title"><?= esc(lang('Site.latest_posts')) ?></h2></div>
  <a class="sec-link" href="/blog"><?= esc(lang('Site.view_all_posts')) ?></a></div>
  <div>
  <?php foreach (array_slice($posts, 0, 5) as $post): ?>
    <div class="rowline hl-hover"><a class="rowlink" href="/blog/<?= esc($post['slug']) ?>">
      <?php if (!empty($post['created_at'])): ?>
        <span class="rowyear mono muted" style="width:6rem"><?= esc(substr($post['created_at'], 0, 7)) ?></span>
      <?php endif; ?>
      <span class="rowbody"><span class="rowtitle" style="font-size:15px;font-weight:500"><?= esc($post['title']) ?></span></span>
      <span class="rowarrow">↗</span>
    </a></div>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="container sec">
  <div style="border-top:1px solid var(--border);padding-top:2.5rem">
    <h2 style="font-size:1.5rem;font-weight:600;letter-spacing:-0.025em;margin:0;max-width:42rem"><?= esc(lang('Site.cta_title')) ?></h2>
    <p class="muted" style="margin-top:0.5rem"><?= esc(lang('Site.cta_subtitle')) ?></p>
    <p style="margin-top:1.5rem"><a class="btn" href="/contact"><?= esc(lang('Site.cta_button')) ?></a></p>
    <?php if (!empty($site['socials'])): ?>
      <div style="margin-top:1.5rem;display:flex;flex-wrap:wrap;gap:0.5rem 1.25rem">
        <?php foreach ($site['socials'] as $s): ?>
          <a class="slink" href="<?= esc($s['url']) ?>" target="_blank" rel="noopener"><?= esc($s['platform']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
