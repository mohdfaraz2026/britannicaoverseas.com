<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminLoggedIn
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next): Response
  {
    // Not logged in at all?
    if (!Auth::check()) {
      return redirect('admin/login');
    }
    // if (!session()->has('adminLoggedIn')) {
    //   return redirect('admin/login');
    // }
    return $next($request);
  }
}
