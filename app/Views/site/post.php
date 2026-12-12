<?= $this->extend('site/layout') ?>
<?= $this->section('content') ?>
<article class="container pt-page" style="max-width:48rem">
  <p><a href="/blog" class="muted" style="font-size:0.875rem;text-decoration:none">← <?= esc(lang('Site.back_posts')) ?></a></p>
  <h1 class="h-detail" style="max-width:48rem"><?= esc($row['title']) ?></h1>
  <?php if (!empty($row['created_at'])): ?>
    <p class="muted" style="margin-top:0.75rem;font-size:0.875rem"><?= esc(substr($row['created_at'], 0, 10)) ?></p>
  <?php endif; ?>
  <?php if (!empty($row['featured_image'])): ?>
    <div class="cover"><img src="<?= esc($row['featured_image']) ?>" alt="<?= esc($row['title']) ?>"></div>
  <?php endif; ?>
  <?php if (!empty($row['excerpt'])): ?>
    <p class="muted" style="font-size:17px;margin-top:2rem"><?= esc($row['excerpt']) ?></p>
  <?php endif; ?>
  <?php if (!empty($row['content'])): ?>
    <div class="prose-custom" style="margin-top:1.5rem">
      <?php foreach (preg_split('/\R\s*\R/', strip_tags($row['content'], '<p><br><strong><em><a><ul><ol><li>')) as $para): ?>
        <div><?= $para ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if (!empty($related)): ?>
    <section style="margin-top:4rem;border-top:1px solid var(--border);padding-top:2rem">
      <h2 class="mono muted" style="font-weight:400;letter-spacing:0.1em;margin-bottom:0.5rem"><?= esc(lang('Site.related')) ?></h2>
      <div>
      <?php foreach ($related as $r): ?>
        <a href="/blog/<?= esc($r['slug']) ?>" style="display:block;border-bottom:1px solid var(--border);padding:0.75rem 0;font-size:15px;font-weight:500;text-decoration:none"><?= esc($r['title']) ?></a>
      <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</article>
<?= $this->endSection() ?>
