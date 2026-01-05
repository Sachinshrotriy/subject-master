<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="mb-0">Add New Subject</h4>
            </div>
            <div class="card-body">
                <form action="<?= site_url('subjects/create') ?>" method="post">
                    <div class="mb-3">
                        <label>Subject Code</label>
                        <input type="text" name="subject_code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Subject Name</label>
                        <input type="text" name="subject_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Credit/Hours</label>
                        <input type="number" name="credit_hours" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Department</label>
                        <input type="text" name="department" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Programme</label>
                        <input type="text" name="programme" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Subject</button>
                    <a href="<?= site_url('subjects') ?>" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>