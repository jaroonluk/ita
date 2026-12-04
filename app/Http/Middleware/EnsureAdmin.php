<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $email = session('admin_email');

        if (! is_string($email) || $email === '' || ! Admin::allows($email)) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
