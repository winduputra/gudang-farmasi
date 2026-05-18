@extends('pdf.layout')

@section('content')
    <div class="header"><h2>Laporan Barang Masuk</h2></div>
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th>No Penerimaan</th><th>Supplier/Sumber</th><th>Barang</th><th>Qty</th><th>Batch</th><th>Kadaluarsa</th><th>Petugas</th></tr></thead>
        <tbody>
            @foreach ($receipts as $receipt)
                @foreach ($receipt->items as $line)
                    <tr>
                        <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                        <td>{{ $receipt->receipt_date->format('d/m/Y') }}</td>
                        <td>{{ $receipt->receipt_number }}</td>
                        <td>{{ $receipt->source }}</td>
                        <td>{{ $line->item->name }}</td>
                        <td class="right">{{ number_format($line->quantity) }} {{ $line->unit }}</td>
                        <td>{{ $line->batch_number }}</td>
                        <td>{{ $line->expiry_date->format('d/m/Y') }}</td>
                        <td>{{ $receipt->creator?->name }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
@endsection
