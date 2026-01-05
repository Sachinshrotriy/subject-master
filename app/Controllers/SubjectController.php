<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SubjectModel;
use App\Models\TeachingMethodModel;
use App\Models\SubjectTeachingMethodModel;
use App\Models\SubjectAssessmentModel;
use App\Models\InternalAssessmentSubcomponentModel;

class SubjectController extends BaseController
{
    protected $subjectModel;
    protected $methodModel;
    protected $subjectMethodModel;
    protected $assessmentModel;
    protected $subcomponentModel;

    public function __construct()
    {
        $this->subjectModel = new SubjectModel();
        $this->methodModel = new TeachingMethodModel();
        $this->subjectMethodModel = new SubjectTeachingMethodModel();
        $this->assessmentModel = new SubjectAssessmentModel();
        $this->subcomponentModel = new InternalAssessmentSubcomponentModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data['subjects'] = $this->subjectModel->findAll();
        return view('subjects/index', $data);
    }

    public function create()
    {
        return view('subjects/create');
    }

    public function store()
    {
        $data = [
            'subject_code' => $this->request->getPost('subject_code'),
            'subject_name' => $this->request->getPost('subject_name'),
            'credit_hours' => $this->request->getPost('credit_hours'),
            'department' => $this->request->getPost('department'),
            'programme' => $this->request->getPost('programme'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->subjectModel->insert($data);
        return redirect()->to('/subjects');
    }

    public function edit($id)
    {
        $data['subject'] = $this->subjectModel->find($id);
        $data['all_methods'] = $this->methodModel->findAll();

        // Fetch existing config for Methods
        $data['subject_methods'] = $this->subjectMethodModel->where('subject_id', $id)->findAll();

        // Map subject methods by method_id for easier lookup in view
        $mappedMethods = [];
        foreach ($data['subject_methods'] as $sm) {
            $mappedMethods[$sm['method_id']] = $sm;
        }
        $data['mapped_methods'] = $mappedMethods;

        // Fetch existing config for Assessments
        $assessments = $this->assessmentModel->where('subject_id', $id)->findAll();

        // Enhance assessments with subcomponents
        foreach ($assessments as &$assessment) {
            if ($assessment['assessment_type'] === 'Internal') {
                $assessment['subcomponents'] = $this->subcomponentModel->where('assessment_id', $assessment['id'])->findAll();
            }
        }
        $data['assessments'] = $assessments;

        return view('subjects/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'subject_code' => $this->request->getPost('subject_code'),
            'subject_name' => $this->request->getPost('subject_name'),
            'credit_hours' => $this->request->getPost('credit_hours'),
            'department' => $this->request->getPost('department'),
            'programme' => $this->request->getPost('programme'),
        ];
        $this->subjectModel->update($id, $data);
        return redirect()->to("/subjects/edit/$id")->with('message', 'Basic info updated');
    }

    public function save_methods($id)
    {
        $methodsData = $this->request->getPost('methods'); // Expecting array: methods[method_id] => [selected, type, min, max]

        // Clear existing
        $this->subjectMethodModel->where('subject_id', $id)->delete();

        if ($methodsData) {
            foreach ($methodsData as $mId => $mData) {
                if (isset($mData['selected']) && $mData['selected'] == 1) {
                    $this->subjectMethodModel->insert([
                        'subject_id' => $id,
                        'method_id' => $mId,
                        'type' => $mData['type'] ?? 'Theory',
                        'min_marks' => $mData['min_marks'] ?? 0,
                        'max_marks' => $mData['max_marks'] ?? 100
                    ]);
                }
            }
        }
        return redirect()->to("/subjects/edit/$id")->with('message', 'Methods updated');
    }

    public function save_assessments($id)
    {
        // Simple full replacement strategy for simplicity
        // In prod, normally we'd update/delete specifically.

        // Delete existing assessments (and cascade will delete subcomponents)
        $existing = $this->assessmentModel->where('subject_id', $id)->findAll();
        foreach ($existing as $ex) {
            $this->assessmentModel->delete($ex['id']);
        }

        $assessmentsData = $this->request->getPost('assessments'); // Expecting array

        if ($assessmentsData) {
            foreach ($assessmentsData as $idx => $aData) {
                $assessmentId = $this->assessmentModel->insert([
                    'subject_id' => $id,
                    'assessment_type' => $aData['type'],
                    'min_marks' => $aData['min_marks'],
                    'max_marks' => $aData['max_marks'],
                ]);

                if ($aData['type'] === 'Internal' && isset($aData['subcomponents'])) {
                    foreach ($aData['subcomponents'] as $sub) {
                        $this->subcomponentModel->insert([
                            'assessment_id' => $assessmentId,
                            'subcomponent_name' => $sub['name'],
                            'min_marks' => $sub['min_marks'],
                            'max_marks' => $sub['max_marks'],
                        ]);
                    }
                }
            }
        }

        return redirect()->to("/subjects/edit/$id")->with('message', 'Assessments updated');
    }

    public function delete($id)
    {
        $this->subjectModel->delete($id);
        return redirect()->to('/subjects');
    }
}
