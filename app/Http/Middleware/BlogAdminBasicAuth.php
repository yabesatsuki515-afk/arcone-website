<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlogAdminBasicAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedUser = (string) config('blog.admin_user');
        $expectedPassword = (string) config('blog.admin_password');

        if ($expectedUser === '' || $expectedPassword === '') {
            abort(500, 'BLOG admin credentials are not configured.');
        }

        $providedUser = (string) $request->getUser();
        $providedPassword = (string) $request->getPassword();

        if (! hash_equals($expectedUser, $providedUser) || ! hash_equals($expectedPassword, $providedPassword)) {
            return response('Authentication Required', 401, [
                'WWW-Authenticate' => 'Basic realm="Blog Admin"',
            ]);
        }

        return $next($request);
    }
}
