<?php

namespace Database\Seeders;

use App\Models\CarModel;
use App\Models\MasterUser;
use Illuminate\Database\Seeder;

class CarCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $creatorId = MasterUser::query()
            ->where('email', 'admin@wuling.local')
            ->value('userID');

        foreach ($this->catalogData() as $item) {
            $carModel = CarModel::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'tagline' => $item['tagline'],
                    'description' => $item['description'],
                    'starting_price' => $item['starting_price'],
                    'is_published' => true,
                    'created_by' => $creatorId,
                    'updated_by' => $creatorId,
                ],
            );

            if ($carModel->variants()->doesntExist()) {
                foreach ($item['variants'] as $index => $variant) {
                    $carModel->variants()->create([
                        ...$variant,
                        'is_active' => true,
                        'sort_order' => $index,
                    ]);
                }
            }

            if ($carModel->specifications()->doesntExist()) {
                foreach ($item['specifications'] as $index => $specification) {
                    $carModel->specifications()->create([
                        ...$specification,
                        'sort_order' => $index,
                    ]);
                }
            }

            if ($carModel->colors()->doesntExist()) {
                foreach ($item['colors'] as $index => $color) {
                    $carModel->colors()->create([
                        ...$color,
                        'sort_order' => $index,
                    ]);
                }
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function catalogData(): array
    {
        return [
            [
                'name' => 'Wuling Air ev',
                'slug' => 'wuling-air-ev',
                'category' => 'EV',
                'tagline' => 'Drive For A Green Life',
                'description' => 'Kendaraan listrik perkotaan yang ringkas, lincah bermanuver, mudah diparkir, dan hemat biaya operasional harian.',
                'starting_price' => 190000000,
                'variants' => [
                    [
                        'name' => 'Lite 200 km',
                        'price_otr' => 190000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '17.3 kWh LFP',
                        'power_output' => '30 kW / 110 Nm',
                        'range_or_efficiency' => '200 km',
                        'seat_capacity' => 4,
                    ],
                    [
                        'name' => 'Standard Range',
                        'price_otr' => 224000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '17.3 kWh LFP',
                        'power_output' => '30 kW / 110 Nm',
                        'range_or_efficiency' => '200 km',
                        'seat_capacity' => 4,
                    ],
                    [
                        'name' => 'Long Range',
                        'price_otr' => 275000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '26.7 kWh LFP',
                        'power_output' => '30 kW / 110 Nm',
                        'range_or_efficiency' => '300 km',
                        'seat_capacity' => 4,
                    ],
                ],
                'specifications' => [
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Tipe Baterai', 'spec_value' => 'Lithium Ferro-Phosphate (IP67)'],
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Pengisian Daya', 'spec_value' => 'AC Charging 2.0 kW / 6.6 kW'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'P x L x T', 'spec_value' => '2.974 x 1.505 x 1.631 mm'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'Wheelbase', 'spec_value' => '2.010 mm'],
                    ['group_name' => 'Keselamatan', 'spec_label' => 'Sistem Pengereman', 'spec_value' => 'ABS + EBD, Dual Airbag, Rear Camera'],
                    ['group_name' => 'Interior & Hiburan', 'spec_label' => 'Layar Infotainment', 'spec_value' => 'Dual 10.25" Integrated Screen + WIND'],
                ],
                'colors' => [
                    ['color_name' => 'Pristine White', 'hex_code' => '#F8FAFC'],
                    ['color_name' => 'Avocado Green', 'hex_code' => '#97B392'],
                    ['color_name' => 'Lemon Yellow', 'hex_code' => '#F4D35E'],
                    ['color_name' => 'Peach Pink', 'hex_code' => '#E8B4BC'],
                    ['color_name' => 'Galaxy Blue', 'hex_code' => '#4A6FA5'],
                ],
            ],
            [
                'name' => 'Wuling BinguoEV',
                'slug' => 'wuling-binguo-ev',
                'category' => 'EV',
                'tagline' => 'Be The Icon',
                'description' => 'Hatchback listrik bergaya ikonik klasik-modern dengan kabin lapang, bagasi luas, dan dukungan pengisian cepat DC.',
                'starting_price' => 317000000,
                'variants' => [
                    [
                        'name' => 'Long Range AC',
                        'price_otr' => 317000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '31.9 kWh LFP',
                        'power_output' => '50 kW / 150 Nm',
                        'range_or_efficiency' => '333 km',
                        'seat_capacity' => 5,
                    ],
                    [
                        'name' => 'Long Range AC/DC',
                        'price_otr' => 326000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '31.9 kWh LFP',
                        'power_output' => '50 kW / 150 Nm',
                        'range_or_efficiency' => '333 km',
                        'seat_capacity' => 5,
                    ],
                    [
                        'name' => 'Premium Range AC/DC',
                        'price_otr' => 372000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '37.9 kWh LFP',
                        'power_output' => '50 kW / 125 Nm',
                        'range_or_efficiency' => '410 km',
                        'seat_capacity' => 5,
                    ],
                ],
                'specifications' => [
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Fast Charging DC', 'spec_value' => '30% ke 80% dalam ~35 menit'],
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Mode Berkendara', 'spec_value' => 'Eco+, Eco, Normal, Sport'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'P x L x T', 'spec_value' => '3.950 x 1.708 x 1.580 mm'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'Kapasitas Bagasi Maksimal', 'spec_value' => '790 Liter'],
                    ['group_name' => 'Keselamatan', 'spec_label' => 'Fitur Keselamatan', 'spec_value' => 'ESC, EPB + AVH, Cruise Control, TPMS'],
                    ['group_name' => 'Interior & Hiburan', 'spec_label' => 'Kabin', 'spec_value' => 'Perforated Synthetic Leather & 10.25" Dual Screen'],
                ],
                'colors' => [
                    ['color_name' => 'Milk Tea', 'hex_code' => '#D8C3A5'],
                    ['color_name' => 'Mousse Green', 'hex_code' => '#8FA893'],
                    ['color_name' => 'Galaxy Blue', 'hex_code' => '#3B5998'],
                ],
            ],
            [
                'name' => 'Wuling Cloud EV',
                'slug' => 'wuling-cloud-ev',
                'category' => 'EV',
                'tagline' => 'Driving The Future of Comfort',
                'description' => 'Medium hatchback listrik dengan kenyamanan Sofa Mode, layar kendali 15.6 inci, dan jarak tempuh hingga 460 km.',
                'starting_price' => 398000000,
                'variants' => [
                    [
                        'name' => 'Pro 460 km',
                        'price_otr' => 398000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '50.6 kWh LFP',
                        'power_output' => '100 kW / 200 Nm',
                        'range_or_efficiency' => '460 km',
                        'seat_capacity' => 5,
                    ],
                ],
                'specifications' => [
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Baterai', 'spec_value' => 'MAGIC Battery 50.6 kWh (LFP)'],
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Motor Listrik', 'spec_value' => 'Permanent Magnet Synchronous 100 kW'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'P x L x T', 'spec_value' => '4.295 x 1.850 x 1.652 mm'],
                    ['group_name' => 'Keselamatan', 'spec_label' => 'ADAS & Kamera', 'spec_value' => 'Wuling ADAS + 360 Camera + 4 Airbags'],
                    ['group_name' => 'Interior & Hiburan', 'spec_label' => 'Kenyamanan Kursi', 'spec_value' => 'Italian Bubble Sofa Style + 15.6" Control Screen'],
                ],
                'colors' => [
                    ['color_name' => 'Cloud White', 'hex_code' => '#F1F5F9'],
                    ['color_name' => 'Aurora Silver', 'hex_code' => '#94A3B8'],
                    ['color_name' => 'Starry Black', 'hex_code' => '#1E293B'],
                    ['color_name' => 'Tungsten Grey', 'hex_code' => '#475569'],
                ],
            ],
            [
                'name' => 'Wuling Almaz RS Pro Hybrid',
                'slug' => 'wuling-almaz-rs-pro-hybrid',
                'category' => 'Hybrid',
                'tagline' => 'Drive Unlimited Way',
                'description' => 'SUV flagship berteknologi Dedicated Hybrid Transmission (DHT) yang memadukan efisiensi tinggi, tenaga responsif, dan fitur ADAS lengkap.',
                'starting_price' => 442000000,
                'variants' => [
                    [
                        'name' => 'RS Pro Hybrid',
                        'price_otr' => 442000000,
                        'transmission' => 'Dedicated Hybrid Transmission (DHT)',
                        'powertrain_detail' => '2.0L Atkinson + Motor Listrik',
                        'power_output' => '174 HP / 320 Nm',
                        'range_or_efficiency' => '19 km/L (Kombinasi)',
                        'seat_capacity' => 7,
                    ],
                    [
                        'name' => 'RS Pro Turbo',
                        'price_otr' => 402000000,
                        'transmission' => 'CVT',
                        'powertrain_detail' => '1.5L Turbocharged',
                        'power_output' => '140 HP / 250 Nm',
                        'range_or_efficiency' => '12.5 km/L',
                        'seat_capacity' => 7,
                    ],
                ],
                'specifications' => [
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Mesin & Motor', 'spec_value' => '2.0L 4-Silinder + Permanent Magnet Motor'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'P x L x T', 'spec_value' => '4.670 x 1.835 x 1.760 mm'],
                    ['group_name' => 'Keselamatan', 'spec_label' => 'Bantuan Berkendara', 'spec_value' => 'ADAS, Adaptive Cruise Control, Lane Keeping Assist'],
                    ['group_name' => 'Interior & Hiburan', 'spec_label' => 'Fitur Kabin', 'spec_value' => 'Panoramic Sunroof, 10.4" Head Unit, WIND & IoV'],
                ],
                'colors' => [
                    ['color_name' => 'Pristine White', 'hex_code' => '#F8FAFC'],
                    ['color_name' => 'Aurora Silver', 'hex_code' => '#CBD5E1'],
                    ['color_name' => 'Carnelian Red', 'hex_code' => '#B91C1C'],
                    ['color_name' => 'Starry Black', 'hex_code' => '#111827'],
                ],
            ],
            [
                'name' => 'Wuling Alvez',
                'slug' => 'wuling-alvez',
                'category' => 'SUV',
                'tagline' => 'Style & Innovation in One SUV',
                'description' => 'Compact SUV bergaya dinamis dengan fitur keselamatan aktif ADAS, electric sunroof, dan kenyamanan kabin modern untuk mobilitas urban.',
                'starting_price' => 214000000,
                'variants' => [
                    [
                        'name' => 'SE 1.5 MT',
                        'price_otr' => 214000000,
                        'transmission' => '6-Speed Manual',
                        'powertrain_detail' => '1.5L Naturally Aspirated',
                        'power_output' => '105 HP / 143 Nm',
                        'range_or_efficiency' => '14 km/L',
                        'seat_capacity' => 5,
                    ],
                    [
                        'name' => 'CE 1.5 CVT',
                        'price_otr' => 260000000,
                        'transmission' => 'CVT',
                        'powertrain_detail' => '1.5L Naturally Aspirated',
                        'power_output' => '105 HP / 143 Nm',
                        'range_or_efficiency' => '14.5 km/L',
                        'seat_capacity' => 5,
                    ],
                    [
                        'name' => 'EX 1.5 CVT',
                        'price_otr' => 300000000,
                        'transmission' => 'CVT',
                        'powertrain_detail' => '1.5L Naturally Aspirated',
                        'power_output' => '105 HP / 143 Nm',
                        'range_or_efficiency' => '14.5 km/L',
                        'seat_capacity' => 5,
                    ],
                ],
                'specifications' => [
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Mesin', 'spec_value' => '1.485 cc 4-Silinder DOHC DVVT'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'P x L x T', 'spec_value' => '4.350 x 1.750 x 1.610 mm'],
                    ['group_name' => 'Keselamatan', 'spec_label' => 'Keamanan', 'spec_value' => 'ADAS (Varian EX), ESC, Hill Hold Control'],
                    ['group_name' => 'Interior & Hiburan', 'spec_label' => 'Infotainment', 'spec_value' => '10.25" Head Unit + Electric Sunroof (EX)'],
                ],
                'colors' => [
                    ['color_name' => 'Tungsten Steel Grey', 'hex_code' => '#4B5563'],
                    ['color_name' => 'Pristine White', 'hex_code' => '#F8FAFC'],
                    ['color_name' => 'Carnelian Red', 'hex_code' => '#DC2626'],
                    ['color_name' => 'Starry Black', 'hex_code' => '#0F172A'],
                ],
            ],
            [
                'name' => 'Wuling Confero S',
                'slug' => 'wuling-confero-s',
                'category' => 'MPV',
                'tagline' => 'The Real Spacious Family MPV',
                'description' => 'MPV keluarga berpenggerak roda belakang yang tangguh, kabin ekstra lega hingga baris ketiga, dan biaya perawatan terjangkau.',
                'starting_price' => 207700000,
                'variants' => [
                    [
                        'name' => 'Type C Lux',
                        'price_otr' => 207700000,
                        'transmission' => '5-Speed Manual',
                        'powertrain_detail' => '1.5L P-TEC DVVT',
                        'power_output' => '98 HP / 135 Nm',
                        'range_or_efficiency' => '13 km/L',
                        'seat_capacity' => 8,
                    ],
                    [
                        'name' => 'Type L Lux+',
                        'price_otr' => 222850000,
                        'transmission' => '5-Speed Manual',
                        'powertrain_detail' => '1.5L P-TEC DVVT',
                        'power_output' => '98 HP / 135 Nm',
                        'range_or_efficiency' => '13 km/L',
                        'seat_capacity' => 7,
                    ],
                    [
                        'name' => 'Type L ACT Lux+',
                        'price_otr' => 232300000,
                        'transmission' => '6-Speed e-Clutch',
                        'powertrain_detail' => '1.5L P-TEC DVVT',
                        'power_output' => '98 HP / 135 Nm',
                        'range_or_efficiency' => '13.5 km/L',
                        'seat_capacity' => 7,
                    ],
                ],
                'specifications' => [
                    ['group_name' => 'Performa & Baterai/Mesin', 'spec_label' => 'Penggerak', 'spec_value' => 'Rear Wheel Drive (RWD)'],
                    ['group_name' => 'Dimensi', 'spec_label' => 'P x L x T', 'spec_value' => '4.530 x 1.691 x 1.730 mm'],
                    ['group_name' => 'Keselamatan', 'spec_label' => 'Pengereman & Sensor', 'spec_value' => 'ABS + EBD, TPMS, Front & Rear Parking Sensor'],
                    ['group_name' => 'Interior & Hiburan', 'spec_label' => 'Konfigurasi Kursi', 'spec_value' => 'Captain Seat Option + 8" Touchscreen'],
                ],
                'colors' => [
                    ['color_name' => 'Pristine White', 'hex_code' => '#F8FAFC'],
                    ['color_name' => 'Aurora Silver', 'hex_code' => '#CBD5E1'],
                    ['color_name' => 'Dazzling Silver', 'hex_code' => '#94A3B8'],
                    ['color_name' => 'Starry Black', 'hex_code' => '#1E293B'],
                ],
            ],
        ];
    }
}
