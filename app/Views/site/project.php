<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<?php
$stack = array_filter(array_map('trim', explode(',', $row['tech_stack'] ?? '')));
$hl = array_filter(array_map('trim', explode("\n", $row['highlights'])));
$meta = [];
if (!empty($row['year'])) $meta[] = [lang('Site.year'), $row['year']];
if (!empty($row['role_en'])) $meta[] = [lang('Site.role'), $row['role']];
if ($stack) $meta[] = [lang('Site.stack'), implode(',  ', $stack)];
?>
<article class="container narrow pt-page">
  <p><a href="/projects" class="muted" style="font-size:0.875rem;text-decoration:none">← <?= esc(lang('Site.back_projects')) ?></a></p>
  <h1 class="h-detail" style="max-width:48rem"><?= esc($row['title']) ?></h1>
  <p class="muted" style="font-size:17px;margin-top:1rem;max-width:42rem"><?= esc($row['summary']) ?></p>
  <div style="margin-top:1.5rem;display:flex;gap:1.5rem;flex-wrap:wrap">
    <?php if (!empty($row['project_url'])): ?><a class="ulink" style="font-size:0.875rem" href="<?= esc($row['project_url']) ?>" target="_blank" rel="noopener"><?= esc(lang('Site.demo')) ?> ↗</a><?php endif; ?>
    <?php if (!empty($row['github_url'])): ?><a class="ulink" style="font-size:0.875rem" href="<?= esc($row['github_url']) ?>" target="_blank" rel="noopener"><?= esc(lang('Site.code')) ?> ↗</a><?php endif; ?>
  </div>
  <?php if (!empty($row['cover_image'])): ?>
    <div class="cover"><img src="<?= esc($row['cover_image']) ?>" alt="<?= esc($row['title']) ?>"></div>
  <?php endif; ?>
  <?php if ($meta): ?>
    <dl style="margin:2.5rem 0 0">
    <?php foreach ($meta as [$label, $value]): ?>
      <div style="display:flex;gap:1.5rem;border-top:1px solid var(--border);padding:0.75rem 0;flex-wrap:wrap">
        <dt class="muted" style="width:7rem;flex-shrink:0;font-size:0.875rem"><?= esc($label) ?></dt>
        <dd style="margin:0;font-size:15px"><?= esc($value) ?></dd>
      </div>
    <?php endforeach; ?>
      <div style="border-top:1px solid var(--border)"></div>
    </dl>
  <?php endif; ?>
  <?php if ($hl): ?>
    <h2 class="mono muted" style="margin-top:2.5rem;font-weight:400;letter-spacing:0.1em"><?= esc(lang('Site.highlights')) ?></h2>
    <ul class="hl">
      <?php foreach ($hl as $h): ?><li><?= esc($h) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php $desc = $row['description']; ?>
  <?php if ($desc): ?>
    <div class="prose-custom" style="margin-top:2rem;max-width:42rem">
      <?php foreach (preg_split('/\R\s*\R/', $desc) as $para): ?>
        <p><?= esc(trim($para)) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</article>
<?= $this->endSection() ?>
