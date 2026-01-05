<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Configure Subject:
        <?= $subject['subject_name'] ?> (
        <?= $subject['subject_code'] ?>)
    </h3>
    <a href="<?= site_url('subjects') ?>" class="btn btn-outline-secondary">Back</a>
</div>

<?php if (session()->getFlashdata('message')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('message') ?>
    </div>
<?php endif; ?>

<ul class="nav nav-tabs mb-4" id="configTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button"
            role="tab">Basic Info</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="methods-tab" data-bs-toggle="tab" data-bs-target="#methods" type="button"
            role="tab">Teaching Methods</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="assessments-tab" data-bs-toggle="tab" data-bs-target="#assessments" type="button"
            role="tab">Assessments</button>
    </li>
</ul>

<div class="tab-content" id="configTabsContent">
    <!-- Basic Info Tab -->
    <div class="tab-pane fade show active" id="basic" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <form action="<?= site_url('subjects/update/' . $subject['id']) ?>" method="post">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Subject Code</label>
                            <input type="text" name="subject_code" class="form-control"
                                value="<?= $subject['subject_code'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Subject Name</label>
                            <input type="text" name="subject_name" class="form-control"
                                value="<?= $subject['subject_name'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Credit/Hours</label>
                            <input type="number" name="credit_hours" class="form-control"
                                value="<?= $subject['credit_hours'] ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Department</label>
                            <input type="text" name="department" class="form-control"
                                value="<?= $subject['department'] ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Programme</label>
                            <input type="text" name="programme" class="form-control"
                                value="<?= $subject['programme'] ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Basic Info</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Teaching Methods Tab -->
    <div class="tab-pane fade" id="methods" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <form action="<?= site_url('subjects/save_methods/' . $subject['id']) ?>" method="post">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">Select</th>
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
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input method-check" type="checkbox"
                                                    name="methods[<?= $m['id'] ?>][selected]" value="1" <?= $isSelected ? 'checked' : '' ?> data-target="row-<?= $m['id'] ?>">
                                            </div>
                                        </td>
                                        <td>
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
                    <button type="submit" class="btn btn-primary">Save Methods Config</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Assessments Tab -->
    <div class="tab-pane fade" id="assessments" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <form action="<?= site_url('subjects/save_assessments/' . $subject['id']) ?>" method="post">
                    <div id="assessments-container">
                        <?php foreach ($assessments as $idx => $assessment): ?>
                            <div class="card mb-3 border assessment-item">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-3">
                                        <h5 class="card-title">Assessment #
                                            <?= $idx + 1 ?>
                                        </h5>
                                        <button type="button"
                                            class="btn btn-sm btn-danger remove-assessment">Remove</button>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <label>Type</label>
                                            <select name="assessments[<?= $idx ?>][type]"
                                                class="form-select assessment-type">
                                                <option value="Internal" <?= $assessment['assessment_type'] == 'Internal' ? 'selected' : '' ?>>Internal</option>
                                                <option value="External" <?= $assessment['assessment_type'] == 'External' ? 'selected' : '' ?>>External</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Min Marks</label>
                                            <input type="number" name="assessments[<?= $idx ?>][min_marks]"
                                                class="form-control" value="<?= $assessment['min_marks'] ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label>Max Marks</label>
                                            <input type="number" name="assessments[<?= $idx ?>][max_marks]"
                                                class="form-control" value="<?= $assessment['max_marks'] ?>">
                                        </div>
                                    </div>

                                    <div
                                        class="subcomponents-section <?= $assessment['assessment_type'] == 'External' ? 'd-none' : '' ?>">
                                        <h6>Subcomponents</h6>
                                        <div class="subcomponents-list ms-4">
                                            <?php if (isset($assessment['subcomponents'])): ?>
                                                <?php foreach ($assessment['subcomponents'] as $subIdx => $sub): ?>
                                                    <div class="row mb-2 sub-item">
                                                        <div class="col-md-4">
                                                            <input type="text"
                                                                name="assessments[<?= $idx ?>][subcomponents][<?= $subIdx ?>][name]"
                                                                class="form-control" placeholder="Name (e.g. Attendance)"
                                                                value="<?= $sub['subcomponent_name'] ?>">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="number"
                                                                name="assessments[<?= $idx ?>][subcomponents][<?= $subIdx ?>][min_marks]"
                                                                class="form-control" placeholder="Min"
                                                                value="<?= $sub['min_marks'] ?>">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="number"
                                                                name="assessments[<?= $idx ?>][subcomponents][<?= $subIdx ?>][max_marks]"
                                                                class="form-control" placeholder="Max"
                                                                value="<?= $sub['max_marks'] ?>">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-danger remove-sub">X</button>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-link add-subcomponent"
                                            data-idx="<?= $idx ?>">+ Add Subcomponent</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-outline-primary" id="add-assessment-btn">Add New Assessment
                            Component</button>
                        <button type="submit" class="btn btn-primary">Save Assessments</button>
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
            controls.forEach(c => c.disabled = !this.checked);
        });
    });

    // Tab 3: Dynamic Assessments
    let assessmentCount = <?= count($assessments) + 1 ?>;

    document.getElementById('add-assessment-btn').addEventListener('click', function () {
        let idx = assessmentCount++;
        let html = `
            <div class="card mb-3 border assessment-item">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="card-title">New Assessment</h5>
                        <button type="button" class="btn btn-sm btn-danger remove-assessment">Remove</button>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label>Type</label>
                            <select name="assessments[new_${idx}][type]" class="form-select assessment-type">
                                <option value="Internal">Internal</option>
                                <option value="External">External</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Min Marks</label>
                            <input type="number" name="assessments[new_${idx}][min_marks]" class="form-control" value="0">
                        </div>
                        <div class="col-md-3">
                            <label>Max Marks</label>
                            <input type="number" name="assessments[new_${idx}][max_marks]" class="form-control" value="100">
                        </div>
                    </div>
                    
                    <div class="subcomponents-section">
                        <h6>Subcomponents</h6>
                        <div class="subcomponents-list ms-4"></div>
                        <button type="button" class="btn btn-sm btn-link add-subcomponent" data-idx="new_${idx}">+ Add Subcomponent</button>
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
            e.target.closest('.assessment-item').remove();
        }

        // Add Subcomponent
        if (e.target.classList.contains('add-subcomponent')) {
            let parentIdx = e.target.getAttribute('data-idx');
            let timestamp = Date.now();
            let subHtml = `
                <div class="row mb-2 sub-item">
                    <div class="col-md-4">
                        <input type="text" name="assessments[${parentIdx}][subcomponents][${timestamp}][name]" class="form-control" placeholder="Name (e.g. Attendance)">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="assessments[${parentIdx}][subcomponents][${timestamp}][min_marks]" class="form-control" placeholder="Min" value="0">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="assessments[${parentIdx}][subcomponents][${timestamp}][max_marks]" class="form-control" placeholder="Max" value="20">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-sub">X</button>
                    </div>
                </div>
            `;
            e.target.previousElementSibling.insertAdjacentHTML('beforeend', subHtml);
        }

        // Remove Subcomponent
        if (e.target.classList.contains('remove-sub')) {
            e.target.closest('.sub-item').remove();
        }
    });

    // Toggle Subcomponents based on Type
    document.getElementById('assessments-container').addEventListener('change', function (e) {
        if (e.target.classList.contains('assessment-type')) {
            let section = e.target.closest('.card-body').querySelector('.subcomponents-section');
            if (e.target.value === 'External') {
                section.classList.add('d-none');
            } else {
                section.classList.remove('d-none');
            }
        }
    });
</script>
<?= $this->endSection() ?>