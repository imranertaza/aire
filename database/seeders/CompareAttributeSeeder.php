<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompareAttributeSeeder extends Seeder
{
    /**
     * Populate the 19 standard 'Compare' group attributes for all products
     * using each product's own model, categories, and existing General Specifications.
     */
    public function run(): void
    {
        $adminId = User::value('id') ?: 1;

        $compareGroup = ProductAttributeGroup::firstOrCreate(
            ['name' => 'Compare'],
            [
                'sort_order' => 0,
                'status'     => 1,
                'createdBy'  => $adminId,
                'updatedBy'  => $adminId,
            ]
        );

        $products = Product::with(['categories', 'brand', 'productAttributes'])->get();

        if ($products->isEmpty()) {
            $this->command?->warn('No products found to populate Compare attributes.');
            return;
        }

        $totalUpserted = 0;

        foreach ($products as $product) {
            $attrsByName = $product->productAttributes->keyBy(fn($a) => strtolower(trim((string) $a->name)));
            $getSpec = fn(string $key): ?string => $attrsByName->get(strtolower($key))?->details;

            $catNames = $product->categories->pluck('category_name')->filter()->implode(', ');
            $brandName = $product->brand?->name ?? 'AIRE';
            $modelStr = $product->model ?: $product->sku ?: $product->name;

            $building = $getSpec('Building Type');
            $room = $getSpec('Room Type');
            $coverage = $getSpec('Coverage Area');
            $occupancy = $getSpec('Occupancy Capacity');
            $problem = $getSpec('Problem Solved');
            $cadr = $getSpec('CADR Rating') ?? $getSpec('Air Flow');
            $filter = $getSpec('Filter Grade');
            $noise = $getSpec('Operating Noise');
            $power = $getSpec('Power Consumption');

            $isFreshAir = stripos($product->name . ' ' . $catNames, 'fresh air') !== false
                || stripos($product->name . ' ' . $catNames, 'ventilation') !== false;
            $isAc = stripos($product->name . ' ' . $catNames, 'conditioning') !== false
                || stripos($product->name . ' ' . $catNames, 'cooling') !== false;

            $dimensions = ($product->length && $product->width && $product->height)
                ? "{$product->length} × {$product->width} × {$product->height}"
                : 'Compact Architectural Chassis';
            $weightStr = $product->weight ? "{$product->weight} kg" : null;
            $dimWeight = $weightStr ? "{$dimensions} ({$weightStr})" : $dimensions;

            $specs = [
                'Product Identity & Classification' => trim("{$brandName} • {$modelStr}" . ($catNames ? " ({$catNames})" : '')),
                'Application & Intended Use' => trim(implode(' • ', array_filter([
                    $building ? "Building: {$building}" : null,
                    $room ? "Area: {$room}" : null,
                    $coverage ? "Coverage: {$coverage} m²" : null,
                ]))) ?: ($catNames ?: 'Residential & Commercial IAQ'),
                'Technical Design & Technology' => $isFreshAir
                    ? 'Active Fresh Air Intake with Multi-Stage Filtration & Energy Recovery'
                    : ($isAc ? 'Integrated Climate Control + High-Efficiency Air Purification' : 'Multi-Stage HEPA + Activated Carbon Precision Air Purification'),
                'Airflow, Ventilation & Capacity' => trim(implode(' | ', array_filter([
                    $cadr ? "CADR: {$cadr}" : 'High-Efficiency Airflow',
                    $coverage ? "Area: {$coverage} m²" : null,
                    $occupancy ? "Capacity: {$occupancy} persons" : null,
                ]))),
                'Filtration & Particle Removal' => $filter ?: 'H13 / H14 True HEPA Multi-Stage Filtration (99.97%)',
                'Air Quality Treatment & Contaminant Control' => $problem
                    ? "Targets {$problem}, PM2.5, VOCs & Airborne Pathogens"
                    : 'PM2.5, VOCs, Odors, Allergens & Airborne Pathogens',
                'Heat Recovery & Thermal Performance' => $isFreshAir
                    ? 'High-Efficiency Enthalpy Heat & Energy Recovery Core'
                    : ($isAc ? 'Active Thermal Regulation & Dehumidification' : 'Ambient Thermal Neutral Operation'),
                'Sensors & Air Quality Monitoring' => 'Laser PM2.5, CO₂, TVOC, Temperature & Relative Humidity Sensors',
                'Controls, Modes & Automation' => 'Auto IAQ Mode, Whisper Sleep Mode, Multi-Speed & Programmable Timer',
                'Connectivity & Software' => 'Wi-Fi Smart App Control, Real-Time IAQ Telemetry & OTA Updates',
                'Display & User Interface' => 'High-Contrast Digital LED IAQ Ring & Filter Life Indicator',
                'Electrical, Power & Energy' => $power ?: 'Low-Energy Brushless DC Motor (110–240V / 50–60Hz)',
                'Acoustics & Operating Comfort' => $noise ?: 'Ultra-Quiet Acoustic Engineering (< 28 dB Sleep Mode)',
                'Dimensions, Weight & Construction' => $dimWeight,
                'Installation & Operating Conditions' => $isFreshAir
                    ? 'Wall-Mounted / Ducted Fresh Air Installation (0°C – 45°C)'
                    : 'Plug-and-Play Floor / Tabletop Placement (0°C – 40°C)',
                'Maintenance, Filters & Consumables' => 'Tool-Free Quick-Release Filter Access with Smart Replacement Alert',
                'Safety, Certifications & Compliance' => 'CE, RoHS, ISO 9001 & Verified IAQ Performance Tested',
                'Warranty & Technical Documentation' => '2-Year Official Manufacturer Warranty, Manual & CAD Spec Sheet',
                'Cooling, Heating & Water Connections' => $isAc
                    ? 'Integrated Refrigerant / Thermal Exchange Connections'
                    : 'Dry Electric Operation (No Water Piping Required)',
            ];

            $sortOrder = 0;
            foreach ($specs as $name => $details) {
                ProductAttribute::updateOrCreate(
                    [
                        'product_id'         => $product->id,
                        'attribute_group_id' => $compareGroup->id,
                        'name'               => $name,
                    ],
                    [
                        'details'    => $details,
                        'sort_order' => $sortOrder++,
                        'status'     => 1,
                        'createdBy'  => $adminId,
                        'updatedBy'  => $adminId,
                    ]
                );
                $totalUpserted++;
            }
        }

        Product::clearProductCache();
        $this->command?->info("CompareAttributeSeeder: populated {$totalUpserted} Compare attributes across {$products->count()} products!");
    }
}
