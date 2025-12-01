@extends('layouts.app')
@section('title', 'Semua Kampanye')
@section('content')

<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold mb-4">Semua Kampanye</h1>
            <p class="text-gray-600 text-lg">Pilih kampanye yang ingin Anda dukung</p>
        </div>

        @if($campaigns->count() > 0)
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($campaigns as $campaign)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="{{ $campaign->image }}" alt="{{ $campaign->title }}" class="w-full h-56 object-cover">
                <div class="p-6">
                    <span class="bg-blue-100 text-primary px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $campaign->category->icon }} {{ $campaign->category->name }}
                    </span>
                    <h3 class="text-xl font-bold my-3">{{ $campaign->title }}</h3>
                    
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
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">{{ $campaigns->links() }}</div>
        @else
        <div class="text-center py-20">
            <h3 class="text-2xl font-bold text-gray-700">Tidak Ada Kampanye</h3>
        </div>
        @endif
    </div>
</div>

@endsection