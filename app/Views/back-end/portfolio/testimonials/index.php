<?= $this->extend('back-end/layout/_layout') ?>
<?= $this->section('title') ?>Testimonials<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3>Testimonials</h3>
        <a href="<?= base_url('account/cms/testimonials/new-testimonial') ?>" class="btn btn-primary btn-sm">+ New Testimonial</a>
    </div>
    <div class="col-12 mt-3">
        <div class="table-responsive bg-light rounded p-3">
            <table class="table table-hover mb-0">
                <thead><tr><th>Name</th><th>Company</th><th>Rating</th><th>Featured</th><th></th></tr></thead>
                <tbody>
                <?php foreach (($rows ?? []) as $r): ?>
                    <tr>
                        <td><?= esc($r['name']) ?></td>
                        <td><?= esc($r['company'] ?? '-') ?></td>
                        <td><?= esc($r['rating'] ?? '') ?></td>
                        <td><?= !empty($r['is_featured']) ? '★' : '' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= base_url('account/cms/testimonials/view-testimonial/' . $r['testimonial_id']) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="<?= base_url('account/cms/testimonials/edit-testimonial/' . $r['testimonial_id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="<?= base_url('account/cms/testimonials/delete-testimonial/' . $r['testimonial_id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="5" class="text-muted">No testimonials yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
