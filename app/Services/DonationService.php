<?php

namespace App\Services;

use App\Domain\Campaigns\SocialCampaign;
use App\Domain\Campaigns\ZakatCampaign;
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
     * Calculates a transparent allocation preview using the campaign domain rules.
     *
     * @return array{amount: float, operational_fee: float, net_amount: float, fee_percentage: float}
     */
    public function simulateAllocation(string $type, float $amount): array
    {
        $campaign = match ($type) {
            'zakat' => new ZakatCampaign('Simulasi zakat', max($amount, 1)),
            'social' => new SocialCampaign('Simulasi sosial', max($amount, 1)),
            default => throw new \InvalidArgumentException('Jenis program tidak valid.'),
        };

        $operationalFee = $campaign->calculateOperationalFee($amount);

        return [
            'amount' => round($amount, 2),
            'operational_fee' => $operationalFee,
            'net_amount' => $campaign->calculateNetDonation($amount),
            'fee_percentage' => $campaign->getOperationalFeeRate() * 100,
        ];
    }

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

    /** Updates donation status and campaign totals atomically. */
    public function update(Donation $donation, array $data): Donation
    {
        return DB::transaction(function () use ($donation, $data): Donation {
            $campaign = $donation->campaign;
            $wasConfirmed = $donation->status === 'confirmed';
            $willBeConfirmed = $data['status'] === 'confirmed';

            if ($wasConfirmed !== $willBeConfirmed) {
                $willBeConfirmed
                    ? $campaign->increment('collected_amount', $donation->amount)
                    : $campaign->decrement('collected_amount', $donation->amount);
            }

            $donation->update($data);

            return $donation->refresh();
        });
    }

    /** Deletes a donation and reverses its confirmed campaign total atomically. */
    public function delete(Donation $donation): void
    {
        DB::transaction(function () use ($donation): void {
            if ($donation->status === 'confirmed') {
                $donation->campaign->decrement('collected_amount', $donation->amount);
            }

            $donation->delete();
        });
    }
}
