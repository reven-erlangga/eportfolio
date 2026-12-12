<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\RawSql;

class ExperiencesModel extends Model
{
    protected $table            = 'experiences';
    protected $primaryKey       = 'experience_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'experience_id',
        'company',
        'role',
        'type',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'description',
        'tech_stack',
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
            'company' => 'required|max_length[250]',
            'role' => 'required|max_length[250]',
            'type' => 'required|max_length[50]',
        ];
    }

    public function createExperience($param = [])
    {
        $data = [
            'experience_id' => getGUID(),
            'company' => $param['company'],
            'role' => $param['role'],
            'type' => $param['type'],
            'location' => $param['location'] ?? null,
            'start_date' => $param['start_date'] ?? null,
            'end_date' => $param['end_date'] ?? null,
            'is_current' => self::pgBool(!empty($param['is_current']) ? 1 : 0),
            'description' => $param['description'] ?? null,
            'tech_stack' => $param['tech_stack'] ?? null,
            'sort_order' => $param['sort_order'] ?? 0,
        ];
        return $this->save($data);
    }

    public function updateRecord($id, $param = [])
    {
        $data = [
            'company' => $param['company'] ?? null,
            'role' => $param['role'] ?? null,
            'type' => $param['type'] ?? null,
            'location' => $param['location'] ?? null,
            'start_date' => $param['start_date'] ?? null,
            'end_date' => $param['end_date'] ?? null,
            'is_current' => self::pgBool($param['is_current'] ?? null),
            'description' => $param['description'] ?? null,
            'tech_stack' => $param['tech_stack'] ?? null,
            'sort_order' => $param['sort_order'] ?? null,
        ];
        return $this->update($id, $data);
    }
}
