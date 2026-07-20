<?php

namespace App\Models;

use CodeIgniter\Model;

class FeeScaleModel extends Model
{
    protected $table = 'fee_scales';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'operation_type_id', 'min_amount', 'max_amount', 'flat_fee'
    ];
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
