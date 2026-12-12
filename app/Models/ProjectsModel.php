<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\RawSql;

class ProjectsModel extends Model
{
    protected $table            = 'projects';
    protected $primaryKey       = 'project_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id',
        'title',
        'slug',
        'summary',
        'description',
        'cover_image',
        'gallery',
        'tech_stack',
        'role',
        'project_url',
        'github_url',
        'year',
        'is_featured',
        'status',
        'highlights',
        'sort_order',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    /** PostgreSQL BOOLEAN needs TRUE/FALSE literals — CI escape() sends 1/0. */
    private static function pgBool($v)
    {
        if ($v === null) {
            return null;
        }
        return new RawSql(!empty($v) ? 'TRUE' : 'FALSE');
    }

    public function getValidationRules(array $overrides = []): array
    {
        return [
            'title' => 'required|max_length[250]',
            'slug' => 'required|max_length[250]',
        ];
    }

    public function createProject($param = [])
    {
        $data = [
            'project_id' => getGUID(),
            'title' => $param['title'],
            'slug' => $param['slug'],
            'summary' => $param['summary'] ?? null,
            'description' => $param['description'] ?? null,
            'cover_image' => $param['cover_image'] ?? null,
            'gallery' => $param['gallery'] ?? null,
            'tech_stack' => $param['tech_stack'] ?? null,
            'role' => $param['role'] ?? null,
            'project_url' => $param['project_url'] ?? null,
            'github_url' => $param['github_url'] ?? null,
            'year' => $param['year'] ?? null,
            'is_featured' => self::pgBool(!empty($param['is_featured']) ? 1 : 0),
            'status' => $param['status'] ?? 'published',
            'highlights' => $param['highlights'] ?? null,
            'sort_order' => $param['sort_order'] ?? 0,
        ];
        return $this->save($data);
    }

    public function updateRecord($id, $param = [])
    {
        $data = [
            'title' => $param['title'] ?? null,
            'slug' => $param['slug'] ?? null,
            'summary' => $param['summary'] ?? null,
            'description' => $param['description'] ?? null,
            'cover_image' => $param['cover_image'] ?? null,
            'gallery' => $param['gallery'] ?? null,
            'tech_stack' => $param['tech_stack'] ?? null,
            'role' => $param['role'] ?? null,
            'project_url' => $param['project_url'] ?? null,
            'github_url' => $param['github_url'] ?? null,
            'year' => $param['year'] ?? null,
            'is_featured' => self::pgBool($param['is_featured'] ?? null),
            'status' => $param['status'] ?? null,
            'highlights' => $param['highlights'] ?? null,
            'sort_order' => $param['sort_order'] ?? null,
        ];
        return $this->update($id, $data);
    }
}
