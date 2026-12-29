<?php

namespace Tests\Feature;

use App\Filament\Resources\Coupons\Pages\EditCoupon;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CouponCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['role' => 'customer']);
        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);
        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Keyboard Mechanical',
            'slug' => 'keyboard-mechanical',
            'price' => 500000,
            'stock' => 10,
            'is_active' => true,
        ]);

        CartItem::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);
    }

    public function test_admin_can_access_coupon_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'admin')
            ->get('/admin/coupons')
            ->assertStatus(200);

        $this->actingAs($admin, 'admin')
            ->get('/admin/coupons/create')
            ->assertStatus(200)
            ->assertSee('Detail Kode Promo');
    }

    public function test_admin_can_edit_coupon_without_used_count_null_error(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $coupon = Coupon::create([
            'code' => 'EDIT30',
            'type' => 'percentage',
            'value' => 10,
            'min_purchase' => 0,
            'used_count' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin');

        Livewire::test(EditCoupon::class, [
            'record' => $coupon->getRouteKey(),
        ])
            ->fillForm([
                'value' => 30,
                'max_discount' => 600000,
                'usage_limit' => 1,
                'used_count' => null,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $coupon->refresh();
        $this->assertSame(30, $coupon->value);
        $this->assertSame(0, $coupon->used_count);
    }

    public function test_customer_can_apply_percentage_coupon_and_checkout(): void
    {
        $coupon = Coupon::create([
            'code' => 'VELORA20',
            'name' => 'Diskon 20% Maks 75rb',
            'type' => 'percentage',
            'value' => 20,
            'min_purchase' => 100000,
            'max_discount' => 75000,
            'usage_limit' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->postJson(route('checkout.apply-coupon'), ['code' => 'velora20'])
            ->assertStatus(200)
            ->assertJson([
                'valid' => true,
                'code' => 'VELORA20',
                'discount' => 75000,
            ]);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka 10',
            'shipping_city' => 'Jakarta',
            'shipping_method' => 'jne_reguler',
            'payment_method' => 'manual_bank_transfer',
            'coupon_code' => 'VELORA20',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'subtotal' => 500000,
            'shipping_cost' => 12000,
            'coupon_code' => 'VELORA20',
            'discount_amount' => 75000,
            'total_amount' => 437000,
        ]);

        $coupon->refresh();
        $this->assertSame(1, $coupon->used_count);
    }

    public function test_customer_can_apply_fixed_coupon(): void
    {
        Coupon::create([
            'code' => 'HEMAT50K',
            'type' => 'fixed',
            'value' => 50000,
            'min_purchase' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->postJson(route('checkout.apply-coupon'), ['code' => 'HEMAT50K'])
            ->assertStatus(200)
            ->assertJson([
                'valid' => true,
                'discount' => 50000,
            ]);
    }

    public function test_expired_inactive_and_below_minimum_coupons_are_rejected(): void
    {
        Coupon::create([
            'code' => 'EXPIRED10',
            'type' => 'percentage',
            'value' => 10,
            'expires_at' => now()->subDay(),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'MIN1JT',
            'type' => 'fixed',
            'value' => 100000,
            'min_purchase' => 1000000,
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'HABIS',
            'type' => 'fixed',
            'value' => 10000,
            'usage_limit' => 2,
            'used_count' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->postJson(route('checkout.apply-coupon'), ['code' => 'EXPIRED10'])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);

        $this->actingAs($this->user)
            ->postJson(route('checkout.apply-coupon'), ['code' => 'MIN1JT'])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);

        $this->actingAs($this->user)
            ->postJson(route('checkout.apply-coupon'), ['code' => 'HABIS'])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);
    }
}
