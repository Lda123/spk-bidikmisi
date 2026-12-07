@extends('layouts.app')
@section('title','Hasil Akhir')
@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h5 class="mb-1 fw-bold">Hasil Pemeringkatan</h5>
    <p class="mb-0 text-muted">Daftar alternatif diurutkan dari nilai tertinggi ke terendah pada setiap metode.</p>
  </div>
  <a href="{{ route('hasil.bandingkan') }}" class="btn btn-outline-primary btn-sm">
    <i class="bi bi-shuffle me-1"></i>Bandingkan Metode
  </a>
</div>

<div class="row g-3">
  <div class="col-xl-6">
    <div class="card h-100">
      <div class="card-body p-0">
        <div class="p-3 d-flex justify-content-between align-items-start gap-2">
          <div>
            <h6 class="fw-bold mb-1"><i class="bi bi-bar-chart-line-fill text-success me-2"></i>Peringkat SAW</h6>
            <small class="text-muted">Simple Additive Weighting · nilai Vi</small>
          </div>
          @if($saw->isNotEmpty())
            <span class="badge bg-secondary">{{ $saw->count() }} alternatif</span>
          @endif
        </div>

        @if($saw->isEmpty())
          <div class="text-center text-muted px-3 py-5">
            <i class="bi bi-bar-chart-line fs-2 d-block mb-2"></i>
            <p class="mb-3">Belum ada hasil SAW tersimpan.</p>
            <a href="{{ route('saw.index') }}" class="btn btn-success btn-sm">Buka Perhitungan SAW</a>
          </div>
        @else
          <div class="px-3 pb-2">
            <small class="text-muted">Perhitungan terakhir: {{ $saw->first()->run_at->format('d/m/Y H:i') }}</small>
          </div>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr><th style="width:72px;">Peringkat</th><th>Alternatif</th><th class="text-end">Nilai Vi</th></tr>
              </thead>
              <tbody>
                @foreach($saw as $h)
                  <tr class="{{ $h->ranking == 1 ? 'table-warning' : '' }}">
                    <td>
                      @if($h->ranking == 1)
                        <span class="badge bg-warning"><i class="bi bi-trophy-fill me-1"></i>#{{ $h->ranking }}</span>
                      @else
                        <span class="badge bg-secondary">#{{ $h->ranking }}</span>
                      @endif
                    </td>
                    <td>
                      <div class="fw-semibold">{{ $h->alternatif->kode }} — {{ $h->alternatif->nama }}</div>
                      @if($h->ranking == 1)<small class="text-muted">Rekomendasi peringkat tertinggi SAW</small>@endif
                    </td>
                    <td class="text-end fw-semibold">{{ number_format($h->nilai_akhir, 6) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card h-100">
      <div class="card-body p-0">
        <div class="p-3 d-flex justify-content-between align-items-start gap-2">
          <div>
            <h6 class="fw-bold mb-1"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Peringkat TOPSIS</h6>
            <small class="text-muted">Technique for Order Preference by Similarity to Ideal Solution · nilai Ci</small>
          </div>
          @if($topsis->isNotEmpty())
            <span class="badge bg-secondary">{{ $topsis->count() }} alternatif</span>
          @endif
        </div>

        @if($topsis->isEmpty())
          <div class="text-center text-muted px-3 py-5">
            <i class="bi bi-graph-up-arrow fs-2 d-block mb-2"></i>
            <p class="mb-3">Belum ada hasil TOPSIS tersimpan.</p>
            <a href="{{ route('topsis.index') }}" class="btn btn-primary btn-sm">Buka Perhitungan TOPSIS</a>
          </div>
        @else
          <div class="px-3 pb-2">
            <small class="text-muted">Perhitungan terakhir: {{ $topsis->first()->run_at->format('d/m/Y H:i') }}</small>
          </div>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr><th style="width:72px;">Peringkat</th><th>Alternatif</th><th class="text-end">Nilai Ci</th></tr>
              </thead>
              <tbody>
                @foreach($topsis as $h)
                  <tr class="{{ $h->ranking == 1 ? 'table-warning' : '' }}">
                    <td>
                      @if($h->ranking == 1)
                        <span class="badge bg-warning"><i class="bi bi-trophy-fill me-1"></i>#{{ $h->ranking }}</span>
                      @else
                        <span class="badge bg-secondary">#{{ $h->ranking }}</span>
                      @endif
                    </td>
                    <td>
                      <div class="fw-semibold">{{ $h->alternatif->kode }} — {{ $h->alternatif->nama }}</div>
                      @if($h->ranking == 1)<small class="text-muted">Rekomendasi peringkat tertinggi TOPSIS</small>@endif
                    </td>
                    <td class="text-end fw-semibold">{{ number_format($h->nilai_akhir, 6) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
