<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\ExpenseCategory;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Operasional',
                'description' => 'Biaya operasional harian kantor (listrik, internet, dll.)',
                'is_active' => true,
            ],
            [
                'name' => 'Marketing & Promosi',
                'description' => 'Biaya iklan, promosi, dan pemasaran',
                'is_active' => true,
            ],
            [
                'name' => 'Tools & Software',
                'description' => 'Lisensi software, langganan SaaS, tools developer',
                'is_active' => true,
            ],
            [
                'name' => 'Transportasi',
                'description' => 'Biaya transportasi dan perjalanan dinas',
                'is_active' => true,
            ],
            [
                'name' => 'Peralatan & Hardware',
                'description' => 'Pembelian atau sewa peralatan dan hardware',
                'is_active' => true,
            ],
            [
                'name' => 'SDM & Freelancer',
                'description' => 'Upah freelancer, tenaga ahli eksternal',
                'is_active' => true,
            ],
            [
                'name' => 'Administrasi & Legal',
                'description' => 'Biaya administrasi, notaris, dan legalitas',
                'is_active' => true,
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Biaya yang tidak termasuk kategori di atas',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            ExpenseCategory::firstOrCreate(
                ['name' => $category['name']],
                array_merge($category, ['slug' => \Illuminate\Support\Str::slug($category['name'])])
            );
        }

        $this->command->info('✅ Expense Categories seeded: ' . count($categories) . ' categories.');
    }
}
