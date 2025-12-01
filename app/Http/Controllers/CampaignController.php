<?php
namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $query = Campaign::where('status', 'active')->with(['category', 'donations']);

        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) $query->where('category_id', $category->id);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $campaigns = $query->paginate(9);
        $categories = Category::all();

        return view('campaigns.index', compact('campaigns', 'categories'));
    }

    public function show($slug)
    {
        $campaign = Campaign::where('slug', $slug)
            ->with(['category', 'donations'])
            ->firstOrFail();

        $recentDonations = $campaign->donations()
            ->where('status', 'success')
            ->latest()
            ->take(5)
            ->get();

        return view('campaigns.show', compact('campaign', 'recentDonations'));
    }
}