<?php

namespace App\Http\Middleware;

use App\Models\Client;
use App\Services\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    protected TenantManager $tenantManager;

    public function __construct(TenantManager $tenantManager)
    {
        $this->tenantManager = $tenantManager;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $clientCode = null;
        if ($request->has('client_code')) {
            $clientCode = $request->input('client_code');
        } elseif ($request->header('X-Client-Code')) {
            $clientCode = $request->header('X-Client-Code');
        }

        if (!$clientCode && $request->hasSession() && $request->session()->has('client_code')) {
            $clientCode = $request->session()->get('client_code');
        }
        if ($clientCode) {
            $client = Client::where('client_code', $clientCode)->first();
            if ($client) {
                $this->tenantManager->switchToTenant($client);
            }
        }

        return $next($request);
    }
}
