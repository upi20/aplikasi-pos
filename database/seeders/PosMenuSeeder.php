<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PosMenuSeeder extends Seeder
{
    /**
     * Seed POS module menus into p_menu and p_role_has_menu tables.
     *
     * Menu structure (sidebar):
     * ── POS ──────────── (splitter, type=0)
     * └─ Transaksi (fas fa-cash-register)
     *    ├─ Kasir POS        → admin.pos.cashier
     *    ├─ Daftar Invoice    → admin.pos.invoice
     *    ├─ Stok Opname       → admin.pos.stock-opname
     *    ├─ Penyesuaian Stok  → admin.pos.stock-adjustment
     *    ├─ Penerimaan Barang → admin.pos.receiving
     *    └─ Riwayat Stok      → admin.pos.stock-movement
     * └─ Master Data POS (fas fa-database)
     *    ├─ Kategori          → admin.pos.category
     *    ├─ Produk            → admin.pos.product
     *    ├─ Konsumen          → admin.pos.customer
     *    └─ Supplier          → admin.pos.supplier
     * └─ Laporan POS (fas fa-chart-bar)
     *    ├─ Penjualan Ringkas → admin.pos.report.sales-summary
     *    ├─ Penjualan Detail  → admin.pos.report.sales-detail
     *    ├─ Produk Terlaris   → admin.pos.report.top-items
     *    ├─ Stok Saat Ini     → admin.pos.report.stock
     *    └─ Penyesuaian & Opname → admin.pos.report.stock-adjustment
     *
     * @return void
     */
    public function run()
    {
        $now = now()->format('Y-m-d H:i:s');

        // ─── p_menu ────────────────────────────────────────────
        // IDs start at 600 to avoid collision with existing menus (max 517)
        $menus = [
            // Splitter — visual section label
            [
                'id'         => 600,
                'parent_id'  => null,
                'title'      => 'POS',
                'icon'       => null,
                'route'      => null,
                'sequence'   => 2,
                'active'     => 1,
                'type'       => 0, // splitter
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // ── Transaksi (parent) ─────────────────────────────
            [
                'id'         => 607,
                'parent_id'  => null,
                'title'      => 'Transaksi',
                'icon'       => 'fas fa-cash-register',
                'route'      => null,
                'sequence'   => 3,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 604,
                'parent_id'  => 607,
                'title'      => 'Kasir POS',
                'icon'       => null,
                'route'      => 'admin.pos.cashier',
                'sequence'   => 1,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 605,
                'parent_id'  => 607,
                'title'      => 'Daftar Invoice',
                'icon'       => null,
                'route'      => 'admin.pos.invoice',
                'sequence'   => 2,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 609,
                'parent_id'  => 607,
                'title'      => 'Stok Opname',
                'icon'       => null,
                'route'      => 'admin.pos.stock-opname',
                'sequence'   => 3,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 610,
                'parent_id'  => 607,
                'title'      => 'Penyesuaian Stok',
                'icon'       => null,
                'route'      => 'admin.pos.stock-adjustment',
                'sequence'   => 4,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 617,
                'parent_id'  => 607,
                'title'      => 'Penerimaan Barang',
                'icon'       => null,
                'route'      => 'admin.pos.receiving',
                'sequence'   => 5,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 606,
                'parent_id'  => 607,
                'title'      => 'Riwayat Stok',
                'icon'       => null,
                'route'      => 'admin.pos.stock-movement',
                'sequence'   => 6,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // ── Master Data POS (parent) ───────────────────────
            [
                'id'         => 608,
                'parent_id'  => null,
                'title'      => 'Master Data POS',
                'icon'       => 'fas fa-database',
                'route'      => null,
                'sequence'   => 4,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 601,
                'parent_id'  => 608,
                'title'      => 'Kategori',
                'icon'       => null,
                'route'      => 'admin.pos.category',
                'sequence'   => 1,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 602,
                'parent_id'  => 608,
                'title'      => 'Produk',
                'icon'       => null,
                'route'      => 'admin.pos.product',
                'sequence'   => 2,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 603,
                'parent_id'  => 608,
                'title'      => 'Konsumen',
                'icon'       => null,
                'route'      => 'admin.pos.customer',
                'sequence'   => 3,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'id'         => 618,
                'parent_id'  => 608,
                'title'      => 'Supplier',
                'icon'       => null,
                'route'      => 'admin.pos.supplier',
                'sequence'   => 4,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // ── Laporan POS (parent) ───────────────────────────────
            [
                'id'         => 611,
                'parent_id'  => null,
                'title'      => 'Laporan POS',
                'icon'       => 'fas fa-chart-bar',
                'route'      => null,
                'sequence'   => 5,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 612,
                'parent_id'  => 611,
                'title'      => 'Penjualan Ringkas',
                'icon'       => null,
                'route'      => 'admin.pos.report.sales-summary',
                'sequence'   => 1,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 613,
                'parent_id'  => 611,
                'title'      => 'Penjualan Detail',
                'icon'       => null,
                'route'      => 'admin.pos.report.sales-detail',
                'sequence'   => 2,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 614,
                'parent_id'  => 611,
                'title'      => 'Produk Terlaris',
                'icon'       => null,
                'route'      => 'admin.pos.report.top-items',
                'sequence'   => 3,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 615,
                'parent_id'  => 611,
                'title'      => 'Stok Saat Ini',
                'icon'       => null,
                'route'      => 'admin.pos.report.stock',
                'sequence'   => 4,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 616,
                'parent_id'  => 611,
                'title'      => 'Penyesuaian & Opname',
                'icon'       => null,
                'route'      => 'admin.pos.report.stock-adjustment',
                'sequence'   => 5,
                'active'     => 1,
                'type'       => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($menus as $menu) {
            \DB::table('p_menu')->updateOrInsert(
                ['id' => $menu['id']],
                $menu
            );
        }

        // ─── p_role_has_menu (assign to Super Admin, role_id = 1) ──
        $menuIds = array_column($menus, 'id');
        foreach ($menuIds as $menuId) {
            \DB::table('p_role_has_menu')->updateOrInsert(
                ['role_id' => 1, 'menu_id' => $menuId],
                ['role_id' => 1, 'menu_id' => $menuId, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
