<?php

namespace Tests\Feature;

use App\Filament\Widgets\FinancialStatsWidget;
use App\Filament\Widgets\LatestOrdersWidget;
use App\Filament\Widgets\LatestProductsWidget;
use App\Filament\Widgets\LowStockAlertWidget;
use App\Filament\Widgets\OrderSummaryWidget;
use App\Filament\Widgets\RevenueBarChartWidget;
use App\Filament\Widgets\VeloraOverviewWidget;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_modern_light_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'admin')->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('--default-theme-mode: light', false);
        $response->assertSee('Velora Admin Portal');
        $response->assertSeeLivewire(VeloraOverviewWidget::class);
        $response->assertSeeLivewire(FinancialStatsWidget::class);
        $response->assertSeeLivewire(RevenueBarChartWidget::class);
        $response->assertSeeLivewire(OrderSummaryWidget::class);
        $response->assertSeeLivewire(LatestOrdersWidget::class);
        $response->assertSeeLivewire(LowStockAlertWidget::class);
        $response->assertSeeLivewire(LatestProductsWidget::class);
        $response->assertDontSee('FilamentInfoWidget');
    }

    public function test_customer_session_and_admin_session_do_not_collide(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer, 'web')
            ->get('/admin')
            ->assertRedirect('/admin/login');

        $this->actingAs($customer, 'web')
            ->get('/dashboard')
            ->assertStatus(200);
    }

    public function test_financial_stats_widget_calculates_profit_loss_and_net_income(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Order::create([
            'order_number' => 'ORD-PROFIT-001',
            'user_id' => $admin->id,
            'customer_name' => 'Budi',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka 1',
            'shipping_city' => 'Jakarta',
            'payment_status' => 'paid',
            'status' => 'completed',
            'subtotal' => 500000,
            'total_amount' => 500000,
        ]);

        Order::create([
            'order_number' => 'ORD-LOSS-001',
            'user_id' => $admin->id,
            'customer_name' => 'Siti',
            'customer_email' => 'siti@example.com',
            'customer_phone' => '08123456780',
            'shipping_address' => 'Jl. Sudirman 2',
            'shipping_city' => 'Bandung',
            'payment_status' => 'refunded',
            'status' => 'cancelled',
            'subtotal' => 150000,
            'total_amount' => 150000,
        ]);

        $this->actingAs($admin, 'admin');

        Livewire::test(FinancialStatsWidget::class)
            ->assertSee('Rp 500.000')
            ->assertSee('Rp 150.000')
            ->assertSee('Rp 350.000');
    }

    public function test_revenue_bar_chart_widget_renders_datasets(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'admin');

        Livewire::test(RevenueBarChartWidget::class)
            ->assertSee('Statistik Keuangan & Pendapatan Bersih')
            ->assertSee('data-chart-type="bar"', false)
            ->assertSee('Keuntungan (Rp)')
            ->assertSee('Kerugian (Rp)')
            ->assertSee('Pendapatan Bersih (Rp)');
    }

    public function test_latest_products_widget_shows_newly_added_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Headphone Wireless Pro',
            'slug' => 'headphone-wireless-pro',
            'price' => 450000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin');

        Livewire::test(LatestProductsWidget::class)
            ->assertSee('Histori Barang Baru Ditambahkan')
            ->assertSee('Headphone Wireless Pro')
            ->assertSee('Elektronik');
    }

    public function test_velora_overview_and_order_summary_widgets_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'admin');

        Livewire::test(VeloraOverviewWidget::class)
            ->assertSee('Velora Store Aktif')
            ->assertSee('Tambah Produk')
            ->assertSee('Kelola Pesanan');

        Livewire::test(OrderSummaryWidget::class)
            ->assertSee('Ringkasan Pesanan')
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('Buka Manajemen Pesanan');
    }

    public function test_admin_create_forms_render_with_modern_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'admin')
            ->get('/admin/orders/create')
            ->assertStatus(200)
            ->assertSee('Status Pesanan & Pengiriman')
            ->assertSee('Informasi Pelanggan & Alamat');

        $this->actingAs($admin, 'admin')
            ->get('/admin/products/create')
            ->assertStatus(200)
            ->assertSee('Informasi Produk')
            ->assertSee('Harga, Stok & Foto Produk');

        $this->actingAs($admin, 'admin')
            ->get('/admin/categories/create')
            ->assertStatus(200)
            ->assertSee('Detail Kategori');
    }

    public function test_latest_orders_widget_renders_and_supports_quick_actions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $order = Order::create([
            'order_number' => 'ORD-DASH-001',
            'user_id' => $admin->id,
            'customer_name' => 'Andi Wijaya',
            'customer_email' => 'andi@example.com',
            'customer_phone' => '081299988877',
            'shipping_address' => 'Jl. Asia Afrika 10',
            'shipping_city' => 'Bandung',
            'payment_status' => 'unpaid',
            'payment_proof' => 'payment-proofs/sample.jpg',
            'payment_proof_uploaded_at' => now(),
            'status' => 'pending',
            'subtotal' => 250000,
            'total_amount' => 250000,
        ]);

        $this->actingAs($admin, 'admin');

        Livewire::test(LatestOrdersWidget::class)
            ->assertSee('Pesanan Terbaru & Aksi Cepat')
            ->assertSee('ORD-DASH-001')
            ->assertSee('Andi Wijaya')
            ->assertTableActionVisible('viewProof', $order)
            ->callTableAction('markPaid', $order)
            ->assertHasNoTableActionErrors();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->status);

        Livewire::test(LatestOrdersWidget::class)
            ->callTableAction('shipOrder', $order, data: [
                'tracking_number' => 'VEL-JNE-998877',
            ])
            ->assertHasNoTableActionErrors();

        $order->refresh();
        $this->assertSame('shipped', $order->status);
        $this->assertSame('VEL-JNE-998877', $order->tracking_number);

        Livewire::test(LatestOrdersWidget::class)
            ->callTableAction('completeOrder', $order)
            ->assertHasNoTableActionErrors();

        $order->refresh();
        $this->assertSame('completed', $order->status);
    }

    public function test_low_stock_alert_widget_shows_low_stock_products_and_supports_restock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create([
            'name' => 'Aksesoris',
            'slug' => 'aksesoris',
        ]);

        $lowStockProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Kabel USB-C Braided',
            'slug' => 'kabel-usb-c-braided',
            'price' => 75000,
            'stock' => 2,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Mousepad XL',
            'slug' => 'mousepad-xl',
            'price' => 120000,
            'stock' => 25,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin');

        Livewire::test(LowStockAlertWidget::class)
            ->assertSee('Peringatan Stok Menipis & Habis')
            ->assertSee('Kabel USB-C Braided')
            ->assertDontSee('Mousepad XL')
            ->callTableAction('restock', $lowStockProduct, data: [
                'add_stock' => 10,
            ])
            ->assertHasNoTableActionErrors();

        $lowStockProduct->refresh();
        $this->assertSame(12, $lowStockProduct->stock);
    }
}
