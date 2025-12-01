<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlockchainController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/{slug}', [CampaignController::class, 'show'])->name('campaigns.show');
Route::get('/campaigns/{slug}/donate', [DonationController::class, 'create'])->name('donations.create');
Route::post('/campaigns/{slug}/donate', [DonationController::class, 'store'])->name('donations.store');
Route::get('/donations/{orderId}/payment', [DonationController::class, 'payment'])->name('donations.payment');
Route::get('/donations/{orderId}/success', [DonationController::class, 'success'])->name('donations.success');
Route::post('/midtrans/notification', [DonationController::class, 'notification'])->name('midtrans.notification');


Route::get('/blockchain', [BlockchainController::class, 'index'])->name('blockchain.index');
Route::get('/blockchain/{blockNumber}', [BlockchainController::class, 'show'])->name('blockchain.show');
Route::get('/blockchain-verify', [BlockchainController::class, 'verify'])->name('blockchain.verify');