<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Provides campaign browsing for donors and CRUD for administrators. */
class CampaignController extends Controller
{
    public function index(): View
    {
        return view('campaigns.index', ['campaigns' => Campaign::with('campaignCategory')->latest()->paginate(10)]);
    }

    public function show(Campaign $campaign): View
    {
        $campaign->load(['campaignCategory', 'disbursements' => fn ($query) => $query->latest('disbursed_at')]);

        return view('campaigns.show', compact('campaign'));
    }

    public function create(): View
    {
        return view('campaigns.create', ['categories' => CampaignCategory::orderBy('name')->get()]);
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        Campaign::create($request->validated());

        return redirect()->route('campaigns.index')->with('status', 'Program donasi berhasil dibuat.');
    }

    public function edit(Campaign $campaign): View
    {
        return view('campaigns.edit', [
            'campaign' => $campaign,
            'categories' => CampaignCategory::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $campaign->update($request->validated());

        return redirect()->route('campaigns.show', $campaign)->with('status', 'Program donasi berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $campaign->delete();

        return redirect()->route('campaigns.index')->with('status', 'Program donasi berhasil dihapus.');
    }
}
