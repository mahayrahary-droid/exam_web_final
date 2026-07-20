<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\PrefixModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('client_id')) {
            return redirect()->to('client/dashboard');
        }

        $data['title'] = 'Connexion';
        return view('client/login', $data);
    }

    public function authenticate()
    {
        $phone = $this->request->getPost('phone');

        if (!preg_match('/^[0-9]{10}$/', $phone)) {
            return redirect()->back()->with('error', 'Numéro de téléphone invalide (10 chiffres requis).');
        }

        $prefixModel = new PrefixModel();
        $prefixCodes = $prefixModel->where('is_active', 1)->where('type', 'own')->findColumn('code');

        if (!$prefixCodes) {
            return redirect()->back()->with('error', 'Aucun préfixe de notre opérateur actif.');
        }

        $prefix = substr($phone, 0, 3);
        $valid = false;
        foreach ($prefixCodes as $code) {
            if ($prefix === $code) {
                $valid = true;
                break;
            }
        }

        if (!$valid) {
            return redirect()->back()->with('error', 'Ce numéro ne correspond pas à notre opérateur (préfixes 033 ou 037).');
        }

        $clientModel = new ClientModel();
        $client = $clientModel->findByPhone($phone);

        if (!$client) {
            $clientModel->save([
                'phone' => $phone,
                'balance' => 0,
            ]);
            $client = $clientModel->findByPhone($phone);
        }

        if (!$client->is_active) {
            return redirect()->back()->with('error', 'Votre compte est désactivé. Veuillez contacter l\'opérateur.');
        }

        session()->set([
            'client_id'    => $client->id,
            'client_phone' => $client->phone,
            'client_name'  => $client->name,
        ]);

        return redirect()->to('client/dashboard')->with('success', 'Bienvenue ' . ($client->name ?? $client->phone));
    }

    public function logout()
    {
        session()->remove(['client_id', 'client_phone', 'client_name']);
        return redirect()->to('client/login')->with('success', 'Vous êtes déconnecté.');
    }
}
