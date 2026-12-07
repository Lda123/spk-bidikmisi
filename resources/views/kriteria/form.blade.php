@extends('layouts.app')
@section('title', $item->exists ? 'Edit Kriteria '.$item->kode : 'Tambah Kriteria')
@section('content')

<form method="POST"
      action="{{ $item->exists ? route('kriteria.update', $item) : route('kriteria.store') }}"
      class="card overflow-hidden">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="card-body p-4">
        {{-- Header --}}
        <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1px solid #e8eaf1;">
            <div style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#8b5cf6,#ec4899);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-sliders2" style="color:white;font-size:24px;"></i>
            </div>
            <div>
                <h5 class="mb-0" style="font-weight:800;color:#1a1d29;">
                    {{ $item->exists ? 'Edit Kriteria '.$item->kode : 'Kriteria Baru' }}
                </h5>
                <p class="mb-0" style="font-size:12.5px;color:#7c839a;">
                    {{ $item->exists
                        ? 'Kode: '.$item->kode.' — dibuat '.($item->created_at?->format('d M Y') ?? '—')
                        : 'Tambahkan kriteria penilaian baru' }}
                </p>
            </div>
        </div>

        {{-- Fields --}}
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kode Kriteria</label>
                <input value="{{ $item->exists ? $item->kode : $kodeBerikutnya }}"
                       class="form-control" readonly>
                <small class="text-muted" style="font-size:11.5px;">
                    Dibuat otomatis dan tidak dapat diubah.
                </small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                <input name="nama"
                       value="{{ old('nama') ?: ($item->nama ?? '') }}"
                       class="form-control"
                       required placeholder="Contoh: Nilai rata-rata rapor">
            </div>
            <div class="col-md-3">
                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-select" required>
                    <option value="benefit" @selected((old('kategori') ?: $item->kategori) === 'benefit')>Benefit ↑</option>
                    <option value="cost"    @selected((old('kategori') ?: $item->kategori) === 'cost')>Cost ↓</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Satuan</label>
                <input name="satuan"
                       value="{{ old('satuan') ?: ($item->satuan ?? '') }}"
                       class="form-control" placeholder="opsional">
            </div>
            <div class="col-md-4">
                <label class="form-label d-flex align-items-center gap-1">
                    Bobot (opsional)
                    <i class="bi bi-info-circle" title="Boleh dikosongkan. Akan diisi otomatis oleh AHP."
                       style="color:#7c839a;font-size:13px;"></i>
                </label>
                <input type="number" step="0.0001" min="0" max="1"
                       name="bobot"
                       value="{{ old('bobot', $item->bobot ?? '') }}"
                       class="form-control"
                       placeholder="Kosongkan jika belum tahu">
                <small class="text-muted" style="font-size:11.5px;">
                    @if($item->exists && $item->bobot !== null)
                        Bobot saat ini: <b>{{ number_format($item->bobot, 4) }}</b>
                    @else
                        Belum dihitung (akan diisi oleh AHP)
                    @endif
                </small>
            </div>

            {{-- STATUS AKTIF (SWITCH) --}}
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <div class="form-control d-flex align-items-center justify-content-between" style="background:#fafbfd;height:42px;">
                    <span id="statusLabel" style="font-size:13px;font-weight:600;color:#1a1d29;">
                        {{ $item->exists && ! $item->is_active ? 'Nonaktif' : 'Aktif' }}
                    </span>
                    {{-- Hidden field agar is_active=0 tetap terkirim saat unchecked --}}
                    <input type="hidden" name="is_active" value="0">
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" role="switch"
                               name="is_active" value="1" id="is_active"
                               @checked(old('is_active', $item->is_active ?? true))
                               onchange="document.getElementById('statusLabel').textContent = this.checked ? 'Aktif' : 'Nonaktif';">
                    </div>
                </div>
                <small class="text-muted" style="font-size:11.5px;">
                    Nonaktif = draft, tidak ikut AHP/SAW/TOPSIS
                </small>
            </div>
        </div>

        {{-- Info Bobot --}}
        <div class="mt-4 p-3 rounded" style="background:#eef1ff;border:1px solid #dbe3ff;">
            <div class="d-flex gap-2 align-items-start">
                <i class="bi bi-info-circle-fill" style="color:#4d6bff;font-size:18px;flex-shrink:0;"></i>
                <div style="font-size:12.5px;color:#2d3a7a;line-height:1.55;">
                    <b>Bobot boleh kosong.</b> Jika dikosongkan, bobot akan dihitung lewat <b>AHP</b>.
                    Jika diisi manual, nilai ini menjadi <b>sementara</b> dan akan ditimpa saat AHP dihitung.
                    Total semua bobot harus ≈ 1 agar SAW/TOPSIS bisa dijalankan.
                </div>
            </div>
        </div>

        {{-- Info Status --}}
        <div class="mt-3 p-3 rounded" style="background:#fef6dd;border:1px solid #fde68a;">
            <div class="d-flex gap-2 align-items-start">
                <i class="bi bi-lightbulb-fill" style="color:#f59e0b;font-size:18px;flex-shrink:0;"></i>
                <div style="font-size:12.5px;color:#78350f;line-height:1.55;">
                    <b>Nonaktifkan kriteria</b> untuk dijadikan draft — kriteria tidak akan muncul di AHP matrix
                    maupun perhitungan SAW/TOPSIS. Data tetap tersimpan dan dapat diaktifkan kembali kapan saja.
                </div>
            </div>
        </div>
    </div>

    <div class="card-body border-top d-flex gap-2" style="background:#fafbfd;">
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="{{ route('kriteria.index') }}" class="btn btn-light">Batal</a>
        @if($item->exists)
            <div class="ms-auto" style="font-size:12px;color:#7c839a;align-self:center;">
                Terakhir diubah: {{ $item->updated_at?->format('d M Y, H:i') ?? '—' }}
            </div>
        @endif
    </div>
</form>
@endsection