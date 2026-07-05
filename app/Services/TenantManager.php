<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Facades\DB;

class TenantManager
{

    public function switchToTenant(Client $client): void
    {
        if (app()->environment('testing') && $client->db_name === config('database.connections.mysql.database')) {
            config(['database.default' => 'mysql']);
            return;
        }

        config([
            'database.connections.tenant.host' => $client->db_server,
            'database.connections.tenant.port' => $client->db_port,
            'database.connections.tenant.database' => $client->db_name,
            'database.connections.tenant.username' => $client->db_user,
            'database.connections.tenant.password' => $client->db_password ?? '',
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');

        config(['database.default' => 'tenant']);
        DB::purge(config('database.default'));
    }
}
