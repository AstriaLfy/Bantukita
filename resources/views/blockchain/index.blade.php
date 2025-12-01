@extends('layouts.app')
@section('title', 'Blockchain Explorer')
@section('content')

<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">🔗 Blockchain Explorer</h1>
            <p class="text-gray-600">Semua transaksi donasi tercatat di blockchain yang tidak dapat diubah</p>
        </div>

        <!-- Chain Info -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-3xl font-bold text-primary mb-2">{{ $chainInfo['total_blocks'] }}</div>
                <div class="text-gray-600">Total Blocks</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-3xl font-bold text-green-600 mb-2">
                    {{ $chainInfo['is_valid'] ? '✓' : '✗' }}
                </div>
                <div class="text-gray-600">Chain Status</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-sm font-bold text-gray-800 mb-2">
                    #{{ $chainInfo['latest_block']->block_number ?? 0 }}
                </div>
                <div class="text-gray-600">Latest Block</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <a href="{{ route('blockchain.verify') }}" class="block text-center bg-primary text-white py-2 rounded hover:bg-blue-900">
                    Verify Chain
                </a>
            </div>
        </div>

        <!-- Blocks List -->
        <div class="space-y-4">
            @foreach($blocks as $block)
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <div class="text-sm text-gray-500">Block #{{ $block->block_number }}</div>
                        <div class="text-xs text-gray-400">{{ $block->timestamp->format('d M Y, H:i:s') }}</div>
                    </div>
                    <a href="{{ route('blockchain.show', $block->block_number) }}" class="text-primary hover:underline text-sm">
                        View Details →
                    </a>
                </div>

                <div class="grid md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Hash:</span>
                        <div class="font-mono text-xs break-all text-gray-800">{{ substr($block->hash, 0, 32) }}...</div>
                    </div>
                    <div>
                        <span class="text-gray-600">Previous Hash:</span>
                        <div class="font-mono text-xs break-all text-gray-800">{{ substr($block->previous_hash, 0, 32) }}...</div>
                    </div>
                </div>

                @php
                    $data = json_decode($block->data, true);
                @endphp

                @if(isset($data['order_id']))
                <div class="mt-4 pt-4 border-t">
                    <div class="text-sm text-gray-600">
                        💰 Donasi: <span class="font-bold">Rp {{ number_format($data['amount'], 0, ',', '.') }}</span>
                        oleh {{ $data['donor_name'] }}
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $blocks->links() }}
        </div>
    </div>
</div>

@endsection