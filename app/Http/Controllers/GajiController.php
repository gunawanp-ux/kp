<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel; // ✅ tambahkan ini

class GajiController extends Controller
{
    /**
     * Display a listing of all gaji for admin
     */
    public function index(Request $request)
    {
        $query = Gaji::with(['pegawai', 'admin']);

        // Filter berdasarkan bulan jika ada
        if ($request->has('bulan') && $request->bulan != '') {
            $query->where('bulan', $request->bulan);
        }

        $gaji = $query->orderBy('bulan', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        // Append query parameters to pagination links
        $gaji->appends($request->query());

        // Get available months for filter
        $bulanTersedia = Gaji::getBulanTersedia();
        $total_pegawai = Pegawai::count();

        return view('admin.gaji.index', compact('gaji', 'bulanTersedia', 'total_pegawai'));
    }

    /**
     * Display a listing of gaji for specific pegawai
     */
    public function pegawaiIndex()
    {
        $pegawaiId = Auth::guard('pegawai')->user()->pegawai->id;
        $gaji = Gaji::with(['admin'])
                   ->where('pegawai_id', $pegawaiId)
                   ->orderBy('bulan', 'desc')
                   ->paginate(10);

        return view('pegawai.gaji.index', compact('gaji'));
    }

    /**
     * Show the form for creating a new gaji
     */
    public function create(Request $request)
    {
        $bulanSekarang = date('Y-m');
        $bulanFilter = $request->get('bulan', $bulanSekarang);

        // Get pegawai yang belum memiliki gaji untuk bulan yang dipilih
        $pegawaiTersedia = Pegawai::whereNotIn('id', function($query) use ($bulanFilter) {
            $query->select('pegawai_id')
                  ->from('gaji')
                  ->where('bulan', $bulanFilter);
        })->orderBy('nama')->get();

        return view('admin.gaji.create', compact('pegawaiTersedia', 'bulanFilter'));
    }

    /**
     * Store a newly created gaji in storage
     */
    public function store(Request $request)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawais,id',
            'bulan' => 'required|string|regex:/^\d{4}-\d{2}$/',
            'gaji_pokok' => 'required|numeric|min:0|max:999999999999.99',
            'tunjangan' => 'nullable|numeric|min:0|max:999999999999.99',
            'keterangan' => 'nullable|string|max:1000'
        ]);

        // Check if gaji already exists for this pegawai and bulan
        $existingGaji = Gaji::where('pegawai_id', $request->pegawai_id)
                           ->where('bulan', $request->bulan)
                           ->first();

        if ($existingGaji) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Gaji untuk pegawai ini pada bulan tersebut sudah ada.');
        }

        $tunjangan = $request->tunjangan ?? 0;
        $totalGaji = $request->gaji_pokok + $tunjangan;

        Gaji::create([
            'pegawai_id' => $request->pegawai_id,
            'bulan' => $request->bulan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $tunjangan,
            'total_gaji' => $totalGaji,
            'keterangan' => $request->keterangan,
            'dibuat_oleh' => Auth::guard('web')->id()
        ]);

        return redirect()->route('admin.gaji.index')
                        ->with('success', 'Data gaji berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified gaji
     */
    public function edit(Gaji $gaji)
    {
        return view('admin.gaji.edit', compact('gaji'));
    }

    /**
     * Update the specified gaji in storage
     */
    public function update(Request $request, Gaji $gaji)
    {
        $request->validate([
            'gaji_pokok' => 'required|numeric|min:0|max:999999999999.99',
            'tunjangan' => 'nullable|numeric|min:0|max:999999999999.99',
            'keterangan' => 'nullable|string|max:1000'
        ]);

        $tunjangan = $request->tunjangan ?? 0;
        $totalGaji = $request->gaji_pokok + $tunjangan;

        $gaji->update([
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $tunjangan,
            'total_gaji' => $totalGaji,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('admin.gaji.index')
                        ->with('success', 'Data gaji berhasil diperbarui.');
    }

    /**
     * Remove the specified gaji from storage
     */
    public function destroy(Gaji $gaji)
    {
        $gaji->delete();

        if (Auth::guard('web')->check()) {
            return redirect()->route('admin.gaji.index')
                           ->with('success', 'Data gaji berhasil dihapus.');
        } else {
            return redirect()->route('pegawai.gaji.index')
                           ->with('success', 'Data gaji berhasil dihapus.');
        }
    }

    /**
     * Get pegawai data for AJAX
     */
    public function getPegawaiData(Request $request)
    {
        $pegawai = Pegawai::find($request->pegawai_id);

        if ($pegawai) {
            return response()->json([
                'success' => true,
                'data' => [
                    'nama' => $pegawai->nama,
                    'jabatan' => $pegawai->jabatan,
                    'nuptk' => $pegawai->nuptk
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Pegawai tidak ditemukan'
        ]);
    }

    /**
     * Generate PDF slip gaji
     */
    public function cetakSlipGaji(Gaji $gaji)
    {
        if (Auth::guard('pegawai')->check()) {
            if ($gaji->pegawai_id != Auth::guard('pegawai')->user()->pegawai->id) {
                abort(403, 'Unauthorized action.');
            }
        }

        $data = [
            'gaji' => $gaji,
            'pegawai' => $gaji->pegawai,
            'bulan_format' => $gaji->bulan_format
        ];

        $pdf = Pdf::loadView('pdf.slip-gaji', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Slip_Gaji_' . str_replace(' ', '_', $gaji->pegawai->nama) . '_' . $gaji->bulan . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get available pegawai for selected month (AJAX)
     */
    public function getAvailablePegawai(Request $request)
    {
        $bulan = $request->get('bulan');

        if (!$bulan) {
            return response()->json([
                'success' => false,
                'message' => 'Bulan tidak valid'
            ]);
        }

        $pegawaiTersedia = Pegawai::whereNotIn('id', function($query) use ($bulan) {
            $query->select('pegawai_id')
                  ->from('gaji')
                  ->where('bulan', $bulan);
        })->orderBy('nama')->get(['id', 'nama', 'jabatan']);

        return response()->json([
            'success' => true,
            'data' => $pegawaiTersedia
        ]);
    }

    /**
     * Import data gaji dari file Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.mimes' => 'Format file harus Excel (.xlsx, .xls) atau CSV.',
            'file.max' => 'Ukuran file maksimal 2MB.'
        ]);

        try {
            Excel::import(new \App\Imports\GajiImport, $request->file('file'));

            return redirect()->route('admin.gaji.index')
                ->with('success', 'Data gaji berhasil diimpor dari file Excel.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat impor: ' . $e->getMessage());
        }
    }
}
