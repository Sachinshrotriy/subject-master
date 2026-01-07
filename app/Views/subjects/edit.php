<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Configure Content</h1>
        <p class="text-muted mb-0">
            <span
                class="badge bg-primary-subtle text-primary border border-primary-subtle me-2"><?= $subject['subject_code'] ?></span>
            <?= $subject['subject_name'] ?>
        </p>
    </div>
    <a href="<?= site_url('subjects') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<?php if (session()->getFlashdata('message')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 border-start border-success border-4"
        role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white pt-3 pb-0 border-bottom-0">
        <ul class="nav nav-tabs card-header-tabs" id="configTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic"
                    type="button" role="tab">
                    <i class="bi bi-info-circle me-2"></i>Basic Info
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="methods-tab" data-bs-toggle="tab" data-bs-target="#methods" type="button"
                    role="tab">
                    <i class="bi bi-collection me-2"></i>Teaching Methods
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="assessments-tab" data-bs-toggle="tab" data-bs-target="#assessments"
                    type="button" role="tab">
                    <i class="bi bi-graph-up me-2"></i>Assessments
                </button>
            </li>
        </ul>
    </div>
    <div class="card-body p-4">
        <div class="tab-content" id="configTabsContent">
            <!-- Basic Info Tab -->
            <div class="tab-pane fade show active" id="basic" role="tabpanel">
                <form action="<?= site_url('subjects/update/' . $subject['id']) ?>" method="post">
                    <h5 class="card-title mb-4">General Configuration</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="subject_code" class="form-control" id="fSubjectCode"
                                    value="<?= $subject['subject_code'] ?>" required>
                                <label for="fSubjectCode">Subject Code</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="subject_name" class="form-control" id="fSubjectName"
                                    value="<?= $subject['subject_name'] ?>" required>
                                <label for="fSubjectName">Subject Name</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" name="credit_hours" class="form-control" id="fCredit"
                                    value="<?= $subject['credit_hours'] ?>">
                                <label for="fCredit">Credit/Hours</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="department" class="form-control" id="fDept"
                                    value="<?= $subject['department'] ?>">
                                <label for="fDept">Department</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="programme" class="form-control" id="fProg"
                                    value="<?= $subject['programme'] ?>">
                                <label for="fProg">Programme</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update Basic
                            Info</button>
                    </div>
                </form>
            </div>

            <!-- Teaching Methods Tab -->
            <div class="tab-pane fade" id="methods" role="tabpanel">
                <form action="<?= site_url('subjects/save_methods/' . $subject['id']) ?>" method="post">
                    <div class="alert alert-light border border-info-subtle text-info mb-4" role="alert">
                        <i class="bi bi-info-circle me-2"></i> Select the teaching methods applicable to this subject
                        and configure their constraints.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 50px;">Select</th>
                                    <th>Method Name</th>
                                    <th>Type</th>
                                    <th style="width: 150px;">Min Marks</th>
                                    <th style="width: 150px;">Max Marks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_methods as $m):
                                    $isSelected = isset($mapped_methods[$m['id']]);
                                    $current = $isSelected ? $mapped_methods[$m['id']] : [];
                                    ?>
                                    <tr class="<?= $isSelected ? 'table-active' : '' ?>">
                                        <td class="ps-3">
                                            <div class="form-check">
                                                <input class="form-check-input method-check" type="checkbox"
                                                    name="methods[<?= $m['id'] ?>][selected]" value="1" <?= $isSelected ? 'checked' : '' ?> data-target="row-<?= $m['id'] ?>">
                                            </div>
                                        </td>
                                        <td class="fw-medium">
                                            <?= $m['name'] ?>
                                        </td>
                                        <td>
                                            <select name="methods[<?= $m['id'] ?>][type]" class="form-select status-control"
                                                id="type-<?= $m['id'] ?>" <?= !$isSelected ? 'disabled' : '' ?>>
                                                <option value="Theory" <?= ($isSelected && $current['type'] == 'Theory') ? 'selected' : '' ?>>Theory</option>
                                                <option value="Practical" <?= ($isSelected && $current['type'] == 'Practical') ? 'selected' : '' ?>>Practical</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="methods[<?= $m['id'] ?>][min_marks]"
                                                class="form-control status-control" id="min-<?= $m['id'] ?>"
                                                value="<?= $isSelected ? $current['min_marks'] : '0' ?>" <?= !$isSelected ? 'disabled' : '' ?>>
                                        </td>
                                        <td>
                                            <input type="number" name="methods[<?= $m['id'] ?>][max_marks]"
                                                class="form-control status-control" id="max-<?= $m['id'] ?>"
                                                value="<?= $isSelected ? $current['max_marks'] : '100' ?>" <?= !$isSelected ? 'disabled' : '' ?>>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Save Methods
                            Config</button>
                    </div>
                </form>
            </div>

            <!-- Assessments Tab -->
            <div class="tab-pane fade" id="assessments" role="tabpanel">
                <form action="<?= site_url('subjects/save_assessments/' . $subject['id']) ?>" method="post">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Assessments Structure</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-assessment-btn">
                            <i class="bi bi-plus-lg me-1"></i> Add Assessment
                        </button>
                    </div>

                    <div id="assessments-container">
                        <?php if (empty($assessments)): ?>
                            <div class="text-center py-5 text-muted bg-light rounded mb-3" id="no-assessments-msg">
                                <i class="bi bi-layers display-4 mb-3 d-block"></i>
                                <p>No assessments configured yet.</p>
                            </div>
                        <?php endif; ?>

                        <?php foreach ($assessments as $idx => $assessment): ?>
                            <div class="card mb-4 border assessment-item shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold text-dark"><i class="bi bi-clipboard-check me-2"></i>Assessment
                                        #<?= $idx + 1 ?></span>
                                    <button type="button" class="btn btn-close btn-sm remove-assessment text-danger"
                                        aria-label="Remove"></button>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-4">
                                            <label class="form-label small text-muted text-uppercase fw-bold">Type</label>
                                            <select name="assessments[<?= $idx ?>][type]"
                                                class="form-select assessment-type">
                                                <option value="Internal" <?= $assessment['assessment_type'] == 'Internal' ? 'selected' : '' ?>>Internal</option>
                                                <option value="External" <?= $assessment['assessment_type'] == 'External' ? 'selected' : '' ?>>External</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small text-muted text-uppercase fw-bold">Min
                                                Marks</label>
                                            <input type="number" name="assessments[<?= $idx ?>][min_marks]"
                                                class="form-control" value="<?= $assessment['min_marks'] ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small text-muted text-uppercase fw-bold">Max
                                                Marks</label>
                                            <input type="number" name="assessments[<?= $idx ?>][max_marks]"
                                                class="form-control" value="<?= $assessment['max_marks'] ?>">
                                        </div>
                                    </div>

                                    <div
                                        class="subcomponents-section <?= $assessment['assessment_type'] == 'External' ? 'd-none' : '' ?> bg-light p-3 rounded border">
                                        <h6 class="text-muted text-xs text-uppercase fw-bold mb-3">Subcomponents</h6>
                                        <div class="subcomponents-list">
                                            <?php if (isset($assessment['subcomponents'])): ?>
                                                <?php foreach ($assessment['subcomponents'] as $subIdx => $sub): ?>
                                                    <div class="row align-items-center g-2 mb-2 sub-item">
                                                        <div class="col-md-5">
                                                            <div class="input-group input-group-sm">
                                                                <span class="input-group-text bg-white"><i
                                                                        class="bi bi-tag"></i></span>
                                                                <input type="text"
                                                                    name="assessments[<?= $idx ?>][subcomponents][<?= $subIdx ?>][name]"
                                                                    class="form-control" placeholder="Name (e.g. Attendance)"
                                                                    value="<?= $sub['subcomponent_name'] ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="number"
                                                                name="assessments[<?= $idx ?>][subcomponents][<?= $subIdx ?>][min_marks]"
                                                                class="form-control form-control-sm" placeholder="Min"
                                                                value="<?= $sub['min_marks'] ?>">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="number"
                                                                name="assessments[<?= $idx ?>][subcomponents][<?= $subIdx ?>][max_marks]"
                                                                class="form-control form-control-sm" placeholder="Max"
                                                                value="<?= $sub['max_marks'] ?>">
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-danger remove-sub rounded-circle"
                                                                data-bs-toggle="tooltip" title="Remove"><i
                                                                    class="bi bi-x"></i></button>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button"
                                            class="btn btn-sm btn-link text-decoration-none add-subcomponent mt-1 font-monospace"
                                            data-idx="<?= $idx ?>">
                                            <i class="bi bi-plus-circle me-1"></i> Add Subcomponent
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Save
                            Assessments</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Tab 2: Method Checkboxes
    document.querySelectorAll('.method-check').forEach(chk => {
        chk.addEventListener('change', function () {
            let rowId = this.getAttribute('data-target').replace('row-', '');
            let controls = document.querySelectorAll(`#type-${rowId}, #min-${rowId}, #max-${rowId}`);
            let row = this.closest('tr');

            controls.forEach(c => c.disabled = !this.checked);

            if (this.checked) {
                row.classList.add('table-active');
            } else {
                row.classList.remove('table-active');
            }
        });
    });

    // Tab 3: Dynamic Assessments
    let assessmentCount = <?= count($assessments) + 1 ?>;

    document.getElementById('add-assessment-btn').addEventListener('click', function () {
        let noAssessmentsMsg = document.getElementById('no-assessments-msg');
        if (noAssessmentsMsg) noAssessmentsMsg.remove();

        let idx = assessmentCount++;
        let html = `
            <div class="card mb-4 border assessment-item shadow-sm animate-fade-in">
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold text-dark"><i class="bi bi-clipboard-check me-2"></i>New Assessment</span>
                    <button type="button" class="btn btn-close btn-sm remove-assessment text-danger" aria-label="Remove"></button>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small text-muted text-uppercase fw-bold">Type</label>
                            <select name="assessments[new_${idx}][type]" class="form-select assessment-type">
                                <option value="Internal">Internal</option>
                                <option value="External">External</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted text-uppercase fw-bold">Min Marks</label>
                            <input type="number" name="assessments[new_${idx}][min_marks]" class="form-control" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted text-uppercase fw-bold">Max Marks</label>
                            <input type="number" name="assessments[new_${idx}][max_marks]" class="form-control" value="100">
                        </div>
                    </div>
                    
                    <div class="subcomponents-section bg-light p-3 rounded border">
                        <h6 class="text-muted text-xs text-uppercase fw-bold mb-3">Subcomponents</h6>
                        <div class="subcomponents-list"></div>
                        <button type="button" class="btn btn-sm btn-link text-decoration-none add-subcomponent mt-1 font-monospace" data-idx="new_${idx}">
                            <i class="bi bi-plus-circle me-1"></i> Add Subcomponent
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('assessments-container').insertAdjacentHTML('beforeend', html);
    });

    // Delegate events for dynamic elements
    document.getElementById('assessments-container').addEventListener('click', function (e) {
        // Remove Assessment
        if (e.target.classList.contains('remove-assessment')) {
            if (confirm('Remove this assessment?')) {
                e.target.closest('.assessment-item').remove();
            }
        }

        // Add Subcomponent
        if (e.target.classList.contains('add-subcomponent') || e.target.closest('.add-subcomponent')) {
            let btn = e.target.classList.contains('add-subcomponent') ? e.target : e.target.closest('.add-subcomponent');
            let parentIdx = btn.getAttribute('data-idx');
            let timestamp = Date.now();
            let subHtml = `
                <div class="row align-items-center g-2 mb-2 sub-item animate-fade-in">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="bi bi-tag"></i></span>
                            <input type="text" name="assessments[${parentIdx}][subcomponents][${timestamp}][name]" class="form-control" placeholder="Name (e.g. Attendance)">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="assessments[${parentIdx}][subcomponents][${timestamp}][min_marks]" class="form-control form-control-sm" placeholder="Min" value="0">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="assessments[${parentIdx}][subcomponents][${timestamp}][max_marks]" class="form-control form-control-sm" placeholder="Max" value="20">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-sub rounded-circle"><i class="bi bi-x"></i></button>
                    </div>
                </div>
            `;
            // Find the subcomponents-list sibling to insert into
            let list = btn.previousElementSibling;
            if (list && list.classList.contains('subcomponents-list')) {
                list.insertAdjacentHTML('beforeend', subHtml);
            }
        }

        // Remove Subcomponent
        if (e.target.classList.contains('remove-sub') || e.target.closest('.remove-sub')) {
            let btn = e.target.classList.contains('remove-sub') ? e.target : e.target.closest('.remove-sub');
            btn.closest('.sub-item').remove();
        }
    });

    // Toggle Subcomponents based on Type
    document.getElementById('assessments-container').addEventListener('change', function (e) {
        if (e.target.classList.contains('assessment-type')) {
            let section = e.target.closest('.card-body').querySelector('.subcomponents-section');
            if (section) {
                if (e.target.value === 'External') {
                    section.classList.add('d-none');
                } else {
                    section.classList.remove('d-none');
                }
            }
        }
    });

    // Enable tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
<?= $this->endSection() ?>