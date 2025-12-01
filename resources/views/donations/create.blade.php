@extends('layouts.app')
@section('title', 'Formulir Donasi')
@section('content')

<div class="bg-gray-50 py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold mb-4">Formulir Donasi</h1>
                <p class="text-gray-600">Isi data di bawah untuk melanjutkan donasi</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <div class="flex items-center space-x-4">
                    <img src="{{ $campaign->image }}" alt="{{ $campaign->title }}" class="w-24 h-24 rounded-lg object-cover">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ $campaign->title }}</h3>
                        <div class="text-sm text-gray-600">
                            <span class="font-semibold text-primary">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</span>
                            terkumpul
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('donations.store', $campaign->slug) }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
                @csrf

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap *</label>
                    <input type="text" name="donor_name" value="{{ old('donor_name') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Email *</label>
                    <input type="email" name="donor_email" value="{{ old('donor_email') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="email@example.com" required>
                    <p class="text-sm text-gray-500 mt-1">Bukti donasi akan dikirim ke email ini</p>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Nominal Donasi *</label>
                    
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <button type="button" onclick="setAmount(50000)" class="py-3 border-2 border-gray-300 rounded-lg hover:border-primary hover:bg-blue-50">Rp 50.000</button>
                        <button type="button" onclick="setAmount(100000)" class="py-3 border-2 border-gray-300 rounded-lg hover:border-primary hover:bg-blue-50">Rp 100.000</button>
                        <button type="button" onclick="setAmount(200000)" class="py-3 border-2 border-gray-300 rounded-lg hover:border-primary hover:bg-blue-50">Rp 200.000</button>
                    </div>

                    <input type="number" name="amount" id="amount-input" value="{{ old('amount') }}" min="10000"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-lg font-semibold"
                           placeholder="Atau masukkan nominal lain (min. Rp 10.000)" required>
                    <p class="text-sm text-gray-500 mt-1">Minimum donasi Rp 10.000</p>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Pesan Dukungan (Opsional)</label>
                    <textarea name="message" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                              placeholder="Tulis pesan dukungan Anda...">{{ old('message') }}</textarea>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-primary flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-gray-700">
                            <p class="font-semibold mb-1">Informasi Pembayaran:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Pembayaran aman melalui Midtrans</li>
                                <li>Tersedia: Bank Transfer, E-Wallet, QRIS</li>
                                <li>Bukti otomatis dikirim ke email</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-4 rounded-lg font-bold text-lg hover:bg-blue-900">
                    🚀 Lanjutkan ke Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function setAmount(amount) {
    document.getElementById('amount-input').value = amount;
}
</script>

@endsection