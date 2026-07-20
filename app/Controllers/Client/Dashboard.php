<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\OperationTypeModel;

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
        $senderId = session('client_id');

        if ($destPhone === session('client_phone')) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas faire un transfert vers votre propre compte.');
        }

        $clientModel = new ClientModel();
        $sender = $clientModel->find($senderId);
        $destClient = $clientModel->findByPhone($destPhone);

        if (!$destClient) {
            return redirect()->back()->with('error', 'Destinataire introuvable. Ce numéro n\'est pas enregistré.');
        }

        if (!$destClient->is_active) {
            return redirect()->back()->with('error', 'Le destinataire a un compte désactivé.');
        }

        $operationTypeModel = new OperationTypeModel();
        $transfertType = $operationTypeModel->where('code', 'transfer')->first();

        if (!$transfertType) {
            return redirect()->back()->with('error', 'Type d\'opération transfert introuvable.');
        }

        $fee = $this->calculateFee($transfertType->id, $amount);
        $total = $amount + $fee;

        if ($sender->balance < $total) {
            return redirect()->back()->with('error', "Solde insuffisant. Vous avez besoin de {$total} Ar.");
        }

        $newSenderBalance = $sender->balance - $total;
        $newDestBalance = $destClient->balance + $amount;

        $clientModel->update($sender->id, ['balance' => $newSenderBalance]);
        $clientModel->update($destClient->id, ['balance' => $newDestBalance]);

        $txModel = new TransactionModel();
        $ref = uniqid('TRF-');

        $txModel->save([
            'client_id'         => $sender->id,
            'operation_type_id' => $transfertType->id,
            'amount'            => $amount,
            'fee'               => $fee,
            'reference'         => $ref,
            'description'       => 'Transfert vers ' . $destPhone,
            'direction'         => 'debit',
        ]);

        $ref2 = uniqid('TRF-');
        $txModel->save([
            'client_id'         => $destClient->id,
            'operation_type_id' => $transfertType->id,
            'amount'            => $amount,
            'fee'               => 0,
            'reference'         => $ref2,
            'description'       => 'Transfert de ' . session('client_phone'),
            'direction'         => 'credit',
        ]);

        return redirect()->to('client/dashboard')->with('success', "Transfert de {$amount} Ar vers {$destPhone} effectué (frais: {$fee} Ar).");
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
}
