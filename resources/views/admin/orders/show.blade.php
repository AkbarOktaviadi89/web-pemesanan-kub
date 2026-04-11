@extends('layouts.admin')
@section('title', 'Detail Pesanan - Admin')
@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.orders.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a>
            <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
        </div>
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-gray-900">{{ $order->order_number }}</h2>
                        @php $sc = ['pending'=>'yellow','paid'=>'blue','processing'=>'indigo','shipped'=>'purple','completed'=>'green','cancelled'=>'red','expired'=>'gray']; @endphp
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-{{ $sc[$order->status] ?? 'gray' }}-100 text-{{ $sc[$order->status] ?? 'gray' }}-700">{{ $order->status_label }}</span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p>Tanggal: {{ $order->created_at->format('d M Y, H:i') }}</p>
                        <p>Channel: {{ ($order->channel ?? 'online') === 'offline' ? 'Offline' : 'Online' }}</p>
                        @if ($order->paid_at)
                            <p>Dibayar: {{ $order->paid_at->format('d M Y, H:i') }} via {{ $order->payment_method ?? '-' }}</p>
                        @else
                            <p>Metode Bayar: {{ $order->payment_method ?? '-' }}</p>
                        @endif
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900 mb-4">Produk</h2>
                    <div class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <div class="py-3 flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-primary-100 rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                                        @if ($item->product && $item->product->image)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xl">🐟</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                        @php
                                            $qtyLabel = $item->quantity >= 1000 ? (rtrim(rtrim(number_format($item->quantity / 1000, 2, ',', '.'), '0'), ',') . ' kg') : (number_format($item->quantity, 0, ',', '.') . ' gram');
                                            $pricePerKg = (float) $item->price * 1000;
                                        @endphp
                                        <p class="text-sm text-gray-500">{{ $qtyLabel }} x Rp {{ number_format($pricePerKg, 0, ',', '.') }}/kg</p>
                                    </div>
                                </div>
                                <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <hr class="my-4">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Ongkir</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                        @if ($order->discount > 0)
                            <div class="flex justify-between text-green-600"><span>Diskon</span><span>-Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
                        @endif
                    </div>
                    <hr class="my-4">
                    <div class="flex justify-between text-lg font-bold"><span>Total</span><span class="text-primary-700">{{ $order->formatted_total }}</span></div>
                </div>

                <!-- Invoice Section - NEW -->
                @if($order->isPaid())
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-semibold text-gray-900">Invoice</h2>
                                <p class="text-sm text-gray-500">Pembayaran sudah diterima</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            LUNAS
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('invoice.show', $order) }}" class="inline-flex items-center px-3 py-1.5 text-sm border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Lihat
                        </a>
                        <a href="{{ route('invoice.download', $order) }}" class="inline-flex items-center px-3 py-1.5 text-sm bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download
                        </a>
                        <a href="{{ route('invoice.print', $order) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 text-sm border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Print
                        </a>
                    </div>
                </div>
                @endif
            </div>
            
            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900 mb-4">Pelanggan</h2>
                    <p class="font-medium">{{ optional($order->user)->name ?? $order->customer_name ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ optional($order->user)->email ?? $order->customer_email ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ optional($order->user)->phone ?? $order->customer_phone ?? '-' }}</p>
                </div>

                @if ($order->payment_proof_path)
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h2 class="font-semibold text-gray-900 mb-4">Bukti Transfer</h2>
                        <div class="rounded-2xl overflow-hidden border border-gray-200 bg-gray-50">
                            <img src="{{ asset('storage/' . $order->payment_proof_path) }}" alt="Bukti transfer" class="w-full max-h-[420px] object-contain bg-white">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Diunggah: {{ optional($order->payment_proof_uploaded_at)->format('d M Y, H:i') }}</p>
                        @if ($order->status === 'pending')
                            <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST" class="mt-4">
                                @csrf @method('PATCH')
                                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-6 rounded-xl">Konfirmasi Pembayaran</button>
                            </form>
                        @endif
                    </div>
                @elseif ($order->status === 'pending' && ($order->payment_method ?? '') === 'cash')
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h2 class="font-semibold text-gray-900 mb-4">Pembayaran</h2>
                        <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-6 rounded-xl">Tandai Lunas (Cash)</button>
                        </form>
                    </div>
                @endif
                
                @if ($order->shippingAddress)
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h2 class="font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                        <p class="font-medium">{{ $order->shippingAddress->recipient_name }}</p>
                        <p class="text-sm text-gray-600">{{ $order->shippingAddress->phone }}</p>
                        <p class="text-sm text-gray-600 mt-2">{{ $order->shippingAddress->full_address }}</p>
                    </div>
                @endif
                
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900 mb-4">Update Status</h2>
                    @if (in_array($order->status, ['pending', 'paid', 'processing', 'shipped']))
                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-4">
                            @csrf @method('PATCH')
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                @if($order->status === 'pending')
                                    <option value="paid">Konfirmasi Bayar</option>
                                    <option value="cancelled">Batalkan</option>
                                @endif
                                @if($order->status !== 'pending')
                                    <option value="processing" {{ $order->status == 'paid' ? 'selected' : '' }}>Proses</option>
                                    <option value="shipped">Kirim</option>
                                    <option value="completed">Selesai</option>
                                    <option value="cancelled">Batalkan</option>
                                @endif
                            </select>
                            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">Update Status</button>
                        </form>
                    @else
                        <p class="text-sm text-gray-500">Status tidak dapat diubah</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
