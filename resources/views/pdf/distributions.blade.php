@extends('pdf.layout')

@section('content')
    <div class="header"><h2>Laporan Barang Keluar</h2></div>
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th>No SBBK</th><th>Instansi</th><th>Barang</th><th>Qty</th><th>Batch</th><th>Kadaluarsa</th><th>Petugas</th></tr></thead>
        <tbody>
            @foreach ($distributions as $distribution)
                @foreach ($distribution->items as $line)
                    <tr>
                        <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                        <td>{{ $distribution->distribution_date->format('d/m/Y') }}</td>
                        <td>{{ $distribution->sbbk_number }}</td>
                        <td>{{ $distribution->destination_name }}</td>
                        <td>{{ $line->item->name }}</td>
                        <td class="right">{{ number_format($line->quantity) }} {{ $line->unit }}</td>
                        <td>{{ $line->batch_number }}</td>
                        <td>{{ $line->expiry_date->format('d/m/Y') }}</td>
                        <td>{{ $distribution->creator?->name }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
@endsection
