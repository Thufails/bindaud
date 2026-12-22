<?php

namespace App\Http\Controllers;

use App\Models\Entitas;
use App\Services\AnalisisService;
use Illuminate\Http\Request;

class DashboardAnalisisController extends Controller
{
    public function __construct(private AnalisisService $analisis) {}

    public function index(Request $request)
    {
        $kdEntitas    = $request->get('kd_entitas', 'C0');
        $tanggalAwal  = $request->get('tanggal_awal', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->get('tanggal_akhir', now()->toDateString());

        $data = $this->analisis->bangun($kdEntitas, $tanggalAwal, $tanggalAkhir);

        return view('dashboard.analisis', array_merge($data, [
            'kdEntitas'    => $kdEntitas,
            'tanggalAwal'  => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'entitasList'  => Entitas::orderBy('kd_entitas')->get(),
        ]));
    }
}