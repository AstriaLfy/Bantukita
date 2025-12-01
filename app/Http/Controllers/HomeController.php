<?php
namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;

class HomeController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::where('status', 'active')
            ->with(['category', 'donations'])
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('campaigns')->get();
        $totalCampaigns = Campaign::where('status', 'active')->count();
        $totalDonations = Donation::where('status', 'success')->sum('amount');
        $totalDonors = Donation::where('status', 'success')->distinct('donor_email')->count();

        return view('home', compact('campaigns', 'categories', 'totalCampaigns', 'totalDonations', 'totalDonors'));
    }
}