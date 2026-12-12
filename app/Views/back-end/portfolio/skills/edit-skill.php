<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Edit Skill<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12"><h3>Edit Skill</h3></div>
    <div class="col-12 col-lg-8 bg-light rounded p-4">
        <?= form_open(base_url('account/cms/skills/edit-skill'), 'method="post" class="row g-3" novalidate') ?>
        <input type="hidden" name="skill_id" value="<?= esc($row['skill_id']) ?>">
        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" class="form-control" name="name" value="<?= esc($row['name']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Slug *</label><input type="text" class="form-control" name="slug" value="<?= esc($row['slug']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= esc($row['sort_order'] ?? 0) ?>"></div>
        <div class="col-md-6"><label class="form-label">Category *</label>
            <select class="form-select" name="category" required>
                <?php foreach (['language','frontend','backend','database','devops','tools'] as $c): ?>
                <option value="<?= $c ?>" <?= ($row['category'] ?? '') === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Level *</label>
            <select class="form-select" name="level" required>
                <?php foreach (['beginner','intermediate','advanced','expert'] as $l): ?>
                <option value="<?= $l ?>" <?= ($row['level'] ?? '') === $l ? 'selected' : '' ?>><?= ucfirst($l) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Icon (lucide name)</label><input type="text" class="form-control" name="icon" value="<?= esc($row['icon'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Color (hex)</label><input type="text" class="form-control" name="color" value="<?= esc($row['color'] ?? '') ?>"></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save</button>
        <a href="<?= base_url('account/cms/skills') ?>" class="btn btn-secondary">Cancel</a></div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
