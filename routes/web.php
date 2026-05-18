<?php

use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/documents/sbbk/{distribution}', [DocumentController::class, 'sbbk'])->name('documents.sbbk');
    Route::get('/reports/goods-receipts/pdf', [DocumentController::class, 'goodsReceipts'])->name('reports.goods-receipts.pdf');
    Route::get('/reports/distributions/pdf', [DocumentController::class, 'distributions'])->name('reports.distributions.pdf');
    Route::get('/reports/stock/pdf', [DocumentController::class, 'stock'])->name('reports.stock.pdf');
});
