<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExitController;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// Home page — choose Customer, Exit, or Admin
Route::get('/', function () {
    return view('home');
})->name('home');

// Customer routes — Gate Masuk
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/',                     [CustomerController::class, 'index'])->name('index');
    Route::post('/ticket',              [CustomerController::class, 'createTicket'])->name('create');
    Route::get('/ticket/{code}',        [CustomerController::class, 'showTicket'])->name('ticket');
});

// Exit Gate routes — Gate Keluar dengan QRIS
Route::prefix('exit')->name('exit.')->group(function () {
    Route::get('/',               [ExitController::class, 'index'])->name('index');
    Route::post('/lookup',        [ExitController::class, 'lookup'])->name('lookup');
    Route::get('/check-payment',  [ExitController::class, 'checkPayment'])->name('check');
    // Webhook — exempt from CSRF
    Route::post('/webhook',       [ExitController::class, 'webhook'])->name('webhook');
});

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/lookup', [AdminController::class, 'index'])->name('lookup.get');
    Route::post('/lookup', [AdminController::class, 'lookup'])->name('lookup');
    Route::post('/checkout', [AdminController::class, 'checkout'])->name('checkout');

    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/{code}', [AdminController::class, 'showTicket'])->name('tickets.show');
    Route::delete('/tickets/{code}', [AdminController::class, 'destroy'])->name('tickets.destroy');
});

Route::get('/test-qris', function () {
    $service = app(\App\Services\MidtransService::class);
    
    $ticket = \App\Models\ParkingTicket::first();
    
    if (!$ticket) {
        return "ParkingTicket masih kosong. Buat dulu satu ticket testing.";
    }

    try {
        $result = $service->createQrisCharge($ticket, 10000);

        $qrString = $result['qr_string'] ?? null;

        if (!$qrString) {
            return "qr_string tidak ditemukan dari Midtrans";
        }

        // Generate QR Code sebagai SVG (tidak butuh imagick)
        $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(400)
                    ->margin(10)
                    ->generate($qrString);

        return response($qrSvg)
                    ->header('Content-Type', 'image/svg+xml')
                    ->header('Content-Disposition', 'inline; filename="qris-' . $result['order_id'] . '.svg"');

    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});