@extends('layouts.app')
@section('title','Data Alternatif')
@section('content')

{{-- Header --}}
<div class="card mb-3" style="border:none;background:linear-gradient(135deg,#4d6bff 0%,#8b5cf6 100%);color:white;">
    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="mb-1" style="font-weight:800;">Data Alternatif</h4>
            <p class="mb-0" style="opacity:.9;font-size:13px;">
                Kelola calon penerima Bidikmisi beserta sub-kriteria penilaian.
            </p>
        </div>
        <a href="{{ route('alternatif.create') }}" class="btn btn-light">
            <i class="bi bi-plus-lg me-1"></i>Tambah Alternatif
        </a>
    </div>
</div>

{{-- Search Bar --}}
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('alternatif.index') }}" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari berdasarkan Nama atau Kode...">
            </div>
            <button type="submit" class="btn btn-primary px-4">Cari</button>
            @if($search)
                <a href="{{ route('alternatif.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0 align-middle" style="white-space: nowrap;">
            <thead>
                <tr>
                    <th style="width:60px;" class="text-center">Kode</th>
                    <th>Nama</th>
                    @foreach($kriterias as $k)
                        <th>
                            {{ $k->kode }} - {{ $k->nama }}<br>
                            <small class="text-muted" style="font-size:10px;text-transform:none;">
                                ({{ $k->kategori }})
                            </small>
                        </th>
                    @endforeach
                    <th class="text-end" style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $a)
                    <tr>
                        <td class="text-center"><b style="color:#4d6bff;">{{ $a->kode }}</b></td>
                        <td style="font-weight:500;">{{ $a->nama }}</td>
                        @foreach($kriterias as $k)
                            @php $sk = $a->subKriteriaFor($k->id); @endphp
                            <td>
                                @if($sk)
                                    {{ $sk->label }}
                                @else
                                    <span class="text-muted fst-italic">—</span>
                                @endif
                            </td>
                        @endforeach
                        <td class="text-end text-nowrap">
                            <a href="{{ route('alternatif.edit', $a) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#deleteAlternatifModal"
                                    data-action="{{ route('alternatif.destroy', $a) }}"
                                    data-kode="{{ $a->kode }}" data-nama="{{ $a->nama }}">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + $kriterias->count() }}" class="text-center text-muted py-5">
                            <i class="bi bi-search" style="font-size:40px;opacity:.3;display:block;margin-bottom:8px;"></i>
                            Tidak ada data yang cocok dengan pencarian "<b>{{ $search }}</b>".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="text-muted" style="font-size:12px;">
        Menampilkan {{ $data->firstItem() ?? 0 }} - {{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} data
    </div>
    <div>
        {{ $data->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteAlternatifModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
            <div class="modal-body p-4 text-center">
                <div style="width:80px;height:80px;border-radius:24px;background:linear-gradient(135deg,#fee2e2,#fecaca);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                    <i class="bi bi-trash3-fill" style="color:#ef4444;font-size:40px;"></i>
                </div>
                <h5 style="font-weight:800;color:#1a1d29;margin-bottom:8px;">Hapus Alternatif?</h5>
                <p class="mb-0" style="font-size:13.5px;color:#7c839a;line-height:1.6;">
                    Anda akan menghapus <b id="delAltKode" style="color:#1a1d29;"></b>
                    — <b id="delAltNama" style="color:#1a1d29;"></b>.
                </p>
            </div>
            <div class="d-flex gap-2 p-3" style="background:#fafbfd;border-top:1px solid #e8eaf1;">
                <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Batal</button>
                <form id="deleteAlternatifForm" method="POST" action="" class="flex-fill m-0">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteAlternatifModal');
    if (!modal) return;
    modal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;
        document.getElementById('deleteAlternatifForm').action = btn.getAttribute('data-action');
        document.getElementById('delAltKode').textContent = btn.getAttribute('data-kode');
        document.getElementById('delAltNama').textContent = btn.getAttribute('data-nama');
    });
});
</script>
@endpush