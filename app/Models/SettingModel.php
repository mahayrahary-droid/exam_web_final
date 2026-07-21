<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['key', 'value'];
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $updatedField = 'updated_at';
    protected $createdField = null;

    public function getValue(string $key, $default = null)
    {
        $row = $this->where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    public function setValue(string $key, string $value): void
    {
        $existing = $this->where('key', $key)->first();
        if ($existing) {
            $this->update($existing->id, ['value' => $value]);
            return;
        }

        $this->insert(['key' => $key, 'value' => $value]);
    }

    public function getExternalTransferCommissionPercent(): float
    {
        return (float) ($this->getValue('external_transfer_commission_percent', '0') ?: 0);
    }

    public function getInternalTransferFeePromotionPercent(): float
    {
        return(float) ($this->getValue('internal_tranfer_fee_promotion_percent', '0') ?: 0);
    }
}
