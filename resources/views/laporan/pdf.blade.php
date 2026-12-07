<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil {{ $metode }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h3 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat h4 { margin: 5px 0 0 0; font-size: 14px; font-weight: normal; }
        .title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 20px; text-decoration: underline; }
        
        .info-table { width: 100%; margin-bottom: 20px; font-size: 11px; }
        .info-table td { padding: 3px 0; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
        .data-table th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .data-table td.text-center { text-align: center; }
        
        .section-title { font-size: 13px; font-weight: bold; margin: 15px 0 8px 0; background: #e8e8e8; padding: 5px; }
        
        .footer { width: 100%; margin-top: 30px; }
        .footer td { text-align: center; width: 50%; }
        .ttd-space { height: 60px; }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <h3>UNIVERSITAS TANJUNGPURA</h3>
        <h4>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</h4>
        <h4>SISTEM PENDUKUNG KEPUTUSAN PENERIMAAN BIDIKMISI</h4>
        <p style="margin: 5px 0 0 0; font-size: 10px;">Jl. Prof. Dr. Hadari Nawawi, Pontianak, Kalimantan Barat</p>
    </div>

    <div class="title">LAPORAN HASIL PERANGKINGAN METODE {{ $metode }}</div>

    {{-- INFO PERHITUNGAN --}}
    <table class="info-table">
        <tr>
            <td width="15%"><b>Metode</b></td>
            <td width="35%">: {{ $metode }}</td>
            <td width="15%"><b>Waktu Perhitungan</b></td>
            <td width="35%">: {{ $waktuPerhitungan }}</td>
        </tr>
        <tr>
            <td><b>Total Ditampilkan</b></td>
            <td>: {{ $limit === 'all' ? 'Seluruh Alternatif' : "Top {$limit} Alternatif" }}</td>
            <td><b>Tanggal Cetak</b></td>
            <td>: {{ $tanggalCetak }}</td>
        </tr>
    </table>

    {{-- LOGIKA PENOMORAN DINAMIS (A & B) --}}
    @php
        $hurufKriteria = 'A.';
        $hurufAlternatif = $showKriteria ? 'B.' : 'A.';
    @endphp

    {{-- BAGIAN A: KRITERIA & BOBOT (Jika dicentang) --}}
    @if($showKriteria)
    <div class="section-title">{{ $hurufKriteria }} Data Kriteria dan Bobot (AHP)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="8%">Kode</th>
                <th>Nama Kriteria</th>
                <th width="15%">Kategori</th>
                <th width="15%">Bobot</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kriterias as $k)
            <tr>
                <td class="text-center">{{ $k->kode }}</td>
                <td>{{ $k->nama }}</td>
                <td class="text-center">{{ ucfirst($k->kategori) }}</td>
                <td class="text-center">{{ number_format($k->bobot, 5) }}</td>
            </tr>
            @endforeach
        </table>
    @endif

    {{-- BAGIAN B: HASIL ALTERNATIF (Jika dicentang) --}}
    @if($showAlternatif)
    <div class="section-title">{{ $hurufAlternatif }} Data Hasil Peringkat & Sub-Kriteria Alternatif</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">Rank</th>
                <th width="8%">Kode</th>
                <th width="{{ $showKriteria ? '20%' : '30%' }}">Nama Calon Mahasiswa</th>
                
                {{-- KOLOM SUB-KRITERIA: Selalu tampil jika opsi alternatif dicentang --}}
                @foreach($kriterias as $k)
                    <th>
                        {{-- Jika tabel kriteria dicetak, tampilkan Kode. Jika tidak, cukup Nama Kriteria saja --}}
                        @if($showKriteria)
                            {{ $k->kode }}<br><small style="font-weight:normal;">{{ $k->nama }}</small>
                        @else
                            {{ $k->nama }}
                        @endif
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($hasil as $h)
            <tr>
                <td class="text-center"><b>{{ $h->ranking }}</b></td>
                <td class="text-center">{{ $h->alternatif->kode }}</td>
                <td>{{ $h->alternatif->nama }}</td>
                
                {{-- ISI SUB-KRITERIA --}}
                @foreach($kriterias as $k)
                    @php
                        // Ambil data penilaian untuk kriteria ini
                        $penilaian = $h->alternatif->penilaians->firstWhere('kriteria_id', $k->id);
                        $label = $penilaian && $penilaian->subKriteria ? $penilaian->subKriteria->label : '-';
                    @endphp
                    <td class="text-center">{{ $label }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- TANDA TANGAN --}}
    <div style="margin-top: 30px; width: 100%;">
        <table class="footer">
            <tr>
                <td>
                    Mengetahui,<br>
                    Ketua Panitia Bidikmisi
                    <div class="ttd-space">
                        {{-- Gambar Tanda Tangan Dummy Base64 --}}
                        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMjAwIDEwMCI+PHBhdGggZD0iTTMwLDUwIFE2MCwyMCA5MCw1MCBUMTUwLDUwIFQxODAsNTAiIHN0cm9rZT0iIzFlMjliMCIgZmlsbD0ibm9uZSIgc3Ryb2tlLXdpZHRoPSIyIi8+PHBhdGggZD0iTTQwLDcwIFE3MCw0MCAxMDAsNzAgVDE2MCw3MCBUMTgwLDcwIiBzdHJva2U9IiMxZTI5YjAiIGZpbGw9Im5vbmUiIHN0cm9rZS13aWR0aD0iMS41Ii8+PC9zdmc+" alt="TTD Ketua" width="120">
                    </div>
                    <b><u>Dr. Ir. Budi Santoso, M.T.</u></b><br>
                    NIP. 198501012010011001
                </td>
                <td>
                    Pontianak, {{ $tanggalCetak }}<br>
                    Pengelola Sistem (Admin)
                    <div class="ttd-space">
                        {{-- Gambar Tanda Tangan Dummy Base64 --}}
                        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMjAwIDEwMCI+PHBhdGggZD0iTTUwLDMwIFE4MCw4MCAxMjAsMzAgVDE2MCw4MCBUMTgwLDMwIiBzdHJva2U9IiMzMzMiIGZpbGw9Im5vbmUiIHN0cm9rZS13aWR0aD0iMiIvPjxwYXRoIGQ9Ik02MCw1MCBROTAsMTAwIDEzMCw1MCBUMTcwLDUwIFQxOTAsNTAiIHN0cm9rZT0iIzMzMyIgZmlsbD0ibm9uZSIgc3Ryb2tlLXdpZHRoPSIxLjUiLz48L3N2Zz4=" alt="TTD Admin" width="120">
                    </div>
                    <b><u>Rina Melati, S.Kom.</u></b><br>
                    NIP. 199203152015021002
                </td>
            </tr>
        </table>
    </div>

</body>
</html>