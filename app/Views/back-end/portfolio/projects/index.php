<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Projects<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3>Projects</h3>
        <a href="<?= base_url('account/cms/projects/new-project') ?>" class="btn btn-primary btn-sm">+ New Project</a>
    </div>
    <div class="col-12 mt-3">
        <div class="table-responsive bg-light rounded p-3">
            <table class="table table-hover mb-0">
                <thead><tr><th>Title</th><th>Slug</th><th>Year</th><th>Featured</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach (($rows ?? []) as $r): ?>
                    <tr>
                        <td><?= esc($r['title']) ?></td>
                        <td><code><?= esc($r['slug']) ?></code></td>
                        <td><?= esc($r['year'] ?? '-') ?></td>
                        <td><?= !empty($r['is_featured']) ? '★' : '' ?></td>
                        <td><?= esc($r['status'] ?? '') ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= base_url('account/cms/projects/view-project/' . $r['project_id']) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="<?= base_url('account/cms/projects/edit-project/' . $r['project_id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="<?= base_url('account/cms/projects/delete-project/' . $r['project_id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this project?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="6" class="text-muted">No projects yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
