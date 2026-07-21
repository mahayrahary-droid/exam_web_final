<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\OperationTypeModel;
use App\Models\PrefixModel;
use App\Models\SettingModel;

class Dashboard extends BaseController
{
    private function requireAuth()
    {
        if (!session('client_id')) {
            return redirect()->to('client/login')->with('error', 'Veuillez vous connecter.');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        $clientModel = new ClientModel();
        $client = $clientModel->find(session('client_id'));

        $txModel = new TransactionModel();
        $transactions = $txModel->getByClient(session('client_id'));

        $data['client'] = $client;
        $data['transactions'] = array_slice($transactions, 0, 5);
        $data['title'] = 'Tableau de bord';
        return view('client/dashboard', $data);
    }

    public function depot()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();
        $data['title'] = 'Dépôt';
        return view('client/depot', $data);
    }

    public function doDepot()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();

        if (!$this->validate(['amount' => 'required|numeric|greater_than[0]'])) {
            return redirect()->back()->with('error', 'Montant invalide.');
        }

        $amount = (float) $this->request->getPost('amount');

        $clientModel = new ClientModel();
        $client = $clientModel->find(session('client_id'));
        $newBalance = $client->balance + $amount;
        $clientModel->update($client->id, ['balance' => $newBalance]);

        $operationTypeModel = new OperationTypeModel();
        $depotType = $operationTypeModel->where('code', 'deposit')->first();

        $txModel = new TransactionModel();
        $ref = uniqid('DEP-');

        $fee = 0;

        $txModel->save([
            'client_id'         => $client->id,
            'operation_type_id' => $depotType->id,
            'amount'            => $amount,
            'fee'               => $fee,
            'reference'         => $ref,
            'description'       => 'Dépôt en ligne',
            'direction'         => 'credit',
        ]);

