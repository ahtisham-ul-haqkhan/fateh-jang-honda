<?php

namespace Database\Seeders;

use App\Models\BikeModel;
use App\Models\SparePart;
use Illuminate\Database\Seeder;

class SparePartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = BikeModel::query()->pluck('id', 'slug');

        $partsBySlug = [
            'honda-cd-70' => [
                ['name' => 'Brake Shoe Set (Front / Rear)', 'part_number' => '06430-GBJ-J11', 'category' => 'Brakes', 'unit_price' => 620],
                ['name' => 'Air Cleaner Filter Element', 'part_number' => '17211-GBG-900', 'category' => 'Consumables', 'unit_price' => 160],
                ['name' => 'Spark Plug (Standard)', 'part_number' => '98056-56718', 'category' => 'Electrical', 'unit_price' => 350],
                ['name' => 'Chain Sprocket Kit', 'part_number' => '06401-GBG-900', 'category' => 'Transmission', 'unit_price' => 1990],
                ['name' => 'Clutch Plate Set', 'part_number' => '22201-GBG-900', 'category' => 'Transmission', 'unit_price' => 1350],
                ['name' => 'Headlight Assembly Complete', 'part_number' => '33100-GBG-900', 'category' => 'Electrical', 'unit_price' => 1250],
                ['name' => 'Clutch Cable', 'part_number' => '22870-GBG-900', 'category' => 'Cables', 'unit_price' => 280],
                ['name' => 'Throttle / Accelerator Cable', 'part_number' => '17910-GBG-900', 'category' => 'Cables', 'unit_price' => 260],
                ['name' => 'Speedometer Cable', 'part_number' => '44830-GBG-900', 'category' => 'Cables', 'unit_price' => 290],
                ['name' => 'Pro Honda Engine Oil (700ml)', 'part_number' => '08232-99971', 'category' => 'Consumables', 'unit_price' => 950],
            ],
            'honda-cd-70-dream' => [
                ['name' => 'Brake Shoe Set (Front / Rear)', 'part_number' => '06430-GBJ-J12', 'category' => 'Brakes', 'unit_price' => 640],
                ['name' => 'Air Cleaner Element (Dream)', 'part_number' => '17211-KYY-900', 'category' => 'Consumables', 'unit_price' => 220],
                ['name' => 'Chain Sprocket Kit (Dream)', 'part_number' => '06401-KYY-900', 'category' => 'Transmission', 'unit_price' => 2100],
                ['name' => 'Headlight Visor & Casing', 'part_number' => '61300-KYY-900', 'category' => 'Body & Frame', 'unit_price' => 1650],
            ],
            'honda-pridor' => [
                ['name' => 'Chain Sprocket Kit (Pridor)', 'part_number' => '06401-KWW-900', 'category' => 'Transmission', 'unit_price' => 2550],
                ['name' => 'Air Cleaner Element (Pridor)', 'part_number' => '17211-KWW-900', 'category' => 'Consumables', 'unit_price' => 300],
                ['name' => 'Brake Shoe Set (Pridor)', 'part_number' => '06430-KWW-900', 'category' => 'Brakes', 'unit_price' => 780],
                ['name' => 'Clutch Plate Set (Pridor)', 'part_number' => '22201-KWW-900', 'category' => 'Transmission', 'unit_price' => 1650],
                ['name' => 'Headlight Unit (Pridor)', 'part_number' => '33100-KWW-900', 'category' => 'Electrical', 'unit_price' => 1850],
            ],
            'honda-cg-125' => [
                ['name' => 'Brake Shoe Front (CG 125)', 'part_number' => '06430-KYH-900', 'category' => 'Brakes', 'unit_price' => 750],
                ['name' => 'Brake Shoe Rear / Brake Bati', 'part_number' => '33701-KCS-02K', 'category' => 'Brakes', 'unit_price' => 620],
                ['name' => 'Connecting Rod Kit (Con Rod)', 'part_number' => '1320A-KYH-910', 'category' => 'Engine', 'unit_price' => 2850],
                ['name' => 'Cam Grari / Timing Sprocket', 'part_number' => '1410A-KYH-9002', 'category' => 'Engine', 'unit_price' => 1150],
                ['name' => 'Clutch Housing & Waram', 'part_number' => '22810-365-00K', 'category' => 'Transmission', 'unit_price' => 3200],
                ['name' => 'Chain Sprocket Kit (CG 125)', 'part_number' => '06401-KYH-900', 'category' => 'Transmission', 'unit_price' => 3100],
                ['name' => 'Air Cleaner Filter Element (CG 125)', 'part_number' => '17211-KYH-900', 'category' => 'Consumables', 'unit_price' => 300],
                ['name' => 'Spark Plug (CG 125)', 'part_number' => '98069-58711', 'category' => 'Electrical', 'unit_price' => 380],
                ['name' => 'Pro Honda Engine Oil (1 Litre)', 'part_number' => '08232-99911', 'category' => 'Consumables', 'unit_price' => 1350],
            ],
            'honda-cg-125s' => [
                ['name' => 'Clutch Cable (CG 125S / Deluxe)', 'part_number' => '22870-KTA-90K0', 'category' => 'Cables', 'unit_price' => 450],
                ['name' => 'Speedometer Cable (CG 125S)', 'part_number' => '44830-KTA-91K0', 'category' => 'Cables', 'unit_price' => 480],
                ['name' => 'Self Starter Motor Assembly', 'part_number' => '31200-KTA-900', 'category' => 'Electrical', 'unit_price' => 6800],
            ],
            'honda-cg-125s-gold' => [
                ['name' => 'Gold Edition Side Cover Set', 'part_number' => '83500-KTA-G00', 'category' => 'Body & Frame', 'unit_price' => 3400],
                ['name' => 'Gold Edition Fuel Tank Cap', 'part_number' => '17620-KTA-G00', 'category' => 'Body & Frame', 'unit_price' => 1450],
            ],
            'honda-cb-125f' => [
                ['name' => 'Front Disc Brake Pad Set (CB 125F)', 'part_number' => '06455-KPN-900', 'category' => 'Brakes', 'unit_price' => 1650],
                ['name' => 'Air Filter Element (CB 125F)', 'part_number' => '17211-KPN-900', 'category' => 'Consumables', 'unit_price' => 650],
                ['name' => 'Chain Sprocket Kit (CB 125F)', 'part_number' => '06401-KPN-900', 'category' => 'Transmission', 'unit_price' => 4200],
            ],
            'honda-cb-150f' => [
                ['name' => 'Front Disc Brake Pad Set (CB 150F)', 'part_number' => '06455-K44-900', 'category' => 'Brakes', 'unit_price' => 2100],
                ['name' => 'Rear Brake Shoe Set (CB 150F)', 'part_number' => '06430-K44-900', 'category' => 'Brakes', 'unit_price' => 1100],
                ['name' => 'Air Filter Element (CB 150F)', 'part_number' => '17211-K44-900', 'category' => 'Consumables', 'unit_price' => 750],
                ['name' => 'O-Ring Chain Sprocket Kit (CB 150F)', 'part_number' => '06401-K44-900', 'category' => 'Transmission', 'unit_price' => 5400],
                ['name' => 'Clutch Plate Set (CB 150F)', 'part_number' => '22201-K44-900', 'category' => 'Transmission', 'unit_price' => 3900],
                ['name' => 'Throttle Cable (CB 150F)', 'part_number' => '17910-K44-900', 'category' => 'Cables', 'unit_price' => 920],
            ],
        ];

        foreach ($partsBySlug as $slug => $parts) {
            $bikeModelId = $models[$slug] ?? null;
            if (! $bikeModelId) {
                continue;
            }

            foreach ($parts as $part) {
                SparePart::withTrashed()->updateOrCreate(
                    ['part_number' => $part['part_number']],
                    [
                        'bike_model_id' => $bikeModelId,
                        'name' => $part['name'],
                        'category' => $part['category'],
                        'unit_price' => $part['unit_price'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
