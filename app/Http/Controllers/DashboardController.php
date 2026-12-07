<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\View\View;

/** Builds role-specific dashboard statistics and recent activity. */
class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $activeCampaigns = Campaign::where('status', 'active')->latest('id')->get();

        if ($user->role === 'admin') {
            return view('dashboard', [
                'isAdmin' => true,
                'stats' => [
                    'donors' => User::where('role', 'donatur')->count(),
                    'active_campaigns' => $activeCampaigns->count(),
                    'collected' => Campaign::sum('collected_amount'),
                    'disbursed' => Campaign::sum('disbursed_amount'),
                    'balance' => Campaign::sum('collected_amount') - Campaign::sum('disbursed_amount'),
                ],
                'campaigns' => $activeCampaigns,
                'recentDonations' => Donation::with(['user', 'campaign'])->latest('id')->limit(5)->get(),
            ]);
        }

        return view('dashboard', [
            'isAdmin' => false,
            'personalTotal' => $user->donations()->sum('amount'),
            'supportedCampaigns' => $user->donations()->distinct('campaign_id')->count('campaign_id'),
            'recentDonations' => $user->donations()->with('campaign')->latest('id')->limit(5)->get(),
            'campaigns' => $activeCampaigns,
        ]);
    }
}
