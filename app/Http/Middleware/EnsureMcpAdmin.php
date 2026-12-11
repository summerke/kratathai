<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Only shop admins may use the MCP server, even when someone else holds a valid token.
 */
class EnsureMcpAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('api');

        abort_unless($user instanceof User && $user->is_admin, 403, 'Only shop admins have access.');

        return $next($request);
    }
}
