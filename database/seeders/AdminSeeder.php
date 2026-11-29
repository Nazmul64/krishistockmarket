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
        $existing = User::where('username', 'superadmin')
            ->orWhere('email', 'ekrishisheba123@gmail.com')
            ->first();

        if (!$existing) {
            User::create([
                'name'              => 'Super Admin',
                'username'          => 'superadmin',
                'role'              => 'admin',
                'referral_id'       => '0',
                'email'             => 'ekrishisheba123@gmail.com',
                'avatar'            => "default-user.png",
                'phone'             => '01711000001',
                'password'          => Hash::make('ekrishisheba123@gmail.com'),
                'email_verified_at' => now(),
            ]);
        }
    }
}
