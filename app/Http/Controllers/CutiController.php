<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CutiController extends Controller
{
    /**
     * Display a listing of all cuti for admin
     */
    public function index(Request $request)
    {
        $query = Cuti::with(['pegawai', 'admin']);
        
        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $cuti = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Append query parameters to pagination links
        $cuti->appends($request->query());

        return view('admin.cuti.index', compact('cuti'));
    }

    /**
     * Display a listing of cuti for specific pegawai
     */
    public function pegawaiIndex()
    {
        $pegawaiId = Auth::guard('pegawai')->user()->pegawai->id;
        $cuti = Cuti::with(['admin'])
                   ->where('pegawai_id', $pegawaiId)
                   ->orderBy('created_at', 'desc')
                   ->paginate(10);

        return view('pegawai.cuti.index', compact('cuti'));
    }

    /**
     * Show the form for creating a new cuti
     */
    public function create()
    {
        return view('pegawai.cuti.create');
    }

    /**
     * Store a newly created cuti in storage
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_cuti' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|max:1000'
        ], [
            'jenis_cuti.required' => 'Jenis cuti harus diisi',
            'tanggal_mulai.required' => 'Tanggal mulai harus diisi',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh kurang dari hari ini',
            'tanggal_selesai.required' => 'Tanggal selesai harus diisi',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh kurang dari tanggal mulai',
            'alasan.required' => 'Alasan cuti harus diisi',
            'alasan.max' => 'Alasan cuti maksimal 1000 karakter'
        ]);

        $pegawaiAccount = Auth::guard('pegawai')->user();
        $pegawaiId = $pegawaiAccount->pegawai->id;
        
        // Hitung jumlah hari
        $tanggalMulai = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $tanggalMulai->diffInDays($tanggalSelesai) + 1;

        Cuti::create([
            'pegawai_id' => $pegawaiId,
            'jenis_cuti' => $request->jenis_cuti,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jumlah_hari' => $jumlahHari,
            'alasan' => $request->alasan,
            'status' => 'pending'
        ]);

        return redirect()->route('pegawai.cuti.index')
                        ->with('success', 'Pengajuan cuti berhasil disubmit dan menunggu persetujuan admin.');
    }

    /**
     * Display the specified cuti
     */
    public function show(Cuti $cuti)
    {
        // Check if admin or the owner pegawai
        if (Auth::guard('web')->check()) {
            return view('admin.cuti.show', compact('cuti'));
        } elseif (Auth::guard('pegawai')->check() && $cuti->pegawai_id == Auth::guard('pegawai')->user()->pegawai->id) {
            return view('pegawai.cuti.show', compact('cuti'));
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Update the specified cuti status (admin only)
     */
    public function updateStatus(Request $request, Cuti $cuti)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:500'
        ], [
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status tidak valid',
            'catatan_admin.max' => 'Catatan admin maksimal 500 karakter'
        ]);

        $cuti->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
            'disetujui_oleh' => Auth::guard('web')->id(),
            'tanggal_disetujui' => now()
        ]);

        $statusText = $request->status == 'disetujui' ? 'disetujui' : 'ditolak';
        
        return redirect()->route('admin.cuti.index')
                        ->with('success', "Pengajuan cuti berhasil {$statusText}.");
    }

    /**
     * Remove the specified cuti from storage (pegawai can only delete pending)
     */
    public function destroy(Cuti $cuti)
    {
        // Check if pegawai owns this cuti and it's still pending
        if (Auth::guard('pegawai')->check()) {
            if ($cuti->pegawai_id != Auth::guard('pegawai')->user()->pegawai->id) {
                abort(403, 'Unauthorized action.');
            }
            
            if ($cuti->status != 'pending') {
                return redirect()->route('pegawai.cuti.index')
                               ->with('error', 'Hanya pengajuan cuti dengan status pending yang dapat dihapus.');
            }
        }

        $cuti->delete();

        if (Auth::guard('web')->check()) {
            return redirect()->route('admin.cuti.index')
                           ->with('success', 'Data cuti berhasil dihapus.');
        } else {
            return redirect()->route('pegawai.cuti.index')
                           ->with('success', 'Pengajuan cuti berhasil dihapus.');
        }
    }
}
