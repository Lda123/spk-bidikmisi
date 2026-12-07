@extends('layouts.app')
@section('title', $item->exists ? 'Edit Alternatif '.$item->kode : 'Tambah Alternatif')
@section('content')

<form method="POST"
      action="{{ $item->exists ? route('alternatif.update', $item) : route('alternatif.store') }}"
      class="card overflow-hidden">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1px solid #e8eaf1;">
            <div style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#4d6bff,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-person-fill" style="color:white;font-size:24px;"></i>
            </div>
            <div>
                <h5 class="mb-0" style="font-weight:800;color:#1a1d29;">
                    {{ $item->exists ? 'Edit Alternatif' : 'Alternatif Baru' }}
                </h5>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kode (Otomatis)</label>
                {{-- Input readonly --}}
                <input type="text" value="{{ $nextKode }}" class="form-control" readonly style="background:#f1f3f9;font-weight:bold;cursor:not-allowed;">
                <small class="text-muted" style="font-size:11px;">Kode dibuat otomatis oleh sistem.</small>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nama Calon Mahasiswa <span class="text-danger">*</span></label>
                <input name="nama" value="{{ old('nama', $item->nama) }}" class="form-control" required placeholder="Nama lengkap">
            </div>
        </div>

        <hr class="my-4">

        <h6 class="mb-3" style="font-weight:800;">
            <i class="bi bi-list-check me-2" style="color:#4d6bff;"></i> Nilai per Kriteria
        </h6>
        <p class="text-muted mb-3" style="font-size:12px;">
            Pilih sub-kriteria aktif yang sesuai. Sub-kriteria nonaktif tidak dapat dipilih; nilai penilaian lama yang tertaut padanya tidak ikut dihitung.
        </p>

        <div class="row g-3">
            @foreach($kriterias as $k)
                <div class="col-md-6">
                    <label class="form-label">
                        <span class="badge bg-{{ $k->kategori === 'benefit' ? 'success' : 'warning' }} me-1" style="font-size:10px;">
                            {{ $k->kode }}
                        </span>
                        {{ $k->nama }}
                    </label>
                    <select name="sub_kriteria[{{ $k->id }}]" class="form-select" required>
                        <option value="">— pilih sub-kriteria —</option>
                        @foreach($k->subKriterias as $sk)
                            <option value="{{ $sk->id }}"
                                @selected((int) old("sub_kriteria.{$k->id}", $subMap[$k->id] ?? 0) === $sk->id)>
                                {{ $sk->label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card-body border-top d-flex gap-2" style="background:#fafbfd;">
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="{{ route('alternatif.index') }}" class="btn btn-light">Batal</a>
    </div>
</form>
@endsection