<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixModel extends Model
{
    protected $table = 'prefixes';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code', 'label', 'type', 'is_active'
    ];
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActiveByType(string $type): array
    {
        return $this->where('is_active', 1)
            ->where('type', $type)
            ->orderBy('code')
            ->findAll();
    }

    public function findByCode(string $code)
    {
        return $this->where('code', $code)->first();
    }

    public function getPrefixTypeForPhone(string $phone): ?string
    {
        $prefixCode = substr($phone, 0, 3);
        $prefix = $this->where('code', $prefixCode)->where('is_active', 1)->first();

        return $prefix ? $prefix->type : null;
    }
}
