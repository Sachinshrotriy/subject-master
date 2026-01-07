<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row mb-5 align-items-center">
    <div class="col-md-8">
        <h1 class="display-5 fw-bold text-primary-gradient mb-1">Subject Management</h1>
        <p class="text-muted lead">Manage your academic subjects and their configurations.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="<?= site_url('subjects/new') ?>" class="btn btn-primary btn-lg shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>New Subject
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase text-secondary text-xs font-weight-bolder opacity-7">ID</th>
                        <th class="py-3 text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Code</th>
                        <th class="py-3 text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Subject Name</th>
                        <th class="py-3 text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Department</th>
                        <th class="pe-4 py-3 text-end text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($subjects)): ?>
                        <?php foreach($subjects as $s): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-light text-secondary border rounded-pill">#<?= $s['id'] ?></span>
                            </td>
                            <td class="fw-bold text-dark"><?= $s['subject_code'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar rounded-circle bg-primary-subtle text-primary me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-book"></i>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><?= $s['subject_name'] ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3">
                                    <?= $s['department'] ?: 'General' ?>
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="<?= site_url('subjects/edit/'.$s['id']) ?>" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="tooltip" title="Configure">
                                    <i class="bi bi-sliders"></i> Configure
                                </a>
                                <a href="<?= site_url('subjects/delete/'.$s['id']) ?>" onclick="return confirm('Are you sure you want to delete this subject?')" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Thinking empty... Add a subject to get started.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
