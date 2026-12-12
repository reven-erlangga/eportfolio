<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SkillsModel;
use App\Models\ProjectsModel;
use App\Models\ExperiencesModel;
use App\Models\TestimonialsModel;
use App\Models\BlogsModel;

/**
 * Public portfolio site (server-rendered, no build step).
 * Single language (English) — Igniter best practice: one locale, content
 * stored in plain columns, UI strings via lang('Site.*').
 */
class SiteController extends BaseController
{
    private function settings(): array
    {
        $rows = (new \App\Models\DataGroupsModel())
            ->whereIn('data_group_for', ['site-settings', 'homepage'])
            ->findAll();
        $out = [];
        foreach ($rows as $r) {
            $decoded = json_decode($r['data_group_list'] ?? '{}', true);
            $out[$r['data_group_for']] = is_array($decoded) ? $decoded : [];
        }
        return $out;
    }

    private function view(string $page, array $data = [])
    {
        $data['settings'] = $this->settings();
        return view('site/' . $page, $data);
    }

    public function home()
    {
        $this->cachePage(300); // public content: cache 5 min (best practice)
        $projects = (new ProjectsModel())->where('status', 'published')->orderBy('sort_order', 'ASC')->findAll();
        $featured = array_values(array_filter($projects, fn($p) => !empty($p['is_featured'])));
        if (empty($featured)) {
            $featured = array_slice($projects, 0, 5);
        }
        return $this->view('home', [
            'projects' => $featured,
            'skills' => (new SkillsModel())->orderBy('sort_order', 'ASC')->findAll(),
            'experiences' => array_slice((new ExperiencesModel())->orderBy('sort_order', 'ASC')->findAll(), 0, 4),
            'testimonials' => array_values(array_filter((new TestimonialsModel())->findAll(), fn($t) => !empty($t['is_featured']))),
            'posts' => array_slice((new BlogsModel())->orderBy('blog_id', 'DESC')->findAll(), 0, 3),
        ]);
    }

    public function projects()
    {
        $this->cachePage(300); // public content: cache 5 min (best practice)
        return $this->view('projects', [
            'rows' => (new ProjectsModel())->where('status', 'published')->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function project(string $slug)
    {
        $this->cachePage(300); // public content: cache 5 min (best practice)
        $row = (new ProjectsModel())->where(['slug' => $slug, 'status' => 'published'])->first();
        if (!$row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $this->view('project', ['row' => $row]);
    }

    public function about()
    {
        $this->cachePage(300); // public content: cache 5 min (best practice)
        return $this->view('about', [
            'experiences' => (new ExperiencesModel())->orderBy('sort_order', 'ASC')->findAll(),
            'skills' => (new SkillsModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function blog()
    {
        $this->cachePage(300); // public content: cache 5 min (best practice)
        return $this->view('blog', [
            'rows' => (new BlogsModel())->orderBy('blog_id', 'DESC')->findAll(),
        ]);
    }

    public function post(string $slug)
    {
        $this->cachePage(300); // public content: cache 5 min (best practice)
        $row = (new BlogsModel())->where('slug', $slug)->first();
        if (!$row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $related = array_values(array_filter(
            (new BlogsModel())->orderBy('blog_id', 'DESC')->findAll(),
            fn($p) => $p['slug'] !== $slug
        ));
        return $this->view('post', ['row' => $row, 'related' => array_slice($related, 0, 3)]);
    }

    public function contact()
    {
        return $this->view('contact', []);
    }
}
