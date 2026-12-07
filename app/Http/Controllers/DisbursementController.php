<?php

namespace App\Http\Controllers;

use App\Exceptions\CampaignClosedException;
use App\Exceptions\InsufficientCampaignFundsException;
use App\Exceptions\InvalidRecipientCategoryException;
use App\Http\Requests\StoreDisbursementRequest;
use App\Http\Requests\UpdateDisbursementRequest;
use App\Models\Campaign;
use App\Models\Disbursement;
use App\Services\DisbursementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Provides administrative disbursement CRUD through the domain service. */
class DisbursementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        $disbursements = Disbursement::with('campaign')->latest('id');

        $disbursements->when($filters['search'] ?? null, function ($query, string $search): void {
            $query->where(function ($query) use ($search): void {
                $query->where('disbursement_code', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%");
            });
        });
        $disbursements->when($filters['date_from'] ?? null, fn ($query, string $date) => $query->whereDate('disbursed_at', '>=', $date));
        $disbursements->when($filters['date_to'] ?? null, fn ($query, string $date) => $query->whereDate('disbursed_at', '<=', $date));

        return view('disbursements.index', [
            'disbursements' => $disbursements->paginate(10)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('disbursements.create', ['campaigns' => Campaign::where('status', 'active')->orderBy('title')->get()]);
    }

    public function store(StoreDisbursementRequest $request, DisbursementService $service): RedirectResponse
    {
        try {
            $service->create(Campaign::findOrFail($request->validated('campaign_id')), $request->validated());
        } catch (CampaignClosedException|InsufficientCampaignFundsException|InvalidRecipientCategoryException $exception) {
            return back()->withInput()->withErrors(['amount' => $exception->getMessage()]);
        }

        return redirect()->route('disbursements.index')->with('status', 'Penyaluran berhasil dicatat.');
    }

    public function edit(Disbursement $disbursement): View
    {
        return view('disbursements.edit', compact('disbursement'));
    }

    public function update(UpdateDisbursementRequest $request, Disbursement $disbursement, DisbursementService $service): RedirectResponse
    {
        try {
            $service->update($disbursement, $request->validated());
        } catch (CampaignClosedException|InsufficientCampaignFundsException|InvalidRecipientCategoryException $exception) {
            return back()->withInput()->withErrors(['amount' => $exception->getMessage()]);
        }

        return redirect()->route('disbursements.index')->with('status', 'Penyaluran berhasil diperbarui.');
    }

    public function destroy(Disbursement $disbursement, DisbursementService $service): RedirectResponse
    {
        $service->delete($disbursement);

        return redirect()->route('disbursements.index')->with('status', 'Penyaluran berhasil dihapus.');
    }
}
