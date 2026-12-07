<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Presents filtered campaign-level disbursement reconciliation. */
class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'type' => ['nullable', 'in:zakat,social'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        $donationDateFilter = function ($query) use ($filters): void {
            $query->when($filters['date_from'] ?? null, fn ($query, string $date) => $query->whereDate('created_at', '>=', $date));
            $query->when($filters['date_to'] ?? null, fn ($query, string $date) => $query->whereDate('created_at', '<=', $date));
        };
        $disbursementDateFilter = function ($query) use ($filters): void {
            $query->when($filters['date_from'] ?? null, fn ($query, string $date) => $query->whereDate('disbursed_at', '>=', $date));
            $query->when($filters['date_to'] ?? null, fn ($query, string $date) => $query->whereDate('disbursed_at', '<=', $date));
        };
        $campaigns = Campaign::query()
            ->when($filters['type'] ?? null, fn ($query, string $type) => $query->where('type', $type))
            ->withSum(['donations as report_collected' => $donationDateFilter], 'amount')
            ->withSum(['donations as report_operational_fee' => $donationDateFilter], 'operational_fee')
            ->withSum(['disbursements as report_disbursed' => $disbursementDateFilter], 'amount')
            ->orderBy('title')
            ->get();

        return view('reports.index', [
            'campaigns' => $campaigns,
            'categories' => CampaignCategory::count(),
            'filters' => $filters,
            'hasDateFilter' => isset($filters['date_from']) || isset($filters['date_to']),
        ]);
    }
}
