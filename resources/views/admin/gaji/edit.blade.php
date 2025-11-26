@extends('layouts.app')

@section('title', 'Edit Gaji - SMP Negeri 3 Wonosobo')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-edit"></i> Edit Gaji Pegawai</h1>
</div>

<!-- Action Buttons -->
<div class="action-buttons">
    <a href="{{ route('admin.gaji.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3 style="margin: 0;">Form Edit Gaji</h3>
    </div>
    <div class="card-body">
        <!-- Info Pegawai -->
        <div class="card" style="margin-bottom: 20px; background: var(--light-blue);">
            <div class="card-body" style="padding: 15px;">
                <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);">
                    <i class="fas fa-user"></i> Informasi Pegawai
                </h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <strong>Nama:</strong>
                        <span>{{ $gaji->pegawai->nama }}</span>
                    </div>
                    <div>
                        <strong>Jabatan:</strong>
                        <span>{{ $gaji->pegawai->jabatan }}</span>
                    </div>
                    <div>
                        <strong>Bulan:</strong>
                        <span>{{ $gaji->bulan_format }}</span>
                    </div>
                    <div>
                        <strong>Dibuat:</strong>
                        <span>{{ $gaji->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.gaji.update', $gaji->id) }}" method="POST" id="gajiForm">
            @csrf @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="gaji_pokok">Gaji Pokok <span style="color: var(--danger-color);">*</span></label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-secondary);">Rp</span>
                        <input type="number" name="gaji_pokok" id="gaji_pokok" 
                               class="form-control @error('gaji_pokok') is-invalid @enderror" 
                               value="{{ old('gaji_pokok', $gaji->gaji_pokok) }}" 
                               placeholder="0" 
                               min="0" 
                               step="1000"
                               style="padding-left: 35px;"
                               required>
                    </div>
                    @error('gaji_pokok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tunjangan">Tunjangan</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-secondary);">Rp</span>
                        <input type="number" name="tunjangan" id="tunjangan" 
                               class="form-control @error('tunjangan') is-invalid @enderror" 
                               value="{{ old('tunjangan', $gaji->tunjangan) }}" 
                               placeholder="0" 
                               min="0" 
                               step="1000"
                               style="padding-left: 35px;">
                    </div>
                    @error('tunjangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Total Gaji Display -->
            <div class="form-group">
                <label>Total Gaji</label>
                <div style="background: var(--light-blue); padding: 15px; border-radius: var(--border-radius); border: 2px solid var(--primary-blue);">
                    <h3 style="margin: 0; color: var(--primary-blue); text-align: center;" id="totalGajiDisplay">{{ $gaji->total_gaji_format }}</h3>
                </div>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="3" 
                          class="form-control @error('keterangan') is-invalid @enderror" 
                          placeholder="Tambahkan keterangan jika diperlukan..." 
                          maxlength="1000">{{ old('keterangan', $gaji->keterangan) }}</textarea>
                <small style="color: var(--text-secondary);">Maksimal 1000 karakter</small>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="background: #fff3cd; padding: 15px; border-radius: var(--border-radius); margin-bottom: 20px; border-left: 4px solid var(--warning-color);">
                <h4 style="margin: 0 0 10px 0; color: #856404;">
                    <i class="fas fa-exclamation-triangle"></i> Perhatian
                </h4>
                <p style="margin: 0; color: #856404;">
                    Anda sedang mengedit data gaji untuk <strong>{{ $gaji->pegawai->nama }}</strong> 
                    pada bulan <strong>{{ $gaji->bulan_format }}</strong>. 
                    Pastikan perubahan yang dilakukan sudah benar sebelum menyimpan.
                </p>
            </div>

            <div style="display: flex; gap: 10px; justify-content: end;">
                <a href="{{ route('admin.gaji.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Gaji
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gajiPokokInput = document.getElementById('gaji_pokok');
    const tunjanganInput = document.getElementById('tunjangan');
    const totalGajiDisplay = document.getElementById('totalGajiDisplay');

    // Function to calculate total salary
    function calculateTotal() {
        const gajiPokok = parseFloat(gajiPokokInput.value) || 0;
        const tunjangan = parseFloat(tunjanganInput.value) || 0;
        const total = gajiPokok + tunjangan;
        
        totalGajiDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Event listeners
    gajiPokokInput.addEventListener('input', calculateTotal);
    tunjanganInput.addEventListener('input', calculateTotal);

    // Initialize
    calculateTotal();
});
</script>
@endpush