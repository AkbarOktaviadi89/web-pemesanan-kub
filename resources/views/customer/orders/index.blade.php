@extends('layouts.app')

@section('title', 'Pesanan Saya - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Pesanan Saya</h1>

        @if($orders->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm">
            <div class="text-6xl mb-4">📦</div>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Pesanan</h2>
            <p class="text-gray-600 mb-6">Anda belum memiliki pesanan</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition-colors">Mulai Belanja</a>
        </div>
        @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            <p class="font-mono font-semibold text-gray-900">{{ $order->order_number }}</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            @php $statusColors = ['pending'=>'yellow','paid'=>'blue','processing'=>'indigo','shipped'=>'purple','completed'=>'green','cancelled'=>'red','expired'=>'gray']; @endphp
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-{{ $statusColors[$order->status] ?? 'gray' }}-100 text-{{ $statusColors[$order->status] ?? 'gray' }}-700">{{ $order->status_label }}</span>
                            <a href="{{ route('customer.orders.show', $order) }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">Detail →</a>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="flex -space-x-2">
                            @foreach($order->items->take(3) as $item)
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-primary-50 rounded-lg border-2 border-white overflow-hidden">
                                @if($item->product && $item->product->image)<img src="{{ $item->product->image_url }}" class="w-full h-full object-cover">@else<div class="w-full h-full flex items-center justify-center text-lg">🐟</div>@endif
                            </div>
                            @endforeach
                            @if($order->items->count() > 3)<div class="w-12 h-12 bg-gray-100 rounded-lg border-2 border-white flex items-center justify-center text-sm text-gray-600">+{{ $order->items->count() - 3 }}</div>@endif
                        </div>
                        <div class="flex-1"><p class="text-sm text-gray-600">{{ $order->items->count() }} produk</p></div>
                        <div class="text-right"><p class="text-lg font-bold text-primary-700">{{ $order->formatted_total }}</p></div>
                    </div>
                    @if($order->status === 'pending' && $order->xendit_invoice_url)
                    <div class="mt-4 flex space-x-3">
                        <a href="{{ $order->xendit_invoice_url }}" target="_blank" class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg text-center transition-colors">Bayar Sekarang</a>
                        <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button type="submit" class="px-4 py-2 border border-red-300 text-red-600 font-medium rounded-lg hover:bg-red-50 transition-colors">Batalkan</button></form>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
        @endif
    </div>
</section>
@endsection
