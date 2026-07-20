<?php

namespace App\Models;

use CodeIgniter\Model;

class OperationTypeModel extends Model
{
    protected $table = 'operation_types';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code', 'name', 'description', 'is_active'
    ];
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getWithFees()
    {
        return $this->db->table('operation_types o')
            ->select('o.*, f.id as fee_id, f.min_amount, f.max_amount, f.flat_fee, f.percentage_fee')
            ->join('fee_scales f', 'f.operation_type_id = o.id', 'left')
            ->orderBy('o.id')
            ->orderBy('f.min_amount')
            ->get()
            ->getResult();
    }

    public function getFees(int $operationTypeId)
    {
        return $this->db->table('fee_scales')
            ->where('operation_type_id', $operationTypeId)
            ->orderBy('min_amount')
            ->get()
            ->getResult();
    }
}
