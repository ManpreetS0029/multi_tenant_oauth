<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'client_code' => 'ibm',
                'db_server' => '127.0.0.1',
                'db_port' => '3306',
                'db_name' => 'multitenant_ibm',
                'db_user' => 'root',
                'db_password' => '',
            ],
            [
                'client_code' => 'hcl',
                'db_server' => '127.0.0.1',
                'db_port' => '3306',
                'db_name' => 'multitenant_hcl',
                'db_user' => 'root',
                'db_password' => '',
            ],
            [
                'client_code' => 'infosys',
                'db_server' => '127.0.0.1',
                'db_port' => '3306',
                'db_name' => 'multitenant_infosys',
                'db_user' => 'root',
                'db_password' => '',
            ],
        ];

        foreach ($clients as $clientData) {
            Client::updateOrCreate(
                ['client_code' => $clientData['client_code']],
                $clientData
            );
        }
    }
}
