<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $prefixes = [
            ['code' => '033', 'label' => 'Notre opérateur', 'type' => 'own'],
            ['code' => '037', 'label' => 'Notre opérateur', 'type' => 'own'],
            ['code' => '034', 'label' => 'Autre opérateur (Mvola)', 'type' => 'other'],
            ['code' => '038', 'label' => 'Autre opérateur (Mvola)', 'type' => 'other'],
        ];

        foreach ($prefixes as $p) {
            $db->table('prefixes')->insert($p);
        }

        $db->table('settings')->insert([
            'key' => 'external_transfer_commission_percent',
            'value' => '2',
        ]);

        $op_types = [
            ['code' => 'deposit', 'name' => 'Dépôt', 'description' => 'Dépôt d\'argent sur le compte'],
            ['code' => 'withdrawal', 'name' => 'Retrait', 'description' => 'Retrait d\'argent du compte'],
            ['code' => 'transfer', 'name' => 'Transfert', 'description' => 'Transfert d\'argent entre comptes'],
        ];

        foreach ($op_types as $ot) {
            $db->table('operation_types')->insert($ot);
        }

        $fees = [
            [2, 0, 10000, 100],
            [2, 10001, 50000, 200],
            [2, 50001, 100000, 500],
            [2, 100001, 500000, 1000],
            [2, 500001, 9999999, 2000],
            [3, 0, 10000, 50],
            [3, 10001, 50000, 100],
            [3, 50001, 100000, 300],
            [3, 100001, 500000, 500],
            [3, 500001, 9999999, 1000],
        ];

        foreach ($fees as $f) {
            $db->table('fee_scales')->insert([
                'operation_type_id' => $f[0],
                'min_amount' => $f[1],
                'max_amount' => $f[2],
                'flat_fee'   => $f[3],
            ]);
        }

        $clients = [
            ['phone' => '0331234567', 'name' => 'Aina Rakoto', 'balance' => 500000],
            ['phone' => '0379876543', 'name' => 'Tiana Herizo', 'balance' => 250000],
            ['phone' => '0335556677', 'name' => 'Kanto Rajaona', 'balance' => 125000],
            ['phone' => '0341122334', 'name' => 'Tojo Manana', 'balance' => 75000],
        ];

        foreach ($clients as $c) {
            $db->table('clients')->insert($c);
        }

        $transactions = [
            [1, 1, 50000, 0, 0, null, 0, 'DEP-001', 'test', 'credit'],
            [1, 1, 75000, 0, 0, null, 0, 'DEP-002', 'test', 'credit'],
            [1, 2, 10000, 100, 0, null, 0, 'WIT-001', 'Retrait Dahab', 'debit'],
            [2, 3, 15000, 100, 0, '0335556677', 0, 'TRF-001', 'Vers Kanto', 'debit'],
            [3, 1, 15000, 0, 0, null, 0, 'DEP-003', 'reception', 'credit'],
            [1, 2, 50000, 200, 0, null, 0, 'WIT-002', 'retrait', 'debit'],
            [1, 3, 20000, 100, 400, '0349988776', 1, 'TRF-EXT-001', 'Transfert vers autre opérateur', 'debit'],
        ];

        foreach ($transactions as $t) {
            $db->table('transactions')->insert([
                'client_id' => $t[0],
                'operation_type_id' => $t[1],
                'amount' => $t[2],
                'fee' => $t[3],
                'commission' => $t[4],
                'recipient_phone' => $t[5],
                'is_external' => $t[6],
                'reference' => $t[7],
                'description' => $t[8],
                'direction' => $t[9],
            ]);
        }
    }
}
