<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\Supply;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (2 Peran)
        $owner = User::create([
            'name' => 'Andi (Pemilik)',
            'email' => 'owner@andilyat.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $operator = User::create([
            'name' => 'Budi (Penjaga)',
            'email' => 'operator@andilyat.test',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        // 2. Kategori Bahan
        $catCuci = Category::create([
            'name' => 'Bahan Cuci',
            'description' => 'Deterjen dan pelembut untuk mesin cuci koin dan drop-off.',
        ]);

        $catFinishing = Category::create([
            'name' => 'Pewangi & Finishing',
            'description' => 'Parfum laundry dan pelicin setrika uap.',
        ]);

        $catEnergi = Category::create([
            'name' => 'Energi & Gas',
            'description' => 'Tabung gas LPG untuk mesin dryer dan setrika uap.',
        ]);

        $catKemasan = Category::create([
            'name' => 'Kemasan',
            'description' => 'Plastik packing dan perlengkapan bungkus cucian.',
        ]);

        // 3. Pemasok (dengan Lead Time pengiriman dalam hari)
        $supAgen = Supplier::create([
            'name' => 'Agen Sumber Wangi',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Sudirman No. 45, Bengkulu',
            'lead_time_days' => 2,
        ]);

        $supGas = Supplier::create([
            'name' => 'Pangkalan Gas Jaya',
            'phone' => '0813-9876-5432',
            'address' => 'Jl. Suprapto No. 12, Bengkulu',
            'lead_time_days' => 1,
        ]);

        $supKemasan = Supplier::create([
            'name' => 'Toko Kemasan Mandiri',
            'phone' => '0852-1122-3344',
            'address' => 'Pasar Minggu Blok C, Bengkulu',
            'lead_time_days' => 3,
        ]);

        // 4. Master Bahan Operasional (stok awal 0, akan terisi lewat transaksi di bawah)
        $gas = Supply::create([
            'category_id' => $catEnergi->id,
            'supplier_id' => $supGas->id,
            'code' => 'INV-001',
            'name' => 'Gas LPG 12kg',
            'unit' => 'tabung',
            'current_stock' => 0,
            'min_stock' => 2.00,
            'usage_per_cycle' => 0.08,
        ]);

        $deterjen = Supply::create([
            'category_id' => $catCuci->id,
            'supplier_id' => $supAgen->id,
            'code' => 'INV-002',
            'name' => 'Deterjen Cair Konsentrat',
            'unit' => 'liter',
            'current_stock' => 0,
            'min_stock' => 5.00,
            'usage_per_cycle' => 0.10,
        ]);

        $parfum = Supply::create([
            'category_id' => $catFinishing->id,
            'supplier_id' => $supAgen->id,
            'code' => 'INV-003',
            'name' => 'Parfum Laundry Sakura',
            'unit' => 'liter',
            'current_stock' => 0,
            'min_stock' => 3.00,
            'usage_per_cycle' => 0.05,
        ]);

        $pelembut = Supply::create([
            'category_id' => $catCuci->id,
            'supplier_id' => $supAgen->id,
            'code' => 'INV-004',
            'name' => 'Pelembut Pakaian',
            'unit' => 'liter',
            'current_stock' => 0,
            'min_stock' => 4.00,
            'usage_per_cycle' => 0.08,
        ]);

        $pelicin = Supply::create([
            'category_id' => $catFinishing->id,
            'supplier_id' => $supAgen->id,
            'code' => 'INV-005',
            'name' => 'Pelicin Setrika Uap',
            'unit' => 'liter',
            'current_stock' => 0,
            'min_stock' => 3.00,
            'usage_per_cycle' => 0.06,
        ]);

        $plastik = Supply::create([
            'category_id' => $catKemasan->id,
            'supplier_id' => $supKemasan->id,
            'code' => 'INV-006',
            'name' => 'Plastik Packing Roll',
            'unit' => 'pack',
            'current_stock' => 0,
            'min_stock' => 5.00,
            'usage_per_cycle' => null,
        ]);

        // Helper agar saldo before/after & current_stock selalu konsisten
        $catat = function (Supply $supply, User $user, string $type, float $qty, ?string $channel, int $daysAgo, string $notes): void {
            $before = (float) $supply->current_stock;
            $after = $type === 'in' ? $before + $qty : $before - $qty;

            StockTransaction::create([
                'supply_id' => $supply->id,
                'user_id' => $user->id,
                'type' => $type,
                'service_channel' => $type === 'out' ? $channel : null,
                'quantity' => $qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'transaction_date' => now()->subDays($daysAgo),
                'notes' => $notes,
            ]);

            $supply->update(['current_stock' => $after]);
        };

        // 5. Riwayat Transaksi 14 Hari Terakhir (Data Sintetis)
        // Gas LPG 12kg -> Sisa akhir 1.50 tabung (KRITIS)
        $catat($gas, $owner, 'in', 10.0, null, 14, 'Stok awal dari Pangkalan Gas Jaya');
        $catat($gas, $operator, 'out', 2.5, 'self_service', 12, 'Pemakaian dryer self-service');
        $catat($gas, $operator, 'out', 2.0, 'drop_off', 10, 'Pemakaian dryer & setrika uap drop-off');
        $catat($gas, $operator, 'out', 2.5, 'self_service', 8, 'Antrean akhir pekan self-service');
        $catat($gas, $owner, 'in', 6.0, null, 7, 'Restock mingguan tabung gas');
        $catat($gas, $operator, 'out', 2.5, 'self_service', 5, 'Pemakaian dryer harian');
        $catat($gas, $operator, 'out', 2.5, 'drop_off', 3, 'Pesanan drop-off ramai');
        $catat($gas, $operator, 'out', 2.5, 'self_service', 1, 'Pemakaian shift pagi & sore');

        // Deterjen Cair -> Sisa akhir 4.00 liter (KRITIS)
        $catat($deterjen, $owner, 'in', 25.0, null, 14, 'Stok awal deterjen');
        $catat($deterjen, $operator, 'out', 5.0, 'self_service', 11, 'Isi dispenser koin');
        $catat($deterjen, $operator, 'out', 4.5, 'self_service', 8, 'Pemakaian mesin cuci koin');
        $catat($deterjen, $operator, 'out', 3.5, 'drop_off', 5, 'Cucian kiloan drop-off');
        $catat($deterjen, $operator, 'out', 4.5, 'self_service', 3, 'Isi ulang tangki cuci');
        $catat($deterjen, $operator, 'out', 3.5, 'self_service', 1, 'Pemakaian harian');

        // Parfum Laundry -> Sisa akhir 3.50 liter (MENIPIS - DoS mendekati lead time)
        $catat($parfum, $owner, 'in', 20.0, null, 14, 'Stok awal parfum');
        $catat($parfum, $operator, 'out', 4.0, 'self_service', 12, 'Isi botol semprot pelanggan');
        $catat($parfum, $operator, 'out', 3.5, 'drop_off', 9, 'Finishing pesanan drop-off');
        $catat($parfum, $operator, 'out', 4.5, 'self_service', 6, 'Pemakaian akhir pekan');
        $catat($parfum, $operator, 'out', 4.5, 'drop_off', 2, 'Finishing cucian kiloan');

        // Pelembut Pakaian -> Sisa akhir 10.00 liter (AMAN)
        $catat($pelembut, $owner, 'in', 20.0, null, 14, 'Stok awal pelembut');
        $catat($pelembut, $operator, 'out', 3.5, 'self_service', 10, 'Pemakaian mesin cuci koin');
        $catat($pelembut, $operator, 'out', 3.5, 'self_service', 6, 'Isi dispenser pelembut');
        $catat($pelembut, $operator, 'out', 3.0, 'drop_off', 2, 'Cucian drop-off');

        // Pelicin Setrika Uap -> Sisa akhir 2.20 liter (KRITIS)
        $catat($pelicin, $owner, 'in', 12.0, null, 14, 'Stok awal pelicin');
        $catat($pelicin, $operator, 'out', 3.0, 'drop_off', 11, 'Setrika uap drop-off');
        $catat($pelicin, $operator, 'out', 3.5, 'drop_off', 7, 'Pesanan setrika akhir pekan');
        $catat($pelicin, $operator, 'out', 3.3, 'drop_off', 2, 'Setrika harian drop-off');

        // Plastik Packing -> Sisa akhir 13.00 pack (AMAN)
        $catat($plastik, $owner, 'in', 20.0, null, 14, 'Stok awal plastik packing');
        $catat($plastik, $operator, 'out', 2.5, 'drop_off', 9, 'Packing cucian selesai');
        $catat($plastik, $operator, 'out', 2.5, 'drop_off', 5, 'Packing pesanan mingguan');
        $catat($plastik, $operator, 'out', 2.0, 'general', 1, 'Pemakaian plastik cadangan');
    }
}