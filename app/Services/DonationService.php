<?php

namespace App\Services;

use App\Domain\Donations\DonationTransaction;
use App\Exceptions\CampaignClosedException;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Support\CampaignDomainFactory;
use App\Support\ReceiptCodeGenerator;
use Illuminate\Support\Facades\DB;

/** Coordinates donation domain calculations with atomic Eloquent persistence. */
class DonationService
{
    /**
     * Creates a confirmed donation and updates campaign totals atomically.
     *
     * @param  array{amount: float|int|string, payment_method: string, notes?: string|null}  $data
     *
     * @throws CampaignClosedException When the campaign is closed.
     */
    public function create(User $user, Campaign $campaign, array $data): Donation
    {
        $domainCampaign = CampaignDomainFactory::fromModel($campaign);

        $amount = (float) $data['amount'];
        $transaction = new DonationTransaction($domainCampaign, $user->name, $amount);
        $operationalFee = $domainCampaign->calculateOperationalFee($amount);

        return DB::transaction(function () use ($user, $campaign, $data, $amount, $operationalFee, $transaction): Donation {
            $transaction->complete();
            $campaign->increment('collected_amount', $amount);

            return Donation::create([
                'user_id' => $user->id,
                'campaign_id' => $campaign->id,
                'receipt_code' => ReceiptCodeGenerator::generate(),
                'donor_name' => $user->name,
                'amount' => $amount,
                'operational_fee' => $operationalFee,
                'net_amount' => $amount - $operationalFee,
                'payment_method' => $data['payment_method'],
                'status' => 'confirmed',
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}
