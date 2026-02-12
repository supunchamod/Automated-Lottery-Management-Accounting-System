<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use App\Models\LotteryType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@lottery.lk',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Sub-Admin User
        User::create([
            'name' => 'Sanka',
            'email' => 'sanka@lottery.lk',
            'password' => Hash::make('password'),
            'role' => 'sub_admin',
            'is_active' => true,
        ]);

        // Seed NLB Lottery Types
        $nlbTypes = [
            ['name' => 'Mahajana Sampatha', 'face_value' => 40],
            ['name' => 'Govisetha', 'face_value' => 40],
            ['name' => 'Mega Power', 'face_value' => 40],
            ['name' => 'Supiri Vasana', 'face_value' => 20],
            ['name' => 'Jathika Sampatha', 'face_value' => 30],
            ['name' => 'Shanida Wasana', 'face_value' => 20],
            ['name' => 'Lagna Vasana', 'face_value' => 20],
        ];

        foreach ($nlbTypes as $type) {
            LotteryType::create([
                ...$type,
                'category' => 'NLB',
                'created_by' => 1,
            ]);
        }

        // Seed DLB Lottery Types
        $dlbTypes = [
            ['name' => 'Developmentary Fortune', 'face_value' => 30],
            ['name' => 'Ada Kotipathi', 'face_value' => 40],
            ['name' => 'Lagna Vasanawa', 'face_value' => 20],
            ['name' => 'Handahana', 'face_value' => 30],
            ['name' => 'Jayoda', 'face_value' => 20],
            ['name' => 'Kapruka', 'face_value' => 25],
        ];

        foreach ($dlbTypes as $type) {
            LotteryType::create([
                ...$type,
                'category' => 'DLB',
                'created_by' => 1,
            ]);
        }

        // Seed Expense Categories
        $categories = [
            'Staff Salaries',
            'Tea & Refreshments',
            'Vehicle Maintenance',
            'Office Stationery',
            'Transport',
            'Meals',
            'Electricity & Utilities',
            'Phone & Communication',
            'Miscellaneous',
        ];

        foreach ($categories as $cat) {
            ExpenseCategory::create(['name' => $cat]);
        }
    }
}
