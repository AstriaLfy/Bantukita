@extends('layouts.app')
@section('title', 'BantuKita - Wujudkan Kebaikan Bersama')
@section('content')

<section class="bg-gradient-to-br from-primary via-blue-700 to-secondary py-20">
    <div class="container mx-auto px-4 text-center text-white">
        <h1 class="text-5xl font-bold mb-6">Wujudkan Kebaikan Bersama <span class="text-yellow-300">BantuKita</span></h1>
        <p class="text-xl mb-8">Platform crowdfunding terpercaya untuk membantu sesama</p>
        <a href="{{ route('campaigns.index') }}" class="bg-white text-primary px-8 py-4 rounded-lg font-bold hover:bg-gray-100 inline-block">Mulai Donasi</a>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <div class="text-5xl font-bold text-primary mb-2">{{ $totalCampaigns }}</div>
                <div class="text-gray-600">Kampanye Aktif</div>
            </div>
            <div>
                <div class="text-5xl font-bold text-primary mb-2">Rp {{ number_format($totalDonations / 1000000, 1) }}M+</div>
                <div class="text-gray-600">Dana Terkumpul</div>
            </div>
            <div>
                <div class="text-5xl font-bold text-primary mb-2">{{ $totalDonors }}+</div>
                <div class="text-gray-600">Donatur</div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4">Kampanye Mendesak</h2>
            <p class="text-gray-600 text-lg">Bantuan mereka sangat dibutuhkan sekarang</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($campaigns as $campaign)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="{{ $campaign->image }}" alt="{{ $campaign->title }}" class="w-full h-56 object-cover">
                <div class="p-6">
                    <span class="bg-blue-100 text-primary px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $campaign->category->icon }} {{ $campaign->category->name }}
                    </span>
                    <h3 class="text-xl font-bold my-3">{{ $campaign->title }}</h3>
                    <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($campaign->description, 100) }}</p>
                    
                    <div class="mb-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-semibold text-primary">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</span>
                            <span class="text-gray-500">dari Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-primary to-accent h-3 rounded-full" style="width: {{ $campaign->progress_percentage }}%"></div>
                        </div>
                    </div>

                    <a href="{{ route('campaigns.show', $campaign->slug) }}" class="block w-full text-center bg-primary text-white py-3 rounded-lg font-semibold hover:bg-blue-900">
                        Donasi Sekarang
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('campaigns.index') }}" class="bg-primary text-white px-8 py-4 rounded-lg font-bold hover:bg-blue-900 inline-block">Lihat Semua →</a>
        </div>
    </div>
</section>

@endsection