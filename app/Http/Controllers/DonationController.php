<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use App\Services\BlockchainService;

class DonationController extends Controller
{
    public function __construct()
    {
        // Set Midtrans Configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function create($slug)
    {
        $campaign = Campaign::where('slug', $slug)->firstOrFail();
        return view('donations.create', compact('campaign'));
    }

    public function store(Request $request, $slug)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email',
            'amount' => 'required|numeric|min:10000',
            'message' => 'nullable|string|max:500'
        ]);

        $campaign = Campaign::where('slug', $slug)->firstOrFail();
        $orderId = 'DONASI-' . $campaign->id . '-' . time();

        // Create donation record
        $donation = Donation::create([
            'campaign_id' => $campaign->id,
            'donor_name' => $request->donor_name,
            'donor_email' => $request->donor_email,
            'amount' => $request->amount,
            'message' => $request->message,
            'order_id' => $orderId,
            'status' => 'pending'
        ]);

        // Midtrans Transaction Parameters
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $request->amount,
            ],
            'customer_details' => [
                'first_name' => $request->donor_name,
                'email' => $request->donor_email,
            ],
            'item_details' => [
                [
                    'id' => $campaign->id,
                    'price' => (int) $request->amount,
                    'quantity' => 1,
                    'name' => 'Donasi: ' . $campaign->title
                ]
            ],
            'callbacks' => [
                'finish' => route('donations.success', $orderId)
            ]
        ];

        try {
            // Get Snap Token from Midtrans
            $snapToken = Snap::getSnapToken($params);
            
            // Save snap token to donation
            $donation->update(['transaction_id' => $snapToken]);

            return view('donations.payment', compact('donation', 'snapToken', 'campaign'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function success($orderId)
{
    $donation = Donation::where('order_id', $orderId)->firstOrFail();
    $campaign = $donation->campaign;

    if ($donation->status == 'pending') {
        $donation->update(['status' => 'success']);
        $campaign->increment('current_amount', $donation->amount);
        
        BlockchainService::addBlock($donation);
    }

    return view('donations.success', compact('donation', 'campaign'));
}

    public function notification(Request $request)
    {
        try {
            $notification = new Notification();

            $orderId = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $paymentType = $notification->payment_type;
            $fraudStatus = $notification->fraud_status ?? null;

            $donation = Donation::where('order_id', $orderId)->firstOrFail();

            // Update donation status based on Midtrans notification
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $donation->update([
                        'status' => 'success',
                        'payment_type' => $paymentType
                    ]);
                    
                    // Update campaign amount
                    $campaign = $donation->campaign;
                    $campaign->increment('current_amount', $donation->amount);
                }
            } elseif ($transactionStatus == 'settlement') {
                $donation->update([
                    'status' => 'success',
                    'payment_type' => $paymentType
                ]);
                
                // Update campaign amount
                $campaign = $donation->campaign;
                $campaign->increment('current_amount', $donation->amount);
                
            } elseif ($transactionStatus == 'pending') {
                $donation->update(['status' => 'pending']);
                
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $donation->update(['status' => 'failed']);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}