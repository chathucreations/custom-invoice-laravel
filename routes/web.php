<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanySettingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoicePdfController;
use App\Http\Controllers\TransactionController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/settings', [CompanySettingController::class, 'edit'])->name('settings.edit');
Route::put('/settings', [CompanySettingController::class, 'update'])->name('settings.update');

Route::resource('customers', CustomerController::class);

Route::resource('invoices', InvoiceController::class);

Route::get('/invoices/{invoice}/pdf/download', [InvoicePdfController::class, 'download'])->name('invoices.pdf.download');
Route::get('/invoices/{invoice}/pdf/preview', [InvoicePdfController::class, 'preview'])->name('invoices.pdf.preview');

Route::post('/invoices/{invoice}/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::put('/invoices/{invoice}/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
Route::delete('/invoices/{invoice}/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
