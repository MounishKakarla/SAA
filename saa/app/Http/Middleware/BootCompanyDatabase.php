<?php

namespace App\Http\Middleware;

use App\Models\Company;
use App\Providers\AppServiceProvider;
use Closure;
use Illuminate\Http\Request;

/**
 * Registers the company's dedicated DB connection before processing the route.
 * Expects {company} route parameter.
 */
class BootCompanyDatabase
{
    public function handle(Request $request, Closure $next): mixed
    {
        $company = $request->route('company');

        if ($company instanceof Company && $company->db_provisioned) {
            AppServiceProvider::registerCompanyConnection(
                $company->id,
                $company->getDatabaseName()
            );
        }

        return $next($request);
    }
}
