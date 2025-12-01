<?php

namespace App\Http\Controllers;

use App\Models\Blockchain;
use App\Services\BlockchainService;

class BlockchainController extends Controller
{
    public function index()
    {
        $blocks = Blockchain::orderBy('block_number', 'desc')->paginate(10);
        $chainInfo = BlockchainService::getChainInfo();

        return view('blockchain.index', compact('blocks', 'chainInfo'));
    }

    public function show($blockNumber)
    {
        $block = Blockchain::where('block_number', $blockNumber)->firstOrFail();
        $data = json_decode($block->data, true);

        return view('blockchain.show', compact('block', 'data'));
    }

    public function verify()
    {
        $isValid = BlockchainService::verifyChain();
        $chainInfo = BlockchainService::getChainInfo();

        return view('blockchain.verify', compact('isValid', 'chainInfo'));
    }
}