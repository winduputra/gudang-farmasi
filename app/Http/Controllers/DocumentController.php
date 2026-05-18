<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\GoodsReceipt;
use App\Models\StockBatch;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class DocumentController extends Controller
{
    public function sbbk(Distribution $distribution): Response
    {
        $distribution->load(['items.item', 'items.stockBatch', 'creator']);

        return Pdf::loadView('pdf.sbbk', ['distribution' => $distribution])
            ->setPaper('a4')
            ->stream("{$distribution->sbbk_number}.pdf");
    }

    public function goodsReceipts(): Response
    {
        $receipts = GoodsReceipt::query()->with(['items.item', 'creator'])->latest('receipt_date')->get();

        return Pdf::loadView('pdf.goods-receipts', ['receipts' => $receipts])
            ->setPaper('a4', 'landscape')
            ->stream('laporan-barang-masuk.pdf');
    }

    public function distributions(): Response
    {
        $distributions = Distribution::query()->with(['items.item', 'creator'])->latest('distribution_date')->get();

        return Pdf::loadView('pdf.distributions', ['distributions' => $distributions])
            ->setPaper('a4', 'landscape')
            ->stream('laporan-barang-keluar.pdf');
    }

    public function stock(): Response
    {
        $batches = StockBatch::query()->with('item')->fefo()->get();

        return Pdf::loadView('pdf.stock', ['batches' => $batches])
            ->setPaper('a4', 'landscape')
            ->stream('laporan-stok.pdf');
    }
}
