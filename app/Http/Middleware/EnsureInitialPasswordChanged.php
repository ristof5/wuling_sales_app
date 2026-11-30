<?php

namespace App\Http\Middleware;

use App\Filament\Pages\ForcePasswordChange;
use App\Models\MasterUser;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInitialPasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Filament::auth()->user();

        if (! $user instanceof MasterUser || ! $user->requiresInitialPasswordChange()) {
            return $next($request);
        }

        if ($this->isAllowedRequest($request)) {
            return $next($request);
        }

        return redirect()->to(ForcePasswordChange::getUrl());
    }

    protected function isAllowedRequest(Request $request): bool
    {
        $panel = Filament::getCurrentOrDefaultPanel();

        if ($panel === null) {
            return false;
        }

        $allowedRouteNames = [
            $panel->generateRouteName('pages.force-password-change'),
            $panel->generateRouteName('auth.logout'),
        ];

        if ($request->routeIs($allowedRouteNames)) {
            return true;
        }

        return $request->isMethod('POST')
            && $request->hasHeader('X-Livewire')
            && str_contains((string) $request->headers->get('referer'), 'force-password-change');
    }
}
