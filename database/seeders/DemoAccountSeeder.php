<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = User::query()->updateOrCreate(
            ['email' => 'buyer@kreatifhub.test'],
            [
                'name' => 'Nadia Pratama',
                'role' => 'buyer',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );

        $buyer->buyerProfile()->updateOrCreate([], [
            'phone' => '081234567890',
            'location' => 'Jakarta, Indonesia',
        ]);

        $seller = User::query()->updateOrCreate(
            ['email' => 'seller@kreatifhub.test'],
            [
                'name' => 'Aksara Studio',
                'role' => 'freelancer',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );

        $seller->sellerProfile()->updateOrCreate([], [
            'studio_name' => 'Aksara Studio',
            'headline' => 'Desainer merek dan identitas visual',
            'bio' => 'Studio kreatif independen untuk identitas merek yang berkesan.',
            'location' => 'Bandung, Indonesia',
            'phone' => '081298765432',
            'available_balance' => 0,
            'total_earnings' => 0,
        ]);
    }
}
