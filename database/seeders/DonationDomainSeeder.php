<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\Disbursement;
use App\Models\Donation;
use App\Models\User;
use App\Support\ReceiptCodeGenerator;
use Illuminate\Database\Seeder;

/** Seeds a coherent donation domain dataset for local development. */
class DonationDomainSeeder extends Seeder
{
    /** Creates users, campaigns, transactions, and balanced disbursements. */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Donasi',
            'email' => 'admin@donasi.test',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '081200000001',
            'address' => 'Jakarta',
        ]);

        $donatur = User::create([
            'name' => 'Rainal Hanafi',
            'email' => 'donatur@donasi.test',
            'password' => 'password',
            'role' => 'donatur',
            'phone' => '081200000002',
            'address' => 'Bandung',
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@donasi.test',
            'password' => 'password',
            'role' => 'donatur',
            'phone' => '081200000003',
            'address' => 'Surabaya',
        ]);

        $categories = [
            'zakat' => CampaignCategory::create([
                'name' => 'Zakat',
                'slug' => 'zakat',
                'description' => 'Program penyaluran zakat untuk delapan Asnaf.',
            ]),
            'kesehatan' => CampaignCategory::create([
                'name' => 'Kesehatan',
                'slug' => 'kesehatan',
                'description' => 'Bantuan layanan dan kebutuhan kesehatan.',
            ]),
            'pendidikan' => CampaignCategory::create([
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'description' => 'Dukungan pendidikan untuk anak dan sekolah.',
            ]),
            'kemanusiaan' => CampaignCategory::create([
                'name' => 'Kemanusiaan',
                'slug' => 'kemanusiaan',
                'description' => 'Bantuan tanggap bencana dan kemanusiaan.',
            ]),
        ];

        $zakat = Campaign::create([
            'campaign_category_id' => $categories['zakat']->id,
            'title' => 'Zakat untuk Keluarga Prasejahtera',
            'slug' => 'zakat-untuk-keluarga-prasejahtera',
            'type' => 'zakat',
            'description' => 'Menyalurkan zakat kepada penerima yang termasuk delapan Asnaf.',
            'image_path' => 'campaigns/food-aid.jpg',
            'target_amount' => 50000000,
            'collected_amount' => 15000000,
            'disbursed_amount' => 5000000,
            'status' => 'active',
            'deadline' => '2027-03-31',
        ]);

        $medical = Campaign::create([
            'campaign_category_id' => $categories['kesehatan']->id,
            'title' => 'Bantuan Pengobatan Gratis',
            'slug' => 'bantuan-pengobatan-gratis',
            'type' => 'social',
            'description' => 'Mendukung biaya pengobatan keluarga kurang mampu.',
            'image_path' => 'campaigns/healthcare.jpg',
            'target_amount' => 30000000,
            'collected_amount' => 12000000,
            'disbursed_amount' => 4000000,
            'status' => 'active',
            'deadline' => '2027-02-28',
        ]);

        $education = Campaign::create([
            'campaign_category_id' => $categories['pendidikan']->id,
            'title' => 'Beasiswa Anak Yatim',
            'slug' => 'beasiswa-anak-yatim',
            'type' => 'social',
            'description' => 'Menyediakan perlengkapan dan beasiswa pendidikan.',
            'image_path' => 'campaigns/education.jpg',
            'target_amount' => 40000000,
            'collected_amount' => 18000000,
            'disbursed_amount' => 6000000,
            'status' => 'active',
            'deadline' => '2027-06-30',
        ]);

        $disaster = Campaign::create([
            'campaign_category_id' => $categories['kemanusiaan']->id,
            'title' => 'Bantuan Korban Banjir',
            'slug' => 'bantuan-korban-banjir',
            'type' => 'social',
            'description' => 'Menyalurkan kebutuhan pokok untuk korban banjir.',
            'image_path' => 'campaigns/disaster-relief.jpg',
            'target_amount' => 25000000,
            'collected_amount' => 10000000,
            'disbursed_amount' => 3500000,
            'status' => 'active',
            'deadline' => '2027-01-31',
        ]);

        Donation::create([
            'user_id' => $donatur->id,
            'campaign_id' => $zakat->id,
            'receipt_code' => ReceiptCodeGenerator::generate(),
            'donor_name' => $donatur->name,
            'amount' => 10000000,
            'operational_fee' => 1250000,
            'net_amount' => 8750000,
            'payment_method' => 'transfer',
            'status' => 'confirmed',
        ]);

        Donation::create([
            'user_id' => $budi->id,
            'campaign_id' => $zakat->id,
            'receipt_code' => ReceiptCodeGenerator::generate(),
            'donor_name' => $budi->name,
            'amount' => 5000000,
            'operational_fee' => 625000,
            'net_amount' => 4375000,
            'payment_method' => 'qris',
            'status' => 'confirmed',
        ]);

        $this->createDonation($donatur, $medical, 12000000, 600000, 'qris');
        $this->createDonation($budi, $education, 18000000, 900000, 'transfer');
        $this->createDonation($donatur, $disaster, 10000000, 500000, 'virtual_account');

        $this->createDisbursement($zakat, 'Keluarga Penerima Zakat', 'miskin', 5000000);
        $this->createDisbursement($medical, 'Klinik Sehat Bersama', 'kesehatan', 4000000);
        $this->createDisbursement($education, 'Sekolah Harapan', 'pendidikan', 6000000);
        $this->createDisbursement($disaster, 'Posko Banjir Kota', 'bencana_alam', 3500000);

        $admin->update(['address' => 'Jakarta Pusat']);
    }

    /** Creates a confirmed donation with the campaign's social operational fee. */
    private function createDonation(User $user, Campaign $campaign, int $amount, int $operationalFee, string $paymentMethod): void
    {
        Donation::create([
            'user_id' => $user->id,
            'campaign_id' => $campaign->id,
            'receipt_code' => ReceiptCodeGenerator::generate(),
            'donor_name' => $user->name,
            'amount' => $amount,
            'operational_fee' => $operationalFee,
            'net_amount' => $amount - $operationalFee,
            'payment_method' => $paymentMethod,
            'status' => 'confirmed',
        ]);
    }

    /** Creates a disbursement whose amount matches the campaign summary. */
    private function createDisbursement(Campaign $campaign, string $recipientName, string $recipientCategory, int $amount): void
    {
        Disbursement::create([
            'campaign_id' => $campaign->id,
            'disbursement_code' => ReceiptCodeGenerator::generate('DSP'),
            'recipient_name' => $recipientName,
            'recipient_category' => $recipientCategory,
            'amount' => $amount,
            'disbursed_at' => now()->toDateString(),
        ]);
    }
}
