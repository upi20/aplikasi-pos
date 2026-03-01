<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PosMasterDataSeeder extends Seeder
{
    /**
     * Seed realistic POS master data untuk toko bahan makanan bergizi.
     * Kategori: buah-buahan, sayuran, protein hewani, protein nabati,
     * bahan pokok, bumbu & rempah, susu & olahan, minyak & lemak.
     */
    public function run()
    {
        $now = now()->format('Y-m-d H:i:s');

        // =====================================================================
        // CATEGORIES
        // =====================================================================
        $categories = [
            ['id' => 1,  'name' => 'Buah-buahan',       'is_active' => 1],
            ['id' => 2,  'name' => 'Sayuran',            'is_active' => 1],
            ['id' => 3,  'name' => 'Protein Hewani',     'is_active' => 1],
            ['id' => 4,  'name' => 'Protein Nabati',     'is_active' => 1],
            ['id' => 5,  'name' => 'Bahan Pokok',        'is_active' => 1],
            ['id' => 6,  'name' => 'Bumbu & Rempah',     'is_active' => 1],
            ['id' => 7,  'name' => 'Susu & Olahan',      'is_active' => 1],
            ['id' => 8,  'name' => 'Minyak & Lemak',     'is_active' => 1],
            ['id' => 9,  'name' => 'Minuman Sehat',      'is_active' => 1],
            ['id' => 10, 'name' => 'Frozen (Non-aktif)',  'is_active' => 0],
        ];

        foreach ($categories as $cat) {
            DB::table('pos_categories')->updateOrInsert(
                ['id' => $cat['id']],
                array_merge($cat, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // =====================================================================
        // PRODUCTS — Toko Bahan Makanan Bergizi
        // =====================================================================
        $products = [
            // ── Buah-buahan (cat 1) ──
            ['id' => 1,  'sku' => 'BUH-001', 'name' => 'Pisang Cavendish 1kg',       'category_id' => 1, 'unit' => 'kg',    'sell_price' => 18000, 'cost_price' => 14000, 'stock_on_hand' => 50,  'is_active' => 1, 'description' => 'Pisang cavendish segar, kaya kalium'],
            ['id' => 2,  'sku' => 'BUH-002', 'name' => 'Jeruk Medan 1kg',            'category_id' => 1, 'unit' => 'kg',    'sell_price' => 22000, 'cost_price' => 17000, 'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Jeruk manis segar, sumber vitamin C'],
            ['id' => 3,  'sku' => 'BUH-003', 'name' => 'Apel Malang 1kg',            'category_id' => 1, 'unit' => 'kg',    'sell_price' => 28000, 'cost_price' => 22000, 'stock_on_hand' => 30,  'is_active' => 1, 'description' => 'Apel merah lokal, manis segar'],
            ['id' => 4,  'sku' => 'BUH-004', 'name' => 'Pepaya California 1kg',      'category_id' => 1, 'unit' => 'kg',    'sell_price' => 12000, 'cost_price' => 8000,  'stock_on_hand' => 35,  'is_active' => 1, 'description' => 'Pepaya matang, kaya vitamin A & serat'],
            ['id' => 5,  'sku' => 'BUH-005', 'name' => 'Mangga Harum Manis 1kg',     'category_id' => 1, 'unit' => 'kg',    'sell_price' => 25000, 'cost_price' => 19000, 'stock_on_hand' => 25,  'is_active' => 1, 'description' => 'Mangga harum manis matang pohon'],
            ['id' => 6,  'sku' => 'BUH-006', 'name' => 'Semangka Merah 1kg',         'category_id' => 1, 'unit' => 'kg',    'sell_price' => 8000,  'cost_price' => 5000,  'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Semangka merah tanpa biji'],

            // ── Sayuran (cat 2) ──
            ['id' => 7,  'sku' => 'SYR-001', 'name' => 'Bayam Segar 1 ikat',         'category_id' => 2, 'unit' => 'ikat',  'sell_price' => 5000,  'cost_price' => 3000,  'stock_on_hand' => 80,  'is_active' => 1, 'description' => 'Bayam hijau segar, tinggi zat besi'],
            ['id' => 8,  'sku' => 'SYR-002', 'name' => 'Kangkung 1 ikat',            'category_id' => 2, 'unit' => 'ikat',  'sell_price' => 4000,  'cost_price' => 2500,  'stock_on_hand' => 80,  'is_active' => 1, 'description' => 'Kangkung segar petani lokal'],
            ['id' => 9,  'sku' => 'SYR-003', 'name' => 'Wortel 1kg',                 'category_id' => 2, 'unit' => 'kg',    'sell_price' => 14000, 'cost_price' => 10000, 'stock_on_hand' => 45,  'is_active' => 1, 'description' => 'Wortel segar, kaya beta-karoten'],
            ['id' => 10, 'sku' => 'SYR-004', 'name' => 'Brokoli 500g',               'category_id' => 2, 'unit' => 'pcs',   'sell_price' => 16000, 'cost_price' => 12000, 'stock_on_hand' => 30,  'is_active' => 1, 'description' => 'Brokoli hijau segar'],
            ['id' => 11, 'sku' => 'SYR-005', 'name' => 'Tomat Merah 1kg',            'category_id' => 2, 'unit' => 'kg',    'sell_price' => 12000, 'cost_price' => 8000,  'stock_on_hand' => 50,  'is_active' => 1, 'description' => 'Tomat merah matang, sumber likopen'],
            ['id' => 12, 'sku' => 'SYR-006', 'name' => 'Kentang 1kg',                'category_id' => 2, 'unit' => 'kg',    'sell_price' => 16000, 'cost_price' => 12000, 'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Kentang segar sumber karbohidrat'],
            ['id' => 13, 'sku' => 'SYR-007', 'name' => 'Sawi Hijau 1 ikat',          'category_id' => 2, 'unit' => 'ikat',  'sell_price' => 5000,  'cost_price' => 3000,  'stock_on_hand' => 60,  'is_active' => 1, 'description' => 'Sawi hijau segar untuk tumis/sup'],
            ['id' => 14, 'sku' => 'SYR-008', 'name' => 'Cabai Merah Keriting 250g',  'category_id' => 2, 'unit' => 'pcs',   'sell_price' => 15000, 'cost_price' => 11000, 'stock_on_hand' => 50,  'is_active' => 1, 'description' => 'Cabai merah keriting segar'],

            // ── Protein Hewani (cat 3) ──
            ['id' => 15, 'sku' => 'PTH-001', 'name' => 'Daging Ayam 1kg',            'category_id' => 3, 'unit' => 'kg',    'sell_price' => 38000, 'cost_price' => 32000, 'stock_on_hand' => 30,  'is_active' => 1, 'description' => 'Daging ayam broiler segar'],
            ['id' => 16, 'sku' => 'PTH-002', 'name' => 'Telur Ayam 1kg',             'category_id' => 3, 'unit' => 'kg',    'sell_price' => 28000, 'cost_price' => 24000, 'stock_on_hand' => 60,  'is_active' => 1, 'description' => 'Telur ayam negeri segar, protein tinggi'],
            ['id' => 17, 'sku' => 'PTH-003', 'name' => 'Ikan Lele 1kg',              'category_id' => 3, 'unit' => 'kg',    'sell_price' => 30000, 'cost_price' => 24000, 'stock_on_hand' => 25,  'is_active' => 1, 'description' => 'Ikan lele segar budidaya lokal'],
            ['id' => 18, 'sku' => 'PTH-004', 'name' => 'Ikan Tongkol 1kg',           'category_id' => 3, 'unit' => 'kg',    'sell_price' => 35000, 'cost_price' => 28000, 'stock_on_hand' => 20,  'is_active' => 1, 'description' => 'Ikan tongkol segar, kaya omega-3'],
            ['id' => 19, 'sku' => 'PTH-005', 'name' => 'Daging Sapi Has Dalam 1kg',  'category_id' => 3, 'unit' => 'kg',    'sell_price' => 135000,'cost_price' => 115000,'stock_on_hand' => 10,  'is_active' => 1, 'description' => 'Daging sapi segar pilihan'],
            ['id' => 20, 'sku' => 'PTH-006', 'name' => 'Udang Segar 500g',           'category_id' => 3, 'unit' => 'pcs',   'sell_price' => 45000, 'cost_price' => 36000, 'stock_on_hand' => 15,  'is_active' => 1, 'description' => 'Udang vaname segar'],

            // ── Protein Nabati (cat 4) ──
            ['id' => 21, 'sku' => 'PTN-001', 'name' => 'Tahu Putih (10 pcs)',        'category_id' => 4, 'unit' => 'pcs',   'sell_price' => 10000, 'cost_price' => 7000,  'stock_on_hand' => 50,  'is_active' => 1, 'description' => 'Tahu putih segar, sumber protein nabati'],
            ['id' => 22, 'sku' => 'PTN-002', 'name' => 'Tempe 1 papan',              'category_id' => 4, 'unit' => 'pcs',   'sell_price' => 8000,  'cost_price' => 5500,  'stock_on_hand' => 60,  'is_active' => 1, 'description' => 'Tempe kedelai segar, fermentasi alami'],
            ['id' => 23, 'sku' => 'PTN-003', 'name' => 'Kacang Hijau 500g',          'category_id' => 4, 'unit' => 'pcs',   'sell_price' => 15000, 'cost_price' => 11000, 'stock_on_hand' => 35,  'is_active' => 1, 'description' => 'Kacang hijau pilihan untuk bubur'],
            ['id' => 24, 'sku' => 'PTN-004', 'name' => 'Kacang Kedelai 500g',        'category_id' => 4, 'unit' => 'pcs',   'sell_price' => 14000, 'cost_price' => 10000, 'stock_on_hand' => 30,  'is_active' => 1, 'description' => 'Kacang kedelai kering untuk susu/tempe'],
            ['id' => 25, 'sku' => 'PTN-005', 'name' => 'Kacang Merah 500g',          'category_id' => 4, 'unit' => 'pcs',   'sell_price' => 16000, 'cost_price' => 12000, 'stock_on_hand' => 25,  'is_active' => 1, 'description' => 'Kacang merah kering untuk sup/sayur'],

            // ── Bahan Pokok (cat 5) ──
            ['id' => 26, 'sku' => 'BPK-001', 'name' => 'Beras Premium 5kg',          'category_id' => 5, 'unit' => 'karung','sell_price' => 72000, 'cost_price' => 62000, 'stock_on_hand' => 25,  'is_active' => 1, 'description' => 'Beras putih premium kualitas terbaik'],
            ['id' => 27, 'sku' => 'BPK-002', 'name' => 'Beras Merah 1kg',            'category_id' => 5, 'unit' => 'kg',    'sell_price' => 22000, 'cost_price' => 17000, 'stock_on_hand' => 20,  'is_active' => 1, 'description' => 'Beras merah organik, tinggi serat'],
            ['id' => 28, 'sku' => 'BPK-003', 'name' => 'Gula Pasir 1kg',             'category_id' => 5, 'unit' => 'kg',    'sell_price' => 16500, 'cost_price' => 14000, 'stock_on_hand' => 30,  'is_active' => 1, 'description' => 'Gula pasir putih kristal'],
            ['id' => 29, 'sku' => 'BPK-004', 'name' => 'Tepung Terigu Segitiga Biru 1kg','category_id' => 5, 'unit' => 'kg','sell_price' => 13000, 'cost_price' => 10500, 'stock_on_hand' => 25,  'is_active' => 1, 'description' => 'Tepung terigu serbaguna'],
            ['id' => 30, 'sku' => 'BPK-005', 'name' => 'Garam Beryodium 250g',       'category_id' => 5, 'unit' => 'pcs',   'sell_price' => 5000,  'cost_price' => 3000,  'stock_on_hand' => 60,  'is_active' => 1, 'description' => 'Garam dapur beryodium'],
            ['id' => 31, 'sku' => 'BPK-006', 'name' => 'Mie Telur Kering 200g',      'category_id' => 5, 'unit' => 'pcs',   'sell_price' => 8000,  'cost_price' => 5500,  'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Mie telur untuk bakmi/kuah'],

            // ── Bumbu & Rempah (cat 6) ──
            ['id' => 32, 'sku' => 'BMR-001', 'name' => 'Bawang Merah 250g',          'category_id' => 6, 'unit' => 'pcs',   'sell_price' => 10000, 'cost_price' => 7500,  'stock_on_hand' => 50,  'is_active' => 1, 'description' => 'Bawang merah lokal segar'],
            ['id' => 33, 'sku' => 'BMR-002', 'name' => 'Bawang Putih 250g',          'category_id' => 6, 'unit' => 'pcs',   'sell_price' => 9000,  'cost_price' => 6500,  'stock_on_hand' => 50,  'is_active' => 1, 'description' => 'Bawang putih import'],
            ['id' => 34, 'sku' => 'BMR-003', 'name' => 'Kunyit Segar 250g',          'category_id' => 6, 'unit' => 'pcs',   'sell_price' => 6000,  'cost_price' => 3500,  'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Kunyit segar, antioksidan alami'],
            ['id' => 35, 'sku' => 'BMR-004', 'name' => 'Jahe Merah 250g',            'category_id' => 6, 'unit' => 'pcs',   'sell_price' => 8000,  'cost_price' => 5000,  'stock_on_hand' => 35,  'is_active' => 1, 'description' => 'Jahe merah segar untuk jamu/masakan'],
            ['id' => 36, 'sku' => 'BMR-005', 'name' => 'Lengkuas Segar 250g',        'category_id' => 6, 'unit' => 'pcs',   'sell_price' => 5000,  'cost_price' => 3000,  'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Lengkuas/laos segar'],
            ['id' => 37, 'sku' => 'BMR-006', 'name' => 'Serai 1 ikat',               'category_id' => 6, 'unit' => 'ikat',  'sell_price' => 3000,  'cost_price' => 1500,  'stock_on_hand' => 50,  'is_active' => 1, 'description' => 'Serai segar untuk bumbu masakan'],
            ['id' => 38, 'sku' => 'BMR-007', 'name' => 'Daun Salam 1 ikat',          'category_id' => 6, 'unit' => 'ikat',  'sell_price' => 3000,  'cost_price' => 1500,  'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Daun salam segar'],

            // ── Susu & Olahan (cat 7) ──
            ['id' => 39, 'sku' => 'SUS-001', 'name' => 'Susu UHT Full Cream 1L',     'category_id' => 7, 'unit' => 'kotak', 'sell_price' => 18000, 'cost_price' => 14500, 'stock_on_hand' => 30,  'is_active' => 1, 'description' => 'Susu UHT full cream untuk gizi harian'],
            ['id' => 40, 'sku' => 'SUS-002', 'name' => 'Yogurt Plain 200ml',         'category_id' => 7, 'unit' => 'pcs',   'sell_price' => 10000, 'cost_price' => 7000,  'stock_on_hand' => 24,  'is_active' => 1, 'description' => 'Yogurt plain probiotik'],
            ['id' => 41, 'sku' => 'SUS-003', 'name' => 'Keju Cheddar 165g',          'category_id' => 7, 'unit' => 'pcs',   'sell_price' => 22000, 'cost_price' => 17000, 'stock_on_hand' => 20,  'is_active' => 1, 'description' => 'Keju cheddar olahan, tinggi kalsium'],
            ['id' => 42, 'sku' => 'SUS-004', 'name' => 'Susu Kental Manis 370g',     'category_id' => 7, 'unit' => 'kaleng','sell_price' => 12000, 'cost_price' => 9000,  'stock_on_hand' => 35,  'is_active' => 1, 'description' => 'Susu kental manis untuk masakan/minuman'],

            // ── Minyak & Lemak (cat 8) ──
            ['id' => 43, 'sku' => 'MNY-001', 'name' => 'Minyak Goreng 2L',           'category_id' => 8, 'unit' => 'botol', 'sell_price' => 36000, 'cost_price' => 30000, 'stock_on_hand' => 20,  'is_active' => 1, 'description' => 'Minyak goreng sawit kemasan'],
            ['id' => 44, 'sku' => 'MNY-002', 'name' => 'Minyak Kelapa 500ml',        'category_id' => 8, 'unit' => 'botol', 'sell_price' => 25000, 'cost_price' => 19000, 'stock_on_hand' => 15,  'is_active' => 1, 'description' => 'Minyak kelapa murni untuk masak'],
            ['id' => 45, 'sku' => 'MNY-003', 'name' => 'Mentega 200g',               'category_id' => 8, 'unit' => 'pcs',   'sell_price' => 14000, 'cost_price' => 10000, 'stock_on_hand' => 20,  'is_active' => 1, 'description' => 'Mentega untuk masak dan kue'],
            ['id' => 46, 'sku' => 'MNY-004', 'name' => 'Santan Kelapa 200ml',        'category_id' => 8, 'unit' => 'pcs',   'sell_price' => 7000,  'cost_price' => 4500,  'stock_on_hand' => 40,  'is_active' => 1, 'description' => 'Santan kelapa kemasan untuk masakan'],

            // ── Minuman Sehat (cat 9) ──
            ['id' => 47, 'sku' => 'MNS-001', 'name' => 'Air Mineral 600ml',          'category_id' => 9, 'unit' => 'botol', 'sell_price' => 4000,  'cost_price' => 2800,  'stock_on_hand' => 100, 'is_active' => 1, 'description' => 'Air mineral kemasan'],
            ['id' => 48, 'sku' => 'MNS-002', 'name' => 'Jamu Kunyit Asam 250ml',     'category_id' => 9, 'unit' => 'botol', 'sell_price' => 8000,  'cost_price' => 5000,  'stock_on_hand' => 30,  'is_active' => 1, 'description' => 'Jamu tradisional kunyit asam'],
            ['id' => 49, 'sku' => 'MNS-003', 'name' => 'Teh Hijau Celup (isi 25)',   'category_id' => 9, 'unit' => 'kotak', 'sell_price' => 12000, 'cost_price' => 8500,  'stock_on_hand' => 25,  'is_active' => 1, 'description' => 'Teh hijau celup, kaya antioksidan'],
            ['id' => 50, 'sku' => 'MNS-004', 'name' => 'Madu Murni 250ml',           'category_id' => 9, 'unit' => 'botol', 'sell_price' => 45000, 'cost_price' => 35000, 'stock_on_hand' => 15,  'is_active' => 1, 'description' => 'Madu asli hutan, pemanis alami'],

            // ── Frozen (cat 10 — non-aktif) ──
            ['id' => 51, 'sku' => 'FRZ-001', 'name' => 'Edamame Frozen 500g',        'category_id' => 10, 'unit' => 'pcs',  'sell_price' => 20000, 'cost_price' => 14000, 'stock_on_hand' => 0,   'is_active' => 0, 'description' => 'Kacang edamame beku (non-aktif)'],
        ];

        foreach ($products as $product) {
            $stockOnHand = $product['stock_on_hand'];
            DB::table('pos_products')->updateOrInsert(
                ['id' => $product['id']],
                array_merge($product, ['foto' => null, 'created_at' => $now, 'updated_at' => $now])
            );

            // Create INITIAL stock movement for each product that has stock
            if ($stockOnHand > 0) {
                DB::table('pos_stock_movements')->updateOrInsert(
                    ['product_id' => $product['id'], 'movement_type' => 'INITIAL'],
                    [
                        'product_id'         => $product['id'],
                        'ref_type'           => 'ADJUSTMENT',
                        'ref_id'             => null,
                        'movement_type'      => 'INITIAL',
                        'qty_change'         => $stockOnHand,
                        'occurred_at'        => $now,
                        'created_by_user_id' => 1,
                        'notes'              => 'Stok awal (seeder)',
                        'created_at'         => $now,
                        'updated_at'         => $now,
                    ]
                );
            }
        }

        // =====================================================================
        // CUSTOMERS — Dapur MBG, Katering, Warung, Pedagang Pasar
        // =====================================================================
        $customers = [
            ['id' => 1,  'name' => 'Dapur MBG SDN 01 Surabaya',   'phone' => '081234567890', 'email' => 'mbg.sdn01sby@gmail.com',     'address' => 'Jl. Merdeka No. 10, Surabaya',            'notes' => 'Dapur MBG untuk 300 siswa, order harian',       'is_active' => 1],
            ['id' => 2,  'name' => 'Dapur MBG SMPN 05 Surabaya',  'phone' => '085678901234', 'email' => 'mbg.smpn05sby@gmail.com',     'address' => 'Jl. Sudirman No. 55, Surabaya',            'notes' => 'MBG 450 siswa, order Senin-Jumat',              'is_active' => 1],
            ['id' => 3,  'name' => 'Katering Bu Aminah',          'phone' => '087812345678', 'email' => null,                           'address' => 'Jl. Kertajaya No. 88, Surabaya',           'notes' => 'Katering harian kantor, 50-80 porsi',           'is_active' => 1],
            ['id' => 4,  'name' => 'Warung Makan Pak Joko',       'phone' => '081345678901', 'email' => null,                           'address' => 'Jl. Pahlawan No. 27, Sidoarjo',            'notes' => 'Warung makan nasi campur, order rutin pagi',    'is_active' => 1],
            ['id' => 5,  'name' => 'Dapur MBG SDN 12 Gresik',     'phone' => '082198765432', 'email' => 'mbg.sdn12gresik@gmail.com',   'address' => 'Jl. Veteran No. 15, Gresik',               'notes' => 'MBG 200 siswa, sayur & protein',                'is_active' => 1],
            ['id' => 6,  'name' => 'RM Padang Sari Rasa',         'phone' => '089912345678', 'email' => 'sarirasa.padang@gmail.com',    'address' => 'Jl. Raya Darmo No. 150, Surabaya',         'notes' => 'Restoran Padang, beli bumbu & daging partai',   'is_active' => 1],
            ['id' => 7,  'name' => 'Katering Sehat Nusantara',    'phone' => '031-5551234',  'email' => 'info@kateringsehat.co.id',     'address' => 'Jl. Diponegoro No. 77, Surabaya',          'notes' => 'Katering diet & healthy food, order mingguan',  'is_active' => 1],
            ['id' => 8,  'name' => 'Ibu Siti (Pedagang Pasar)',   'phone' => '085600112233', 'email' => null,                           'address' => 'Pasar Keputran Lt. 2 No. 44, Surabaya',    'notes' => 'Ambil sayur & buah untuk dijual lagi',          'is_active' => 1],
            ['id' => 9,  'name' => 'Dapur MBG SMAN 03 Sidoarjo',  'phone' => '081200998877', 'email' => 'mbg.sman03sda@gmail.com',     'address' => 'Jl. Ahmad Yani No. 31, Sidoarjo',          'notes' => 'MBG 500 siswa, pembayaran transfer bulanan',    'is_active' => 1],
            ['id' => 10, 'name' => 'CV Berkah Catering',          'phone' => '031-5559876',  'email' => 'admin@berkahcatering.co.id',   'address' => 'Jl. Tanjung Perak No. 201, Surabaya',      'notes' => 'Vendor katering pabrik, order besar mingguan',  'is_active' => 1],
            ['id' => 11, 'name' => 'Warung Mpok Ijah',            'phone' => '087700112233', 'email' => null,                           'address' => 'Jl. Kenanga No. 3, Mojokerto',             'notes' => 'Warung nasi uduk, beli telur & ayam rutin',     'is_active' => 1],
            ['id' => 12, 'name' => 'Pelanggan Lama (Non-aktif)',   'phone' => '081111222333', 'email' => null,                           'address' => 'Jl. Basuki Rahmat No. 5, Surabaya',        'notes' => 'Tidak aktif sejak 2025',                        'is_active' => 0],
        ];

        foreach ($customers as $cust) {
            DB::table('pos_customers')->updateOrInsert(
                ['id' => $cust['id']],
                array_merge($cust, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
