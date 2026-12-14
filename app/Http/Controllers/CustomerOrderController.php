<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    /**
     * Tampilkan daftar seluruh pesanan milik pengguna yang sedang login.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $query = $user->orders()->with(['items.product'])->latest();

        $currentStatus = $request->query('status');
        $validStatuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];

        if ($currentStatus && in_array($currentStatus, $validStatuses, true)) {
            if ($currentStatus === 'completed') {
                $query->whereIn('status', ['completed', 'delivered']);
            } else {
                $query->where('status', $currentStatus);
            }
        }

        $search = $request->query('search');
        if ($search) {
            $query->where('order_number', 'like', "%{$search}%");
        }

        // Hitung jumlah pesanan untuk setiap tab status
        $baseCountsQuery = $user->orders();
        $counts = [
            'all' => (clone $baseCountsQuery)->count(),
            'pending' => (clone $baseCountsQuery)->where('status', 'pending')->count(),
            'processing' => (clone $baseCountsQuery)->where('status', 'processing')->count(),
            'shipped' => (clone $baseCountsQuery)->where('status', 'shipped')->count(),
            'completed' => (clone $baseCountsQuery)->whereIn('status', ['completed', 'delivered'])->count(),
            'cancelled' => (clone $baseCountsQuery)->where('status', 'cancelled')->count(),
        ];

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'currentStatus' => $currentStatus ?? 'all',
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan rincian dan status pelacakan pesanan tertentu.
     */
    public function show(string $orderNumber): View|RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product'])
            ->firstOrFail();

        // Otorisasi: Pastikan pesanan milik pengguna yang sedang login (kecuali admin)
        if (Auth::check()) {
            if ($order->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
            }
        } else {
            // Jika guest mengakses langsung via URL tanpa login
            return redirect()->route('orders.track')->with([
                'order_number' => $orderNumber,
                'info' => 'Silakan masukkan email pemesanan untuk membuka rincian pesanan Anda.',
            ]);
        }

        return view('orders.show', [
            'order' => $order,
            'isTracking' => false,
        ]);
    }

    /**
     * Halaman pelacakan pesanan publik (untuk guest maupun pengguna terdaftar).
     */
    public function track(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('POST') || ($request->has('order_number') && $request->has('customer_email'))) {
            $validated = $request->validate([
                'order_number' => ['required', 'string', 'max:50'],
                'customer_email' => ['required', 'email', 'max:100'],
            ]);

            $order = Order::where('order_number', trim($validated['order_number']))
                ->where('customer_email', trim($validated['customer_email']))
                ->with(['items.product'])
                ->first();

            if (! $order) {
                return back()
                    ->withInput()
                    ->with('error', 'Pesanan tidak ditemukan. Mohon periksa kembali Nomor Pesanan dan Email Anda.');
            }

            return view('orders.show', [
                'order' => $order,
                'isTracking' => true,
            ]);
        }

        return view('orders.track');
    }

    /**
     * Unggah bukti pembayaran oleh pembeli (baik yang login maupun guest via pelacakan).
     */
    public function uploadPaymentProof(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if (Auth::check()) {
            if ($order->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
                abort(403, 'Anda tidak memiliki hak akses untuk mengunggah bukti pembayaran pesanan ini.');
            }
        } else {
            $email = strtolower(trim((string) $request->input('customer_email', '')));
            if ($email === '' || $email !== strtolower($order->customer_email)) {
                abort(403, 'Verifikasi email diperlukan untuk mengunggah bukti pembayaran.');
            }
        }

        if ($order->payment_status === 'paid' || $order->status === 'cancelled') {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan yang sudah lunas atau dibatalkan.');
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'payment_proof.required' => 'Silakan pilih foto bukti transfer atau QRIS terlebih dahulu.',
            'payment_proof.image' => 'File bukti pembayaran harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran gambar maksimal adalah 3 MB.',
        ]);

        if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $order->update([
            'payment_proof' => $path,
            'payment_proof_uploaded_at' => now(),
        ]);

        if (Auth::check()) {
            return redirect()
                ->route('orders.show', $order->order_number)
                ->with('proof_success', 'Bukti pembayaran berhasil diunggah! Admin kami akan segera memverifikasi.');
        }

        return redirect()
            ->route('orders.track', [
                'order_number' => $order->order_number,
                'customer_email' => $order->customer_email,
            ])
            ->with('proof_success', 'Bukti pembayaran berhasil diunggah! Admin kami akan segera memverifikasi.');
    }
}
