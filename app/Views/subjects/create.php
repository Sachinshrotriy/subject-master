<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold text-dark mb-0">New Subject</h1>
            <a href="<?= site_url('subjects') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>

        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary-subtle bg-opacity-10 py-3 border-0">
                <div class="d-flex align-items-center text-primary">
                    <i class="bi bi-plus-circle-fill me-2 fs-5"></i>
                    <h5 class="mb-0 fw-bold">Subject Details</h5>
                </div>
            </div>
            <div class="card-body p-4 p-md-5">
                <form action="<?= site_url('subjects/create') ?>" method="post">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="subject_code" class="form-control bg-light-subtle" id="fCode"
                                    placeholder="Code" required>
                                <label for="fCode">Subject Code <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="subject_name" class="form-control bg-light-subtle" id="fName"
                                    placeholder="Name" required>
                                <label for="fName">Subject Name <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" name="credit_hours" class="form-control bg-light-subtle"
                                    id="fCredit" placeholder="Credits">
                                <label for="fCredit">Credit/Hours</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="department" class="form-control bg-light-subtle" id="fDept"
                                    placeholder="Dept">
                                <label for="fDept">Department</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="programme" class="form-control bg-light-subtle" id="fProg"
                                    placeholder="Prog">
                                <label for="fProg">Programme</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 d-flex justify-content-end gap-2">
                        <a href="<?= site_url('subjects') ?>" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="bi bi-check-lg me-2"></i>Create Subject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>