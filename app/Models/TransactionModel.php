<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'client_id', 'operation_type_id', 'amount', 'fee', 'commission',
        'recipient_phone', 'is_external', 'reference', 'description', 'direction'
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
            ->select('COALESCE(SUM(fee + commission), 0) as total', false)
            ->where('direction', 'debit')
            ->get()
            ->getRow();
    }

    public function getGainsByScope(): array
    {
        $internal = $this->db->table('transactions t')
            ->select('o.name as operation, COALESCE(SUM(t.fee), 0) as total_gains', false)
            ->join('operation_types o', 'o.id = t.operation_type_id')
            ->where('t.direction', 'debit')
            ->where('t.is_external', 0)
            ->where('t.fee >', 0)
            ->groupBy('o.name')
            ->orderBy('total_gains', 'DESC')
            ->get()
            ->getResult();

        $externalFees = (float) ($this->db->table('transactions')
            ->selectSum('fee', 'total')
            ->where('direction', 'debit')
            ->where('is_external', 1)
            ->get()
            ->getRow()->total ?? 0);

        $externalCommission = (float) ($this->db->table('transactions')
            ->selectSum('commission', 'total')
            ->where('direction', 'debit')
            ->where('is_external', 1)
            ->get()
            ->getRow()->total ?? 0);

        return [
            'internal' => $internal,
            'external_fees' => $externalFees,
            'external_commission' => $externalCommission,
            'external_total' => $externalFees + $externalCommission,
        ];
    }

    public function getAmountsToSendByRecipient(): array
    {
        $rows = $this->db->table('transactions t')
            ->select(
                't.recipient_phone, SUBSTR(t.recipient_phone, 1, 3) as prefix_code, p.label as prefix_label, '
                . 'COALESCE(SUM(t.amount), 0) as total_amount, '
                . 'COALESCE(SUM(t.commission), 0) as total_commission, '
                . 'COALESCE(SUM(t.amount + t.commission), 0) as amount_to_send, '
                . 'COUNT(*) as transfer_count',
                false
            )
            ->join('prefixes p', 'p.code = SUBSTR(t.recipient_phone, 1, 3)', 'left')
            ->where('t.direction', 'debit')
            ->where('t.is_external', 1)
            ->where('t.recipient_phone IS NOT NULL')
            ->groupBy('t.recipient_phone, prefix_code, p.label')
            ->orderBy('t.recipient_phone')
            ->get()
            ->getResult();

        $total = 0.0;
        foreach ($rows as $row) {
            $total += (float) $row->amount_to_send;
        }

        return [
            'by_recipient' => $rows,
            'total' => $total,
        ];
    }
}
