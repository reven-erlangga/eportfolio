<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>New Skill<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12"><h3>New Skill</h3></div>
    <div class="col-12 col-lg-8 bg-light rounded p-4">
        <?php $validation = \Config\Services::validation(); ?>
        <?= form_open(base_url('account/cms/skills/new-skill'), 'method="post" class="row g-3" novalidate') ?>
        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" class="form-control" name="name" value="<?= set_value('name') ?>" required></div>
        <div class="col-md-6"><label class="form-label">Slug *</label><input type="text" class="form-control" name="slug" value="<?= set_value('slug') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= set_value('sort_order', '0') ?>"></div>
        <div class="col-md-6"><label class="form-label">Category *</label>
            <select class="form-select" name="category" required>
                <?php foreach (['language','frontend','backend','database','devops','tools'] as $c): ?>
                <option value="<?= $c ?>" <?= set_select('category', $c) ?>><?= ucfirst($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Level *</label>
            <select class="form-select" name="level" required>
                <?php foreach (['beginner','intermediate','advanced','expert'] as $l): ?>
                <option value="<?= $l ?>" <?= set_select('level', $l) ?>><?= ucfirst($l) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Icon (lucide name)</label><input type="text" class="form-control" name="icon" value="<?= set_value('icon') ?>"></div>
        <div class="col-md-6"><label class="form-label">Color (hex)</label><input type="text" class="form-control" name="color" value="<?= set_value('color') ?>" placeholder="#3178C6"></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save</button>
        <a href="<?= base_url('account/cms/skills') ?>" class="btn btn-secondary">Cancel</a></div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
