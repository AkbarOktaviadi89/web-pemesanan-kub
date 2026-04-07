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
