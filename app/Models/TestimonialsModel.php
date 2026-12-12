<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\RawSql;

class TestimonialsModel extends Model
{
    protected $table            = 'testimonials';
    protected $primaryKey       = 'testimonial_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'testimonial_id',
        'name',
        'role',
        'company',
        'avatar',
        'message',
        'rating',
        'is_featured',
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
            'name' => 'required|max_length[250]',
            'message' => 'required',
        ];
    }

    public function createTestimonial($param = [])
    {
        $data = [
            'testimonial_id' => getGUID(),
            'name' => $param['name'],
            'role' => $param['role'] ?? null,
            'company' => $param['company'] ?? null,
            'avatar' => $param['avatar'] ?? null,
            'message' => $param['message'],
            'rating' => $param['rating'] ?? 5,
            'is_featured' => self::pgBool(!empty($param['is_featured']) ? 1 : 0),
        ];
        return $this->save($data);
    }

    public function updateRecord($id, $param = [])
    {
        $data = [
            'name' => $param['name'] ?? null,
            'role' => $param['role'] ?? null,
            'company' => $param['company'] ?? null,
            'avatar' => $param['avatar'] ?? null,
            'message' => $param['message'] ?? null,
            'rating' => $param['rating'] ?? null,
            'is_featured' => self::pgBool($param['is_featured'] ?? null),
        ];
        return $this->update($id, $data);
    }
}
