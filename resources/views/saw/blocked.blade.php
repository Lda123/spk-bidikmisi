@extends('layouts.app')
@section('title','SAW - Bobot Belum Valid')
@section('content')

<div class="card">
    <div class="card-body p-5 text-center">
        <div style="width:88px;height:88px;border-radius:24px;background:linear-gradient(135deg,#fef6dd,#fde68a);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;">
            <i class="bi bi-exclamation-triangle-fill" style="color:#f59e0b;font-size:44px;"></i>
        </div>

        <h4 style="font-weight:800;color:#1a1d29;margin-bottom:8px;">Bobot Belum Valid</h4>
        <p class="text-muted mb-4" style="max-width:520px;margin:0 auto;font-size:14px;line-height:1.6;">
            @if($adaNull)
                Masih ada kriteria yang <b>belum punya bobot</b>. Buka menu AHP dan klik
                <b>"Hitung &amp; Terapkan Bobot"</b> untuk mengisi bobot secara otomatis dari matriks perbandingan.
            @else
                Total bobot saat ini = <b style="color:#b91c1c;">{{ number_format($totalBobot, 4) }}</b>.
                Nilai harus ≈ <b>1.0000</b>. Jalankan AHP untuk normalisasi bobot agar total kembali tepat.
            @endif
        </p>

        {{-- Ringkasan status --}}
        <div class="d-inline-flex gap-3 mb-4 flex-wrap justify-content-center">
            <div class="px-4 py-2 rounded-3" style="background:#fafbfd;border:1px solid #e8eaf1;">
                <div style="font-size:11px;color:#7c839a;font-weight:700;text-transform:uppercase;">Total Bobot</div>
                <div style="font-size:18px;font-weight:800;color:#1a1d29;">{{ number_format($totalBobot, 4) }}</div>
            </div>
            <div class="px-4 py-2 rounded-3" style="background:#fafbfd;border:1px solid #e8eaf1;">
                <div style="font-size:11px;color:#7c839a;font-weight:700;text-transform:uppercase;">Target</div>
                <div style="font-size:18px;font-weight:800;color:#22c55e;">1.0000</div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="{{ route('ahp.index') }}" class="btn btn-primary">
                <i class="bi bi-calculator-fill me-1"></i>Buka AHP
            </a>
            <a href="{{ route('kriteria.index') }}" class="btn btn-light">
                <i class="bi bi-sliders2 me-1"></i>Cek Kriteria
            </a>
        </div>

        <div class="mt-4 p-3 rounded-3 d-inline-flex gap-2 align-items-start text-start" 
             style="background:#eef1ff;border:1px solid #dbe3ff;max-width:520px;">
            <i class="bi bi-info-circle-fill" style="color:#4d6bff;font-size:16px;flex-shrink:0;margin-top:2px;"></i>
            <div style="font-size:12.5px;color:#2d3a7a;line-height:1.55;">
                Metode <b>SAW</b> membutuhkan bobot kriteria yang valid (total = 1) karena
                skor akhir <code>Vi = Σ(wj × rij)</code> bergantung langsung pada bobot.
            </div>
        </div>
    </div>
</div>
@endsection