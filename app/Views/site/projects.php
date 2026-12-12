<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<div class="container narrow pt-page">
  <p class="mono muted"><?= esc(str_pad((string)count($rows), 2, '0', STR_PAD_LEFT)) ?></p>
  <h1 class="h-page"><?= esc(lang('Site.projects_title')) ?></h1>
  <p class="muted" style="margin-top:0.5rem"><?= esc(lang('Site.projects_subtitle')) ?></p>
  <?php if (empty($rows)): ?>
    <p class="muted" style="margin-top:2.5rem"><?= esc(lang('Site.empty_projects')) ?></p>
  <?php else: ?>
    <div style="margin-top:2.5rem">
    <?php foreach ($rows as $p): $stack = array_slice(array_filter(array_map('trim', explode(',', $p['tech_stack'] ?? ''))), 0, 5); ?>
      <div class="rowline"><a class="rowlink" href="/projects/<?= esc($p['slug']) ?>">
        <span class="rowyear mono muted"><?= esc($p['year'] ?? '——') ?></span>
        <span class="rowbody">
          <span class="rowtitle"><?= esc($p['title']) ?></span>
          <span class="rowsub"><?= esc($p['summary']) ?></span>
          <?php if ($stack): ?><span class="rowtags"><?= esc(implode(' · ', $stack)) ?></span><?php endif; ?>
        </span>
        <span class="rowarrow">↗</span>
      </a></div>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
