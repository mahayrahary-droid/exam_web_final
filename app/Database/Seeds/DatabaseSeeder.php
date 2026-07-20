<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $prefixes = [
            ['code' => '033', 'label' => 'Orange Money'],
            ['code' => '034', 'label' => 'Orange Money'],
            ['code' => '037', 'label' => 'Airtel Money'],
            ['code' => '038', 'label' => 'Airtel Money'],
        ];

        foreach ($prefixes as $p) {
            $db->table('prefixes')->insert($p);
        }

        $op_types = [
            ['code' => 'deposit', 'name' => 'Dépôt', 'description' => 'Dépôt d\'argent sur le compte'],
            ['code' => 'withdrawal', 'name' => 'Retrait', 'description' => 'Retrait d\'argent du compte'],
            ['code' => 'transfer', 'name' => 'Transfert', 'description' => 'Transfert d\'argent entre comptes'],
        ];

        foreach ($op_types as $i => $ot) {
            $db->table('operation_types')->insert($ot);
        }

        $fees = [
            [1, 0, 10000, 100, 0],
            [1, 10001, 50000, 200, 0],
            [1, 50001, 100000, 500, 0],
            [1, 100001, 500000, 1000, 0],
            [1, 500001, 9999999, 2000, 0],
            [2, 0, 10000, 50, 0],
            [2, 10001, 50000, 100, 0],
            [2, 50001, 100000, 300, 0],
            [2, 100001, 500000, 500, 0],
            [2, 500001, 9999999, 1000, 0],
        ];

        foreach ($fees as $f) {
            $db->table('fee_scales')->insert([
                'operation_type_id' => $f[0],
                'min_amount' => $f[1],
                'max_amount' => $f[2],
                'flat_fee'   => $f[3],
                'percentage_fee' => $f[4],
            ]);
        }

        $clients = [
            ['phone' => '0331234567', 'name' => 'Aina Rakoto', 'balance' => 500000],
            ['phone' => '0379876543', 'name' => 'Tiana Herizo', 'balance' => 250000],
            ['phone' => '0335556677', 'name' => 'Kanto Rajaona', 'balance' => 125000],
            ['phone' => '0341122334', 'name' => 'Tojo Manana', 'balance' => 75000],
            ['phone' => '0340000999', 'name' => null, 'balance' => 0],
        ];

        foreach ($clients as $c) {
            $db->table('clients')->insert($c);
        }

        $transactions = [
            [1, 1, 50000, 0, 'DEP-001', 'test', 'credit'],
            [2, 1, 75000, 0, 'DEP-002', 'test', 'credit'],
            [1, 2, 10000, 100, 'WIT-001', 'Retrait Dahab', 'debit'],
            [2, 3, 15000, 100, 'TRF-001', 'Vers Kanto', 'debit'],
            [3, 1, 15000, 0, 'DEP-003', 'reception', 'credit'],
            [1, 2, 50000, 200, 'WIT-002', 'retrait', 'debit'],
        ];

        foreach ($transactions as $t) {
            $db->table('transactions')->insert([
                'client_id' => $t[0],
                'operation_type_id' => $t[1],
                'amount' => $t[2],
                'fee' => $t[3],
                'reference' => $t[4],
                'description' => $t[5],
                'direction' => $t[6],
            ]);
        }
    }
}
