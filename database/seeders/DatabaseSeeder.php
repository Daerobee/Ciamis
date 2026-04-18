<?php

namespace Database\Seeders;

use App\Models\Production;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ciamis.test'],
            [
                'name' => 'Admin Ciamis',
                'phone' => '081234567890',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@ciamis.test'],
            [
                'name' => 'User Ciamis',
                'phone' => '081234567891',
                'password' => Hash::make('user12345'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $productionRows = [
            [
                'tanggal' => now()->subDays(2)->toDateString(),
                'kandang' => 'Kandang A1',
                'grade' => 'A',
                'jumlah_butir' => 320,
                'berat_total' => 19.40,
                'telur_retak' => 8,
            ],
            [
                'tanggal' => now()->subDay()->toDateString(),
                'kandang' => 'Kandang A2',
                'grade' => 'B',
                'jumlah_butir' => 260,
                'berat_total' => 15.80,
                'telur_retak' => 10,
            ],
            [
                'tanggal' => now()->toDateString(),
                'kandang' => 'Kandang B1',
                'grade' => 'A',
                'jumlah_butir' => 340,
                'berat_total' => 20.50,
                'telur_retak' => 6,
            ],
            [
                'tanggal' => now()->toDateString(),
                'kandang' => 'Kandang B2',
                'grade' => 'C',
                'jumlah_butir' => 180,
                'berat_total' => 10.90,
                'telur_retak' => 12,
            ],
        ];

        foreach ($productionRows as $row) {
            Production::firstOrCreate($row);
        }

        $salesRows = [
            [
                'tanggal' => now()->subDay()->toDateString(),
                'customer_name' => 'Toko Maju Jaya',
                'grade' => 'A',
                'qty' => 120,
                'price_per_item' => 2500,
                'total_price' => 300000,
            ],
            [
                'tanggal' => now()->toDateString(),
                'customer_name' => 'Warung Berkah',
                'grade' => 'B',
                'qty' => 80,
                'price_per_item' => 2200,
                'total_price' => 176000,
            ],
            [
                'tanggal' => now()->toDateString(),
                'customer_name' => 'Pasar Ciamis',
                'grade' => 'C',
                'qty' => 50,
                'price_per_item' => 2000,
                'total_price' => 100000,
            ],
        ];

        foreach ($salesRows as $row) {
            Sale::firstOrCreate($row);
        }
    }
}
