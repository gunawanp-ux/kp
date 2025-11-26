@extends('layouts.app')

@section('title', 'Ajukan Cuti Baru - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-plus"></i> Ajukan Cuti Baru</h1>
</div>

<!-- Action Buttons -->
<div class="action-buttons">
    <a href="{{ route('pegawai.cuti.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3 style="margin: 0;">Form Pengajuan Cuti</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('pegawai.cuti.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="jenis_cuti">Jenis Cuti <span style="color: var(--danger-color);">*</span></label>
                <select name="jenis_cuti" id="jenis_cuti" class="form-control @error('jenis_cuti') is-invalid @enderror" required>
                    <option value="">Pilih Jenis Cuti</option>
                    <option value="Cuti Tahunan" {{ old('jenis_cuti') == 'Cuti Tahunan' ? 'selected' : '' }}>Cuti Tahunan</option>
                    <option value="Cuti Sakit" {{ old('jenis_cuti') == 'Cuti Sakit' ? 'selected' : '' }}>Cuti Sakit</option>
                    <option value="Cuti Melahirkan" {{ old('jenis_cuti') == 'Cuti Melahirkan' ? 'selected' : '' }}>Cuti Melahirkan</option>
                    <option value="Cuti Haji/Umroh" {{ old('jenis_cuti') == 'Cuti Haji/Umroh' ? 'selected' : '' }}>Cuti Haji/Umroh</option>
                    <option value="Cuti Besar" {{ old('jenis_cuti') == 'Cuti Besar' ? 'selected' : '' }}>Cuti Besar</option>
                    <option value="Cuti Alasan Penting" {{ old('jenis_cuti') == 'Cuti Alasan Penting' ? 'selected' : '' }}>Cuti Alasan Penting</option>
                    <option value="Cuti Bersama" {{ old('jenis_cuti') == 'Cuti Bersama' ? 'selected' : '' }}>Cuti Bersama</option>
                </select>
                @error('jenis_cuti')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai <span style="color: var(--danger-color);">*</span></label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                           class="form-control @error('tanggal_mulai') is-invalid @enderror"
                           value="{{ old('tanggal_mulai') }}"
                           min="{{ date('Y-m-d') }}"
                           required>
                    @error('tanggal_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai <span style="color: var(--danger-color);">*</span></label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                           class="form-control @error('tanggal_selesai') is-invalid @enderror"
                           value="{{ old('tanggal_selesai') }}"
                           min="{{ date('Y-m-d') }}"
                           required>
                    @error('tanggal_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Jumlah Hari</label>
                <input type="text" id="jumlah_hari_display" class="form-control" readonly
                       placeholder="Akan dihitung otomatis setelah memilih tanggal"
                       style="background-color: #f8f9fa;">
            </div>

            <div class="form-group">
                <label for="alasan">Alasan Cuti <span style="color: var(--danger-color);">*</span></label>
                <textarea name="alasan" id="alasan" rows="4"
                          class="form-control @error('alasan') is-invalid @enderror"
                          placeholder="Jelaskan alasan pengajuan cuti Anda..."
                          maxlength="1000" required>{{ old('alasan') }}</textarea>
                <small style="color: var(--text-secondary);">Maksimal 1000 karakter</small>
                @error('alasan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: end;">
                <a href="{{ route('pegawai.cuti.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Ajukan Cuti
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    const jumlahHariDisplay = document.getElementById('jumlah_hari_display');

    function hitungJumlahHari() {
        if (tanggalMulai.value && tanggalSelesai.value) {
            const mulai = new Date(tanggalMulai.value);
            const selesai = new Date(tanggalSelesai.value);

            if (selesai >= mulai) {
                const diffTime = Math.abs(selesai - mulai);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                jumlahHariDisplay.value = diffDays + ' hari';
                jumlahHariDisplay.style.color = 'var(--success-color)';
                jumlahHariDisplay.style.fontWeight = 'bold';
            } else {
                jumlahHariDisplay.value = 'Tanggal tidak valid';
                jumlahHariDisplay.style.color = 'var(--danger-color)';
            }
        } else {
            jumlahHariDisplay.value = '';
        }
    }

    // Update tanggal selesai minimum ketika tanggal mulai berubah
    tanggalMulai.addEventListener('change', function() {
        tanggalSelesai.min = this.value;
        if (tanggalSelesai.value && tanggalSelesai.value < this.value) {
            tanggalSelesai.value = this.value;
        }
        hitungJumlahHari();
    });

    tanggalSelesai.addEventListener('change', hitungJumlahHari);

    // Hitung jumlah hari jika ada nilai awal (dari old input)
    hitungJumlahHari();
});
</script>
@endpush
