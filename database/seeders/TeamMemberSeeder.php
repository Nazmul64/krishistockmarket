<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        if (TeamMember::count() > 0) {
            return;
        }

        $members = [
            [
                'name'        => 'Md. Nazmul Hossain',
                'name_bn'     => 'মোঃ নাজমুল হোসেন',
                'designation' => 'Chief Executive Officer (CEO)',
                'role_type'   => 'ceo',
                'phone'       => '+880163256897',
                'bio'         => 'ই-কৃষি সেবার কৌশলগত নেতৃত্ব ও আধুনিক কৃষি বিপণন ব্যবস্থাপনার প্রধান।',
                'order_num'   => 1,
                'is_active'   => true,
            ],
            [
                'name'        => 'Md. Rafiqul Islam',
                'name_bn'     => 'মোঃ রফিকুল ইসলাম',
                'designation' => 'Operations Manager',
                'role_type'   => 'manager',
                'phone'       => '01711000002',
                'bio'         => 'শাখা পরিচালনা, মাসিক বাজার সরবরাহ ও এজেন্ট নেটওয়ার্ক তদারকি।',
                'order_num'   => 2,
                'is_active'   => true,
            ],
            [
                'name'        => 'Md. Kamrul Hasan',
                'name_bn'     => 'মোঃ কামরুল হাসান',
                'designation' => 'Branch & Sales Manager',
                'role_type'   => 'manager',
                'phone'       => '01711000003',
                'bio'         => 'সুপার শপ বিক্রয় ব্যবস্থাপনা ও গ্রাহক সেবা নিশ্চিতকরণ।',
                'order_num'   => 3,
                'is_active'   => true,
            ],
            [
                'name'        => 'Md. Sajib Ahmed',
                'name_bn'     => 'মোঃ সজীব আহমেদ',
                'designation' => 'Senior Salesman',
                'role_type'   => 'salesman',
                'phone'       => '01711000004',
                'bio'         => 'গ্রাহকদের সরাসরি পণ্য পরামর্শ, অর্ডার ও দ্রুত ডেলিভারি সহায়তা।',
                'order_num'   => 4,
                'is_active'   => true,
            ],
        ];

        foreach ($members as $m) {
            TeamMember::create($m);
        }
    }
}
