<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\ClientModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $clientModel = new ClientModel();

        $data['total_clients'] = $clientModel->where('is_active', 1)->countAllResults();
        $totals = $clientModel->selectSum('balance')->get()->getRow();
        $data['total_balance'] = $totals->balance ?? 0;
        $data['gains'] = $clientModel->getGains();

        $txModel = new \App\Models\TransactionModel();
        $totalGains = $txModel->totalGains();
        $data['total_gains'] = $totalGains->total ?? 0;

        $data['title'] = 'Tableau de bord';

        return view('operator/dashboard', $data);
    }
}
