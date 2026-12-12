<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Testimonial<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3><?= esc($row['name']) ?></h3>
        <div>
            <a href="<?= base_url('account/cms/testimonials/edit-testimonial/' . $row['testimonial_id']) ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?= base_url('account/cms/testimonials') ?>" class="btn btn-sm btn-secondary">Back</a>
        </div>
    </div>
    <div class="col-12 col-lg-8 mt-3 bg-light rounded p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Role / Company</dt><dd class="col-sm-9"><?= esc($row['role'] ?? '-') ?> · <?= esc($row['company'] ?? '-') ?></dd>
            <dt class="col-sm-3">Message</dt><dd class="col-sm-9"><?= esc($row['message']) ?></dd>
            <dt class="col-sm-3">Rating / Featured</dt><dd class="col-sm-9"><?= esc($row['rating'] ?? '') ?> · <?= !empty($row['is_featured']) ? 'yes' : 'no' ?></dd>
        </dl>
    </div>
</div>
<?= $this->endSection() ?>
