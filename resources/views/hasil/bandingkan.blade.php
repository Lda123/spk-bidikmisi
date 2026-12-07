@extends('layouts.app')
@section('title','Perbandingan SAW vs TOPSIS')
@section('content')
<div class="card">
<table class="table mb-0">
  <thead class="table-light">
    <tr><th>Kode</th><th>Nama</th><th>Ranking SAW</th><th>Ranking TOPSIS</th><th>Selisih</th></tr>
  </thead>
  <tbody>
    @foreach($rows as $r)
      @php
        $selisih = ($r['saw'] && $r['topsis']) ? ($r['saw'] - $r['topsis']) : null;
      @endphp
      <tr>
        <td>{{ $r['kode'] }}</td>
        <td>{{ $r['nama'] }}</td>
        <td>{{ $r['saw'] ?? '—' }}</td>
        <td>{{ $r['topsis'] ?? '—' }}</td>
        <td>
          @if($selisih === null) —
          @elseif($selisih > 0) <span class="text-success">▲ +{{ $selisih }}</span>
          @elseif($selisih < 0) <span class="text-danger">▼ {{ $selisih }}</span>
          @else —
          @endif
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
</div>
@endsection