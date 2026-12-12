<?php

namespace App\Models;

use CodeIgniter\Model;

class SkillsModel extends Model
{
    protected $table            = 'skills';
    protected $primaryKey       = 'skill_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'skill_id',
        'name',
        'slug',
        'category',
        'level',
        'icon',
        'color',
        'sort_order',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public function getValidationRules(array $overrides = []): array
    {
        return [
            'name' => 'required|max_length[150]',
            'slug' => 'required|max_length[150]',
            'category' => 'required|max_length[50]',
            'level' => 'required|max_length[50]',
        ];
    }

    public function createSkill($param = [])
    {
        $data = [
            'skill_id' => getGUID(),
            'name' => $param['name'],
            'slug' => $param['slug'],
            'category' => $param['category'],
            'level' => $param['level'],
            'icon' => $param['icon'] ?? null,
            'color' => $param['color'] ?? null,
            'sort_order' => $param['sort_order'] ?? 0,
        ];
        return $this->save($data);
    }

    public function updateRecord($id, $param = [])
    {
        $data = [
            'name' => $param['name'] ?? null,
            'slug' => $param['slug'] ?? null,
            'category' => $param['category'] ?? null,
            'level' => $param['level'] ?? null,
            'icon' => $param['icon'] ?? null,
            'color' => $param['color'] ?? null,
            'sort_order' => $param['sort_order'] ?? null,
        ];
        return $this->update($id, $data);
    }
}
