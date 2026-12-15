<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Generator;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Generator $faker)
    {
        $existing = User::where('username', 'admin')
            ->orWhere('username', 'superadmin')
            ->orWhere('email', 'ekrishisheba@gmail.com')
            ->orWhere('email', 'admin@gmail.com')
            ->orWhere('email', 'ekrishisheba123@gmail.com')
            ->first();

        if (!$existing) {
            User::create([
                'name'              => 'Super Admin',
                'username'          => 'admin',
                'role'              => 'super_admin',
                'referral_id'       => '0',
                'email'             => 'ekrishisheba@gmail.com',
                'avatar'            => "default-user.png",
                'phone'             => '01711000001',
                'password'          => Hash::make('ekrishisheba@gmail.com'),
                'email_verified_at' => now(),
            ]);
        } else {
            $existing->update([
                'email'             => 'ekrishisheba@gmail.com',
                'password'          => Hash::make('ekrishisheba@gmail.com'),
                'role'              => 'super_admin',
                'is_active'         => 1,
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);
        }
    }
}
