<?php

namespace App\Http\Controllers;

use App\Exceptions\CampaignClosedException;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Requests\UpdateDonationRequest;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Services\DonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Provides donation CRUD while delegating business calculations to DonationService. */
class DonationController extends Controller
{
    public function index(): View
    {
        $donations = auth()->user()->role === 'admin'
            ? Donation::with(['user', 'campaign'])->latest()->paginate(10)
            : auth()->user()->donations()->with('campaign')->latest()->paginate(10);

        return view('donations.index', compact('donations'));
    }

    public function create(): View
    {
        return view('donations.create', [
            'campaigns' => Campaign::where('status', 'active')->orderBy('title')->get(),
            'users' => auth()->user()->role === 'admin' ? User::where('role', 'donatur')->orderBy('name')->get() : collect(),
        ]);
    }

    public function store(StoreDonationRequest $request, DonationService $service): RedirectResponse
    {
        $data = $request->validated();
        $user = auth()->user()->role === 'admin' ? User::findOrFail($data['user_id']) : auth()->user();
        $campaign = Campaign::findOrFail($data['campaign_id']);

        try {
            $service->create($user, $campaign, $data);
        } catch (CampaignClosedException $exception) {
            return back()->withInput()->withErrors(['campaign_id' => $exception->getMessage()]);
        }

        return redirect()->route('donations.index')->with('status', 'Donasi berhasil dicatat.');
    }

    public function edit(Donation $donation): View
    {
        return view('donations.edit', compact('donation'));
    }

    public function update(UpdateDonationRequest $request, Donation $donation): RedirectResponse
    {
        $donation->update($request->validated());

        return redirect()->route('donations.index')->with('status', 'Transaksi donasi berhasil diperbarui.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        $donation->delete();

        return redirect()->route('donations.index')->with('status', 'Transaksi donasi berhasil dihapus.');
    }
}
