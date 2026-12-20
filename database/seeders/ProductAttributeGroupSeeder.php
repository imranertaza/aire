<?php

namespace Database\Seeders;

use App\Models\ProductAttributeGroup;
use Illuminate\Database\Seeder;

class ProductAttributeGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminId = \App\Models\User::value('id') ?: 1;

        $groups = [
            [
                'name'       => 'Compare',
                'sort_order' => 0,
                'status'     => 1,
            ],
            [
                'name'       => 'General Specifications',
                'sort_order' => 1,
                'status'     => 1,
            ],
            [
                'name'       => 'General',
                'sort_order' => 2,
                'status'     => 1,
            ],
        ];

        foreach ($groups as $group) {
            ProductAttributeGroup::firstOrCreate(
                ['name' => $group['name']],
                array_merge($group, [
                    'createdBy' => $adminId,
                    'updatedBy' => $adminId,
                ])
            );
        }

        $this->command?->info('ProductAttributeGroupSeeder completed successfully!');
    }
}
