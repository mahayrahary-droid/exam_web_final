<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class Clients extends BaseController
{
    public function index()
    {
        $clientModel = new ClientModel();
        $clients = $clientModel->orderBy('created_at', 'DESC')->findAll();

        $data['clients'] = $clients;
        $data['title'] = 'Clients';
        $data['subtitle'] = 'Situation des comptes clients';

        return view('operator/clients', $data);
    }

    public function create()
    {
        $rules = [
            'phone' => 'required|regex_match[/^[0-9]{10}$/]|is_unique[clients.phone]',
            'name'  => 'permit_empty|max_length[255]',
            'balance' => 'permit_empty|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model = new ClientModel();
        $model->save([
            'phone'   => $this->request->getPost('phone'),
            'name'    => $this->request->getPost('name'),
            'balance' => $this->request->getPost('balance') ?: 0,
        ]);

        return redirect()->back()->with('success', 'Client ajouté');
    }

    public function toggle(int $id)
    {
        $model = new ClientModel();
        $client = $model->find($id);

        $model->update($id, [
            'is_active' => $client->is_active ? 0 : 1,
        ]);

        return redirect()->back()->with('success', 'Statut du client changé');
    }

    public function delete(int $id)
    {
        $model = new ClientModel();
        $client = $model->find($id);

        if (!$client) {
            return redirect()->back()->with('error', 'Client introuvable.');
        }

        $txModel = new TransactionModel();
        $txModel->where('client_id', $id)->delete();

        $model->delete($id);

        return redirect()->back()->with('success', 'Client ' . $client->phone . ' supprimé');
    }
}
