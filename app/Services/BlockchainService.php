<?php

namespace App\Services;

use App\Models\Blockchain;
use Carbon\Carbon;

class BlockchainService
{
    /**
     * Create genesis block (block pertama)
     */
    public static function createGenesisBlock()
    {
        if (Blockchain::count() > 0) {
            return;
        }

        $data = [
            'message' => 'Genesis Block - BantuKita Platform',
            'created_by' => 'System',
            'timestamp' => now()
        ];

        $block = new Blockchain([
            'block_number' => 0,
            'previous_hash' => '0',
            'data' => json_encode($data),
            'timestamp' => now(),
            'nonce' => '0'
        ]);

        $block->hash = self::calculateHash($block);
        $block->save();

        return $block;
    }

    /**
     * Add new block to blockchain
     */
    public static function addBlock($donation)
    {
        // Get last block
        $lastBlock = Blockchain::orderBy('block_number', 'desc')->first();

        if (!$lastBlock) {
            $lastBlock = self::createGenesisBlock();
        }

        // Prepare data
        $data = [
            'order_id' => $donation->order_id,
            'donor_name' => $donation->donor_name,
            'donor_email' => $donation->donor_email,
            'campaign_id' => $donation->campaign_id,
            'campaign_title' => $donation->campaign->title,
            'amount' => $donation->amount,
            'message' => $donation->message,
            'status' => $donation->status,
            'payment_type' => $donation->payment_type,
            'transaction_time' => $donation->updated_at
        ];

        // Create new block
        $newBlock = new Blockchain([
            'block_number' => $lastBlock->block_number + 1,
            'previous_hash' => $lastBlock->hash,
            'data' => json_encode($data),
            'timestamp' => now(),
            'nonce' => rand(1000, 9999)
        ]);

        $newBlock->hash = self::calculateHash($newBlock);
        $newBlock->save();

        return $newBlock;
    }

    /**
     * Calculate hash for block
     */
    public static function calculateHash($block)
    {
        $dataString = $block->block_number . 
                     $block->previous_hash . 
                     $block->data . 
                     $block->timestamp . 
                     $block->nonce;

        return hash('sha256', $dataString);
    }

    /**
     * Verify blockchain integrity
     */
    public static function verifyChain()
    {
        $blocks = Blockchain::orderBy('block_number')->get();

        if ($blocks->count() < 2) {
            return true;
        }

        for ($i = 1; $i < $blocks->count(); $i++) {
            $currentBlock = $blocks[$i];
            $previousBlock = $blocks[$i - 1];

            // Verify hash
            $calculatedHash = self::calculateHash($currentBlock);
            if ($currentBlock->hash !== $calculatedHash) {
                return false;
            }

            // Verify link
            if ($currentBlock->previous_hash !== $previousBlock->hash) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get blockchain info
     */
    public static function getChainInfo()
    {
        return [
            'total_blocks' => Blockchain::count(),
            'genesis_block' => Blockchain::where('block_number', 0)->first(),
            'latest_block' => Blockchain::orderBy('block_number', 'desc')->first(),
            'is_valid' => self::verifyChain()
        ];
    }
}