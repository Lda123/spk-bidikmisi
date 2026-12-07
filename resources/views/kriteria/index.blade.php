@extends('layouts.app')
@section('title','Kriteria')
@section('content')

{{-- Header --}}
<div class="card mb-3" style="border:none;background:linear-gradient(135deg,#8b5cf6 0%,#ec4899 100%);color:white;">
    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="mb-1" style="font-weight:800;">Manajemen Kriteria</h4>
            <p class="mb-0" style="opacity:.9;font-size:13px;">
                Kelola kriteria penilaian Bidikmisi. Bobot dapat diisi manual atau dihitung via AHP.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('subkriteria.index') }}" class="btn btn-light">
                <i class="bi bi-list-check me-1"></i>Sub-Kriteria
            </a>
            <a href="{{ route('kriteria.create') }}" class="btn btn-light">
                <i class="bi bi-plus-lg me-1"></i>Tambah
            </a>
        </div>
    </div>
</div>

{{-- Banner Status Bobot --}}
@if($bobotValid)
    <div class="card mb-3" style="border-left:4px solid #22c55e;">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#e7f9ee;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-check-circle-fill" style="color:#22c55e;font-size:24px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:#7c839a;font-weight:700;text-transform:uppercase;">Total Bobot (Aktif)</div>
                    <div style="font-size:22px;font-weight:800;color:#1a1d29;line-height:1.2;">{{ number_format($totalBobot, 4) }}</div>
                </div>
            </div>
            <div style="font-size:12.5px;color:#15803d;max-width:360px;text-align:right;">
                ✅ Bobot valid (∑ = 1). SAW/TOPSIS siap dijalankan.
            </div>
        </div>
    </div>
@elseif($adaNull)
    <div class="card mb-3" style="border-left:4px solid #fbbf24;">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#fef6dd;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-exclamation-triangle-fill" style="color:#f59e0b;font-size:24px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:#7c839a;font-weight:700;text-transform:uppercase;">Bobot Belum Lengkap</div>
                    <div style="font-size:16px;font-weight:700;color:#1a1d29;line-height:1.3;margin-top:2px;">Ada kriteria aktif tanpa bobot</div>
                </div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <div style="font-size:12.5px;color:#92400e;max-width:280px;text-align:right;line-height:1.4;">
                    Jalankan <b>AHP</b> untuk mengisi bobot otomatis.
                </div>
                <a href="{{ route('ahp.index') }}" class="btn btn-warning" style="font-weight:700;">
                    <i class="bi bi-calculator-fill me-1"></i>Buka AHP
                </a>
            </div>
        </div>
    </div>
@else
    <div class="card mb-3" style="border-left:4px solid #ef4444;">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#fee2e2;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-exclamation-circle-fill" style="color:#ef4444;font-size:24px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:#7c839a;font-weight:700;text-transform:uppercase;">Total Bobot Tidak Valid</div>
                    <div style="font-size:22px;font-weight:800;color:#b91c1c;line-height:1.2;">{{ number_format($totalBobot, 4) }}</div>
                </div>
            </div>
            <div style="font-size:12.5px;color:#b91c1c;max-width:360px;text-align:right;">
                ⚠️ Total harus = 1.0000. Jalankan AHP atau sesuaikan bobot manual.
            </div>
        </div>
    </div>
@endif

{{-- Filter Tabs --}}
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
    <div class="btn-group" role="group">
        <a href="{{ route('kriteria.index', ['status'=>'all']) }}"
           class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
            Semua <span class="badge bg-light text-dark ms-1">{{ $jumlahAktif + $jumlahNonaktif }}</span>
        </a>
        <a href="{{ route('kriteria.index', ['status'=>'active']) }}"
           class="btn btn-sm {{ $filter === 'active' ? 'btn-success' : 'btn-outline-success' }}">
            Aktif <span class="badge bg-light text-dark ms-1">{{ $jumlahAktif }}</span>
        </a>
        <a href="{{ route('kriteria.index', ['status'=>'inactive']) }}"
           class="btn btn-sm {{ $filter === 'inactive' ? 'btn-secondary' : 'btn-outline-secondary' }}">
            Nonaktif <span class="badge bg-light text-dark ms-1">{{ $jumlahNonaktif }}</span>
        </a>
    </div>
    @if($jumlahNonaktif > 0 && $filter === 'all')
        <small class="text-muted" style="font-size:11.5px;">
            <i class="bi bi-info-circle"></i> Kriteria nonaktif tidak ikut perhitungan AHP/SAW/TOPSIS
        </small>
    @endif
</div>

