<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerOrderTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]);

        $category = Category::factory()->create(['name' => 'Elektronik']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Wireless Gaming Mouse',
            'price' => 350000,
            'stock' => 20,
        ]);

        $this->order = Order::create([
            'order_number' => 'VEL-20261118-TEST8',
            'user_id' => $this->user->id,
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Kenanga No. 8',
            'shipping_city' => 'Jakarta Barat',
            'shipping_method' => 'SiCepat Kilat (Express)',
            'shipping_cost' => 15000,
            'payment_method' => 'manual_bank_transfer',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'subtotal' => 350000,
            'total_amount' => 365000,
        ]);

        OrderItem::create([
            'order_id' => $this->order->id,
            'product_id' => $product->id,
            'product_name' => 'Wireless Gaming Mouse',
            'price' => 350000,
            'quantity' => 1,
            'subtotal' => 350000,
        ]);
    }

    public function test_guest_cannot_view_orders_index(): void
    {
        $response = $this->get(route('orders.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_own_orders_list(): void
    {
        $response = $this->actingAs($this->user)->get(route('orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Pesanan Saya');
        $response->assertSee('VEL-20261118-TEST8');
        $response->assertSee('Rp 365.000');
    }

    public function test_user_cannot_view_other_users_order_detail(): void
    {
        $otherUser = User::factory()->create(['email' => 'other@example.com']);

        $response = $this->actingAs($otherUser)->get(route('orders.show', $this->order->order_number));

        $response->assertStatus(403);
    }

    public function test_user_can_view_own_order_detail(): void
    {
        $response = $this->actingAs($this->user)->get(route('orders.show', $this->order->order_number));

        $response->assertStatus(200);
        $response->assertSee('VEL-20261118-TEST8');
        $response->assertSee('Wireless Gaming Mouse');
        $response->assertSee('SiCepat Kilat (Express)');
        $response->assertSee('Status Pelacakan Pengiriman');
    }

    public function test_guest_can_track_order_via_public_tracking_form(): void
    {
        $response = $this->post(route('orders.track'), [
            'order_number' => 'VEL-20261118-TEST8',
            'customer_email' => 'budi@example.com',
        ]);

        $response->assertStatus(200);
        $response->assertSee('VEL-20261118-TEST8');
        $response->assertSee('Wireless Gaming Mouse');
    }

    public function test_public_tracking_fails_with_invalid_credentials(): void
    {
        $response = $this->post(route('orders.track'), [
            'order_number' => 'VEL-20261118-TEST8',
            'customer_email' => 'wrong@example.com',
        ]);

        $response->assertSessionHas('error');
    }

    public function test_dashboard_displays_recent_orders(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Halo, Budi Santoso!');
        $response->assertSee('VEL-20261118-TEST8');
        $response->assertSee('Total Pesanan');
    }

    public function test_authenticated_customer_can_upload_payment_proof(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->user)->post(
            route('orders.upload-proof', $this->order->order_number),
            ['payment_proof' => UploadedFile::fake()->image('bukti-transfer.jpg')]
        );

        $response->assertRedirect(route('orders.show', $this->order->order_number));
        $response->assertSessionHas('proof_success');

        $this->order->refresh();
        $this->assertNotNull($this->order->payment_proof);
        $this->assertNotNull($this->order->payment_proof_uploaded_at);
        Storage::disk('public')->assertExists($this->order->payment_proof);
    }

    public function test_other_user_cannot_upload_payment_proof_for_another_users_order(): void
    {
        Storage::fake('public');
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->post(
            route('orders.upload-proof', $this->order->order_number),
            ['payment_proof' => UploadedFile::fake()->image('bukti.jpg')]
        );

        $response->assertStatus(403);
    }

    public function test_guest_can_upload_payment_proof_with_matching_email(): void
    {
        Storage::fake('public');

        $response = $this->post(
            route('orders.upload-proof', $this->order->order_number),
            [
                'customer_email' => 'budi@example.com',
                'payment_proof' => UploadedFile::fake()->image('qris-proof.png'),
            ]
        );

        $response->assertRedirect(route('orders.track', [
            'order_number' => $this->order->order_number,
            'customer_email' => 'budi@example.com',
        ]));

        $this->order->refresh();
        $this->assertNotNull($this->order->payment_proof);
        Storage::disk('public')->assertExists($this->order->payment_proof);
    }

    public function test_cannot_upload_payment_proof_for_paid_order(): void
    {
        Storage::fake('public');
        $this->order->update(['payment_status' => 'paid']);

        $response = $this->actingAs($this->user)->post(
            route('orders.upload-proof', $this->order->order_number),
            ['payment_proof' => UploadedFile::fake()->image('bukti.jpg')]
        );

        $response->assertSessionHas('error');
        $this->order->refresh();
        $this->assertNull($this->order->payment_proof);
    }

    public function test_delivered_order_status_displays_as_completed_for_customer(): void
    {
        $this->order->update([
            'status' => 'delivered',
            'payment_status' => 'paid',
        ]);

        $this->actingAs($this->user)
            ->get(route('orders.index'))
            ->assertStatus(200)
            ->assertSee('Selesai')
            ->assertDontSee('bg-red-100 text-red-900');

        $this->actingAs($this->user)
            ->get(route('orders.index', ['status' => 'completed']))
            ->assertStatus(200)
            ->assertSee($this->order->order_number);

        $this->actingAs($this->user)
            ->get(route('orders.show', $this->order->order_number))
            ->assertStatus(200)
            ->assertSee('Pesanan Selesai')
            ->assertDontSee('Pesanan Dibatalkan');
    }
}
