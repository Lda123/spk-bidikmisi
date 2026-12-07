@extends('layouts.app')
@section('title','Perhitungan TOPSIS')
@section('content')

{{-- Info bobot --}}
<div class="card mb-3" style="border-left:4px solid #22c55e;">
    <div class="card-body d-flex align-items-center gap-3">
        <i class="bi bi-check-circle-fill" style="color:#22c55e;font-size:22px;"></i>
        <div style="font-size:13px;color:#2d3348;">
            <b>Bobot valid.</b> Bobot saat ini adalah hasil AHP terakhir
            (∑ = {{ number_format($kriterias->sum('bobot'), 5) }}).
            <a href="{{ route('ahp.index') }}" style="color:#4d6bff;font-weight:600;margin-left:6px;">
                Ubah via AHP →
            </a>
        </div>
    </div>
</div>

{{-- Header actions --}}
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <div>
        <h5 class="mb-1" style="font-weight:800;">Hasil Perhitungan TOPSIS</h5>
        <p class="mb-0" style="font-size:12.5px;color:#7c839a;">
            Technique for Order Preference by Similarity to Ideal Solution
        </p>
    </div>
    <form method="POST" action="{{ route('topsis.hitung') }}">
        @csrf
        <button class="btn btn-success">
            <i class="bi bi-save me-1"></i>Simpan Hasil TOPSIS
        </button>
    </form>
</div>

{{-- Matriks Terbobot --}}
<div class="card mb-3">
    <div class="card-body p-0">
        <div class="p-3 pb-2 d-flex align-items-center gap-2">
            <i class="bi bi-grid-3x3-gap-fill" style="color:#8b5cf6;"></i>
            <h6 class="mb-0" style="font-weight:800;font-size:15px;">Matriks Terbobot (Y)</h6>
            <span class="badge bg-secondary ms-2">yij = wj × rij</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sm text-center mb-0">
                <thead>
                    <tr>
                        <th style="background:#fafbfd;">Kode</th>
                        @foreach($kriterias as $k)
                            <th style="background:#fafbfd;">
                                {{ $k->kode }}
                                <br><small style="font-weight:500;text-transform:none;">w={{ number_format($k->bobot, 5) }}</small>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($alternatifs as $a)
                        <tr>
                            <td><b>{{ $a->kode }}</b></td>
                            @foreach($kriterias as $k)
                                <td style="font-variant-numeric:tabular-nums;font-size:12.5px;">
                                    {{ number_format($Y[$a->id][$k->id], 5) }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Peringkat --}}
<div class="card">
    <div class="card-body p-0">
        <div class="p-3 pb-2 d-flex align-items-center gap-2">
            <i class="bi bi-trophy-fill" style="color:#fbbf24;"></i>
            <h6 class="mb-0" style="font-weight:800;font-size:15px;">Peringkat TOPSIS</h6>
            <span class="badge bg-secondary ms-2">Ci = D− / (D+ + D−)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:70px;">#</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th class="text-end">D+</th>
                        <th class="text-end">D−</th>
                        <th class="text-end">Ci</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasil as $h)
                        @php $a = $alternatifs->firstWhere('id', $h['alternatif_id']); @endphp
                        <tr>
                            <td>
                                @if($h['ranking'] <= 3)
                                    <span class="badge" style="background:linear-gradient(135deg,#fbbf24,#f59e0b);color:white;font-weight:700;padding:6px 12px;">
                                        #{{ $h['ranking'] }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ $h['ranking'] }}</span>
                                @endif
                            </td>
                            <td><b style="color:#4d6bff;">{{ $a->kode }}</b></td>
                            <td>{{ $a->nama }}</td>
                            <td class="text-end" style="font-variant-numeric:tabular-nums;font-size:12.5px;">
                                {{ number_format($Dplus[$a->id], 5) }}
                            </td>
                            <td class="text-end" style="font-variant-numeric:tabular-nums;font-size:12.5px;">
                                {{ number_format($Dminus[$a->id], 5) }}
                            </td>
                            <td class="text-end" style="font-variant-numeric:tabular-nums;font-weight:700;">
                                {{ number_format($h['nilai'], 5) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection