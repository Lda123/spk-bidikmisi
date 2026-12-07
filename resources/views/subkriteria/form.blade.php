@extends('layouts.app')
@section('title', $item->exists ? 'Edit Sub-Kriteria' : 'Tambah Sub-Kriteria')

@section('content')
@php
  $kriteriaTerpilih = old('kriteria_id', $item->kriteria_id);
  $urutanTerpilih = old('urutan', $item->urutan ?? '');
  $statusAwal = (bool) old('is_active', $item->is_active ?? true);
@endphp

<form
  method="POST"
  action="{{ $item->exists ? route('subkriteria.update', $item) : route('subkriteria.store') }}"
  class="card p-3"
  id="formSubKriteria"
  data-urutan-terpakai='@json($urutanTerpakai)'
>
  @csrf
  @if($item->exists)
    @method('PUT')
  @endif

  <div class="row g-3">
    <div class="col-md-4">
      <label for="kriteria_id" class="form-label">Kriteria</label>
      <select name="kriteria_id" id="kriteria_id" class="form-select" required>
        <option value="">— pilih —</option>
        @foreach($kriterias as $k)
          <option value="{{ $k->id }}" @selected((int) $kriteriaTerpilih === $k->id)>
            {{ $k->kode }} — {{ $k->nama }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-3">
      <label for="label" class="form-label">Label</label>
      <input
        type="text"
        name="label"
        id="label"
        value="{{ old('label', $item->label) }}"
        class="form-control"
        placeholder="contoh: 70-80, <300.000, Sewa Tahunan"
        required
      >
    </div>

    <div class="col-md-2">
      <label for="urutan" class="form-label">Urutan Skala / Nilai</label>
      <input
        type="number"
        min="1"
        step="1"
        name="urutan"
        id="urutan"
        value="{{ $urutanTerpilih }}"
        class="form-control"
        required
      >
      <small class="text-muted">Diisi otomatis dari urutan berikutnya; bisa disesuaikan.</small>
    </div>

    <div class="col-md-3">
      <label class="form-label">Status</label>
      <div class="form-control d-flex align-items-center justify-content-between"
           style="background:#fafbfd;height:42px;">
        <span id="statusLabel" style="font-size:13px;font-weight:600;color:#1a1d29;">
          {{ $statusAwal ? 'Aktif' : 'Nonaktif' }}
        </span>
        <input type="hidden" name="is_active" value="0">
        <div class="form-check form-switch m-0">
          <input
            class="form-check-input"
            type="checkbox"
            role="switch"
            name="is_active"
            value="1"
            id="is_active"
            @checked($statusAwal)
          >
        </div>
      </div>
      <small class="text-muted" style="font-size:11.5px;">
        Nonaktif = tidak dipakai dalam penilaian.
      </small>
    </div>
  </div>

  <div class="mt-3">
    <div class="small text-muted mb-2">
      Nilai skor tersimpan: <b id="nilaiPreview">{{ $urutanTerpilih ?: '—' }}</b>.
      Urutan/nilai tidak boleh duplikat dalam kriteria yang sama, dan tidak dibatasi jumlahnya.
    </div>
    <div id="urutanError" class="text-danger small mb-2 d-none">
      Urutan ini sudah digunakan pada kriteria terpilih.
    </div>
    <button id="simpanSubKriteria" type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('subkriteria.index') }}" class="btn btn-light">Batal</a>
  </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('formSubKriteria');
  const kriteria = document.getElementById('kriteria_id');
  const urutan = document.getElementById('urutan');
  const isActive = document.getElementById('is_active');
  const statusLabel = document.getElementById('statusLabel');
  const simpan = document.getElementById('simpanSubKriteria');
  const urutanError = document.getElementById('urutanError');
  const nilaiPreview = document.getElementById('nilaiPreview');

  let urutanTerpakai = {};
  try {
    urutanTerpakai = JSON.parse(form.dataset.urutanTerpakai || '{}');
  } catch (e) {
    urutanTerpakai = {};
  }

  function urutanBerikutnya() {
    const terpakai = (urutanTerpakai[kriteria.value] || []).map(Number);
    return terpakai.length ? Math.floor(Math.max(...terpakai)) + 1 : 1;
  }

  function validasiUrutan() {
    const terpakai = (urutanTerpakai[kriteria.value] || []).map(Number);
    const angkaUrutan = Number(urutan.value);
    const angkaValid = Number.isInteger(angkaUrutan) && angkaUrutan >= 1;
    const duplikat = Boolean(kriteria.value && angkaValid && terpakai.includes(angkaUrutan));

    nilaiPreview.textContent = urutan.value || '—';
    urutanError.classList.toggle('d-none', !duplikat);
    simpan.disabled = !kriteria.value || !angkaValid || duplikat;
  }

  isActive.addEventListener('change', function () {
    statusLabel.textContent = this.checked ? 'Aktif' : 'Nonaktif';
  });

  kriteria.addEventListener('change', function () {
    urutan.value = kriteria.value ? urutanBerikutnya() : '';
    validasiUrutan();
  });

  urutan.addEventListener('input', validasiUrutan);

  if (!urutan.value && kriteria.value) {
    urutan.value = urutanBerikutnya();
  }
  validasiUrutan();
});
</script>
@endpush