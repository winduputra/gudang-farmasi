@extends('pdf.layout')

@section('content')
    <div class="header"><h2>Laporan Stok per Batch</h2></div>
    <table>
        <thead><tr><th>No</th><th>Barang</th><th>Kategori</th><th>Stok</th><th>Satuan</th><th>Harga</th><th>Batch</th><th>Kadaluarsa</th><th>Sumber</th></tr></thead>
        <tbody>
            @foreach ($batches as $batch)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $batch->item->name }}</td>
                    <td>{{ $batch->category }}</td>
                    <td class="right">{{ number_format($batch->quantity) }}</td>
                    <td>{{ $batch->unit }}</td>
                    <td class="right">{{ number_format((float) $batch->price, 2) }}</td>
                    <td>{{ $batch->batch_number }}</td>
                    <td>{{ $batch->expiry_date->format('d/m/Y') }}</td>
                    <td>{{ $batch->source }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
