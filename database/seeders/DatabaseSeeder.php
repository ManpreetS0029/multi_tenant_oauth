<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(ClientSeeder::class);

        $tenantManager = new \App\Services\TenantManager();
        $clients = \App\Models\Client::all();

        foreach ($clients as $client) {
            $tenantManager->switchToTenant($client);

            $email = match ($client->client_code) {
                'ibm' => 'ibmuser@gmail.com',
                'hcl' => 'hcluser@gmail.com',
                'infosys' => 'infyuser@gmail.com',
                default => 'tenant@example.com'
            };

            $name = match ($client->client_code) {
                'ibm' => 'IBM User',
                'hcl' => 'HCL User',
                'infosys' => 'Infosys User',
                default => 'Tenant User'
            };

            \App\Models\User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => \Illuminate\Support\Facades\Hash::make('password'),
                ]
            );
        }
    }
}
