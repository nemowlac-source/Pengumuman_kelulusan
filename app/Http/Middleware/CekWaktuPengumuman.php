<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Pengaturan;
use Carbon\Carbon;

class CekWaktuPengumuman
{
    public function handle(Request $request, Closure $next): Response
    {
        $pengaturan = Pengaturan::where('nama_pengaturan', 'jadwal_buka')->first();

        if ($pengaturan && $pengaturan->waktu_pengumuman) {
            $waktuBuka = Carbon::parse($pengaturan->waktu_pengumuman);
            if (Carbon::now()->lessThan($waktuBuka)) {
                return redirect()->route('menunggu');
            }
        }

        return $next($request);
    }
}
