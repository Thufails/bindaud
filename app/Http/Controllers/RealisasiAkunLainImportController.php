<?php

namespace App\Http\Controllers;

use App\Exports\ErrorRealisasiExport;          // ← reuse dari import realisasi biasa
use App\Exports\TemplateRealisasiAkunLainExport;
use App\Imports\RealisasiAkunLainImport;
use App\Models\Entitas;
use App\Services\RealisasiAkunLainImportService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RealisasiAkunLainImportController extends Controller
{
    public function __construct(private RealisasiAkunLainImportService $service) {}

    // 1. FORM UPLOAD
    public function showUpload()
    {
        $entitasList = Entitas::orderBy('kd_entitas')->get();
        return view('realisasi-akun-lain.import.upload', compact('entitasList'));
    }

    // 2. UPLOAD → PREVIEW
    public function preview(Request $request)
    {
        $request->validate([
            'file'       => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
            'kd_entitas' => ['required', 'string', 'exists:entitas,kd_entitas'],
        ]);

        if (method_exists(auth()->user(), 'bolehAksesEntitas')
            && ! auth()->user()->bolehAksesEntitas($request->kd_entitas)) {
            abort(403, 'Anda tidak berwenang mengimpor data untuk entitas ini.');
        }

        $token    = bin2hex(random_bytes(16));
        $filename = "import_akun_lain_{$token}.xlsx";
        $request->file('file')->storeAs('imports', $filename);

        try {
            $import = new RealisasiAkunLainImport();
            Excel::import($import, storage_path('app/imports/' . $filename));

            $parsed = $this->service->parse($import->rows, $request->kd_entitas);

            cache()->put("import_akun_lain.{$token}", [
                'kd_entitas' => $request->kd_entitas,
                'user_id'    => auth()->id(),
                'valid'      => $parsed['valid'],
                'errors'     => $parsed['errors'],
                'filename'   => $filename,
            ], now()->addMinutes(30));

            return view('realisasi-akun-lain.import.preview', [
                'token'     => $token,
                'valid'     => $parsed['valid'],
                'errors'    => $parsed['errors'],
                'total'     => $parsed['total'],
                'kdEntitas' => $request->kd_entitas,
            ]);

        } catch (\Throwable $e) {
            $path = storage_path('app/imports/' . $filename);
            if (file_exists($path)) @unlink($path);

            \Log::error('Import akun lain preview error: ' . $e->getMessage());
            return back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }
    }

    // 3. KONFIRMASI → SIMPAN
    public function confirm(Request $request, string $token)
    {
        $data = cache()->get("import_akun_lain.{$token}");
        if (! $data) {
            return redirect()->route('realisasi-akun-lain.import.upload')
                ->with('error', 'Sesi import kadaluarsa. Silakan upload ulang.');
        }

        if ($data['user_id'] !== auth()->id()) {
            abort(403);
        }

        try {
            $result = $this->service->simpan($data['valid'], auth()->user()->email);
        } catch (\Throwable $e) {
            \Log::error('Import akun lain confirm error: ' . $e->getMessage());
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        } finally {
            cache()->forget("import_akun_lain.{$token}");
            $filePath = storage_path('app/imports/' . $data['filename']);
            if (file_exists($filePath)) @unlink($filePath);
        }

        return redirect()->route('target-realisasi-akun-lain.index')
            ->with('success', "Import berhasil. Baru: {$result['inserted']}, Diperbarui: {$result['updated']}.");
    }

    // 4. DOWNLOAD TEMPLATE
    public function downloadTemplate(Request $request)
    {
        $request->validate([
            'kd_entitas' => ['required', 'string', 'exists:entitas,kd_entitas'],
        ]);

        return Excel::download(
            new TemplateRealisasiAkunLainExport($request->kd_entitas),
            "template-import-realisasi-akun-lain-{$request->kd_entitas}.xlsx"
        );
    }

    // 5. DOWNLOAD ERROR
    public function downloadErrors(string $token)
    {
        $data = cache()->get("import_akun_lain.{$token}");
        if (! $data || $data['user_id'] !== auth()->id()) {
            abort(404, 'Sesi error tidak ditemukan atau kadaluarsa.');
        }

        return Excel::download(
            new ErrorRealisasiExport($data['errors']),
            'error-import-akun-lain.xlsx'
        );
    }
}