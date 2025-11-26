<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PegawaiExport;
use App\Models\PegawaiAccount;
use App\Models\Cuti;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class PegawaiController extends Controller
{
    // 🔹 Form login pegawai
    public function showLogin()
    {
        return view('pegawai.login');
    }

    // 🔹 Proses login pegawai
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('pegawai')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            return redirect()->route('pegawai.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // 🔹 Dashboard pegawai (menampilkan riwayat cuti)
    public function dashboard()
    {
        $pegawaiId = Auth::guard('pegawai')->id();

        // Ambil semua cuti berdasarkan pegawai yang login
        $riwayatCuti = Cuti::where('pegawai_id', $pegawaiId)
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('pegawai.dashboard', compact('riwayatCuti'));
    }

    // 🔹 Logout pegawai
    public function logout()
    {
        Auth::guard('pegawai')->logout();
        return redirect()->route('pegawai.login');
    }

    // 🔹 Tampilkan semua data pegawai
    public function index()
    {
        $pegawais = Pegawai::all();
        return view('pegawai', compact('pegawais'));
    }

    public function create()
    {
        return view('create-pegawai');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required|string|max:20',
            'jabatan' => 'required|string|max:255',
            'tanggal_mulai_kerja' => 'required|date',
            'status_pegawai' => 'required|string',
            'pendidikan_terakhir' => 'required|string|max:255',
            'nuptk' => 'nullable|string|max:100',
            'email' => 'required|email',
            'password' => 'nullable|string',
        ]);

        $tanggal_lahir = Carbon::parse($request->tanggal_lahir);
        $tanggal_pensiun = $tanggal_lahir->copy()->addYears(58);

        try {
            DB::beginTransaction();

            try {
                $pegawai = Pegawai::create([
                    'nama' => $request->nama,
                    'alamat' => $request->alamat,
                    'tempat_lahir' => $request->tempat_lahir,
                    'tanggal_lahir' => $tanggal_lahir,
                    'tanggal_pensiun' => $tanggal_pensiun,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'no_hp' => $request->no_hp,
                    'jabatan' => $request->jabatan,
                    'kontak' => $request->email,
                    'tanggal_mulai_kerja' => $request->tanggal_mulai_kerja,
                    'status_pegawai' => $request->status_pegawai,
                    'pendidikan_terakhir' => $request->pendidikan_terakhir,
                    'nuptk' => $request->nuptk,
                ]);

                PegawaiAccount::create([
                    'nama' => $request->nama,
                    'pegawai_id' => $pegawai->id,
                    'email' => $request->email,
                    'password' => bcrypt($request->password),
                ]);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    // 🔹 Tampilkan form edit pegawai
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('edit-pegawai', compact('pegawai'));
    }

    // 🔹 Update data pegawai
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required|string|max:20',
            'jabatan' => 'required|string|max:255',
            'tanggal_mulai_kerja' => 'required|date',
            'status_pegawai' => 'required|string',
            'pendidikan_terakhir' => 'required|string|max:255',
            'nuptk' => 'nullable|string|max:100',
            'email' => 'required|email',
            'password' => 'nullable|string',
        ]);

        $request->merge(['kontak' => $request->email]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update($request->all());

        $pegawai->account()->update([
            'email' => $request->email,
            'nama' => $request->nama,
        ]);

        if ($request->password) {
            $pegawai->account()->update([
                'password' => bcrypt($request->password),
            ]);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    // 🔹 Hapus data pegawai
    public function destroy($id)
    {
        Pegawai::findOrFail($id)->delete();
        PegawaiAccount::where('pegawai_id', $id)->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }

    // 🔹 Cetak PDF
    public function cetakPdf()
    {
        $pegawais = Pegawai::all();
        return Pdf::loadView('laporan', compact('pegawais'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-pegawai.pdf');
    }

    // 🔹 Export ke Excel
    public function cetakExcel()
    {
        return Excel::download(new PegawaiExport, 'laporan_pegawai.xlsx');
    }
}
