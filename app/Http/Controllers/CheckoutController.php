<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Tarif pengiriman yang didukung.
     *
     * @var array<string, array{name: string, cost: int, estimation: string}>
     */
    protected array $shippingOptions = [
        'bebas_ongkir' => [
            'name' => 'Bebas Ongkir (Standar)',
            'cost' => 0,
            'estimation' => '2 - 3 Hari Kerja',
        ],
        'sicepat_kilat' => [
            'name' => 'SiCepat Kilat (Express)',
            'cost' => 15000,
            'estimation' => '1 - 2 Hari Kerja',
        ],
        'jne_reguler' => [
            'name' => 'JNE Reguler',
            'cost' => 12000,
            'estimation' => '2 - 3 Hari Kerja',
        ],
    ];

    public function __construct(
        protected CartService $cartService
    ) {}

    /**
     * Tampilkan halaman formulir checkout.
     */
    public function index(): View|RedirectResponse
    {
        $items = $this->cartService->getItems();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $subtotal = (int) $this->cartService->total();
        $user = Auth::user();

        return view('checkout.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shippingOptions' => $this->shippingOptions,
            'user' => $user,
        ]);
    }

    /**
     * Validasi dan hitung potongan kupon secara AJAX di halaman checkout.
     */
    public function applyCoupon(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [$code])->first();

        if (! $coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode kupon tidak ditemukan.',
            ], 422);
        }

        $subtotal = (int) $this->cartService->total();
        $error = $coupon->validateForSubtotal($subtotal);

        if ($error !== null) {
            return response()->json([
                'valid' => false,
                'message' => $error,
            ], 422);
        }

        $discount = $coupon->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'code' => $coupon->code,
            'name' => $coupon->name ?? 'Diskon Promo',
            'discount' => $discount,
            'message' => "Kupon {$coupon->code} berhasil diterapkan! Potongan Rp ".number_format($discount, 0, ',', '.').'.',
        ]);
    }

    /**
     * Proses pembuatan pesanan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $items = $this->cartService->getItems();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:25'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['nullable', 'string', 'max:10'],
            'shipping_method' => ['required', 'string', 'in:bebas_ongkir,sicepat_kilat,jne_reguler'],
            'payment_method' => ['required', 'string', 'in:manual_bank_transfer,qris,cod'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Validasi ketersediaan stok produk
        foreach ($items as $item) {
            if (! $item->product || $item->product->stock < $item->quantity) {
                $availableStock = $item->product?->stock ?? 0;
                throw ValidationException::withMessages([
                    'stock' => "Stok untuk produk '{$item->product?->name}' tidak mencukupi (Tersisa {$availableStock} unit).",
                ]);
            }
        }

        $shippingConfig = $this->shippingOptions[$validated['shipping_method']];
        $shippingCost = $shippingConfig['cost'];
        $shippingName = $shippingConfig['name'];

        $subtotal = (int) $this->cartService->total();

        // Nomor pesanan unik: VEL-YYYYMMDD-XXXXX
        $orderNumber = 'VEL-'.date('Ymd').'-'.strtoupper(Str::random(5));

        $order = DB::transaction(function () use ($validated, $orderNumber, $shippingName, $shippingCost, $subtotal, $items) {
            $appliedCode = null;
            $discountAmount = 0;

            if (! empty($validated['coupon_code'])) {
                $normalizedCode = strtoupper(trim($validated['coupon_code']));
                $coupon = Coupon::whereRaw('UPPER(code) = ?', [$normalizedCode])
                    ->lockForUpdate()
                    ->first();

                if (! $coupon) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'Kode kupon tidak ditemukan.',
                    ]);
                }

                $couponError = $coupon->validateForSubtotal($subtotal);
                if ($couponError !== null) {
                    throw ValidationException::withMessages([
                        'coupon_code' => $couponError,
                    ]);
                }

                $appliedCode = $coupon->code;
                $discountAmount = $coupon->calculateDiscount($subtotal);
                $coupon->increment('used_count');
            }

            $totalAmount = max(0, $subtotal + $shippingCost - $discountAmount);

            $newOrder = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_postal_code' => $validated['shipping_postal_code'] ?? null,
                'shipping_method' => $shippingName,
                'shipping_cost' => $shippingCost,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'coupon_code' => $appliedCode,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $newOrder->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => (int) $item->product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => (int) $item->getSubtotal(),
                ]);

                // Kurangi stok produk secara langsung
                $item->product->decrement('stock', $item->quantity);
            }

            // Kosongkan keranjang belanja setelah checkout berhasil
            $this->cartService->clear();

            return $newOrder;
        });

        return redirect()
            ->route('checkout.success', $order->order_number)
            ->with('success', 'Pesanan Anda berhasil dibuat!');
    }

    /**
     * Tampilkan halaman sukses & invoice pembayaran.
     */
    public function success(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product'])
            ->firstOrFail();

        return view('checkout.success', [
            'order' => $order,
        ]);
    }
}
