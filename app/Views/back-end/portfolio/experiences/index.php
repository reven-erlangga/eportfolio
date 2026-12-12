<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Experiences<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3>Experiences</h3>
        <a href="<?= base_url('account/cms/experiences/new-experience') ?>" class="btn btn-primary btn-sm">+ New Experience</a>
    </div>
    <div class="col-12 mt-3">
        <div class="table-responsive bg-light rounded p-3">
            <table class="table table-hover mb-0">
                <thead><tr><th>Role</th><th>Company</th><th>Period</th><th></th></tr></thead>
                <tbody>
                <?php foreach (($rows ?? []) as $r): ?>
                    <tr>
                        <td><?= esc($r['role']) ?></td>
                        <td><?= esc($r['company']) ?></td>
                        <td><?= esc($r['start_date'] ?? '') ?> — <?= !empty($r['is_current']) ? 'now' : esc($r['end_date'] ?? '') ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= base_url('account/cms/experiences/view-experience/' . $r['experience_id']) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="<?= base_url('account/cms/experiences/edit-experience/' . $r['experience_id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="<?= base_url('account/cms/experiences/delete-experience/' . $r['experience_id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="4" class="text-muted">No experiences yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
