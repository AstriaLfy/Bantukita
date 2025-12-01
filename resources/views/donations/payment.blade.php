@extends('layouts.app')
@section('title', 'Pembayaran Donasi')
@section('content')

<div class="bg-gray-50 py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <!-- Loading State -->
            <div id="loading-payment" class="text-center">
                <div class="bg-white rounded-xl shadow-lg p-12">
                    <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-primary mx-auto mb-6"></div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Memproses Pembayaran...</h2>
                    <p class="text-gray-600">Mohon tunggu, jangan tutup halaman ini</p>
                </div>
            </div>

            <!-- Payment Info -->
            <div id="payment-info" class="bg-white rounded-xl shadow-lg p-8 mb-6" style="display: none;">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Detail Donasi Anda</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between pb-3 border-b">
                        <span class="text-gray-600">Order ID:</span>
                        <span class="font-semibold">{{ $donation->order_id }}</span>
                    </div>
                    <div class="flex justify-between pb-3 border-b">
                        <span class="text-gray-600">Nama:</span>
                        <span class="font-semibold">{{ $donation->donor_name }}</span>
                    </div>
                    <div class="flex justify-between pb-3 border-b">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-semibold">{{ $donation->donor_email }}</span>
                    </div>
                    <div class="flex justify-between pb-3 border-b">
                        <span class="text-gray-600">Kampanye:</span>
                        <span class="font-semibold">{{ $campaign->title }}</span>
                    </div>
                    <div class="flex justify-between text-lg pt-3">
                        <span class="text-gray-800 font-bold">Total Donasi:</span>
                        <span class="text-primary font-bold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button id="pay-button" class="w-full bg-primary text-white py-4 rounded-lg font-bold text-lg hover:bg-blue-900 transition">
                    💳 Bayar Sekarang
                </button>
            </div>

            <!-- Security Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <div>
                        <h3 class="font-bold text-gray-800">Pembayaran Aman</h3>
                        <p class="text-sm text-gray-600">Dilindungi oleh Midtrans Payment Gateway</p>
                    </div>
                </div>
                <p class="text-sm text-gray-600">
                    Semua transaksi dienkripsi dan diproses melalui sistem pembayaran yang aman dan terpercaya.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans Snap Script -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script type="text/javascript">
    // Wait for page to load
    window.addEventListener('load', function() {
        // Show payment info after 1 second
        setTimeout(function() {
            document.getElementById('loading-payment').style.display = 'none';
            document.getElementById('payment-info').style.display = 'block';
        }, 1000);

        // Pay button handler
        document.getElementById('pay-button').onclick = function() {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    console.log('Payment success:', result);
                    window.location.href = "{{ route('donations.success', $donation->order_id) }}";
                },
                onPending: function(result) {
                    console.log('Payment pending:', result);
                    alert('Menunggu pembayaran Anda. Silakan selesaikan pembayaran.');
                },
                onError: function(result) {
                    console.log('Payment error:', result);
                    alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
                },
                onClose: function() {
                    console.log('Payment popup closed');
                    alert('Anda menutup popup pembayaran. Silakan klik tombol "Bayar Sekarang" untuk melanjutkan.');
                }
            });
        };
    });
</script>

@endsection