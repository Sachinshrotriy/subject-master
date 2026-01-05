<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Subjects</h1>
    <a href="<?= site_url('subjects/new') ?>" class="btn btn-primary">Add New Subject</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sub Code</th>
                    <th>Sub Name</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($subjects)): ?>
                    <?php foreach($subjects as $s): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><?= $s['subject_code'] ?></td>
                        <td><?= $s['subject_name'] ?></td>
                        <td><?= $s['department'] ?></td>
                        <td>
                            <a href="<?= site_url('subjects/edit/'.$s['id']) ?>" class="btn btn-sm btn-info text-white">Configure</a>
                            <a href="<?= site_url('subjects/delete/'.$s['id']) ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">No subjects found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
