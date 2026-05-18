<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-3">
        <x-filament::section>
            <x-slot name="heading">Laporan Barang Masuk</x-slot>
            <p class="text-sm text-gray-600">Cetak seluruh riwayat penerimaan obat.</p>
            <x-filament::button tag="a" href="{{ route('reports.goods-receipts.pdf') }}" target="_blank" class="mt-4">Cetak PDF</x-filament::button>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Laporan Barang Keluar</x-slot>
            <p class="text-sm text-gray-600">Cetak seluruh distribusi obat dan SBBK.</p>
            <x-filament::button tag="a" href="{{ route('reports.distributions.pdf') }}" target="_blank" class="mt-4">Cetak PDF</x-filament::button>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Laporan Stok</x-slot>
            <p class="text-sm text-gray-600">Cetak stok realtime per batch dan tanggal kadaluarsa.</p>
            <x-filament::button tag="a" href="{{ route('reports.stock.pdf') }}" target="_blank" class="mt-4">Cetak PDF</x-filament::button>
        </x-filament::section>
    </div>
</x-filament-panels::page>
