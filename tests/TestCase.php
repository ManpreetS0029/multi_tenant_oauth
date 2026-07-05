<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\ClientRepository;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Configure a default database name for the 'tenant' connection so standard models work during tests
        config([
            'database.connections.tenant.database' => config('database.connections.mysql.database'),
        ]);

        // Dynamically create a test client in the master database pointing to the master database itself
        // so that email detection works for dynamically created test users in standard tests.
        \App\Models\Client::updateOrCreate(
            ['client_code' => 'test'],
            [
                'db_server' => config('database.connections.mysql.host', '127.0.0.1'),
                'db_port' => config('database.connections.mysql.port', '3306'),
                'db_name' => config('database.connections.mysql.database', 'multitenant_master_db'),
                'db_user' => config('database.connections.mysql.username', 'root'),
                'db_password' => config('database.connections.mysql.password', ''),
            ]
        );

        // Programmatically ensure a Passport Personal Access Client exists
        $clientCount = DB::connection('mysql')
            ->table('oauth_clients')
            ->where('grant_types', 'like', '%personal_access%')
            ->count();

        if ($clientCount === 0) {
            $clientRepository = new ClientRepository();
            $clientRepository->createPersonalAccessGrantClient(
                'Personal Access Client'
            );
        }
    }
}
