@extends('layouts.app')
@section('title', 'AHP - Bobot Kriteria')

@push('styles')
<style>
  .card-konsisten {
    border-left: 4px solid #22c55e;
  }
  .card-tidak-konsisten {
    border-left: 4px solid #ef4444;
  }
  .td-diagonal {
    background-color: #fafbfd;
  }
</style>
@endpush

@section('content')
{{-- Status & Peringatan --}}
<div class="card mb-3 {{ $konsisten ? 'card-konsisten' : 'card-tidak-konsisten' }}">
  <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <h5 class="mb-1 fw-bold">Status Konsistensi Matriks</h5>
      <div class="text-secondary small">
        CR = <b>{{ number_format($CR, 5) }}</b>
        <span class="badge bg-{{ $konsisten ? 'success' : 'danger' }} ms-2">
          {{ $konsisten ? 'KONSISTEN' : 'TIDAK KONSISTEN' }}
        </span>
        <span class="ms-2">(&lambda;max = {{ number_format($lambda, 5) }}, CI = {{ number_format($CI, 5) }}, RI = {{ $RI }})</span>
      </div>
    </div>
  </div>
</div>

<form method="POST" action="{{ route('ahp.update') }}" class="card mb-3">
  @csrf
  @method('PUT')
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <h6 class="mb-0 fw-bold">Matriks Perbandingan Berpasangan (Skala Saaty)</h6>
      {{-- TOMBOL TUNGGAL: Simpan dan Terapkan --}}
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>Simpan &amp; Terapkan Bobot
      </button>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered text-center align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="col-kode"></th>
            @foreach($kriterias as $kj)
              <th>{{ $kj->kode }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($kriterias as $i => $ki)
            <tr>
              <th class="table-light">{{ $ki->kode }}</th>
              @foreach($kriterias as $j => $kj)
                <td class="{{ $i === $j ? 'td-diagonal' : '' }}">
                  @if($i === $j)
                    <b>1</b>
                  @elseif($i < $j)
                    <input
                      type="number"
                      step="0.0001"
                      min="0.0001"
                      name="nilai[{{ $ki->id }}][{{ $kj->id }}]"
                      value="{{ old("nilai.{$ki->id}.{$kj->id}", round($A[$i][$j], 4)) }}"
                      class="form-control form-control-sm text-center"
                    >
                  @else
                    <span class="text-muted">{{ number_format($A[$i][$j], 4) }}</span>
                  @endif
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <small class="text-muted d-block mt-2">Nilai resiprokal (segitiga bawah) otomatis dihitung sistem.</small>
  </div>
</form>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-3 h-100">
      <h6 class="fw-bold">Bobot Prioritas Kriteria</h6>
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Kriteria</th>
            <th class="text-end">Bobot</th>
          </tr>
        </thead>
        <tbody>
          @foreach($kriterias as $i => $k)
            <tr>
              <td>{{ $k->kode }} - {{ $k->nama }}</td>
              <td class="text-end">{{ number_format($weights[$i], 5) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3 h-100">
      <h6 class="fw-bold">Matriks Normalisasi</h6>
      <div class="table-responsive">
        <table class="table table-sm text-center mb-0">
          <thead>
            <tr>
              <th></th>
              @foreach($kriterias as $k)
                <th>{{ $k->kode }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($kriterias as $i => $k)
              <tr>
                <th>{{ $k->kode }}</th>
                @foreach($kriterias as $j => $kj)
                  <td>{{ number_format($N[$i][$j], 5) }}</td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection