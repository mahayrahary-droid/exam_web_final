<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class Gains extends BaseController
{
    public function index()
    {
        $clientModel = new ClientModel();
        $transactionModel = new TransactionModel();

        $data['gains'] = $clientModel->getGains();
        $data['total_gains'] = $transactionModel->totalGains();
        $recent = $transactionModel->orderBy('created_at', 'DESC')->limit(50)->findAll();

        $clients = new \App\Models\ClientModel();
        $ops = new \App\Models\OperationTypeModel();
        $clientMap = [];
        foreach ($clients->findAll() as $c) {
            $clientMap[$c->id] = $c;
        }
        $opMap = [];
        foreach ($ops->findAll() as $o) {
            $opMap[$o->id] = $o;
        }

        $data['recent_tx'] = $recent;
        $data['client_map'] = $clientMap;
        $data['op_map'] = $opMap;
        $data['title'] = 'Gains';
        $data['subtitle'] = 'Situation des gains via les frais';

        return view('operator/gains', $data);
    }
}
