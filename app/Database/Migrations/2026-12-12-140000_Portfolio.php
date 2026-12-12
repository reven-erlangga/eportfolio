<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Portfolio extends Migration
{
    public function up()
    {
        // ---------- SKILLS ----------
        $this->forge->addField([
            'skill_id' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false, 'unique' => true],
            'name_en' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'name_id' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false, 'unique' => true],
            'category' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'level' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'icon' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'color' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('skill_id', true);
        $this->forge->createTable('skills');

        // ---------- PROJECTS ----------
        $this->forge->addField([
            'project_id' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false, 'unique' => true],
            'title_en' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => false],
            'title_id' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => false, 'unique' => true],
            'summary_en' => ['type' => 'TEXT', 'null' => true],
            'summary_id' => ['type' => 'TEXT', 'null' => true],
            'description_en' => ['type' => 'TEXT', 'null' => true],
            'description_id' => ['type' => 'TEXT', 'null' => true],
            'cover_image' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'gallery' => ['type' => 'TEXT', 'null' => true],
            'tech_stack' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'role_en' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'role_id' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'project_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'github_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'year' => ['type' => 'INT', 'null' => true],
            'is_featured' => ['type' => 'BOOLEAN', 'default' => false, 'null' => false],
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published'],
            'highlights_en' => ['type' => 'TEXT', 'null' => true],
            'highlights_id' => ['type' => 'TEXT', 'null' => true],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('project_id', true);
        $this->forge->createTable('projects');

        // ---------- EXPERIENCES ----------
        $this->forge->addField([
            'experience_id' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false, 'unique' => true],
            'company' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => false],
            'role_en' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => false],
            'role_id' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'type' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'location' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'start_date' => ['type' => 'DATE', 'null' => true],
            'end_date' => ['type' => 'DATE', 'null' => true],
            'is_current' => ['type' => 'BOOLEAN', 'default' => false, 'null' => false],
            'description_en' => ['type' => 'TEXT', 'null' => true],
            'description_id' => ['type' => 'TEXT', 'null' => true],
            'tech_stack' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('experience_id', true);
        $this->forge->createTable('experiences');

        // ---------- TESTIMONIALS ----------
        $this->forge->addField([
            'testimonial_id' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false, 'unique' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => false],
            'role_en' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'role_id' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'company' => ['type' => 'VARCHAR', 'constraint' => 250, 'null' => true],
            'avatar' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'message_en' => ['type' => 'TEXT', 'null' => false],
            'message_id' => ['type' => 'TEXT', 'null' => true],
            'rating' => ['type' => 'INT', 'default' => 5],
            'is_featured' => ['type' => 'BOOLEAN', 'default' => false, 'null' => false],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('testimonial_id', true);
        $this->forge->createTable('testimonials');

        // ---------- ADMIN MENU ENTRIES ----------
        $modules = [
            ['Projects', 'Manage portfolio projects', 'account/cms/projects', 'projects,project,portfolio'],
            ['Skills', 'Manage skills and technologies', 'account/cms/skills', 'skills,technologies,stack'],
            ['Experiences', 'Manage work experience', 'account/cms/experiences', 'experience,work,career'],
            ['Testimonials', 'Manage client testimonials', 'account/cms/testimonials', 'testimonials,reviews,clients'],
        ];
        foreach ($modules as [$name, $desc, $link, $terms]) {
            $this->db->table('app_modules')->insert([
                'app_module_id' => getGUID(),
                'module_name' => $name,
                'module_description' => $desc,
                'module_roles' => 'Admin,Manager,User',
                'module_link' => $link,
                'module_search_terms' => $terms,
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('testimonials', true);
        $this->forge->dropTable('experiences', true);
        $this->forge->dropTable('projects', true);
        $this->forge->dropTable('skills', true);
        $this->db->table('app_modules')
            ->whereIn('module_name', ['Projects', 'Skills', 'Experiences', 'Testimonials'])
            ->delete();
    }
}
