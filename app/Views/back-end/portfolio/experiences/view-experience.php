<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Experience<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3><?= esc($row['role']) ?> @ <?= esc($row['company']) ?></h3>
        <div>
            <a href="<?= base_url('account/cms/experiences/edit-experience/' . $row['experience_id']) ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?= base_url('account/cms/experiences') ?>" class="btn btn-sm btn-secondary">Back</a>
        </div>
    </div>
    <div class="col-12 col-lg-8 mt-3 bg-light rounded p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Type / Location</dt><dd class="col-sm-9"><?= esc($row['type']) ?> · <?= esc($row['location'] ?? '-') ?></dd>
            <dt class="col-sm-3">Period</dt><dd class="col-sm-9"><?= esc($row['start_date'] ?? '-') ?> — <?= !empty($row['is_current']) ? 'now' : esc($row['end_date'] ?? '-') ?></dd>
            <dt class="col-sm-3">Description</dt><dd class="col-sm-9"><?= esc($row['description'] ?? '-') ?></dd>
            <dt class="col-sm-3">Tech stack</dt><dd class="col-sm-9"><?= esc($row['tech_stack'] ?? '-') ?></dd>
        </dl>
    </div>
</div>
<?= $this->endSection() ?>
