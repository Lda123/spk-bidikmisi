@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h5 class="mb-1 fw-bold">Ringkasan Sistem</h5>
    <p class="mb-0 text-muted">Ikhtisar data, bobot kriteria, dan rekomendasi terakhir.</p>
  </div>
  <a href="{{ route('hasil.bandingkan') }}" class="btn btn-outline-primary btn-sm">
    <i class="bi bi-shuffle me-1"></i>Bandingkan Metode
  </a>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body">
      <small class="text-muted">Jumlah Alternatif</small>
      <div class="fs-3 fw-bold">{{ $jumlahAlternatif }}</div>
      <a href="{{ route('alternatif.index') }}" class="small text-decoration-none">Lihat data alternatif →</a>
    </div></div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body">
      <small class="text-muted">Kriteria Aktif</small>
      <div class="fs-3 fw-bold">{{ $jumlahKriteria }}</div>
      <a href="{{ route('kriteria.index') }}" class="small text-decoration-none">Kelola kriteria →</a>
    </div></div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body">
      <small class="text-muted">Sub-Kriteria Aktif</small>
      <div class="fs-3 fw-bold">{{ $jumlahSubKriteria }}</div>
      <a href="{{ route('subkriteria.index') }}" class="small text-decoration-none">Lihat sub-kriteria →</a>
    </div></div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100"><div class="card-body">
      <small class="text-muted">Status Bobot Aktif</small>
      <div class="mt-2">
        <span class="badge bg-{{ $bobotValid ? 'success' : 'warning' }}">
          {{ $bobotValid ? 'Valid' : 'Perlu diperiksa' }}
        </span>
      </div>
      <div class="small text-muted mt-2">Total bobot: {{ number_format($totalBobot, 4) }}</div>
      <a href="{{ route('ahp.index') }}" class="small text-decoration-none">Lihat perhitungan AHP →</a>
    </div></div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line-fill text-success me-2"></i>Rekomendasi SAW</h6>
          <a href="{{ route('saw.index') }}" class="small text-decoration-none">Detail</a>
        </div>
        @if($sawTeratas && $sawTeratas->alternatif)
          <div class="fs-5 fw-bold">{{ $sawTeratas->alternatif->kode }} — {{ $sawTeratas->alternatif->nama }}</div>
          <div class="text-muted">Peringkat 1 · Nilai {{ number_format($sawTeratas->nilai_akhir, 6) }}</div>
          <small class="text-muted">Dihitung {{ $sawTeratas->run_at->format('d/m/Y H:i') }}</small>
        @else
          <p class="text-muted mb-0">Belum ada hasil SAW tersimpan.</p>
        @endif
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Rekomendasi TOPSIS</h6>
          <a href="{{ route('topsis.index') }}" class="small text-decoration-none">Detail</a>
        </div>
        @if($topsisTeratas && $topsisTeratas->alternatif)
          <div class="fs-5 fw-bold">{{ $topsisTeratas->alternatif->kode }} — {{ $topsisTeratas->alternatif->nama }}</div>
          <div class="text-muted">Peringkat 1 · Nilai {{ number_format($topsisTeratas->nilai_akhir, 6) }}</div>
          <small class="text-muted">Dihitung {{ $topsisTeratas->run_at->format('d/m/Y H:i') }}</small>
        @else
          <p class="text-muted mb-0">Belum ada hasil TOPSIS tersimpan.</p>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body p-0">
    <div class="p-3 d-flex justify-content-between align-items-center">
      <h6 class="fw-bold mb-0">Bobot Kriteria Aktif</h6>
      <a href="{{ route('ahp.index') }}" class="small text-decoration-none">Atur melalui AHP →</a>
    </div>
    @if($kriterias->isEmpty())
      <p class="text-muted px-3 pb-3 mb-0">Belum ada kriteria aktif.</p>
    @else
      <div class="table-responsive">
        <table class="table table-hover">
          <thead><tr><th>Kriteria</th><th>Jenis</th><th class="text-end">Bobot</th></tr></thead>
          <tbody>
            @foreach($kriterias as $kriteria)
              <tr>
                <td>{{ $kriteria->kode }} — {{ $kriteria->nama }}</td>
                <td>{{ ucfirst($kriteria->kategori) }}</td>
                <td class="text-end">{{ number_format($kriteria->bobot ?? 0, 4) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h6 class="fw-bold mb-3">Alur Penggunaan</h6>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('alternatif.index') }}" class="btn btn-light btn-sm">1. Data Alternatif</a>
      <a href="{{ route('kriteria.index') }}" class="btn btn-light btn-sm">2. Kriteria</a>
      <a href="{{ route('subkriteria.index') }}" class="btn btn-light btn-sm">3. Sub-Kriteria</a>
      <a href="{{ route('ahp.index') }}" class="btn btn-light btn-sm">4. Bobot AHP</a>
      <a href="{{ route('saw.index') }}" class="btn btn-light btn-sm">5. SAW</a>
      <a href="{{ route('topsis.index') }}" class="btn btn-light btn-sm">6. TOPSIS</a>
      <a href="{{ route('hasil.index') }}" class="btn btn-light btn-sm">7. Hasil Akhir</a>
    </div>
  </div>
</div>
@endsection