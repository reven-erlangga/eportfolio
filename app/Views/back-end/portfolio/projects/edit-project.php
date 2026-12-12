<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Edit Project<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12"><h3>Edit Project</h3></div>
    <div class="col-12 bg-light rounded p-4">
        <?= form_open(base_url('account/cms/projects/edit-project'), 'method="post" class="row g-3" novalidate') ?>
        <input type="hidden" name="project_id" value="<?= esc($row['project_id']) ?>">
        <div class="col-md-6"><label class="form-label">Title *</label><input type="text" class="form-control" name="title" value="<?= esc($row['title']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Slug *</label><input type="text" class="form-control" name="slug" value="<?= esc($row['slug']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Year</label><input type="number" class="form-control" name="year" value="<?= esc($row['year'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= esc($row['sort_order'] ?? 0) ?>"></div>
        <div class="col-md-6"><label class="form-label">Summary</label><textarea class="form-control" rows="2" name="summary"><?= esc($row['summary'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Description</label><textarea class="form-control" rows="4" name="description"><?= esc($row['description'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Highlights (EN, one per line)</label><textarea class="form-control" rows="3" name="highlights"><?= esc($row['highlights'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Highlights (ID, one per line)</label><textarea class="form-control" rows="3" name="highlights_id"><?= esc($row['highlights_id'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Cover image URL</label><input type="text" class="form-control" name="cover_image" value="<?= esc($row['cover_image'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Tech stack (comma separated)</label><input type="text" class="form-control" name="tech_stack" value="<?= esc($row['tech_stack'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Role</label><input type="text" class="form-control" name="role" value="<?= esc($row['role'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Demo URL</label><input type="text" class="form-control" name="project_url" value="<?= esc($row['project_url'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">GitHub URL</label><input type="text" class="form-control" name="github_url" value="<?= esc($row['github_url'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="published" <?= ($row['status'] ?? '') === 'published' ? 'selected' : '' ?>>published</option>
                <option value="draft" <?= ($row['status'] ?? '') === 'draft' ? 'selected' : '' ?>>draft</option>
            </select>
        </div>
        <div class="col-md-9 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="is_featured" value="1" id="feat" <?= !empty($row['is_featured']) ? 'checked' : '' ?>><label class="form-check-label" for="feat">Featured on homepage</label></div></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save</button>
        <a href="<?= base_url('account/cms/projects') ?>" class="btn btn-secondary">Cancel</a></div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
