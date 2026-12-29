<div style="display: flex; flex-direction: column; gap: 1rem;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.875rem; padding: 0.9rem 1rem; font-size: 0.875rem;">
        <div>
            <span style="color: #64748b; display: block; font-size: 0.75rem;">No. Pesanan</span>
            <strong style="color: #0f172a;">{{ $order->order_number }}</strong>
        </div>
        <div>
            <span style="color: #64748b; display: block; font-size: 0.75rem;">Total Tagihan</span>
            <strong style="color: #4f46e5;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
        </div>
        <div>
            <span style="color: #64748b; display: block; font-size: 0.75rem;">Pelanggan</span>
            <strong style="color: #0f172a;">{{ $order->customer_name }}</strong>
        </div>
        <div>
            <span style="color: #64748b; display: block; font-size: 0.75rem;">Waktu Unggah</span>
            <strong style="color: #0f172a;">
                {{ $order->payment_proof_uploaded_at ? $order->payment_proof_uploaded_at->format('d M Y, H:i') . ' WIB' : '-' }}
            </strong>
        </div>
    </div>

    @if ($order->payment_proof)
        <div style="border-radius: 1rem; overflow: hidden; border: 1px solid #e2e8f0; background: #f1f5f9; text-align: center; padding: 0.5rem;">
            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" title="Buka gambar ukuran penuh">
                <img
                    src="{{ asset('storage/' . $order->payment_proof) }}"
                    alt="Bukti Pembayaran {{ $order->order_number }}"
                    style="max-height: 420px; width: auto; margin: 0 auto; border-radius: 0.65rem; object-fit: contain;"
                >
            </a>
        </div>
        <p style="font-size: 0.8rem; color: #64748b; text-align: center; margin: 0;">
            Klik gambar di atas untuk membuka ukuran penuh di tab baru.
        </p>
    @else
        <div style="padding: 1.5rem; text-align: center; background: #fef3c7; border: 1px solid #fde68a; border-radius: 0.875rem; color: #92400e; font-size: 0.875rem; font-weight: 600;">
            Pelanggan belum mengunggah foto bukti pembayaran.
        </div>
    @endif
</div>
