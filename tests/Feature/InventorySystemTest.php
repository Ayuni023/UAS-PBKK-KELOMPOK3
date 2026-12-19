<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\Supply;
use App\Models\User;
use App\Services\RestockAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InventorySystemTest extends TestCase
{
    use RefreshDatabase;

    private function createMasterFixture(): array
    {
        $owner = User::create([
            'name' => 'Pemilik Uji',
            'email' => 'owner@uji.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $operator = User::create([
            'name' => 'Penjaga Uji',
            'email' => 'operator@uji.test',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        $category = Category::create([
            'name' => 'Energi & Gas',
            'description' => 'Gas LPG dryer',
        ]);

        $supplier = Supplier::create([
            'name' => 'Pangkalan Gas Jaya',
            'phone' => '0813-9876-5432',
            'address' => 'Jl. Suprapto, Bengkulu',
            'lead_time_days' => 2,
        ]);

        $supply = Supply::create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'code' => 'INV-001',
            'name' => 'Gas LPG 12kg',
            'unit' => 'tabung',
            'current_stock' => 5.00,
            'min_stock' => 2.00,
            'usage_per_cycle' => 0.10,
        ]);

        return compact('owner', 'operator', 'category', 'supplier', 'supply');
    }

    // Skenario 1 [Normal]: Login dengan kredensial valid
    public function test_user_can_login_with_valid_credentials(): void
    {
        $data = $this->createMasterFixture();

        $response = $this->post(route('login.process'), [
            'email' => $data['owner']->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($data['owner']);
    }

    // Skenario 2 [Input Tidak Valid]: Login dengan kata sandi salah ditolak
    public function test_user_cannot_login_with_invalid_password(): void
    {
        $data = $this->createMasterFixture();

        $response = $this->from(route('login'))->post(route('login.process'), [
            'email' => $data['owner']->email,
            'password' => 'sandi-salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // Skenario 3 [Akses Tanpa Izin]: Penjaga ditolak (403) saat akses fitur khusus Pemilik
    public function test_operator_is_forbidden_from_owner_only_routes(): void
    {
        $data = $this->createMasterFixture();

        $this->actingAs($data['operator'])->get(route('categories.index'))->assertForbidden();
        $this->actingAs($data['operator'])->get(route('suppliers.index'))->assertForbidden();
        $this->actingAs($data['operator'])->get(route('supplies.index'))->assertForbidden();
        $this->actingAs($data['operator'])->get(route('restock.index'))->assertForbidden();
    }

    // Skenario 4 [Normal - CRUD]: Pemilik berhasil menambah bahan operasional baru
    public function test_owner_can_create_new_supply(): void
    {
        $data = $this->createMasterFixture();

        $response = $this->actingAs($data['owner'])->post(route('supplies.store'), [
            'code' => 'INV-002',
            'name' => 'Deterjen Cair',
            'category_id' => $data['category']->id,
            'supplier_id' => $data['supplier']->id,
            'unit' => 'liter',
            'current_stock' => 10,
            'min_stock' => 3,
            'usage_per_cycle' => 0.10,
        ]);

        $response->assertRedirect(route('supplies.index'));
        $this->assertDatabaseHas('supplies', [
            'code' => 'INV-002',
            'name' => 'Deterjen Cair',
            'current_stock' => 10.00,
        ]);
    }

    // Skenario 5 [Normal - Alur Utama]: Penjaga mencatat barang keluar dan masuk, saldo konsisten
    public function test_operator_can_record_stock_out_and_stock_in_accurately(): void
    {
        $data = $this->createMasterFixture();
        $supply = $data['supply']; // stok awal: 5.00

        // Catat barang keluar 2.00 lewat jalur Self-Service
        $outResponse = $this->actingAs($data['operator'])->post(route('transactions.store'), [
            'supply_id' => $supply->id,
            'type' => 'out',
            'service_channel' => 'self_service',
            'quantity' => 2,
            'notes' => 'Pemakaian dryer shift pagi',
        ]);

        $outResponse->assertRedirect(route('transactions.index'));
        $this->assertEquals(3.00, (float) $supply->fresh()->current_stock);
        $this->assertDatabaseHas('stock_transactions', [
            'supply_id' => $supply->id,
            'type' => 'out',
            'service_channel' => 'self_service',
            'stock_before' => 5.00,
            'stock_after' => 3.00,
        ]);

        // Catat barang masuk 4.00
        $inResponse = $this->actingAs($data['operator'])->post(route('transactions.store'), [
            'supply_id' => $supply->id,
            'type' => 'in',
            'quantity' => 4,
            'notes' => 'Pengiriman dari pangkalan gas',
        ]);

        $inResponse->assertRedirect(route('transactions.index'));
        $this->assertEquals(7.00, (float) $supply->fresh()->current_stock);
    }

    // Skenario 6 [Kasus Batas]: Transaksi barang keluar melebihi stok ditolak (anti-minus)
    public function test_stock_out_exceeding_current_stock_is_rejected(): void
    {
        $data = $this->createMasterFixture();
        $supply = $data['supply']; // stok awal: 5.00

        $response = $this->actingAs($data['operator'])
            ->from(route('transactions.index'))
            ->post(route('transactions.store'), [
                'supply_id' => $supply->id,
                'type' => 'out',
                'service_channel' => 'drop_off',
                'quantity' => 6,
            ]);

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHasErrors('quantity');
        $this->assertEquals(5.00, (float) $supply->fresh()->current_stock);
        $this->assertDatabaseCount('stock_transactions', 0);
    }

    // Skenario 7 [Input Tidak Valid & Batas Nol]: Jumlah <= 0 atau tanpa jalur layanan ditolak
    public function test_invalid_transaction_inputs_are_rejected(): void
    {
        $data = $this->createMasterFixture();
        $supply = $data['supply'];

        // Kasus jumlah 0
        $zeroResp = $this->actingAs($data['operator'])->post(route('transactions.store'), [
            'supply_id' => $supply->id,
            'type' => 'out',
            'service_channel' => 'self_service',
            'quantity' => 0,
        ]);
        $zeroResp->assertSessionHasErrors('quantity');

        // Kasus barang keluar tanpa memilih jalur layanan
        $noChannelResp = $this->actingAs($data['operator'])->post(route('transactions.store'), [
            'supply_id' => $supply->id,
            'type' => 'out',
            'quantity' => 1,
        ]);
        $noChannelResp->assertSessionHasErrors('service_channel');
    }

    // Skenario 8 [Kasus Batas - Integritas Data]: Kategori yang masih dipakai bahan tidak bisa dihapus
    public function test_category_in_use_cannot_be_deleted(): void
    {
        $data = $this->createMasterFixture();

        $response = $this->actingAs($data['owner'])
            ->delete(route('categories.destroy', $data['category']));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $data['category']->id]);
    }

    // Skenario 9 [Inovasi C6]: Days-of-Supply <= lead time memicu status Kritis meski stok > batas minimum
    public function test_dynamic_restock_detects_critical_supply_based_on_days_of_supply(): void
    {
        $data = $this->createMasterFixture();
        $supply = $data['supply']; // min_stock = 2.00, lead_time = 2 hari

        // Atur stok menjadi 3.00 (di atas min_stock statis 2.00)
        $supply->update(['current_stock' => 3.00]);

        // Simulasikan pemakaian keluar total 28.00 dalam 14 hari terakhir -> rata-rata 2.00/hari
        // Maka Days-of-Supply = 3.00 / 2.00 = 1.5 hari (<= lead time 2 hari -> wajib KRITIS!)
        StockTransaction::create([
            'supply_id' => $supply->id,
            'user_id' => $data['operator']->id,
            'type' => 'out',
            'service_channel' => 'self_service',
            'quantity' => 28.00,
            'stock_before' => 31.00,
            'stock_after' => 3.00,
            'transaction_date' => now()->subDays(2),
            'notes' => 'Simulasi pemakaian tinggi',
        ]);

        $service = app(RestockAnalyticsService::class);
        $analyzed = $service->analyzeAllSupplies(14);
        $item = $analyzed->firstWhere('id', $supply->id);

        $this->assertEquals('critical', $item->getAttribute('stock_status'));
        $this->assertEquals(1.5, $item->getAttribute('days_of_supply'));
        $this->assertEquals(30, $item->getAttribute('estimated_cycles'));
        $this->assertGreaterThan(0, $item->getAttribute('recommended_qty'));

        // Pastikan masuk pengelompokan pesanan per pemasok lengkap dengan draf teks
        $groups = $service->getSupplierRestockGroups($analyzed);
        $this->assertCount(1, $groups);
        $this->assertStringContainsString('Gas LPG 12kg', $groups->first()['order_draft']);
    }
}