<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kelompok Usaha Bersama Bahari - E-Commerce Ikan Teri')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#e6f0f5', 100: '#cce1eb', 200: '#99c3d7', 300: '#66a5c3', 400: '#3387af', 500: '#2E86AB', 600: '#256b89', 700: '#1E3A5F', 800: '#142840', 900: '#0a1420' },
                        accent: { 400: '#4ECDC4', 500: '#3DBDB4' }
                    },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div id="app" class="min-h-screen flex flex-col">
        @include('partials.navbar')
        <main class="flex-grow">
            @yield('content')
        </main>
        @include('partials.footer')
    </div>
    @auth
        @php
            $cartCount = optional(\App\Models\Cart::where('user_id', auth()->id())->withCount('items')->first())->items_count ?? 0;
        @endphp
        <script>window.__cartCount = {{ (int) $cartCount }};</script>
    @else
        <script>window.__cartCount = 0;</script>
    @endauth

    <div x-data="{
        open: false,
        type: 'success',
        message: '',
        show(payload) {
            this.type = payload.type || 'success';
            this.message = payload.message || '';
            this.open = true;
            clearTimeout(this._t);
            this._t = setTimeout(() => this.open = false, 2200);
        },
        init() {
            window.addEventListener('toast', (e) => this.show(e.detail || {}));
            @if(session('success'))
                this.show({ type: 'success', message: @json(session('success')) });
            @endif
            @if(session('error'))
                this.show({ type: 'error', message: @json(session('error')) });
            @endif
        }
    }" x-init="init()" class="fixed inset-0 pointer-events-none z-[9999] flex items-center justify-center">
        <div x-show="open" x-transition.opacity.duration.150ms x-cloak class="pointer-events-auto">
            <div class="px-5 py-4 rounded-2xl shadow-xl border text-sm font-semibold"
                 :class="type === 'success' ? 'bg-green-600 text-white border-green-700' : 'bg-red-600 text-white border-red-700'">
                <span x-text="message"></span>
            </div>
        </div>
    </div>

    <div x-data="{
        open: false,
        action: '',
        productName: '',
        unit: 'gram',
        amount: 100,
        presetGrams: [],
        openFor(payload) {
            this.action = payload.action || '';
            this.productName = payload.name || 'Produk';
            const defaultWeight = Number(payload.defaultWeight || 100);
            const base = [100, 250, 300, 500, defaultWeight].filter((v) => Number.isFinite(v) && v > 0);
            const unique = Array.from(new Set(base)).sort((a, b) => a - b);
            this.presetGrams = unique;
            this.unit = 'gram';
            this.amount = defaultWeight;
            this.open = true;
        },
        close() {
            this.open = false;
        },
        setGram(g) {
            this.unit = 'gram';
            this.amount = Number(g);
        },
        setKg(k) {
            this.unit = 'kg';
            this.amount = Number(k);
        },
        init() {
            window.addEventListener('quick-add-open', (e) => this.openFor(e.detail || {}));
            window.addEventListener('cart-added', () => {
                if (this.open) this.close();
            });
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.open) this.close();
            });
        }
    }" x-init="init()" x-cloak class="fixed inset-0 z-[9998]" x-show="open">
        <div class="absolute inset-0 bg-black/50" @click="close()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div class="min-w-0">
                        <div class="text-sm text-gray-500">Pilih ukuran</div>
                        <div class="text-lg font-bold text-gray-900 truncate" x-text="productName"></div>
                    </div>
                    <button type="button" class="w-10 h-10 rounded-xl hover:bg-gray-100 flex items-center justify-center" @click="close()">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form method="POST" :action="action" class="p-5 space-y-4">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                    <div class="flex flex-wrap items-center gap-2">
                        <template x-for="g in presetGrams" :key="g">
                            <button type="button" @click="setGram(g)" class="px-3 py-1.5 rounded-full border text-sm font-semibold transition-colors"
                                    :class="unit === 'gram' && Number(amount) === Number(g) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                                <span x-text="`${g}g`"></span>
                            </button>
                        </template>
                        <button type="button" @click="setKg(1)" class="px-3 py-1.5 rounded-full border text-sm font-semibold transition-colors"
                                :class="unit === 'kg' && Number(amount) === 1 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                            1kg
                        </button>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                            <select name="unit" x-model="unit" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <option value="gram">gram</option>
                                <option value="kg">kg</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                            <input type="number" name="amount" x-model="amount" :step="unit === 'kg' ? 0.1 : 1" :min="unit === 'kg' ? 0.1 : 1" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <div class="text-xs text-gray-500 mt-1">Klik opsi cepat atau isi manual</div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3.5 px-6 rounded-xl transition-colors flex items-center justify-center">
                        Tambah ke Keranjang
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    (function () {
        function dispatchToast(type, message) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: type, message: message } }));
        }

        function dispatchCartCount(count) {
            window.dispatchEvent(new CustomEvent('cart-count', { detail: { count: count } }));
        }

        document.addEventListener('submit', async function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const action = form.getAttribute('action') || '';
            if (!action.includes('/cart/add/')) return;

            e.preventDefault();

            try {
                const res = await fetch(action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: new FormData(form)
                });

                if (res.status === 401) {
                    window.location.href = '{{ route('login') }}';
                    return;
                }

                const data = await res.json().catch(() => null);
                if (!res.ok || !data) {
                    dispatchToast('error', 'Gagal menambahkan ke keranjang');
                    return;
                }

                if (data.success) {
                    dispatchToast('success', data.message || 'Berhasil ditambahkan ke keranjang');
                    if (typeof data.cart_count === 'number') {
                        dispatchCartCount(data.cart_count);
                    }
                    window.dispatchEvent(new CustomEvent('cart-added', { detail: { action: action } }));
                } else {
                    dispatchToast('error', data.message || 'Gagal menambahkan ke keranjang');
                }
            } catch (err) {
                dispatchToast('error', 'Gagal menambahkan ke keranjang');
            }
        });

        dispatchCartCount(window.__cartCount || 0);
    })();
    </script>
    @stack('scripts')
</body>
</html>
