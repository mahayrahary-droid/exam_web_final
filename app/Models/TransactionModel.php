<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'client_id', 'operation_type_id', 'amount', 'fee',
        'reference', 'description', 'direction'
    ];
    protected $returnType = 'object';
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';

    public function getByClient(int $clientId)
    {
        return $this->db->table('transactions t')
            ->select('t.*, o.name as operation_name')
            ->join('operation_types o', 'o.id = t.operation_type_id')
            ->where('t.client_id', $clientId)
            ->orderBy('t.created_at', 'DESC')
            ->get()
            ->getResult();
    }

    public function totalGains()
    {
        return $this->db->table('transactions')
            ->selectSum('fee', 'total')
            ->where('direction', 'debit')
            ->get()
            ->getRow();
    }
}
