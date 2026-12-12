<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Database\RawSql;

class PortfolioSeeder extends Seeder
{
    public function run()
    {
        // ---------- SKILLS ----------
        $skills = [
            ['TypeScript', 'language', 'advanced', '#3178C6', 1],
            ['Next.js', 'frontend', 'advanced', '#000000', 2],
            ['React', 'frontend', 'expert', '#61DAFB', 3],
            ['Node.js', 'backend', 'advanced', '#339933', 4],
            ['PostgreSQL', 'database', 'intermediate', '#4169E1', 5],
            ['Tailwind CSS', 'frontend', 'advanced', '#06B6D4', 6],
            ['CodeIgniter 4', 'backend', 'intermediate', '#EE4323', 7],
            ['Git', 'tools', 'advanced', '#F05032', 8],
        ];
        foreach ($skills as [$name, $cat, $level, $color, $order]) {
            $this->db->table('skills')->insert([
                'name' => $name,
                'slug' => strtolower(str_replace(['.', ' '], ['', '-'], $name)),
                'category' => $cat,
                'level' => $level,
                'color' => $color,
                'sort_order' => $order,
            ]);
        }

        // ---------- EXPERIENCES ----------
        $this->db->table('experiences')->insert([
            'company' => 'Nusatech Studio',
            'role' => 'Senior Frontend Developer',
            'type' => 'fulltime',
            'location' => 'Jakarta, Indonesia',
            'start_date' => '2022-01-01',
            'end_date' => null,
            'is_current' => new RawSql('TRUE'),
            'description' => 'Leading frontend development for client projects. Built design systems and improved Core Web Vitals across 10+ sites.',
            'tech_stack' => 'Next.js, TypeScript, Tailwind CSS',
            'sort_order' => 1,
        ]);
        $this->db->table('experiences')->insert([
            'company' => 'Freelance',
            'role' => 'Web Developer',
            'type' => 'freelance',
            'location' => 'Remote',
            'start_date' => '2020-06-01',
            'end_date' => '2021-12-31',
            'is_current' => new RawSql('FALSE'),
            'description' => 'Delivered 15+ landing pages and company profiles for small businesses.',
            'tech_stack' => 'React, Node.js',
            'sort_order' => 2,
        ]);

        // ---------- TESTIMONIALS ----------
        $this->db->table('testimonials')->insert([
            'name' => 'Sarah Wijaya',
            'role' => 'Product Manager',
            'company' => 'KreatifLab',
            'message' => 'Alex rebuilt our marketing site and conversions went up 38% in two months. Fast, communicative, and the code is clean.',
            'rating' => 5,
            'is_featured' => new RawSql('TRUE'),
        ]);
        $this->db->table('testimonials')->insert([
            'name' => 'Michael Chen',
            'role' => 'CTO',
            'company' => 'StartupXYZ',
            'message' => 'Rare mix of engineering rigor and design taste. Our dashboard finally feels fast.',
            'rating' => 5,
            'is_featured' => new RawSql('TRUE'),
        ]);

        // ---------- PROJECTS ----------
        $this->db->table('projects')->insert([
            'title' => 'SaaS Analytics Dashboard',
            'slug' => 'saas-analytics-dashboard',
            'summary' => 'Multi-tenant analytics dashboard with real-time charts and sub-second page loads.',
            'description' => 'A B2B analytics product serving 40+ teams.',
            'tech_stack' => 'Next.js, TypeScript, PostgreSQL, Tailwind CSS',
            'role' => 'Frontend Lead',
            'year' => 2024,
            'is_featured' => new RawSql('TRUE'),
            'status' => 'published',
            'highlights' => "LCP 4.2s → 1.1s\n40+ teams onboarded",
            'sort_order' => 1,
        ]);
        $this->db->table('projects')->insert([
            'title' => 'Company Profile with Headless CMS',
            'slug' => 'company-profile-cms',
            'summary' => 'Marketing site + blog fully editable via CMS.',
            'tech_stack' => 'CodeIgniter 4, PostgreSQL',
            'role' => 'Fullstack Developer',
            'year' => 2023,
            'is_featured' => new RawSql('TRUE'),
            'status' => 'published',
            'sort_order' => 2,
        ]);
    }

    private function guid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}
