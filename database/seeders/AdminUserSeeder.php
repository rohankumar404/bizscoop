<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'admin@bizscoop.com';
        $user = User::where('email', $email)->first();
        $configuredPassword = env('BIZSCOOP_ADMIN_PASSWORD');

        if (!$user && !$configuredPassword) {
            $this->command?->warn('Admin account was not seeded. Set BIZSCOOP_ADMIN_PASSWORD to create it securely.');
            return;
        }

        $plainPassword = $configuredPassword ?: Str::password(48);

        if (!$user) {
            $user = User::create([
                'name' => 'BizScoop Admin',
                'email' => $email,
                'password' => Hash::make($plainPassword),
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        } elseif ($configuredPassword) {
            $user->forceFill([
                'password' => Hash::make($plainPassword),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
            $this->command?->warn('Admin credentials refreshed from BIZSCOOP_ADMIN_PASSWORD.');
        }

    }
}
