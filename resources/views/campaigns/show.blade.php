@extends('layouts.app')
@section('title', $campaign->title)
@section('content')

<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <img src="{{ $campaign->image }}" alt="{{ $campaign->title }}" class="w-full h-96 object-cover">
                
                <div class="p-8">
                    <span class="bg-blue-100 text-primary px-4 py-2 rounded-full text-sm font-semibold">
                        {{ $campaign->category->icon }} {{ $campaign->category->name }}
                    </span>

                    <h1 class="text-4xl font-bold my-6">{{ $campaign->title }}</h1>

                    <div class="grid grid-cols-3 gap-4 mb-8 p-6 bg-gray-50 rounded-lg">
                        <div>
                            <div class="text-2xl font-bold text-primary">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</div>
                            <div class="text-sm text-gray-600">Dana Terkumpul</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-primary">{{ $campaign->donations->count() }}</div>
                            <div class="text-sm text-gray-600">Donatur</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-primary">{{ $campaign->end_date->diffInDays() }}</div>
                            <div class="text-sm text-gray-600">Hari Lagi</div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div class="w-full bg-gray-200 rounded-full h-4 mb-2">
                            <div class="bg-gradient-to-r from-primary to-accent h-4 rounded-full" style="width: {{ $campaign->progress_percentage }}%"></div>
                        </div>
                        <div class="text-sm text-gray-600">{{ number_format($campaign->progress_percentage, 1) }}% tercapai</div>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold mb-4">Deskripsi Kampanye</h2>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $campaign->description }}</p>
                    </div>

                    <a href="{{ route('donations.create', $campaign->slug) }}" class="block w-full text-center bg-primary text-white py-4 rounded-lg font-bold text-lg hover:bg-blue-900">
                        💝 Donasi Sekarang
                    </a>
                </div>
            </div>

            @if($recentDonations->count() > 0)
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-2xl font-bold mb-6">Donatur Terbaru</h3>
                <div class="space-y-4">
                    @foreach($recentDonations as $donation)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr($donation->donor_name, 0, 1) }}
                        </div>
                        <div>
                            <div class="font-semibold">{{ $donation->donor_name }}</div>
                            <div class="text-sm text-gray-600">{{ $donation->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="font-bold text-primary">Rp {{ number_format($donation->amount, 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>