{{-- Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:80px;">Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Kategori</th>
                    <th class="text-end">Bobot</th>
                    <th class="text-end">Sub</th>
                    <th class="text-center" style="width:110px;">Status</th>
                    <th class="text-end" style="width:180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $k)
                    {{-- FIX 1: Pakai class 'opacity-50' dari Bootstrap, hapus inline style --}}
                    <tr class="{{ ! $k->is_active ? 'opacity-50' : '' }}">
                        {{-- FIX 2: Hapus class custom, pakai text-primary / text-muted --}}
                        <td>
                            <b class="{{ $k->is_active ? 'text-primary' : 'text-muted' }}" style="font-size:14px;">
                                {{ $k->kode }}
                            </b>
                        </td>
                        
                        <td style="font-weight:500;">
                            {{ $k->nama }}
                            @if(! $k->is_active)
                                <span class="badge bg-secondary ms-1" style="font-size:10px;">DRAFT</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $k->kategori === 'benefit' ? 'success' : 'warning' }}">
                                <i class="bi bi-arrow-{{ $k->kategori === 'benefit' ? 'up' : 'down' }}-circle-fill me-1"></i>
                                {{ ucfirst($k->kategori) }}
                            </span>
                        </td>
                        <td class="text-end" style="font-variant-numeric:tabular-nums;font-weight:600;">
                            @if($k->bobot === null)
                                <span class="text-muted fst-italic" style="font-size:12px;">— belum —</span>
                            @else
                                {{ number_format($k->bobot, 4) }}
                            @endif
                        </td>
                        <td class="text-end">
                            <span class="badge bg-secondary">{{ $k->sub_kriterias_count }}</span>
                        </td>
                        <td class="text-center">
                            @if($k->is_active)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-pause-circle-fill me-1"></i>Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('subkriteria.index', ['kriteria_id'=>$k->id]) }}"
                               class="btn btn-sm btn-outline-primary" title="Sub-Kriteria">
                                <i class="bi bi-list-check"></i>
                            </a>
                            <a href="{{ route('kriteria.edit', $k) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <button type="button"
                                    class="btn btn-sm btn-danger"
                                    title="Hapus"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('kriteria.destroy', $k) }}"
                                    data-kode="{{ $k->kode }}"
                                    data-nama="{{ $k->nama }}"
                                    data-sub="{{ $k->sub_kriterias_count }}">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox" style="font-size:40px;opacity:.3;display:block;margin-bottom:8px;"></i>
                            <div style="font-size:13px;">Belum ada kriteria untuk filter <b>{{ $filter }}</b>.</div>
                            <a href="{{ route('kriteria.create') }}" class="btn btn-sm btn-primary mt-3">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Kriteria
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<p class="text-muted mt-2" style="font-size:12px;">
    <i class="bi bi-info-circle me-1"></i>
    Bobot <b>— belum —</b> akan diisi otomatis saat AHP dijalankan, atau bisa diisi manual lewat tombol Edit.
    Kode kriteria dibuat otomatis dan tidak dapat diubah.
    Kriteria <b>Nonaktif</b> tidak ikut perhitungan AHP/SAW/TOPSIS namun tetap tersimpan.
</p>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
            <div class="modal-body p-4 text-center">
                <div style="width:80px;height:80px;border-radius:24px;background:linear-gradient(135deg,#fee2e2,#fecaca);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                    <i class="bi bi-trash3-fill" style="color:#ef4444;font-size:40px;"></i>
                </div>
                <h5 style="font-weight:800;color:#1a1d29;margin-bottom:8px;">Hapus Kriteria?</h5>
                <p class="mb-0" style="font-size:13.5px;color:#7c839a;line-height:1.6;">
                    Anda akan menghapus kriteria <b id="deleteKode" style="color:#1a1d29;"></b>
                    — <b id="deleteNama" style="color:#1a1d29;"></b>.
                </p>
                <div id="deleteWarning" class="mt-3 p-2 rounded" style="background:#fef2f2;font-size:12px;color:#b91c1c;display:none;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <span id="deleteWarningText"></span>
                </div>
            </div>
            <div class="d-flex gap-2 p-3" style="background:#fafbfd;border-top:1px solid #e8eaf1;">
                <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" action="" class="flex-fill m-0">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash-fill me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;

        const action = btn.getAttribute('data-action');
        const kode   = btn.getAttribute('data-kode') || '—';
        const nama   = btn.getAttribute('data-nama') || '—';
        const sub    = parseInt(btn.getAttribute('data-sub') || '0', 10);

        document.getElementById('deleteForm').action = action;
        document.getElementById('deleteKode').textContent = kode;
        document.getElementById('deleteNama').textContent = nama;

        const warning     = document.getElementById('deleteWarning');
        const warningText = document.getElementById('deleteWarningText');

        if (sub > 0) {
            warningText.textContent = sub + ' sub-kriteria dan semua penilaian alternatif terkait juga akan terhapus.';
            warning.style.display = 'block';
        } else {
            warning.style.display = 'none';
        }
    });
});
</script>
@endpush