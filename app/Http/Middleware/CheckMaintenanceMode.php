<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;
use App\Enums\UserRole;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isMaintenance = Setting::where('key', 'maintenance_mode')->first()?->value === '1';

        if ($isMaintenance) {
            // Allow login/logout/password/livewire/vite routes so people can authenticating
            if (
                $request->is('login') || 
                $request->is('logout') || 
                $request->is('password/*') ||
                $request->is('_debugbar/*')
            ) {
                return $next($request);
            }

            // Exclude Administrator
            if (auth()->check() && auth()->user()->role === UserRole::ADMINISTRATOR) {
                return $next($request);
            }

            // For Tourism Officers
            if (auth()->check() && auth()->user()->role === UserRole::TOURISM_OFFICER) {
                return response()->view('errors.officer-maintenance', [], 503);
            }

            // For Public Guests
            return response()->view('errors.public-maintenance', [], 503);
        }

        return $next($request);
    }
}
