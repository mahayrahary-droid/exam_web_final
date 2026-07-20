<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'phone', 'name', 'balance', 'is_active'
    ];
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function findByPhone(string $phone)
    {
        return $this->where('phone', $phone)->first();
    }

    public function getGains()
    {
        return $this->db->table('transactions')
            ->select('operation_types.name as operation, COALESCE(SUM(fee), 0) as total_gains')
            ->join('operation_types', 'operation_types.id = transactions.operation_type_id')
            ->where('fee >', 0)
            ->groupBy('operation_types.name')
            ->orderBy('total_gains', 'DESC')
            ->get()
            ->getResult();
    }
}
