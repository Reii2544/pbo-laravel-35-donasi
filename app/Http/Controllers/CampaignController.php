<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Services\DonationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Provides campaign browsing for donors and CRUD for administrators. */
class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:zakat,social'],
            'campaign_category_id' => ['nullable', 'exists:campaign_categories,id'],
            'status' => ['nullable', 'in:active,closed'],
        ]);
        $query = Campaign::with('campaignCategory')->latest('id');

        $query->when($filters['search'] ?? null, fn ($query, string $search) => $query->where('title', 'like', "%{$search}%"));
        $query->when($filters['type'] ?? null, fn ($query, string $type) => $query->where('type', $type));
        $query->when($filters['campaign_category_id'] ?? null, fn ($query, int|string $categoryId) => $query->where('campaign_category_id', $categoryId));
        $query->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status));

        return view('campaigns.index', [
            'campaigns' => $query->paginate(10)->withQueryString(),
            'categories' => CampaignCategory::orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    /** Returns the domain-backed fee and net allocation preview. */
    public function transparency(Request $request, DonationService $service): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:zakat,social'],
            'amount' => ['required', 'numeric', 'gt:0'],
        ]);

        return response()->json($service->simulateAllocation($validated['type'], (float) $validated['amount']));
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
        $data = $request->safe()->except(['image']);
        $data['image_path'] = $request->file('image')?->store('campaigns', 'public');
        Campaign::create($data);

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
        $data = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $campaign->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('campaigns', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $campaign->update($data);

        if ($oldImage && $oldImage !== $campaign->image_path) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('campaigns.show', $campaign)->with('status', 'Program donasi berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        if ($campaign->image_path) {
            Storage::disk('public')->delete($campaign->image_path);
        }

        $campaign->delete();

        return redirect()->route('campaigns.index')->with('status', 'Program donasi berhasil dihapus.');
    }
}
