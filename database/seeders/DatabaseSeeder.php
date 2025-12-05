<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Jacket;
use App\Models\Rental;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@jacketrental.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'phone' => '08123456789',
            'address' => 'Jl. Admin, Jakarta',
        ]);

        // Create Regular Users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'phone' => '08111111111',
            'address' => 'Jl. Test 1, Jakarta',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'phone' => '08122222222',
            'address' => 'Jl. Test 2, Jakarta',
        ]);

        // Create Sample Jackets
        $jackets = [
            [
                'name' => 'Jaket Kulit Hitam',
                'size' => 'M',
                'color' => 'Hitam',
                'stock' => 5,
                'rental_price' => 50000,
                'description' => 'Jaket kulit asli dengan desain klasik',
            ],
            [
                'name' => 'Jaket Denim Biru',
                'size' => 'L',
                'color' => 'Biru',
                'stock' => 8,
                'rental_price' => 35000,
                'description' => 'Jaket denim premium dengan jahitan rapi',
            ],
            [
                'name' => 'Jaket Bomber Coklat',
                'size' => 'M',
                'color' => 'Coklat',
                'stock' => 6,
                'rental_price' => 45000,
                'description' => 'Jaket bomber modern dengan bahan berkualitas',
            ],
            [
                'name' => 'Jaket Windbreaker Merah',
                'size' => 'S',
                'color' => 'Merah',
                'stock' => 10,
                'rental_price' => 30000,
                'description' => 'Jaket windbreaker ringan dan nyaman',
            ],
            [
                'name' => 'Jaket Parka Hijau',
                'size' => 'XL',
                'color' => 'Hijau',
                'stock' => 4,
                'rental_price' => 60000,
                'description' => 'Jaket parka hangat untuk cuaca dingin',
            ],
            [
                'name' => 'Jaket Suede Krem',
                'size' => 'L',
                'color' => 'Krem',
                'stock' => 3,
                'rental_price' => 55000,
                'description' => 'Jaket suede mewah dengan tekstur halus',
            ],
        ];

        foreach ($jackets as $jacket) {
            Jacket::create($jacket);
        }

        // Create Sample Rentals
        Rental::create([
            'user_id' => 2,
            'jacket_id' => 1,
            'rental_date' => Carbon::now(),
            'return_date' => Carbon::now()->addDays(3),
            'total_price' => 150000,
            'status' => 'Disewa',
        ]);

        Rental::create([
            'user_id' => 3,
            'jacket_id' => 2,
            'rental_date' => Carbon::now()->subDays(1),
            'return_date' => Carbon::now()->addDays(2),
            'total_price' => 105000,
            'status' => 'Disewa',
        ]);

        Rental::create([
            'user_id' => 2,
            'jacket_id' => 3,
            'rental_date' => Carbon::now()->addDays(1),
            'return_date' => Carbon::now()->addDays(4),
            'total_price' => 180000,
            'status' => 'Menunggu',
        ]);
    }
}
