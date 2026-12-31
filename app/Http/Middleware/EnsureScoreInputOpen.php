<?php

namespace App\Http\Middleware;

use App\Models\ScoreInputSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureScoreInputOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! ScoreInputSetting::current()->enabled) {
            return redirect()->route('siswa.scores.index', ['semester' => $request->integer('semester')])
                ->with('error', 'Input nilai ditutup. Perubahan atau pengajuanmu tidak disimpan.');
        }

        return $next($request);
    }
}
