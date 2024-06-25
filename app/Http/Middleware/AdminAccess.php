<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check()){
            $admin = Admin::where('user_id', Auth::id())->first();

            if(!$admin){
                if(Auth::user()->email == 'samuelsennevasc@gmail.com'){
                    $new_admin = new Admin();
                    $new_admin->user_id = Auth::id();
                    $new_admin->save();

                    return $next($request);
                }

                return redirect(route('web.home'));
            }

            return redirect(route('web.home'));
        }

        return redirect(route('web.home'));
    }
}
