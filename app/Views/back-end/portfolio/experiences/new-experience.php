<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>New Experience<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12"><h3>New Experience</h3></div>
    <div class="col-12 col-lg-9 bg-light rounded p-4">
        <?= form_open(base_url('account/cms/experiences/new-experience'), 'method="post" class="row g-3" novalidate') ?>
        <div class="col-md-6"><label class="form-label">Company *</label><input type="text" class="form-control" name="company" value="<?= set_value('company') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Type *</label>
            <select class="form-select" name="type" required>
                <?php foreach (['fulltime','freelance','contract','internship'] as $t): ?>
                <option value="<?= $t ?>" <?= set_select('type', $t) ?>><?= ucfirst($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= set_value('sort_order', '0') ?>"></div>
        <div class="col-md-6"><label class="form-label">Role *</label><input type="text" class="form-control" name="role" value="<?= set_value('role') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Location</label><input type="text" class="form-control" name="location" value="<?= set_value('location') ?>"></div>
        <div class="col-md-4"><label class="form-label">Start date</label><input type="date" class="form-control" name="start_date" value="<?= set_value('start_date') ?>"></div>
        <div class="col-md-4"><label class="form-label">End date</label><input type="date" class="form-control" name="end_date" value="<?= set_value('end_date') ?>"></div>
        <div class="col-md-6"><label class="form-label">Description</label><textarea class="form-control" rows="3" name="description"><?= set_value('description') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Tech stack (comma separated)</label><input type="text" class="form-control" name="tech_stack" value="<?= set_value('tech_stack') ?>"></div>
        <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="is_current" value="1" id="cur"><label class="form-check-label" for="cur">Current position</label></div></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save</button>
        <a href="<?= base_url('account/cms/experiences') ?>" class="btn btn-secondary">Cancel</a></div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
