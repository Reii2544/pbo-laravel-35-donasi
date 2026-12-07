<?php

namespace App\Services;

use App\Domain\Campaigns\DonationCampaign;
use App\Domain\Disbursements\DisbursementOrder;
use App\Exceptions\CampaignClosedException;
use App\Exceptions\InsufficientCampaignFundsException;
use App\Exceptions\InvalidRecipientCategoryException;
use App\Interfaces\DisbursementInterface;
use App\Models\Campaign;
use App\Models\Disbursement;
use App\Support\CampaignDomainFactory;
use App\Support\ReceiptCodeGenerator;
use Illuminate\Support\Facades\DB;

/** Coordinates disbursement validation, domain execution, and atomic persistence. */
class DisbursementService implements DisbursementInterface
{
    /** Validates pending status, recipient category, and domain balance. */
    public function validateDisbursement(DonationCampaign $campaign, DisbursementOrder $order): bool
    {
        return $order->getStatus() === 'pending'
            && in_array($order->getRecipientCategory(), $campaign->getAllowedRecipientCategories(), true)
            && $order->getAmount() <= $campaign->getRemainingBalance();
    }

    /** Executes a validated domain order. */
    public function executeDisbursement(DonationCampaign $campaign, DisbursementOrder $order): array
    {
        if ($campaign->getStatus() !== 'open') {
            throw new CampaignClosedException($campaign->getTitle());
        }

        $allowedCategories = $campaign->getAllowedRecipientCategories();
        if (! in_array($order->getRecipientCategory(), $allowedCategories, true)) {
            throw new InvalidRecipientCategoryException($order->getRecipientCategory(), $allowedCategories);
        }

        if ($order->getAmount() > $campaign->getRemainingBalance()) {
            throw new InsufficientCampaignFundsException($order->getAmount(), $campaign->getRemainingBalance());
        }

        $order->execute();

        return [
            'status' => $order->getStatus(),
            'recipient' => $order->getRecipientName(),
            'amount' => $order->getAmount(),
        ];
    }

    /** Creates a disbursement and synchronizes campaign balance atomically. */
    public function create(Campaign $campaign, array $data): Disbursement
    {
        $domainCampaign = CampaignDomainFactory::fromModel($campaign);
        $order = new DisbursementOrder($domainCampaign, $data['recipient_name'], (float) $data['amount'], $data['recipient_category']);
        $result = $this->executeDisbursement($domainCampaign, $order);

        return DB::transaction(function () use ($campaign, $data, $result): Disbursement {
            $campaign->increment('disbursed_amount', $result['amount']);

            return Disbursement::create([
                'campaign_id' => $campaign->id,
                'disbursement_code' => ReceiptCodeGenerator::generate('DSP'),
                'recipient_name' => $data['recipient_name'],
                'recipient_category' => $data['recipient_category'],
                'amount' => $result['amount'],
                'disbursed_at' => $data['disbursed_at'],
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    /** Updates a disbursement while restoring and reapplying campaign totals atomically. */
    public function update(Disbursement $disbursement, array $data): Disbursement
    {
        return DB::transaction(function () use ($disbursement, $data): Disbursement {
            $campaign = $disbursement->campaign;
            $campaign->decrement('disbursed_amount', $disbursement->amount);
            $campaign->refresh();
            $domainCampaign = CampaignDomainFactory::fromModel($campaign);
            $order = new DisbursementOrder($domainCampaign, $data['recipient_name'], (float) $data['amount'], $data['recipient_category']);
            $this->executeDisbursement($domainCampaign, $order);
            $campaign->increment('disbursed_amount', $data['amount']);
            $disbursement->update($data);

            return $disbursement->refresh();
        });
    }

    /** Deletes a disbursement and restores its amount to campaign balance atomically. */
    public function delete(Disbursement $disbursement): void
    {
        DB::transaction(function () use ($disbursement): void {
            $disbursement->campaign->decrement('disbursed_amount', $disbursement->amount);
            $disbursement->delete();
        });
    }
}
