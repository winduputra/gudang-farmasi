@extends('pdf.layout')

@section('content')
    <div class="header">
        <h2>Surat Bukti Barang Keluar (SBBK)</h2>
        <div>Gudang Farmasi</div>
    </div>

    <table class="no-border meta">
        <tr><td>Nomor</td><td>: {{ $distribution->sbbk_number }}</td><td>Tanggal</td><td>: {{ $distribution->distribution_date->format('d/m/Y') }}</td></tr>
        <tr><td>Instansi</td><td>: {{ $distribution->destination_name }}</td><td>Jenis</td><td>: {{ $distribution->destination_type }}</td></tr>
        <tr><td>Petugas</td><td>: {{ $distribution->creator?->name }}</td><td>Keterangan</td><td>: {{ $distribution->notes }}</td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama Barang</th><th>Kategori</th><th>Jumlah</th><th>Satuan</th><th>Harga</th><th>Batch</th><th>Kadaluarsa</th><th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($distribution->items as $line)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $line->item->name }}</td>
                    <td>{{ $line->category }}</td>
                    <td class="right">{{ number_format($line->quantity) }}</td>
                    <td>{{ $line->unit }}</td>
                    <td class="right">{{ number_format((float) $line->price, 2) }}</td>
                    <td>{{ $line->batch_number }}</td>
                    <td>{{ $line->expiry_date->format('d/m/Y') }}</td>
                    <td>{{ $line->notes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="no-border signature">
        <tr><td class="center">Petugas Gudang</td><td class="center">Penerima</td></tr>
        <tr><td style="height: 60px"></td><td></td></tr>
        <tr><td class="center">{{ $distribution->creator?->name }}</td><td class="center">{{ $distribution->destination_name }}</td></tr>
    </table>
@endsection
