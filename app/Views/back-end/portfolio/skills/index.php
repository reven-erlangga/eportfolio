<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Skills<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3>Skills</h3>
        <a href="<?= base_url('account/cms/skills/new-skill') ?>" class="btn btn-primary btn-sm">+ New Skill</a>
    </div>
    <div class="col-12 mt-3">
        <div class="table-responsive bg-light rounded p-3">
            <table class="table table-hover mb-0">
                <thead><tr><th>Name</th><th>Category</th><th>Level</th><th>Order</th><th></th></tr></thead>
                <tbody>
                <?php foreach (($skills ?? []) as $s): ?>
                    <tr>
                        <td><?= esc($s['name']) ?></td>
                        <td><?= esc($s['category']) ?></td>
                        <td><?= esc($s['level']) ?></td>
                        <td><?= esc($s['sort_order']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= base_url('account/cms/skills/view-skill/' . $s['skill_id']) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="<?= base_url('account/cms/skills/edit-skill/' . $s['skill_id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="<?= base_url('account/cms/skills/delete-skill/' . $s['skill_id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this skill?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($skills)): ?>
                    <tr><td colspan="5" class="text-muted">No skills yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
