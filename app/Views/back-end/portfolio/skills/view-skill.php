<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Skill<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3><?= esc($row['name']) ?></h3>
        <div>
            <a href="<?= base_url('account/cms/skills/edit-skill/' . $row['skill_id']) ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?= base_url('account/cms/skills') ?>" class="btn btn-sm btn-secondary">Back</a>
        </div>
    </div>
    <div class="col-12 col-lg-8 mt-3 bg-light rounded p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Slug</dt><dd class="col-sm-9"><code><?= esc($row['slug']) ?></code></dd>
            <dt class="col-sm-3">Category</dt><dd class="col-sm-9"><?= esc($row['category']) ?></dd>
            <dt class="col-sm-3">Level</dt><dd class="col-sm-9"><?= esc($row['level']) ?></dd>
            <dt class="col-sm-3">Icon</dt><dd class="col-sm-9"><?= esc($row['icon'] ?? '-') ?></dd>
            <dt class="col-sm-3">Color</dt><dd class="col-sm-9"><?= esc($row['color'] ?? '-') ?></dd>
            <dt class="col-sm-3">Order</dt><dd class="col-sm-9"><?= esc($row['sort_order'] ?? 0) ?></dd>
        </dl>
    </div>
</div>
<?= $this->endSection() ?>
