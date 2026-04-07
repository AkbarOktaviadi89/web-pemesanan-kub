@extends('layouts.app')

@section('title', 'Invoice ' . $order->order_number . ' - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button & Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center text-gray-600 hover:text-primary-600">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Detail Pesanan
            </a>
            <div class="flex gap-3">
                <a href="{{ route('invoice.print', $order) }}" target="_blank" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Print
                </a>
                <a href="{{ route('invoice.download', $order) }}" 
                   class="inline-flex items-center px-4 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>

        <!-- Invoice Card -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <!-- Header -->
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6">
                    <div>
                        <h1 class="text-2xl font-bold text-primary-700 mb-1">KELOMPOK USAHA BERSAMA BAHARI</h1>
                        <p class="text-sm text-gray-500 mb-3">Kelompok Usaha Bersama Bahari - Ikan Teri Berkualitas</p>
                        <div class="text-sm text-gray-600 space-y-0.5">
                            <p>Jl. Pantai Nelayan No. 123</p>
                            <p>Desa Bahari, Kec. Pesisir</p>
                            <p>Lampung, Indonesia 35000</p>
                            <p>Telp: (0721) 123-4567</p>
                            <p>Email: info@kubbahari.com</p>
                        </div>
                    </div>
                    <div class="text-left sm:text-right">
                        <h2 class="text-3xl font-bold text-primary-700 mb-3">INVOICE</h2>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p><span class="font-medium">No:</span> {{ $order->order_number }}</p>
                            <p><span class="font-medium">Tanggal:</span> {{ $order->created_at->format('d F Y') }}</p>
                            <p><span class="font-medium">Jatuh Tempo:</span> {{ $order->created_at->addDays(1)->format('d F Y') }}</p>
                        </div>
                        @php 
                            $statusColors = [
                                'pending' => 'yellow',
                                'paid' => 'blue',
                                'processing' => 'indigo',
                                'shipped' => 'purple',
                                'completed' => 'green',
                                'cancelled' => 'red',
                                'expired' => 'gray'
                            ];
                            $color = $statusColors[$order->status] ?? 'gray';
                        @endphp
                        <span class="inline-flex mt-3 px-4 py-1.5 text-sm font-semibold rounded-full bg-{{ $color }}-100 text-{{ $color }}-700">
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer & Shipping Info -->
            <div class="p-6 sm:p-8 border-b border-gray-100 bg-gray-50">
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Ditagihkan Kepada</h3>
                        <div class="text-sm text-gray-700">
                            <p class="font-semibold text-gray-900">{{ $order->user->name }}</p>
                            <p>{{ $order->user->email }}</p>
                            @if($order->user->phone)
                                <p>Telp: {{ $order->user->phone }}</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Dikirim Ke</h3>
                        @if($order->shippingAddress)
                        <div class="text-sm text-gray-700">
                            <p class="font-semibold text-gray-900">{{ $order->shippingAddress->recipient_name }}</p>
                            <p>{{ $order->shippingAddress->address }}</p>
                            <p>{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->province }}</p>
                            <p>{{ $order->shippingAddress->postal_code }}</p>
                            <p>Telp: {{ $order->shippingAddress->phone }}</p>
                        </div>
                        @else
                        <p class="text-sm text-gray-500 italic">Alamat tidak tersedia</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-primary-700 text-white text-sm">
                                <th class="px-4 py-3 text-left rounded-tl-lg">No</th>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-right">Harga</th>
                                <th class="px-4 py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-right rounded-tr-lg">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $index => $item)
                            <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->product_name }}</td>
                                @php
                                    $qtyLabel = $item->quantity >= 1000 ? (rtrim(rtrim(number_format($item->quantity / 1000, 2, ',', '.'), '0'), ',') . ' kg') : (number_format($item->quantity, 0, ',', '.') . ' gram');
                                    $pricePerKg = (float) $item->price * 1000;
                                @endphp
                                <td class="px-4 py-3 text-sm text-gray-600 text-right">Rp {{ number_format($pricePerKg, 0, ',', '.') }}/kg</td>
                                <td class="px-4 py-3 text-sm text-gray-600 text-center">{{ $qtyLabel }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary Section -->
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        @if($order->notes)
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-yellow-800 mb-1">📝 Catatan Pesanan</h4>
                            <p class="text-sm text-yellow-700">{{ $order->notes }}</p>
                        </div>
                        @endif

                        @if($order->tracking_number)
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-blue-800 mb-1">🚚 Nomor Resi Pengiriman</h4>
                            <p class="font-mono text-lg font-bold text-blue-700">{{ $order->tracking_number }}</p>
                        </div>
                        @endif
                    </div>

                    <div>
                        <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Ongkos Kirim</span>
                                <span class="text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                            </div>
                            @if($order->discount > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Diskon</span>
                                <span class="text-green-600">- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            <hr class="my-2 border-gray-200">
                            <div class="flex justify-between">
                                <span class="font-bold text-gray-900">TOTAL</span>
                                <span class="font-bold text-xl text-primary-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            @if($order->isPaid())
            <div class="p-6 sm:p-8 bg-green-50 border-b border-green-100">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold text-green-800">Pembayaran Berhasil</h4>
                        <div class="text-sm text-green-700 mt-1 space-y-0.5">
                            @if($order->payment_method)
                            <p><span class="font-medium">Metode:</span> {{ strtoupper($order->payment_method) }}</p>
                            @endif
                            @if($order->paid_at)
                            <p><span class="font-medium">Tanggal:</span> {{ $order->paid_at->format('d F Y, H:i') }} WIB</p>
                            @endif
                            @if($order->xendit_invoice_id)
                            <p><span class="font-medium">ID Transaksi:</span> {{ $order->xendit_invoice_id }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Footer -->
            <div class="p-6 sm:p-8 text-center">
                <p class="text-sm text-gray-500 mb-2">
                    Invoice ini sah dan diproses secara elektronik oleh sistem Kelompok Usaha Bersama Bahari.
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    Jika ada pertanyaan, silakan hubungi kami di 
                    <a href="mailto:info@kubbahari.com" class="text-primary-600 hover:underline">info@kubbahari.com</a> 
                    atau (0721) 123-4567
                </p>
                <p class="font-semibold text-primary-700 text-lg">
                    Terima kasih atas kepercayaan Anda! 🙏
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
