<?php

namespace App\Controllers;

use App\Constants\ActivityTypes;
use App\Controllers\BaseController;
use App\Models\SkillsModel;
use App\Models\ProjectsModel;
use App\Models\ExperiencesModel;
use App\Models\TestimonialsModel;

class PortfolioController extends BaseController
{
    protected $session;

    // Public landing pages are page-cached (see SiteController::cachePage).
    // Clear it on every content write so admin edits show instantly.
    protected function clearSiteCache(): void
    {
        cache()->clean();
    }

    public function __construct()
    {
        $this->session = session();
    }

    // ==================== SKILLS ====================

    public function skills()
    {
        $model = new SkillsModel();
        return view('back-end/portfolio/skills/index', [
            'skills' => $model->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function newSkill()
    {
        return view('back-end/portfolio/skills/new-skill');
    }

    public function addSkill()
    {
        $model = new SkillsModel();
        $userId = $this->session->get('user_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/skills/new-skill', ['validation' => $this->validator]);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true),
            'category' => $this->request->getPost('category'),
            'level' => $this->request->getPost('level'),
            'icon' => $this->request->getPost('icon'),
            'color' => $this->request->getPost('color'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        if ($model->createSkill($data)) {
            session()->setFlashdata('successAlert', 'Skill created.');
            logActivity($userId, ActivityTypes::PORTFOLIO_CREATION, 'Skill created: ' . $data['name'], current_url(), get_class($model), $model->getInsertID(), null, null);
            $this->clearSiteCache();
            return redirect()->to('/account/cms/skills');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return view('back-end/portfolio/skills/new-skill');
    }

    public function viewSkill($skillId)
    {
        $model = new SkillsModel();
        $row = $model->find($skillId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/skills');
        }
        return view('back-end/portfolio/skills/view-skill', ['row' => $row]);
    }

    public function editSkill($skillId)
    {
        $model = new SkillsModel();
        $row = $model->find($skillId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/skills');
        }
        return view('back-end/portfolio/skills/edit-skill', ['row' => $row]);
    }

    public function updateSkill()
    {
        $model = new SkillsModel();
        $userId = $this->session->get('user_id');
        $skillId = $this->request->getPost('skill_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/skills/edit-skill', [
                'validation' => $this->validator,
                'row' => $model->find($skillId),
            ]);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug'),
            'category' => $this->request->getPost('category'),
            'level' => $this->request->getPost('level'),
            'icon' => $this->request->getPost('icon'),
            'color' => $this->request->getPost('color'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        if ($model->updateRecord($skillId, $data)) {
            session()->setFlashdata('successAlert', 'Skill updated.');
            logActivity($userId, ActivityTypes::PORTFOLIO_UPDATE, 'Skill updated: ' . $skillId, current_url(), get_class($model), $skillId, null, json_encode($data));
            $this->clearSiteCache();
            return redirect()->to('/account/cms/skills');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return redirect()->to('/account/cms/skills/edit-skill/' . $skillId);
    }

    public function deleteSkill($skillId)
    {
        $model = new SkillsModel();
        $userId = $this->session->get('user_id');
        if ($model->delete($skillId)) {
            session()->setFlashdata('successAlert', 'Skill deleted.');
            logActivity($userId, ActivityTypes::PORTFOLIO_DELETION, 'Skill deleted: ' . $skillId, current_url(), get_class($model), $skillId, null, null);
            $this->clearSiteCache();
        } else {
            session()->setFlashdata('errorAlert', lang('App.error_msg'));
        }
        return redirect()->to('/account/cms/skills');
    }

    // ==================== PROJECTS ====================

    public function projects()
    {
        $model = new ProjectsModel();
        return view('back-end/portfolio/projects/index', [
            'rows' => $model->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function newProject()
    {
        return view('back-end/portfolio/projects/new-project');
    }

    public function addProject()
    {
        $model = new ProjectsModel();
        $userId = $this->session->get('user_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/projects/new-project', ['validation' => $this->validator]);
        }

        $data = $this->collectProjectInput();
        if ($model->createProject($data)) {
            session()->setFlashdata('successAlert', 'Project created.');
            logActivity($userId, ActivityTypes::PORTFOLIO_CREATION, 'Project created: ' . $data['title'], current_url(), get_class($model), $model->getInsertID(), null, null);
            $this->clearSiteCache();
            return redirect()->to('/account/cms/projects');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return view('back-end/portfolio/projects/new-project');
    }

    public function viewProject($projectId)
    {
        $model = new ProjectsModel();
        $row = $model->find($projectId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/projects');
        }
        return view('back-end/portfolio/projects/view-project', ['row' => $row]);
    }

    public function editProject($projectId)
    {
        $model = new ProjectsModel();
        $row = $model->find($projectId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/projects');
        }
        return view('back-end/portfolio/projects/edit-project', ['row' => $row]);
    }

    public function updateProject()
    {
        $model = new ProjectsModel();
        $userId = $this->session->get('user_id');
        $projectId = $this->request->getPost('project_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/projects/edit-project', [
                'validation' => $this->validator,
                'row' => $model->find($projectId),
            ]);
        }

        $data = $this->collectProjectInput();
        if ($model->updateRecord($projectId, $data)) {
            session()->setFlashdata('successAlert', 'Project updated.');
            logActivity($userId, ActivityTypes::PORTFOLIO_UPDATE, 'Project updated: ' . $projectId, current_url(), get_class($model), $projectId, null, json_encode($data));
            $this->clearSiteCache();
            return redirect()->to('/account/cms/projects');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return redirect()->to('/account/cms/projects/edit-project/' . $projectId);
    }

    public function deleteProject($projectId)
    {
        $model = new ProjectsModel();
        $userId = $this->session->get('user_id');
        if ($model->delete($projectId)) {
            session()->setFlashdata('successAlert', 'Project deleted.');
            logActivity($userId, ActivityTypes::PORTFOLIO_DELETION, 'Project deleted: ' . $projectId, current_url(), get_class($model), $projectId, null, null);
            $this->clearSiteCache();
        } else {
            session()->setFlashdata('errorAlert', lang('App.error_msg'));
        }
        return redirect()->to('/account/cms/projects');
    }

    private function collectProjectInput(): array
    {
        $title = (string) $this->request->getPost('title');
        return [
            'title' => $title,
            'slug' => $this->request->getPost('slug') ?: url_title($title, '-', true),
            'summary' => $this->request->getPost('summary'),
            'description' => $this->request->getPost('description'),
            'cover_image' => $this->request->getPost('cover_image'),
            'gallery' => $this->request->getPost('gallery'),
            'tech_stack' => $this->request->getPost('tech_stack'),
            'role' => $this->request->getPost('role'),
            'project_url' => $this->request->getPost('project_url'),
            'github_url' => $this->request->getPost('github_url'),
            'year' => $this->request->getPost('year') ?: null,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'status' => $this->request->getPost('status') ?: 'published',
            'highlights' => $this->request->getPost('highlights'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];
    }

    // ==================== EXPERIENCES ====================

    public function experiences()
    {
        $model = new ExperiencesModel();
        return view('back-end/portfolio/experiences/index', [
            'rows' => $model->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function newExperience()
    {
        return view('back-end/portfolio/experiences/new-experience');
    }

    public function addExperience()
    {
        $model = new ExperiencesModel();
        $userId = $this->session->get('user_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/experiences/new-experience', ['validation' => $this->validator]);
        }

        $data = $this->collectExperienceInput();
        if ($model->createExperience($data)) {
            session()->setFlashdata('successAlert', 'Experience created.');
            logActivity($userId, ActivityTypes::PORTFOLIO_CREATION, 'Experience created: ' . $data['company'], current_url(), get_class($model), $model->getInsertID(), null, null);
            $this->clearSiteCache();
            return redirect()->to('/account/cms/experiences');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return view('back-end/portfolio/experiences/new-experience');
    }

    public function viewExperience($experienceId)
    {
        $model = new ExperiencesModel();
        $row = $model->find($experienceId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/experiences');
        }
        return view('back-end/portfolio/experiences/view-experience', ['row' => $row]);
    }

    public function editExperience($experienceId)
    {
        $model = new ExperiencesModel();
        $row = $model->find($experienceId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/experiences');
        }
        return view('back-end/portfolio/experiences/edit-experience', ['row' => $row]);
    }

    public function updateExperience()
    {
        $model = new ExperiencesModel();
        $userId = $this->session->get('user_id');
        $experienceId = $this->request->getPost('experience_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/experiences/edit-experience', [
                'validation' => $this->validator,
                'row' => $model->find($experienceId),
            ]);
        }

        $data = $this->collectExperienceInput();
        if ($model->updateRecord($experienceId, $data)) {
            session()->setFlashdata('successAlert', 'Experience updated.');
            logActivity($userId, ActivityTypes::PORTFOLIO_UPDATE, 'Experience updated: ' . $experienceId, current_url(), get_class($model), $experienceId, null, json_encode($data));
            $this->clearSiteCache();
            return redirect()->to('/account/cms/experiences');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return redirect()->to('/account/cms/experiences/edit-experience/' . $experienceId);
    }

    public function deleteExperience($experienceId)
    {
        $model = new ExperiencesModel();
        $userId = $this->session->get('user_id');
        if ($model->delete($experienceId)) {
            session()->setFlashdata('successAlert', 'Experience deleted.');
            logActivity($userId, ActivityTypes::PORTFOLIO_DELETION, 'Experience deleted: ' . $experienceId, current_url(), get_class($model), $experienceId, null, null);
            $this->clearSiteCache();
        } else {
            session()->setFlashdata('errorAlert', lang('App.error_msg'));
        }
        return redirect()->to('/account/cms/experiences');
    }

    private function collectExperienceInput(): array
    {
        $role = (string) $this->request->getPost('role');
        return [
            'company' => $this->request->getPost('company'),
            'role' => $role,
            'type' => $this->request->getPost('type'),
            'location' => $this->request->getPost('location'),
            'start_date' => $this->request->getPost('start_date') ?: null,
            'end_date' => $this->request->getPost('end_date') ?: null,
            'is_current' => $this->request->getPost('is_current') ? 1 : 0,
            'description' => $this->request->getPost('description'),
            'tech_stack' => $this->request->getPost('tech_stack'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];
    }

    // ==================== TESTIMONIALS ====================

    public function testimonials()
    {
        $model = new TestimonialsModel();
        return view('back-end/portfolio/testimonials/index', [
            'rows' => $model->orderBy('testimonial_id', 'DESC')->findAll(),
        ]);
    }

    public function newTestimonial()
    {
        return view('back-end/portfolio/testimonials/new-testimonial');
    }

    public function addTestimonial()
    {
        $model = new TestimonialsModel();
        $userId = $this->session->get('user_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/testimonials/new-testimonial', ['validation' => $this->validator]);
        }

        $data = $this->collectTestimonialInput();
        if ($model->createTestimonial($data)) {
            session()->setFlashdata('successAlert', 'Testimonial created.');
            logActivity($userId, ActivityTypes::PORTFOLIO_CREATION, 'Testimonial created: ' . $data['name'], current_url(), get_class($model), $model->getInsertID(), null, null);
            $this->clearSiteCache();
            return redirect()->to('/account/cms/testimonials');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return view('back-end/portfolio/testimonials/new-testimonial');
    }

    public function viewTestimonial($testimonialId)
    {
        $model = new TestimonialsModel();
        $row = $model->find($testimonialId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/testimonials');
        }
        return view('back-end/portfolio/testimonials/view-testimonial', ['row' => $row]);
    }

    public function editTestimonial($testimonialId)
    {
        $model = new TestimonialsModel();
        $row = $model->find($testimonialId);
        if (!$row) {
            session()->setFlashdata('errorAlert', lang('App.not_found_msg'));
            return redirect()->to('/account/cms/testimonials');
        }
        return view('back-end/portfolio/testimonials/edit-testimonial', ['row' => $row]);
    }

    public function updateTestimonial()
    {
        $model = new TestimonialsModel();
        $userId = $this->session->get('user_id');
        $testimonialId = $this->request->getPost('testimonial_id');

        if (!$this->validate($model->getValidationRules())) {
            return view('back-end/portfolio/testimonials/edit-testimonial', [
                'validation' => $this->validator,
                'row' => $model->find($testimonialId),
            ]);
        }

        $data = $this->collectTestimonialInput();
        if ($model->updateRecord($testimonialId, $data)) {
            session()->setFlashdata('successAlert', 'Testimonial updated.');
            logActivity($userId, ActivityTypes::PORTFOLIO_UPDATE, 'Testimonial updated: ' . $testimonialId, current_url(), get_class($model), $testimonialId, null, json_encode($data));
            $this->clearSiteCache();
            return redirect()->to('/account/cms/testimonials');
        }

        session()->setFlashdata('errorAlert', lang('App.error_msg'));
        return redirect()->to('/account/cms/testimonials/edit-testimonial/' . $testimonialId);
    }

    public function deleteTestimonial($testimonialId)
    {
        $model = new TestimonialsModel();
        $userId = $this->session->get('user_id');
        if ($model->delete($testimonialId)) {
            session()->setFlashdata('successAlert', 'Testimonial deleted.');
            logActivity($userId, ActivityTypes::PORTFOLIO_DELETION, 'Testimonial deleted: ' . $testimonialId, current_url(), get_class($model), $testimonialId, null, null);
            $this->clearSiteCache();
        } else {
            session()->setFlashdata('errorAlert', lang('App.error_msg'));
        }
        return redirect()->to('/account/cms/testimonials');
    }

    private function collectTestimonialInput(): array
    {
        $message = (string) $this->request->getPost('message');
        return [
            'name' => $this->request->getPost('name'),
            'role' => $this->request->getPost('role'),
            'company' => $this->request->getPost('company'),
            'avatar' => $this->request->getPost('avatar'),
            'message' => $message,
            'rating' => (int) ($this->request->getPost('rating') ?: 5),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ];
    }
}
