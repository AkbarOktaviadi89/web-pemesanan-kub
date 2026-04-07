<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Invoice {{ $order->order_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-white">
    <!-- Print Controls -->
    <div class="no-print fixed top-4 right-4 flex gap-3 z-50">
        <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors shadow-lg">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Print Invoice
        </button>
        <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors shadow-lg">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="max-w-4xl mx-auto p-8">
        <!-- Header -->
        <div class="flex justify-between items-start pb-6 mb-6 border-b-4 border-primary-700">
            <div>
                <h1 class="text-2xl font-bold text-primary-700">KELOMPOK USAHA BERSAMA BAHARI</h1>
                <p class="text-sm text-gray-500">Kelompok Usaha Bersama Bahari - Ikan Teri Berkualitas</p>
                <div class="text-xs text-gray-600 space-y-0.5">
                    <p>Jl. Pantai Nelayan No. 123</p>
                    <p>Desa Bahari, Kec. Pesisir</p>
                    <p>Lampung, Indonesia 35000</p>
                    <p>Telp: (0721) 123-4567 | Email: info@kubbahari.com</p>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-3xl font-bold text-primary-700 mb-3">INVOICE</h2>
                <div class="text-sm text-gray-600 space-y-1">
                    <p><span class="font-medium">No:</span> {{ $order->order_number }}</p>
                    <p><span class="font-medium">Tanggal:</span> {{ $order->created_at->format('d F Y') }}</p>
                    <p><span class="font-medium">Jatuh Tempo:</span> {{ $order->created_at->addDays(1)->format('d F Y') }}</p>
                </div>
                <span class="inline-flex mt-3 px-4 py-1.5 text-xs font-semibold rounded-full bg-green-100 text-green-700 border border-green-200">
                    {{ $order->status_label }}
                </span>
            </div>
        </div>

        <!-- Customer & Shipping Info -->
        <div class="grid grid-cols-2 gap-8 mb-6 p-4 bg-gray-50 rounded-lg">
            <div>
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Ditagihkan Kepada</h3>
                <div class="text-sm">
                    <p class="font-semibold text-gray-900">{{ $order->user->name }}</p>
                    <p class="text-gray-600">{{ $order->user->email }}</p>
                    @if($order->user->phone)
                    <p class="text-gray-600">Telp: {{ $order->user->phone }}</p>
                    @endif
                    @if($order->user->address)
                    <p class="text-gray-600 mt-1">{{ $order->user->address }}</p>
                    @endif
                </div>
            </div>
            <div>
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Dikirim Ke</h3>
                @if($order->shippingAddress)
                <div class="text-sm">
                    <p class="font-semibold text-gray-900">{{ $order->shippingAddress->recipient_name }}</p>
                    <p class="text-gray-600">{{ $order->shippingAddress->address }}</p>
                    <p class="text-gray-600">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->province }}</p>
                    <p class="text-gray-600">{{ $order->shippingAddress->postal_code }}</p>
                    <p class="text-gray-600">Telp: {{ $order->shippingAddress->phone }}</p>
                </div>
                @else
                <p class="text-sm text-gray-500 italic">Alamat tidak tersedia</p>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <table class="w-full mb-6">
            <thead>
                <tr class="bg-primary-700 text-white text-xs">
                    <th class="px-4 py-3 text-left rounded-tl-lg">No</th>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3 text-center">Qty</th>
                    <th class="px-4 py-3 text-right rounded-tr-lg">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @foreach($order->items as $index => $item)
                <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                    <td class="px-4 py-3 text-gray-600">{{ $index + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-primary-700">{{ $item->product_name }}</td>
                    @php
                        $qtyLabel = $item->quantity >= 1000 ? (rtrim(rtrim(number_format($item->quantity / 1000, 2, ',', '.'), '0'), ',') . ' kg') : (number_format($item->quantity, 0, ',', '.') . ' gram');
                        $pricePerKg = (float) $item->price * 1000;
                    @endphp
                    <td class="px-4 py-3 text-gray-600 text-right">Rp {{ number_format($pricePerKg, 0, ',', '.') }}/kg</td>
                    <td class="px-4 py-3 text-gray-600 text-center">{{ $qtyLabel }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary Section -->
        <div class="grid grid-cols-2 gap-8 mb-6">
            <div class="space-y-3">
                @if($order->notes)
                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <h4 class="text-xs font-semibold text-yellow-800 mb-1">📝 Catatan Pesanan</h4>
                    <p class="text-xs text-yellow-700">{{ $order->notes }}</p>
                </div>
                @endif

                @if($order->tracking_number)
                <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <h4 class="text-xs font-semibold text-blue-800 mb-1">🚚 Nomor Resi</h4>
                    <p class="font-mono text-sm font-bold text-blue-700">{{ $order->tracking_number }}</p>
                </div>
                @endif

                @if($order->isPaid())
                <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                    <h4 class="text-xs font-semibold text-green-800 mb-1">✓ Pembayaran</h4>
                    <div class="text-xs text-green-700 space-y-0.5">
                        <p><strong>Status:</strong> LUNAS</p>
                        @if($order->payment_method)
                        <p><strong>Metode:</strong> {{ strtoupper($order->payment_method) }}</p>
                        @endif
                        @if($order->paid_at)
                        <p><strong>Tanggal:</strong> {{ $order->paid_at->format('d F Y, H:i') }} WIB</p>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Ongkos Kirim</span>
                    <span class="text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                @if($order->discount > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">Diskon</span>
                    <span class="text-green-600">- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                </div>
                @endif
                <hr class="border-gray-200">
                <div class="flex justify-between pt-2">
                    <span class="font-bold text-gray-900">TOTAL</span>
                    <span class="font-bold text-lg text-primary-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="border-t border-gray-200 pt-6 text-center">
            <p class="text-xs text-gray-500 mb-1">
                Invoice ini sah dan diproses secara elektronik oleh sistem Kelompok Usaha Bersama Bahari.
            </p>
            <p class="text-xs text-gray-500 mb-4">
                Jika ada pertanyaan, silakan hubungi kami di info@kubbahari.com atau (0721) 123-4567
            </p>
            <p class="font-semibold text-primary-700">
                Terima kasih atas kepercayaan Anda! 🙏
            </p>
        </div>
    </div>

    <script>
        // Auto-trigger print dialog
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
