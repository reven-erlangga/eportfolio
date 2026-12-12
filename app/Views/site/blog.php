<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<div class="container narrow pt-page">
  <h1 class="h-page"><?= esc(lang('Site.blog_title')) ?></h1>
  <p class="muted" style="margin-top:0.5rem"><?= esc(lang('Site.blog_subtitle')) ?></p>
  <?php if (empty($rows)): ?>
    <p class="muted" style="margin-top:2.5rem"><?= esc(lang('Site.empty_posts')) ?></p>
  <?php else: ?>
    <div style="margin-top:2.5rem">
    <?php foreach ($rows as $post): ?>
      <div class="rowline"><a class="rowlink" href="/blog/<?= esc($post['slug']) ?>">
        <?php if (!empty($post['created_at'])): ?>
          <span class="rowyear mono muted" style="width:6rem"><?= esc(substr($post['created_at'], 0, 7)) ?></span>
        <?php endif; ?>
        <span class="rowbody"><span class="rowtitle" style="font-size:15px;font-weight:500"><?= esc($post['title']) ?></span></span>
        <span class="rowarrow">↗</span>
      </a></div>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
