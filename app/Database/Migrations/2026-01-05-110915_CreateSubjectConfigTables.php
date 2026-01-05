<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubjectConfigTables extends Migration
{
    public function up()
    {
        // 1. Subjects Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'subject_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'subject_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'credit_hours' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'department' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'programme' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('subjects');

        // 2. Teaching Learning Methods Table (Master list)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('teaching_learning_methods');

        // Seed default methods
        $db = \Config\Database::connect();
        $db->table('teaching_learning_methods')->insertBatch([
            ['name' => 'Lecture'],
            ['name' => 'Practical'],
            ['name' => 'Seminar'],
            ['name' => 'Laboratory'],
            ['name' => 'Fieldwork'],
        ]);

        // 3. Subject Teaching Methods Configuration
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'subject_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'method_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['Theory', 'Practical'],
                'default'    => 'Theory',
            ],
            'min_marks' => [
                'type'       => 'INT',
                'default'    => 0,
            ],
            'max_marks' => [
                'type'       => 'INT',
                'default'    => 100,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('subject_id', 'subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('method_id', 'teaching_learning_methods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('subject_teaching_methods');

        // 4. Assessment Configuration (Internal/External)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'subject_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'assessment_type' => [
                'type'       => 'ENUM',
                'constraint' => ['Internal', 'External'],
            ],
            'min_marks' => [
                'type'       => 'INT',
                'default'    => 0,
            ],
            'max_marks' => [
                'type'       => 'INT',
                'default'    => 100,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('subject_id', 'subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('subject_assessments');

        // 5. Internal Assessment Subcomponents
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'assessment_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'subcomponent_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'min_marks' => [
                'type'       => 'INT',
                'default'    => 0,
            ],
            'max_marks' => [
                'type'       => 'INT',
                'default'    => 100,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('assessment_id', 'subject_assessments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('internal_assessment_subcomponents');
    }

    public function down()
    {
        $this->forge->dropTable('internal_assessment_subcomponents');
        $this->forge->dropTable('subject_assessments');
        $this->forge->dropTable('subject_teaching_methods');
        $this->forge->dropTable('teaching_learning_methods');
        $this->forge->dropTable('subjects');
    }
}
