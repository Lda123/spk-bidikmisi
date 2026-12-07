@extends('layouts.app')
@section('title','Hasil Akhir')
@section('content')

@if(session('error'))
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    </div>
@endif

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
  {{-- KARTU SAW --}}
  <div class="col-xl-6">
    <div class="card h-100">
      <div class="card-body p-0">
        <div class="p-3 d-flex justify-content-between align-items-center gap-2 border-bottom">
          <div>
            <h6 class="fw-bold mb-1"><i class="bi bi-bar-chart-line-fill text-success me-2"></i>Peringkat SAW</h6>
            <small class="text-muted">Simple Additive Weighting</small>
          </div>
          @if($saw->isNotEmpty())
            <button type="button" class="btn btn-outline-success btn-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#exportModal" data-metode="SAW">
              <i class="bi bi-file-earmark-pdf-fill me-1"></i> Ekspor PDF
            </button>
          @endif
        </div>

        @if($saw->isEmpty())
          <div class="text-center text-muted px-3 py-5">
            <i class="bi bi-bar-chart-line fs-2 d-block mb-2"></i>
            <p class="mb-3">Belum ada hasil SAW tersimpan.</p>
            <a href="{{ route('saw.index') }}" class="btn btn-success btn-sm">Buka Perhitungan SAW</a>
          </div>
        @else
          <div class="px-3 pt-3 pb-2">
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

  {{-- KARTU TOPSIS --}}
  <div class="col-xl-6">
    <div class="card h-100">
      <div class="card-body p-0">
        <div class="p-3 d-flex justify-content-between align-items-center gap-2 border-bottom">
          <div>
            <h6 class="fw-bold mb-1"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Peringkat TOPSIS</h6>
            <small class="text-muted">Technique for Order Preference by Similarity to Ideal Solution</small>
          </div>
          @if($topsis->isNotEmpty())
            <button type="button" class="btn btn-outline-primary btn-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#exportModal" data-metode="TOPSIS">
              <i class="bi bi-file-earmark-pdf-fill me-1"></i> Ekspor PDF
            </button>
          @endif
        </div>

        @if($topsis->isEmpty())
          <div class="text-center text-muted px-3 py-5">
            <i class="bi bi-graph-up-arrow fs-2 d-block mb-2"></i>
            <p class="mb-3">Belum ada hasil TOPSIS tersimpan.</p>
            <a href="{{ route('topsis.index') }}" class="btn btn-primary btn-sm">Buka Perhitungan TOPSIS</a>
          </div>
        @else
          <div class="px-3 pt-3 pb-2">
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

{{-- MODAL OPSI EKSPOR --}}
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="exportModalLabel">Opsi Ekspor Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="exportForm" method="GET" action="">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Metode Perangkingan</label>
                        <input type="text" class="form-control" id="metodeInput" readonly style="background:#f1f3f9;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tampilkan Data:</label>
                        
                        {{-- TAMBAHKAN HIDDEN INPUT AGAR KETIKA UNCHECKED TETAP MENGIRIM NILAI 0 --}}
                        <input type="hidden" name="show_kriteria" value="0">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="show_kriteria" value="1" id="showKriteria" checked>
                            <label class="form-check-label" for="showKriteria">
                                Data Kriteria & Bobot (AHP)
                            </label>
                        </div>

                        <input type="hidden" name="show_alternatif" value="0">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="show_alternatif" value="1" id="showAlternatif" checked>
                            <label class="form-check-label" for="showAlternatif">
                                Data Peringkat Alternatif & Sub-Kriteria
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Alternatif yang Dicetak</label>
                        <select name="limit" class="form-select">
                            <option value="5">Top 5</option>
                            <option value="10">Top 10</option>
                            <option value="all" selected>Semua Alternatif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="background:#fafbfd;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-download me-1"></i> Download PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const exportModal = document.getElementById('exportModal');
    const exportForm = document.getElementById('exportForm');
    const metodeInput = document.getElementById('metodeInput');

    exportModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const metode = button.getAttribute('data-metode');
        metodeInput.value = metode;
        exportForm.action = `/hasil/export/${metode}`;
    });
});
</script>
@endpush