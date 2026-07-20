<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\OperationTypeModel;
use App\Models\FeeScaleModel;
use App\Models\SettingModel;

class Operations extends BaseController
{
    public function index()
    {
        $opModel = new OperationTypeModel();
        $opTypes = $opModel->orderBy('id')->findAll();

        $feeModel = new FeeScaleModel();
        $feesByOp = [];

        foreach ($opTypes as $op) {
            $feesByOp[$op->id] = $feeModel->where('operation_type_id', $op->id)
                ->orderBy('min_amount')
                ->findAll();
        }

        $data['operation_types'] = $opTypes;
        $data['fees_by_op'] = $feesByOp;

        $settingModel = new SettingModel();
        $data['external_commission_percent'] = $settingModel->getExternalTransferCommissionPercent();
        $data['title'] = 'Barèmes des frais';

        return view('operator/operations', $data);
    }

    private function validateFeeScales(array $data, ?int $feeId = null): ?string
    {
        $min = (float) ($data['min_amount'] ?? 0);
        $max = isset($data['max_amount']) && $data['max_amount'] !== '' ? (float) $data['max_amount'] : null;

        if ($min < 0 || ($max !== null && $max < 0)) {
            return 'Les montants ne peuvent pas être négatifs';
        }

        if ($max !== null && $max <= $min) {
            return 'Le montant max doit être supérieur au montant min';
        }

        if (!isset($data['operation_type_id'])) {
            return null;
        }

        $feeModel = new FeeScaleModel();
        $existing = $feeModel->where('operation_type_id', $data['operation_type_id'])
            ->orderBy('min_amount')
            ->findAll();

        $newStart = $min;
        $newEnd = $max ?? PHP_FLOAT_MAX;

        foreach ($existing as $fee) {
            if ($feeId !== null && (int) $fee->id === $feeId) {
                continue;
            }

            $existStart = (float) $fee->min_amount;
            $existEnd = $fee->max_amount !== null ? (float) $fee->max_amount : PHP_FLOAT_MAX;

            if ($newStart < $existEnd && $newEnd > $existStart) {
                return 'Cette tranche chevauche une tranche existante (' . number_format($existStart, 0, ',', ' ') . ' - ' . ($fee->max_amount !== null ? number_format((float) $fee->max_amount, 0, ',', ' ') : '∞') . ' Ar)';
            }
        }

        return null;
    }

    public function addFee(int $operationType)
    {
        $rules = [
            'min_amount' => 'required|numeric',
            'max_amount' => 'permit_empty|numeric',
            'flat_fee'   => 'permit_empty|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'operation_type_id' => $operationType,
            'min_amount'     => $this->request->getPost('min_amount') ?: 0,
            'max_amount'     => $this->request->getPost('max_amount'),
            'flat_fee'       => $this->request->getPost('flat_fee') ?: 0,
        ];

        $error = $this->validateFeeScales($data);
        if ($error) {
            return redirect()->back()->with('errors', [$error]);
        }

        $feeModel = new FeeScaleModel();
        $feeModel->save($data);

        return redirect()->back()->with('success', 'Barème ajouté');
    }

    public function updateFee(int $feeId)
    {
        $rules = [
            'min_amount' => 'required|numeric',
            'max_amount' => 'permit_empty|numeric',
            'flat_fee'   => 'permit_empty|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $feeModel = new FeeScaleModel();
        $existingFee = $feeModel->find($feeId);

        $data = [
            'operation_type_id' => $existingFee->operation_type_id,
            'min_amount'     => $this->request->getPost('min_amount') ?: 0,
            'max_amount'     => $this->request->getPost('max_amount'),
            'flat_fee'       => $this->request->getPost('flat_fee') ?: 0,
        ];

        $error = $this->validateFeeScales($data, $feeId);
        if ($error) {
            return redirect()->back()->with('errors', [$error]);
        }

        $feeModel->update($feeId, $data);

        return redirect()->back()->with('success', 'Barème mis à jour');
    }

    public function deleteFee(int $feeId)
    {
        $feeModel = new FeeScaleModel();
        $feeModel->delete($feeId);

        return redirect()->back()->with('success', 'Barème supprimé');
    }

    public function updateCommission()
    {
        $rules = [
            'external_transfer_commission_percent' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $settingModel = new SettingModel();
        $settingModel->setValue(
            'external_transfer_commission_percent',
            (string) $this->request->getPost('external_transfer_commission_percent')
        );

        return redirect()->back()->with('success', 'Commission pour transferts vers autres opérateurs mise à jour');
    }
}