        return redirect()->to('client/dashboard')->with('success', "Dépôt de {$amount} Ar effectué. Nouveau solde : {$newBalance} Ar.");
    }

    public function retrait()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();
        $data['title'] = 'Retrait';
        return view('client/retrait', $data);
    }

    public function doRetrait()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();

        if (!$this->validate(['amount' => 'required|numeric|greater_than[0]'])) {
            return redirect()->back()->with('error', 'Montant invalide.');
        }

        $amount = (float) $this->request->getPost('amount');

        $clientModel = new ClientModel();
        $client = $clientModel->find(session('client_id'));

        $operationTypeModel = new OperationTypeModel();
        $retraitType = $operationTypeModel->where('code', 'withdrawal')->first();

        if (!$retraitType) {
            return redirect()->back()->with('error', 'Type d\'opération retrait introuvable.');
        }

        $fee = $this->calculateFee($retraitType->id, $amount);
        $total = $amount + $fee;

        if ($client->balance < $total) {
            return redirect()->back()->with('error', "Solde insuffisant. Vous avez besoin de {$total} Ar (montant: {$amount} Ar + frais: {$fee} Ar).");
        }

        $newBalance = $client->balance - $total;
        $clientModel->update($client->id, ['balance' => $newBalance]);

        $txModel = new TransactionModel();
        $ref = uniqid('WIT-');

        $txModel->save([
            'client_id'         => $client->id,
            'operation_type_id' => $retraitType->id,
            'amount'            => $amount,
            'fee'               => $fee,
            'reference'         => $ref,
            'description'       => 'Retrait en ligne',
            'direction'         => 'debit',
        ]);

        return redirect()->to('client/dashboard')->with('success', "Retrait de {$amount} Ar effectué (frais: {$fee} Ar). Nouveau solde : {$newBalance} Ar.");
    }

    public function transfert()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();
        $data['title'] = 'Transfert';
        return view('client/transfert', $data);
    }

    public function doTransfert()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();

        $rules = [
            'destinataire' => 'required|regex_match[/^[0-9]{10}$/]',
            'amount'       => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return redirect()->back()->with('error', reset($errors));
        }

        $destPhone = $this->request->getPost('destinataire');
        $amount = (float) $this->request->getPost('amount');
        $includeFee = (bool) $this->request->getPost('include_fee');
        $senderId = session('client_id');

        if ($destPhone === session('client_phone')) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas faire un transfert vers votre propre compte.');
        }

        $prefixModel = new PrefixModel();
        $destPrefixType = $prefixModel->getPrefixTypeForPhone($destPhone);

        if ($destPrefixType === null) {
            return redirect()->back()->with('error', 'Le numéro destinataire ne correspond à aucun préfixe actif.');
        }

        $clientModel = new ClientModel();
        $sender = $clientModel->find($senderId);

        $operationTypeModel = new OperationTypeModel();
        $transfertType = $operationTypeModel->where('code', 'transfer')->first();

        if (!$transfertType) {
            return redirect()->back()->with('error', 'Type d\'opération transfert introuvable.');
        }

        $fee = $this->calculateFee($transfertType->id, $amount);

        if ($destPrefixType == 'own') {
            $settingModel = new SettingModel();
            $promotionPercent = $settingModel->getInternalTransferFeePromotionPercent();
            if ($promotionPercent > 0) {
                $fee = round($fee * (1 - $promotionPercent / 100), 2);
            }
        }

        if ($destPrefixType === 'other') {
            return $this->processExternalTransfer($sender, $destPhone, $amount, $fee, $transfertType, $clientModel);
        }

        $destClient = $clientModel->findByPhone($destPhone);

        if (!$destClient) {
            return redirect()->back()->with('error', 'Destinataire introuvable. Ce numéro n\'est pas enregistré.');
        }

        if (!$destClient->is_active) {
            return redirect()->back()->with('error', 'Le destinataire a un compte désactivé.');
        }

        if ($includeFee) {
            $retraitFee = $this->calculateFeeForRetrait($amount);
            $amountSent = $amount + $retraitFee;
            $total = $amount + $fee + $retraitFee;
        } else {
            $amountSent = $amount;
            $total = $amount + $fee;
        }

        if ($sender->balance < $total) {
            return redirect()->back()->with('error', "Solde insuffisant. Vous avez besoin de {$total} Ar.");
        }

        $newSenderBalance = $sender->balance - $total;
        $clientModel->update($sender->id,['balance' => $newSenderBalance]);

        $savingsResult = $clientModel->applySavings($destClient->id,$amountSent);
        $destSavings = $savingsResult['savings'];
        $destmain = $savingsResult['main'];

        $txModel = new TransactionModel();
        $ref = uniqid('TRF-');

        $txModel->save([
            'client_id'         => $sender->id,
            'operation_type_id' => $transfertType->id,
            'amount'            => $amount,
            'fee'               => $fee,
            'commission'        => 0,
            'recipient_phone'   => $destPhone,
            'is_external'       => 0,
            'reference'         => $ref,
            'description'       => 'Transfert vers ' . $destPhone . ($includeFee ? ' (frais de retrait inclus)' : ''),
            'direction'         => 'debit',
        ]);

        $ref2 = uniqid('TRF-');
        $txModel->save([
            'client_id'         => $destClient->id,
            'operation_type_id' => $transfertType->id,
            'amount'            => $amountSent,
            'fee'               => 0,
            'commission'        => 0,
            'recipient_phone'   => session('client_phone'),
            'is_external'       => 0,
            'reference'         => $ref2,
            'description'       => 'Transfert de ' . session('client_phone') . ($includeFee ? ' (frais de retrait inclus)' : ''),
            'direction'         => 'credit',
        ]);

        $msg = "Transfert de {$amount} Ar vers {$destPhone} effectué (frais de transfert: {$fee} Ar).";
        if ($includeFee) {
            $msg .= " Frais de retrait offerts: {$retraitFee} Ar. Destinataire reçoit {$amountSent} Ar.";
        }
        return redirect()->to('client/dashboard')->with('success', $msg);
    }

    private function processExternalTransfer($sender, string $destPhone, float $amount, float $fee, $transfertType, ClientModel $clientModel)
    {
        $settingModel = new SettingModel();
        $percent = $settingModel->getExternalTransferCommissionPercent();
        $commission = round($amount * $percent / 100, 2);
        $total = $amount + $fee;

        if ($sender->balance < $total) {
            return redirect()->back()->with('error', "Solde insuffisant. Vous avez besoin de {$total} Ar (montant: {$amount} Ar + frais: {$fee} Ar).");
        }

        $newSenderBalance = $sender->balance - $total;
        $clientModel->update($sender->id, ['balance' => $newSenderBalance]);

        $amountToSend = $amount + $commission;

        $txModel = new TransactionModel();
        $ref = uniqid('TRF-EXT-');

        $txModel->save([
            'client_id'         => $sender->id,
            'operation_type_id' => $transfertType->id,
            'amount'            => $amount,
            'fee'               => $fee,
            'commission'        => $commission,
            'recipient_phone'   => $destPhone,
            'is_external'       => 1,
            'reference'         => $ref,
            'description'       => 'Transfert vers autre opérateur ' . $destPhone,
            'direction'         => 'debit',
        ]);

        return redirect()->to('client/dashboard')->with(
            'success',
            "Transfert de {$amount} Ar vers {$destPhone} (autre opérateur) effectué. Frais: {$fee} Ar, commission: {$commission} Ar. Montant à remettre: {$amountToSend} Ar."
        );
    }

    public function doTransfertMultiple()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();

        $rules = [
            'num_recipients' => 'required|numeric|greater_than[1]|less_than[11]',
            'total_amount'   => 'required|numeric|greater_than[0]',
            'recipients'     => 'required',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return redirect()->back()->with('error', reset($errors));
        }

        $numRecipients = (int) $this->request->getPost('num_recipients');
        $totalAmount = (float) $this->request->getPost('total_amount');
        $recipients = $this->request->getPost('recipients');
        $includeFee = (bool) $this->request->getPost('include_fee');

        if (count($recipients) !== $numRecipients) {
            return redirect()->back()->with('error', 'Le nombre de destinataires ne correspond pas.');
        }

        foreach ($recipients as $phone) {
            if (!preg_match('/^[0-9]{10}$/', $phone)) {
                return redirect()->back()->with('error', 'Numéro invalide: ' . $phone);
            }
        }

        $senderId = session('client_id');
        $clientModel = new ClientModel();
        $sender = $clientModel->find($senderId);

        $operationTypeModel = new OperationTypeModel();
        $transfertType = $operationTypeModel->where('code', 'transfer')->first();

        if (!$transfertType) {
            return redirect()->back()->with('error', 'Type d\'opération transfert introuvable.');
        }

        $prefixModel = new PrefixModel();
        $amountPerRecipient = $totalAmount / $numRecipients;

        $totalFeeAll = 0;
        $totalCommissionAll = 0;
        $totalDeducted = 0;
        $internalCount = 0;
        $externalCount = 0;
        $results = [];

        foreach ($recipients as $phone) {
            $destPrefixType = $prefixModel->getPrefixTypeForPhone($phone);
            if ($destPrefixType === null) {
                return redirect()->back()->with('error', "Le numéro {$phone} ne correspond à aucun préfixe actif.");
            }

            if ($destPrefixType === 'other') {
                $settingModel = new SettingModel();
                $percent = $settingModel->getExternalTransferCommissionPercent();
                $commission = round($amountPerRecipient * $percent / 100, 2);
                $fee = $this->calculateFee($transfertType->id, $amountPerRecipient);

                $settingModel = new SettingModel();
                $promotionPercent = $settingModel->getInternalTransferFeePromotionPercent();
                if ($promotionPercent > 0) {
                    $fee = round($fee * (1 - $promotionPercent / 100), 2);
                }

                $amountDeducted = $amountPerRecipient + $fee;


                $totalFeeAll += $fee;
                $totalCommissionAll += $commission;
                $totalDeducted += $amountDeducted;
                $externalCount++;
                $results[] = [
                    'phone' => $phone,
                    'type' => 'external',
                    'amount' => $amountPerRecipient,
                    'fee' => $fee,
                    'commission' => $commission,
                    'deducted' => $amountDeducted,
                    'amountToSend' => $amountPerRecipient + $commission,
                ];
            } else {
                $destClient = $clientModel->findByPhone($phone);
                if (!$destClient) {
                    return redirect()->back()->with('error', "Destinataire {$phone} introuvable. Ce numéro n'est pas enregistré.");
                }
                if (!$destClient->is_active) {
                    return redirect()->back()->with('error', "Le destinataire {$phone} a un compte désactivé.");
                }

                $fee = $this->calculateFee($transfertType->id, $amountPerRecipient);
                $totalFeeAll += $fee;

                if ($includeFee) {
                    $retraitFee = $this->calculateFeeForRetrait($amountPerRecipient);
                    $amountSent = $amountPerRecipient + $retraitFee;
                    $amountDeducted = $amountPerRecipient + $fee + $retraitFee;
                } else {
                    $amountSent = $amountPerRecipient;
                    $amountDeducted = $amountPerRecipient + $fee;
                }

                $totalDeducted += $amountDeducted;
                $internalCount++;
                $results[] = [
                    'phone' => $phone,
                    'type' => 'internal',
                    'amount' => $amountSent,
                    'fee' => $fee,
                    'commission' => 0,
                    'deducted' => $amountDeducted,
                    'destClient' => $destClient,
                ];
            }
        }

        if ($sender->balance < $totalDeducted) {
            return redirect()->back()->with('error', "Solde insuffisant. Vous avez besoin de {$totalDeducted} Ar.");
        }

        $newSenderBalance = $sender->balance - $totalDeducted;
        $clientModel->update($sender->id, ['balance' => $newSenderBalance]);

        $txModel = new TransactionModel();

        foreach ($results as $r) {
            $ref = uniqid('TRF-M-');

            $txModel->save([
                'client_id'         => $sender->id,
                'operation_type_id' => $transfertType->id,
                'amount'            => $r['amount'],
                'fee'               => $r['fee'],
                'commission'        => $r['commission'],
                'recipient_phone'   => $r['phone'],
                'is_external'       => $r['type'] === 'external' ? 1 : 0,
                'reference'         => $ref,
                'description'       => 'Transfert multiple vers ' . $r['phone'] . ($includeFee ? ' (frais inclus)' : ''),
                'direction'         => 'debit',
            ]);

            if ($r['type'] === 'internal') {
                $ref2 = uniqid('TRF-M-');
                $dc = $r['destClient'];
                $newDestBalance = $dc->balance + $r['amount'];
                $clientModel->update($dc->id, ['balance' => $newDestBalance]);

                $txModel->save([
                    'client_id'         => $dc->id,
                    'operation_type_id' => $transfertType->id,
                    'amount'            => $r['amount'],
                    'fee'               => 0,
                    'commission'        => 0,
                    'recipient_phone'   => session('client_phone'),
                    'is_external'       => 0,
                    'reference'         => $ref2,
                    'description'       => 'Transfert multiple de ' . session('client_phone'),
                    'direction'         => 'credit',
                ]);
            }
        }

        $msg = "Transfert multiple effectué vers {$numRecipients} destinataire(s). Total débité: {$totalDeducted} Ar.";
        if ($totalFeeAll > 0) $msg .= " Frais totaux: {$totalFeeAll} Ar.";
        if ($totalCommissionAll > 0) $msg .= " Commissions totales: {$totalCommissionAll} Ar.";

        return redirect()->to('client/dashboard')->with('success', $msg);
    }

    public function historique()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();

        $txModel = new TransactionModel();
        $transactions = $txModel->getByClient(session('client_id'));

        $data['transactions'] = $transactions;
        $data['title'] = 'Historique';
        return view('client/historique', $data);
    }

    public function updateName()
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        $name = $this->request->getPost('name');
        $clientModel = new ClientModel();
        $client = $clientModel->find(session('client_id'));
        $clientModel->update($client->id, ['name' => $name ?: null]);
        session()->set('client_name', $name);

        return redirect()->to('client/dashboard')->with('success', 'Nom mis à jour.');
    }

    private function calculateFee(int $operationTypeId, float $amount): float
    {
        $feeModel = new \App\Models\FeeScaleModel();
        $fee = $feeModel
            ->where('operation_type_id', $operationTypeId)
            ->where('min_amount <=', $amount)
            ->groupStart()
                ->where('max_amount >=', $amount)
                ->orWhere('max_amount IS NULL')
            ->groupEnd()
            ->first();

        return $fee ? (float) $fee->flat_fee : 0;
    }

    private function calculateFeeForRetrait(float $amount): float
    {
        $operationTypeModel = new \App\Models\OperationTypeModel();
        $retraitType = $operationTypeModel->where('code', 'withdrawal')->first();
        if (!$retraitType) {
            return 0;
        }
        return $this->calculateFee($retraitType->id, $amount);
    }

    private function updateClientName(): void
    {
        $name = $this->request->getPost('name');
        $clientModel = new ClientModel();
        $client = $clientModel->find(session('client_id'));
        if ($name && $name !== $client->name) {
            $clientModel->update($client->id, ['name' => $name]);
            session()->set('client_name', $name);
        }
    }

    public function epargne()
    {
        if ($redirect = $this->requireAuth()) return $redirect;
        $this->updateClientName();

        $clientModel = new ClientModel();
        $client = $clientModel->find(session('client_id'));

        $data['client'] = $client;
        $data['title'] = 'Epargne';
        return view('client/epargne', $data);
    }
    public function updateEpargne()
{
    if ($redirect = $this->requireAuth()) return $redirect;

    $percent = (float) $this->request->getPost('savings_percent');
    if ($percent <0 || $percent> 100) {
        return redirect()->back()->with('error','le pourcentage doit etre entre ) et 100.');
    }
    $clientModel = new ClientModel();
    $clientModel->update(session('client_id'),[
        'savings_percent' => $percent
    ]);
    
    return redirect()->to('client/epargne') -> with('success', 'Pourcentage mis a jour:' . $percent.'%');
}
}
