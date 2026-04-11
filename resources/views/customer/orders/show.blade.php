@extends('layouts.app')

@section('title', 'Detail Pesanan - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('customer.orders') }}" class="inline-flex items-center text-gray-600 hover:text-primary-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Pesanan
        </a>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-gray-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">No. Pesanan</p>
                        <p class="font-mono text-xl font-bold text-gray-900">{{ $order->order_number }}</p>
                    </div>
                    @php $statusColors = ['pending'=>'yellow','paid'=>'blue','processing'=>'indigo','shipped'=>'purple','completed'=>'green','cancelled'=>'red','expired'=>'gray']; @endphp
                    <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full bg-{{ $statusColors[$order->status] ?? 'gray' }}-100 text-{{ $statusColors[$order->status] ?? 'gray' }}-700">{{ $order->status_label }}</span>
                </div>
            </div>
            
            <!-- Timeline -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between text-sm">
                    <div class="text-center"><div class="w-8 h-8 rounded-full {{ $order->created_at ? 'bg-green-500' : 'bg-gray-300' }} text-white flex items-center justify-center mx-auto mb-2"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg></div><p class="text-gray-600">Pesanan Dibuat</p><p class="text-xs text-gray-400">{{ $order->created_at->format('d/m H:i') }}</p></div>
                    <div class="flex-1 h-1 mx-2 {{ $order->paid_at ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                    <div class="text-center"><div class="w-8 h-8 rounded-full {{ $order->paid_at ? 'bg-green-500' : 'bg-gray-300' }} text-white flex items-center justify-center mx-auto mb-2">@if($order->paid_at)<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>@else<span class="text-xs">2</span>@endif</div><p class="text-gray-600">Dibayar</p>@if($order->paid_at)<p class="text-xs text-gray-400">{{ $order->paid_at->format('d/m H:i') }}</p>@endif</div>
                    <div class="flex-1 h-1 mx-2 {{ $order->shipped_at ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                    <div class="text-center"><div class="w-8 h-8 rounded-full {{ $order->shipped_at ? 'bg-green-500' : 'bg-gray-300' }} text-white flex items-center justify-center mx-auto mb-2">@if($order->shipped_at)<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>@else<span class="text-xs">3</span>@endif</div><p class="text-gray-600">Dikirim</p>@if($order->shipped_at)<p class="text-xs text-gray-400">{{ $order->shipped_at->format('d/m H:i') }}</p>@endif</div>
                    <div class="flex-1 h-1 mx-2 {{ $order->completed_at ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                    <div class="text-center"><div class="w-8 h-8 rounded-full {{ $order->completed_at ? 'bg-green-500' : 'bg-gray-300' }} text-white flex items-center justify-center mx-auto mb-2">@if($order->completed_at)<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>@else<span class="text-xs">4</span>@endif</div><p class="text-gray-600">Selesai</p>@if($order->completed_at)<p class="text-xs text-gray-400">{{ $order->completed_at->format('d/m H:i') }}</p>@endif</div>
                </div>
            </div>

            <!-- Items -->
            <div class="p-6 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900 mb-4">Produk</h3>
                <div class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                    <div class="py-4 flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-50 rounded-lg overflow-hidden flex-shrink-0">
                            @if($item->product && $item->product->image)<img src="{{ $item->product->image_url }}" class="w-full h-full object-cover">@else<div class="w-full h-full flex items-center justify-center text-2xl">🐟</div>@endif
                        </div>
                        @php
                            $qtyLabel = $item->quantity >= 1000 ? (rtrim(rtrim(number_format($item->quantity / 1000, 2, ',', '.'), '0'), ',') . ' kg') : (number_format($item->quantity, 0, ',', '.') . ' gram');
                            $pricePerKg = (float) $item->price * 1000;
                            $originalPerKg = $item->original_price ? ((float) $item->original_price * 1000) : null;
                        @endphp
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ $item->product_name }}</h4>
                            <p class="text-sm text-gray-500">
                                {{ $qtyLabel }} x Rp {{ number_format($pricePerKg, 0, ',', '.') }}/kg
                                @if($originalPerKg && (float) $item->discount_percent > 0)
                                    <span class="ml-2 text-xs text-gray-400 line-through">Rp {{ number_format($originalPerKg, 0, ',', '.') }}/kg</span>
                                @endif
                            </p>
                        </div>
                        <div class="text-right"><span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span></div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($order->status === 'completed')
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-900 mb-4">Penilaian Produk</h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="bg-white rounded-2xl p-5 border border-gray-100">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $item->product_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $item->review ? 'Sudah dinilai' : 'Belum dinilai' }}</div>
                                </div>
                            </div>

                            @if($item->review)
                                <div class="mt-3 flex items-center gap-2 text-sm text-gray-700">
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= (int) $item->review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        @endfor
                                    </div>
                                    <span>{{ (int) $item->review->rating }}/5</span>
                                </div>
                                @if($item->review->comment)
                                    <p class="text-sm text-gray-700 mt-2">{{ $item->review->comment }}</p>
                                @endif
                            @else
                                <form action="{{ route('reviews.store') }}" method="POST" class="mt-4 space-y-3">
                                    @csrf
                                    <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                                        <select name="rating" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">
                                            <option value="5">5 - Sangat Puas</option>
                                            <option value="4">4 - Puas</option>
                                            <option value="3">3 - Cukup</option>
                                            <option value="2">2 - Kurang</option>
                                            <option value="1">1 - Buruk</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Ulasan (Opsional)</label>
                                        <textarea name="comment" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="Tulis ulasan Anda..."></textarea>
                                    </div>
                                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 px-5 rounded-xl">Kirim Penilaian</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Summary -->
            <div class="p-6">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-600">Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-600">Ongkos Kirim</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                    @if($order->discount > 0)<div class="flex justify-between text-green-600"><span>Diskon</span><span>-Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>@endif
                </div>
                <hr class="my-4">
                <div class="flex justify-between text-lg font-bold"><span>Total</span><span class="text-primary-700">{{ $order->formatted_total }}</span></div>
            </div>
        </div>

        <!-- Invoice Section - NEW -->
        @if($order->isPaid())
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-primary-50 to-blue-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Invoice Pesanan</h3>
                            <p class="text-sm text-gray-500">Unduh atau cetak invoice untuk bukti transaksi</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('invoice.show', $order) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Lihat Invoice
                    </a>
                    <a href="{{ route('invoice.download', $order) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download PDF
                    </a>
                    <a href="{{ route('invoice.print', $order) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Shipping Address -->
        @if($order->shippingAddress)
        <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
            <h3 class="font-semibold text-gray-900 mb-4">Alamat Pengiriman</h3>
            <p class="font-medium text-gray-900">{{ $order->shippingAddress->recipient_name }}</p>
            <p class="text-gray-600">{{ $order->shippingAddress->phone }}</p>
            <p class="text-gray-600 mt-2">{{ $order->shippingAddress->address }}</p>
            <p class="text-gray-600">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->province }} {{ $order->shippingAddress->postal_code }}</p>
        </div>
        @endif

        @if($order->status === 'pending' && $order->payment_method === 'transfer' && $order->channel === 'online')
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-900 mb-2">Pembayaran Transfer</h3>
            <p class="text-sm text-gray-600">Upload bukti transfer untuk verifikasi admin.</p>

            @if($order->payment_proof_path)
                <div class="mt-4">
                    <div class="text-sm font-semibold text-gray-900 mb-2">Bukti Transfer</div>
                    <div class="rounded-2xl overflow-hidden border border-gray-200 bg-gray-50">
                        <img src="{{ asset('storage/' . $order->payment_proof_path) }}" alt="Bukti transfer" class="w-full max-h-[420px] object-contain bg-white">
                    </div>
                    <div class="text-xs text-gray-500 mt-2">Diunggah: {{ optional($order->payment_proof_uploaded_at)->format('d M Y, H:i') }}</div>
                </div>
            @endif

            <form action="{{ route('customer.orders.payment-proof', $order) }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                @csrf
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $order->payment_proof_path ? 'Ganti Bukti Transfer (JPG/PNG/WebP)' : 'Upload Bukti Transfer (JPG/PNG/WebP)' }}</label>
                    <input type="file" name="payment_proof" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white" {{ $order->payment_proof_path ? '' : 'required' }}>
                    @error('payment_proof')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full sm:w-auto bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-6 rounded-xl transition-colors">{{ $order->payment_proof_path ? 'Ganti Bukti' : 'Kirim Bukti' }}</button>
            </form>

            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')" class="mt-4">
                @csrf
                <button type="submit" class="w-full border border-red-300 text-red-600 font-semibold py-3 px-6 rounded-xl hover:bg-red-50 transition-colors">Batalkan Pesanan</button>
            </form>
        </div>
        @endif
    </div>
</section>
@endsection
