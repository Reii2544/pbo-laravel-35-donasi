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
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Provides donation CRUD while delegating business calculations to DonationService. */
class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        $donations = auth()->user()->role === 'admin'
            ? Donation::with(['user', 'campaign'])->latest('id')
            : auth()->user()->donations()->with('campaign')->latest('id');

        $donations->when($filters['search'] ?? null, function ($query, string $search): void {
            $query->where(function ($query) use ($search): void {
                $query->where('receipt_code', 'like', "%{$search}%")
                    ->orWhere('donor_name', 'like', "%{$search}%");
            });
        });
        $donations->when($filters['date_from'] ?? null, fn ($query, string $date) => $query->whereDate('created_at', '>=', $date));
        $donations->when($filters['date_to'] ?? null, fn ($query, string $date) => $query->whereDate('created_at', '<=', $date));

        return view('donations.index', [
            'donations' => $donations->paginate(10)->withQueryString(),
            'filters' => $filters,
        ]);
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

    public function update(UpdateDonationRequest $request, Donation $donation, DonationService $service): RedirectResponse
    {
        $service->update($donation, $request->validated());

        return redirect()->route('donations.index')->with('status', 'Transaksi donasi berhasil diperbarui.');
    }

    public function destroy(Donation $donation, DonationService $service): RedirectResponse
    {
        $service->delete($donation);

        return redirect()->route('donations.index')->with('status', 'Transaksi donasi berhasil dihapus.');
    }
}
