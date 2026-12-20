<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\Supply;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_stock_progress_bar_capped_at_100_percent(): void
    {
        $user = User::create([
            'name' => 'Pemilik Uji',
            'email' => 'owner-ui@uji.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $category = Category::create(['name' => 'Energi & Gas', 'description' => 'Gas LPG']);
        $supplier = Supplier::create([
            'name' => 'Pangkalan Gas Jaya',
            'phone' => '0813-9876-5432',
            'address' => 'Jl. Suprapto, Bengkulu',
            'lead_time_days' => 2,
        ]);

        // Stok 5 dengan minimum 2 => 5 / (2 x 2) = 125% => dibatasi 100%.
        Supply::create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'code' => 'INV-UI-1',
            'name' => 'Gas LPG 12kg',
            'unit' => 'tabung',
            'current_stock' => 5.00,
            'min_stock' => 2.00,
            'usage_per_cycle' => 0.10,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('stock-bar', false)
            ->assertSee('--bar-w: 100%', false);
    }
}
