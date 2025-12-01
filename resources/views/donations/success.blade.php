@extends('layouts.app')
@section('title', 'Donasi Berhasil!')
@section('content')

<div class="bg-gray-50 py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h1 class="text-3xl font-bold text-gray-800 mb-4">Terima Kasih atas Donasi Anda! 🎉</h1>
                <p class="text-gray-600 mb-8">
                    Donasi Anda telah diterima dan akan segera disalurkan kepada yang membutuhkan.
                </p>

                <div class="bg-gray-50 rounded-lg p-6 mb-8 text-left">
                    <h3 class="font-bold text-gray-800 mb-4 text-center">Detail Donasi</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Order ID:</span>
                            <span class="font-semibold">{{ $donation->order_id }}</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Nama Donatur:</span>
                            <span class="font-semibold">{{ $donation->donor_name }}</span>
                        </div>
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Kampanye:</span>
                            <span class="font-semibold">{{ $campaign->title }}</span>
                        </div>
                        <div class="flex justify-between text-lg pt-3">
                            <span class="font-bold">Total Donasi:</span>
                            <span class="text-primary font-bold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('campaigns.show', $campaign->slug) }}" class="flex-1 bg-primary text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-900">
                        Lihat Kampanye
                    </a>
                    <a href="{{ route('campaigns.index') }}" class="flex-1 border-2 border-primary text-primary py-3 px-6 rounded-lg font-semibold hover:bg-blue-50">
                        Donasi Lagi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection