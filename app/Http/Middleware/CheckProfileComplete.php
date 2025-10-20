<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === 'ortu') {
                $requiredFields = ['nik', 'alamat', 'no_hp'];
                $isProfileComplete = true;
                foreach ($requiredFields as $field) {
                    if (empty($user->$field)) {
                        $isProfileComplete = false;
                        break;
                    }
                }

                if (!$isProfileComplete && !$request->routeIs('ortu.profile.edit',Auth::user()->id)) {
                    session()->flash('showProfileIncompleteAlert', true);
                    return redirect()->route('ortu.profile.edit',Auth::user()->id);
                }
            }
        }

        return $next($request);
    }
}
