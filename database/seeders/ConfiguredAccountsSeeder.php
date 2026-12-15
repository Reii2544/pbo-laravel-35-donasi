<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/** Creates or refreshes admin and donor accounts from explicit environment credentials. */
class ConfiguredAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $this->upsertAccount('ADMIN', config('app.admin.email'), config('app.admin.password'), 'Admin Donasi', 'admin');
        $this->upsertAccount('DONOR', config('app.donor.email'), config('app.donor.password'), 'Donatur', 'donatur');
    }

    private function upsertAccount(string $prefix, mixed $email, mixed $password, string $name, string $role): void
    {
        if (($email === null || $email === '') && ($password === null || $password === '')) {
            return;
        }

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException("{$prefix}_EMAIL must be a valid email address.");
        }

        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException("{$prefix}_PASSWORD must contain at least 12 characters.");
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
                'phone' => '',
                'address' => '',
            ],
        );
    }
}
