<?php

use App\Http\Middleware\EnsureMcpAdmin;
use App\Mcp\Servers\RestaurantServer;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;

/*
| MCP server for Claude (custom connector): {APP_URL}/mcp
| Sign-in through OAuth (Passport); the owner logs in with their admin account.
*/
Mcp::oauthRoutes();

// Client registration has to be public for Claude; limit abuse.
collect(Route::getRoutes()->getRoutes())
    ->first(fn (RoutingRoute $route): bool => $route->uri() === 'oauth/register' && in_array('POST', $route->methods(), true))
    ?->middleware('throttle:10,60');

Mcp::web('/mcp', RestaurantServer::class)
    ->middleware(['auth:api', EnsureMcpAdmin::class, 'throttle:120,1']);
