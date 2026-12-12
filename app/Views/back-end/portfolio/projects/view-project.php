<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Project<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3><?= esc($row['title']) ?></h3>
        <div>
            <a href="<?= base_url('account/cms/projects/edit-project/' . $row['project_id']) ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?= base_url('account/cms/projects') ?>" class="btn btn-sm btn-secondary">Back</a>
        </div>
    </div>
    <div class="col-12 mt-3 bg-light rounded p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Slug</dt><dd class="col-sm-9"><code><?= esc($row['slug']) ?></code></dd>
            <dt class="col-sm-3">Summary</dt><dd class="col-sm-9"><?= esc($row['summary'] ?? '-') ?></dd>
            <dt class="col-sm-3">Year / Role</dt><dd class="col-sm-9"><?= esc($row['year'] ?? '-') ?> · <?= esc($row['role'] ?? '-') ?></dd>
            <dt class="col-sm-3">Tech stack</dt><dd class="col-sm-9"><?= esc($row['tech_stack'] ?? '-') ?></dd>
            <dt class="col-sm-3">Links</dt><dd class="col-sm-9"><?= esc($row['project_url'] ?? '-') ?> · <?= esc($row['github_url'] ?? '-') ?></dd>
            <dt class="col-sm-3">Featured / Status</dt><dd class="col-sm-9"><?= !empty($row['is_featured']) ? 'yes' : 'no' ?> · <?= esc($row['status'] ?? '') ?></dd>
        </dl>
    </div>
</div>
<?= $this->endSection() ?>
