<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CheckExpiredAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        // Jika user sudah login
        if (Auth::check()) {
            $user = Auth::user();

            // Jika user bukan admin DAN tanggal expired-nya sudah lewat dari hari ini
            if ($user->role !== 'admin' && $user->expired_at && Carbon::now()->greaterThan($user->expired_at)) {
                Auth::logout(); // Keluarkan user secara otomatis
                
                return redirect()->route('login')->with('error', 'Masa aktif akun Anda (1 minggu) sudah habis. Silakan bayar perpanjangan untuk mendapatkan akses kembali.');
            }
        }

        return $next($request);
    }
}
