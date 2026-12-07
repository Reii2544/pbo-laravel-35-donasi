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
use Illuminate\View\View;

/** Provides administrative disbursement CRUD through the domain service. */
class DisbursementController extends Controller
{
    public function index(): View
    {
        return view('disbursements.index', ['disbursements' => Disbursement::with('campaign')->latest()->paginate(10)]);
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
