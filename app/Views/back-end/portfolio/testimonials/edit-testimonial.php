<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Edit Testimonial<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12"><h3>Edit Testimonial</h3></div>
    <div class="col-12 col-lg-8 bg-light rounded p-4">
        <?= form_open(base_url('account/cms/testimonials/edit-testimonial'), 'method="post" class="row g-3" novalidate') ?>
        <input type="hidden" name="testimonial_id" value="<?= esc($row['testimonial_id']) ?>">
        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" class="form-control" name="name" value="<?= esc($row['name']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Company</label><input type="text" class="form-control" name="company" value="<?= esc($row['company'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Role</label><input type="text" class="form-control" name="role" value="<?= esc($row['role'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Message *</label><textarea class="form-control" rows="3" name="message" required><?= esc($row['message']) ?></textarea></div>
        <div class="col-md-4"><label class="form-label">Avatar URL</label><input type="text" class="form-control" name="avatar" value="<?= esc($row['avatar'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Rating (1-5)</label><input type="number" min="1" max="5" class="form-control" name="rating" value="<?= esc($row['rating'] ?? 5) ?>"></div>
        <div class="col-md-4 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="is_featured" value="1" id="feat" <?= !empty($row['is_featured']) ? 'checked' : '' ?>><label class="form-check-label" for="feat">Featured</label></div></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save</button>
        <a href="<?= base_url('account/cms/testimonials') ?>" class="btn btn-secondary">Cancel</a></div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
