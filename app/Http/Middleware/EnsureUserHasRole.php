<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * ตรวจสอบสิทธิ์การเข้าถึงตามบทบาทผู้ใช้ (Server-side RBAC Enforcement: NFR-SEC-03)
 */
class EnsureUserHasRole
{
    /**
     * ตรวจสอบว่าผู้ใช้ที่ล็อกอินอยู่มีบทบาทตรงกับที่อนุญาตหรือไม่
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
        }

        return $next($request);
    }
}
