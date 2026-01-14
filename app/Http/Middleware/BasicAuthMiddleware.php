<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BasicAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Получаем логин и пароль из заголовка
        $user = $request->getUser();
        $password = $request->getPassword();

        if (
            $user !== env('AUTH_USERNAME', 'null') ||
            $password !== env('AUTH_PASSWORD', 'null')
        ) {
            return response('Access denied.', 401)
                ->header('WWW-Authenticate', 'Basic realm="Admin Area"');
        }

        return $next($request);
    }
}
