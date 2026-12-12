<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>New Project<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12"><h3>New Project</h3></div>
    <div class="col-12 bg-light rounded p-4">
        <?= form_open(base_url('account/cms/projects/new-project'), 'method="post" class="row g-3" novalidate') ?>
        <div class="col-md-6"><label class="form-label">Title *</label><input type="text" class="form-control" name="title" value="<?= set_value('title') ?>" required></div>
        <div class="col-md-6"><label class="form-label">Slug *</label><input type="text" class="form-control" name="slug" value="<?= set_value('slug') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Year</label><input type="number" class="form-control" name="year" value="<?= set_value('year') ?>"></div>
        <div class="col-md-3"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= set_value('sort_order', '0') ?>"></div>
        <div class="col-md-6"><label class="form-label">Summary</label><textarea class="form-control" rows="2" name="summary"><?= set_value('summary') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Description</label><textarea class="form-control" rows="4" name="description"><?= set_value('description') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Highlights (EN, one per line)</label><textarea class="form-control" rows="3" name="highlights"><?= set_value('highlights') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Highlights (ID, one per line)</label><textarea class="form-control" rows="3" name="highlights_id"><?= set_value('highlights_id') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Cover image URL</label><input type="text" class="form-control" name="cover_image" value="<?= set_value('cover_image') ?>"></div>
        <div class="col-md-6"><label class="form-label">Tech stack (comma separated)</label><input type="text" class="form-control" name="tech_stack" value="<?= set_value('tech_stack') ?>" placeholder="Next.js, TypeScript, PostgreSQL"></div>
        <div class="col-md-3"><label class="form-label">Role</label><input type="text" class="form-control" name="role" value="<?= set_value('role') ?>"></div>
        <div class="col-md-3"><label class="form-label">Demo URL</label><input type="text" class="form-control" name="project_url" value="<?= set_value('project_url') ?>"></div>
        <div class="col-md-3"><label class="form-label">GitHub URL</label><input type="text" class="form-control" name="github_url" value="<?= set_value('github_url') ?>"></div>
        <div class="col-md-3"><label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="published">published</option>
                <option value="draft">draft</option>
            </select>
        </div>
        <div class="col-md-9 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="is_featured" value="1" id="feat"><label class="form-check-label" for="feat">Featured on homepage</label></div></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Save</button>
        <a href="<?= base_url('account/cms/projects') ?>" class="btn btn-secondary">Cancel</a></div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
