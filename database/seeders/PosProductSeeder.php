<?php

namespace Database\Seeders;

use App\Models\Pos\Category;
use App\Models\Pos\Product;
use Illuminate\Database\Seeder;

class PosProductSeeder extends Seeder
{
    /**
     * Seed POS categories and products based on real product list.
     *
     * Categories: Buah Segar, Buah Lokal, Pangan Lain, Sayuran, Minuman
     * Products : 36 items with sell_price and unit
     */
    public function run(): void
    {
        $now = now()->format('Y-m-d H:i:s');

        // ─── Categories ────────────────────────────────────────
        $categories = [
            'Buah Segar',
            'Buah Lokal',
            'Pangan Lain',
            'Sayuran',
            'Minuman',
        ];

        $catMap = [];
        foreach ($categories as $catName) {
            $cat = Category::updateOrCreate(
                ['name' => $catName],
                ['is_active' => true]
            );
            $catMap[$catName] = $cat->id;
        }

        // ─── Products ──────────────────────────────────────────
        // Format: [category, name, sell_price, unit]
        $products = [
            ['Buah Segar',  'Anggur Merah Curah',             210000, '6 kg'],
            ['Buah Segar',  'Anggur Merah Sekat',             225000, '6 kg'],
            ['Buah Lokal',  'Apel Fuji (±88-100 pcs)',        490000, '20 kg/dus'],
            ['Buah Lokal',  'Apel Fuji (±125 pcs)',           500000, '20 kg/dus'],
            ['Buah Lokal',  'Apel Fuji (±138 pcs)',           520000, '20 kg/dus'],
            ['Buah Lokal',  'Apel Fuji (±163 pcs)',           520000, '20 kg/dus'],
            ['Buah Lokal',  'Apel Fuji (±175 pcs)',           520000, '20 kg/dus'],
            ['Buah Lokal',  'Apel Fuji (±198 pcs)',           520000, '20 kg/dus'],
            ['Buah Lokal',  'Apel Malang',                     22000, '1 kg'],
            ['Buah Lokal',  'Belimbing',                        9000, '1 kg'],
            ['Buah Lokal',  'Buah Naga Merah (isi 3)',         10000, '1 kg'],
            ['Buah Lokal',  'Jeruk Medan (isi ±13-15)',        17000, '1 kg'],
            ['Buah Lokal',  'Jeruk Medan (isi ±18-20)',        15000, '1 kg'],
            ['Buah Lokal',  'Jeruk Santang M',                200000, '6 kg'],
            ['Buah Lokal',  'Jeruk Santang L (±25-30)',       190000, '6 kg'],
            ['Buah Segar',  'Lengkeng Biru',                  360000, '10 kg'],
            ['Buah Segar',  'Lengkeng Gold',                  380000, '10 kg'],
            ['Buah Segar',  'Lengkeng Hijau',                 340000, '10 kg'],
            ['Buah Segar',  'Lengkeng Merah',                 370000, '10 kg'],
            ['Buah Lokal',  'Mangga Aromanis (4 buah)',        18000, '1 kg'],
            ['Buah Lokal',  'Pepaya',                          11000, '1 kg'],
            ['Buah Lokal',  'Pir Yali 96/80',                320000, '17 kg/dus'],
            ['Buah Lokal',  'Pisang Ambon Lumut',               7500, '1 kg'],
            ['Buah Lokal',  'Pisang Ambon Putih',               9000, '1 kg'],
            ['Buah Lokal',  'Salak Istimewa (isi 12)',          9000, '1 kg'],
            ['Buah Lokal',  'Salak Lokal (isi 16)',             7500, '1 kg'],
            ['Buah Lokal',  'Sunkist Valencia',               420000, '14 kg'],
            ['Buah Lokal',  'Sunkist Nevel 64/72',            360000, '14 kg'],
            ['Buah Lokal',  'Semangka Super (3-4kg)',            9000, '1 kg'],
            ['Pangan Lain', 'Kelapa Parut Merah',              26000, '1 kg'],
            ['Pangan Lain', 'Kerupuk Finna (Udang/Bawang)',   103000, '1 dus (120 bks)'],
            ['Pangan Lain', 'Kurma Golden Valley',            280000, '10 kg'],
            ['Pangan Lain', 'Roti Burger',                      1300, '1 pcs'],
            ['Pangan Lain', 'Roti Hotdog',                      1300, '1 pcs'],
            ['Sayuran',     'Saladah Bokor',                   25000, '1 kg'],
            ['Minuman',     'Yakult',                           1900, '1 pcs'],
        ];

        foreach ($products as $idx => $item) {
            [$catName, $name, $sellPrice, $unit] = $item;

            // SKU: PRD-XXXX (sequential, zero-padded)
            $sku = 'PRD-' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT);

            Product::updateOrCreate(
                ['name' => $name],
                [
                    'sku'          => $sku,
                    'category_id'  => $catMap[$catName],
                    'unit'         => $unit,
                    'sell_price'   => $sellPrice,
                    'cost_price'   => null,
                    'stock_on_hand'=> 0,
                    'is_active'    => true,
                ]
            );
        }

        $this->command->info('Seeded ' . count($categories) . ' categories and ' . count($products) . ' products.');
    }
}
