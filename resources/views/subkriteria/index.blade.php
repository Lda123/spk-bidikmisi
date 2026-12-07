@extends('layouts.app')
@section('title','Sub-Kriteria')
@section('content')
<div class="d-flex justify-content-between mb-3 align-items-end">
  <form method="GET" class="d-flex gap-2">
    <select name="kriteria_id" class="form-select" onchange="this.form.submit()">
      <option value="">— semua kriteria —</option>
      @foreach($kriterias as $k)
        <option value="{{ $k->id }}" @selected($filterKriteria === $k->id)>
          {{ $k->kode }} — {{ $k->nama }}
        </option>
      @endforeach
    </select>
  </form>
  <a href="{{ route('subkriteria.create') }}" class="btn btn-primary">+ Tambah Sub-Kriteria</a>
</div>
<div class="card">
<table class="table mb-0">
  <thead class="table-light">
    <tr>
      <th>Kriteria</th><th>Label</th>
      <th class="text-end">Nilai</th>
      <th class="text-end">Urutan</th>
      <th class="text-center">Status</th>
      <th class="text-end">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $sk)
      <tr class="{{ ! $sk->is_active ? 'opacity-50' : '' }}">
        <td><b>{{ $sk->kriteria->kode }}</b> — {{ $sk->kriteria->nama }}</td>
        <td>{{ $sk->label }}</td>
        <td class="text-end">{{ $sk->nilai }}</td>
        <td class="text-end">{{ $sk->urutan }}</td>
        <td class="text-center">
          <span class="badge bg-{{ $sk->is_active ? 'success':'secondary' }}">
            {{ $sk->is_active ? 'Aktif' : 'Nonaktif' }}
          </span>
        </td>
        <td class="text-end text-nowrap">
          <a href="{{ route('subkriteria.edit', $sk) }}" class="btn btn-sm btn-warning">Edit</a>
          <button type="button" class="btn btn-sm btn-danger"
                  data-bs-toggle="modal" data-bs-target="#deleteSubKriteriaModal"
                  data-action="{{ route('subkriteria.destroy', $sk) }}"
                  data-kriteria="{{ $sk->kriteria->kode }} — {{ $sk->kriteria->nama }}"
                  data-label="{{ $sk->label }}" data-nilai="{{ $sk->nilai }}">
            Hapus
          </button>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
</div>

<div class="modal fade" id="deleteSubKriteriaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
      <div class="modal-body p-4 text-center">
        <div style="width:80px;height:80px;border-radius:24px;background:linear-gradient(135deg,#fee2e2,#fecaca);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
          <i class="bi bi-trash3-fill" style="color:#ef4444;font-size:40px;"></i>
        </div>
        <h5 style="font-weight:800;color:#1a1d29;margin-bottom:8px;">Hapus Sub-Kriteria?</h5>
        <p class="mb-0" style="font-size:13.5px;color:#7c839a;line-height:1.6;">
          Anda akan menghapus <b id="deleteSubKriteriaLabel" style="color:#1a1d29;"></b>
          dari <b id="deleteSubKriteriaKriteria" style="color:#1a1d29;"></b>
          (nilai <b id="deleteSubKriteriaNilai" style="color:#1a1d29;"></b>).
        </p>
        <div class="mt-3 p-2 rounded text-start" style="background:#fef2f2;font-size:12px;color:#b91c1c;">
          <i class="bi bi-exclamation-triangle-fill me-1"></i>
          Penilaian alternatif yang menggunakan sub-kriteria ini akan kehilangan nilai tersebut dan dapat memengaruhi perhitungan berikutnya.
        </div>
      </div>
      <div class="d-flex gap-2 p-3" style="background:#fafbfd;border-top:1px solid #e8eaf1;">
        <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">
          <i class="bi bi-x-lg me-1"></i>Batal
        </button>
        <form id="deleteSubKriteriaForm" method="POST" action="" class="flex-fill m-0">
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
  const modal = document.getElementById('deleteSubKriteriaModal');
  if (!modal) return;

  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    if (!button) return;

    document.getElementById('deleteSubKriteriaForm').action = button.getAttribute('data-action');
    document.getElementById('deleteSubKriteriaKriteria').textContent = button.getAttribute('data-kriteria');
    document.getElementById('deleteSubKriteriaLabel').textContent = button.getAttribute('data-label');
    document.getElementById('deleteSubKriteriaNilai').textContent = button.getAttribute('data-nilai');
  });
});
</script>
@endpush