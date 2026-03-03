<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\GkoinSetoran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SetoranController extends Controller
{
    public function index(Request $request): View
    {
        [$month, $year] = $this->resolvePeriod($request);

        $user = $request->user();
        $dusun = $user->gkoinDusun;

        abort_if(! $dusun, 403);

        $setoran = GkoinSetoran::where('dusun_id', $dusun->id)
            ->where('bulan', $month)
            ->where('tahun', $year)
            ->first();

        return view('petugas.setoran', [
            'month' => $month,
            'year' => $year,
            'dusun' => $dusun,
            'setoran' => $setoran,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $dusunId = (int) $user->gkoin_dusun_id;

        abort_if($dusunId <= 0, 403);

        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2100'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'penyetor' => ['nullable', 'string', 'max:120'],
            'tanggal_setor' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
        ]);

        GkoinSetoran::updateOrCreate(
            [
                'dusun_id' => $dusunId,
                'bulan' => (int) $validated['bulan'],
                'tahun' => (int) $validated['tahun'],
            ],
            [
                'nominal' => (int) $validated['nominal'],
                'penyetor' => $validated['penyetor'] ?: $user->name,
                'tanggal_setor' => $validated['tanggal_setor'] ?: now()->toDateString(),
                'catatan' => $validated['catatan'] ?: null,
            ]
        );

        return redirect()->route('petugas.setoran.index', [
            'month' => (int) $validated['bulan'],
            'year' => (int) $validated['tahun'],
        ])->with('status', 'Setoran berhasil dikirim ke admin utama.');
    }

    private function resolvePeriod(Request $request): array
    {
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        $month = max(1, min(12, $month));
        $year = max(2020, min(2100, $year));

        return [$month, $year];
    }
}
