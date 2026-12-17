<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicOrderController;
use App\Http\Controllers\PublicQueueController;
use App\Http\Controllers\Staff\CategoryController;
use App\Http\Controllers\Staff\MenuCategoryController;
use App\Http\Controllers\Staff\MenuItemController;
use App\Http\Controllers\Staff\OrderController;
use App\Http\Controllers\Staff\QrCodeController;
use App\Http\Controllers\Staff\TransactionController;
use App\Http\Controllers\Staff\TicketController;
use Illuminate\Support\Facades\Route;

// Halaman pelanggan (tanpa login)
Route::get('/', [PublicQueueController::class, 'home'])->name('home');
Route::get('/ambil', [PublicQueueController::class, 'create'])->name('ticket.create');
Route::post('/ambil', [PublicQueueController::class, 'store'])->middleware('throttle:10,1')->name('ticket.store');
Route::get('/tiket/{token}', [PublicQueueController::class, 'show'])->name('ticket.show');
Route::post('/tiket/{token}/batal', [PublicQueueController::class, 'cancel'])->name('ticket.cancel');

Route::get('/menu', [PublicOrderController::class, 'menu'])->name('menu');
Route::post('/pesan', [PublicOrderController::class, 'store'])->middleware('throttle:10,1')->name('order.store');
Route::get('/pesananku/{token}', [PublicOrderController::class, 'show'])->name('order.show');

// Halaman staf
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [TicketController::class, 'index'])->name('dashboard');
    Route::resource('antrian', TicketController::class)
        ->except(['index', 'show'])
        ->parameters(['antrian' => 'ticket'])
        ->names('tickets');
    Route::patch('/antrian/{ticket}/aksi', [TicketController::class, 'action'])->name('tickets.action');
    Route::resource('kategori', CategoryController::class)
        ->except('show')
        ->parameters(['kategori' => 'category'])
        ->names('categories');

    // Pemesanan makanan
    Route::resource('menu-kategori', MenuCategoryController::class)->except('show')
        ->parameters(['menu-kategori' => 'menuCategory'])->names('menu-categories');
    Route::resource('menu-makanan', MenuItemController::class)->except('show')
        ->parameters(['menu-makanan' => 'menuItem'])->names('menu-items');
    Route::resource('pesanan', OrderController::class)
        ->parameters(['pesanan' => 'order'])->names('orders');
    Route::patch('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/pesanan/{order}/item/{item}', [OrderController::class, 'destroyItem'])->scopeBindings()->name('orders.items.destroy');
    Route::patch('/pesanan/{order}/pembayaran', [OrderController::class, 'updatePayment'])->name('orders.payment');
    Route::get('/qr-menu', [QrCodeController::class, 'menu'])->name('qr.menu');
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
