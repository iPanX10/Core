<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Status Pesanan | CORE</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f6f9;
            color: #212529;
            font-family: Arial, sans-serif;
        }

        .result-card {
            max-width: 600px;
            margin: 40px auto;
            padding: 32px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .muted {
            color: #6c757d;
        }

        .order-number {
            padding: 18px;
            background: #f8f9fa;
            border-radius: 10px;
            overflow-wrap: anywhere;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .status-row:last-child {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #e9f7ef;
            color: #198754;
            font-size: 12px;
            font-weight: 700;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #842029;
        }

        @media (max-width: 576px) {
            .result-card {
                margin: 16px 10px;
                padding: 22px;
            }

            .status-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>

<body>
    @php
        $statusLabels = [
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $paymentLabels = [
            'unpaid' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar',
        ];

        $status = $statusLabels[$order->status] ?? 'Tidak diketahui';

        $paymentStatus = $paymentLabels[$order->payment_status]
            ?? 'Tidak diketahui';

        $isCancelled = $order->status === 'cancelled';
    @endphp

    <main class="result-card">
        <header class="text-center mb-4">
            <div class="brand">CORE</div>

            <div class="muted small">
                Computer Hardware Store
            </div>

            <h4 class="fw-bold mt-4">
                Status Pesanan
            </h4>

            <p class="muted mb-0">
                Berikut status pesanan dan pembayaran Anda.
            </p>
        </header>

        <section class="order-number text-center mb-4">
            <div class="muted small">Nomor Pesanan</div>

            <div class="fw-bold fs-5">
                {{ $order->order_number }}
            </div>
        </section>

        <section class="mb-4">
            <div class="status-row">
                <strong>Status Pemesanan</strong>

                <span class="status {{ $isCancelled ? 'status-cancelled' : '' }}">
                    {{ $status }}
                </span>
            </div>

            <div class="status-row">
                <strong>Status Pembayaran</strong>

                <span class="badge {{ $order->payment_status === 'paid' ? 'text-bg-success' : 'text-bg-warning' }}">
                    {{ $paymentStatus }}
                </span>
            </div>
        </section>

        <div class="text-center mt-4">
            <a
                href="{{ route('orders.history') }}"
                class="btn btn-dark"
            >
                Cari Pesanan Lain
            </a>

            <a
                href="{{ route('home') }}"
                class="btn btn-outline-dark"
            >
                Kembali ke Beranda
            </a>
        </div>
    </main>
</body>
</html>