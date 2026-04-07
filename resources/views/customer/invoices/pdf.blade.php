<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #333;
            background: #fff;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
        }
        
        /* Header */
        .invoice-header {
            display: table;
            width: 100%;
            margin-bottom: 25px;
            border-bottom: 3px solid #1e40af;
            padding-bottom: 20px;
        }
        
        .company-info {
            display: table-cell;
            width: 55%;
            vertical-align: top;
        }
        
        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 3px;
        }
        
        .company-tagline {
            font-size: 10px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .company-details {
            font-size: 9px;
            color: #555;
            line-height: 1.6;
        }
        
        .invoice-title-section {
            display: table-cell;
            width: 45%;
            text-align: right;
            vertical-align: top;
        }
        
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
        }
        
        .invoice-meta {
            font-size: 10px;
            color: #333;
            line-height: 1.8;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 8px;
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        
        /* Info Sections */
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-box {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 15px;
        }
        
        .info-box:last-child {
            padding-right: 0;
            padding-left: 15px;
        }
        
        .info-title {
            font-size: 9px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-content {
            font-size: 10px;
            color: #374151;
            line-height: 1.6;
        }
        
        .info-content strong {
            color: #111827;
        }
        
        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .items-table th {
            background-color: #1e40af;
            color: #fff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 10px 8px;
            text-align: left;
        }
        
        .items-table th:last-child,
        .items-table th:nth-child(3),
        .items-table th:nth-child(4) {
            text-align: right;
        }
        
        .items-table th:nth-child(4) {
            text-align: center;
        }
        
        .items-table td {
            padding: 10px 8px;
            font-size: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .items-table td:last-child,
        .items-table td:nth-child(3) {
            text-align: right;
        }
        
        .items-table td:nth-child(4) {
            text-align: center;
        }
        
        .items-table tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        .product-name {
            font-weight: 600;
            color: #1e40af;
        }
        
        /* Summary Section */
        .summary-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .summary-notes {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 20px;
        }
        
        .summary-totals {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f9fafb;
            border-radius: 5px;
        }
        
        .totals-table td {
            padding: 8px 12px;
            font-size: 10px;
        }
        
        .totals-table td:last-child {
            text-align: right;
            font-weight: 500;
        }
        
        .totals-table .total-row td {
            background-color: #1e40af;
            color: #fff;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Info Boxes */
        .info-box-styled {
            padding: 10px 12px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .info-box-warning {
            background-color: #fef3c7;
            border: 1px solid #fcd34d;
        }
        
        .info-box-info {
            background-color: #dbeafe;
            border: 1px solid #93c5fd;
        }
        
        .info-box-success {
            background-color: #dcfce7;
            border: 1px solid #86efac;
        }
        
        .info-box-styled .title {
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .info-box-styled .content {
            font-size: 9px;
            line-height: 1.5;
        }
        
        .info-box-warning .title { color: #92400e; }
        .info-box-warning .content { color: #a16207; }
        
        .info-box-info .title { color: #1e40af; }
        .info-box-info .content { color: #1d4ed8; font-family: monospace; font-size: 11px; font-weight: bold; }
        
        .info-box-success .title { color: #166534; }
        .info-box-success .content { color: #15803d; }
        
        /* Footer */
        .invoice-footer {
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
            text-align: center;
            margin-top: 20px;
        }
        
        .footer-text {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 3px;
        }
        
        .footer-thank-you {
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <div class="company-name">KELOMPOK USAHA BERSAMA BAHARI</div>
                <div class="company-tagline">Kelompok Usaha Bersama Bahari - Ikan Teri Berkualitas</div>
                <div class="company-details">
                    Jl. Pantai Nelayan No. 123<br>
                    Desa Bahari, Kec. Pesisir<br>
                    Lampung, Indonesia 35000<br>
                    Telp: (0721) 123-4567<br>
                    Email: info@kubbahari.com
                </div>
            </div>
            <div class="invoice-title-section">
                <div class="invoice-title">INVOICE</div>
                <div class="invoice-meta">
                    <strong>No:</strong> {{ $order->order_number }}<br>
                    <strong>Tanggal:</strong> {{ $order->created_at->format('d F Y') }}<br>
                    <strong>Jatuh Tempo:</strong> {{ $order->created_at->addDays(1)->format('d F Y') }}
                </div>
                <span class="status-badge">{{ $order->status_label }}</span>
            </div>
        </div>
        
        <!-- Customer & Shipping Info -->
        <div class="info-section">
            <div class="info-box">
                <div class="info-title">Ditagihkan Kepada</div>
                <div class="info-content">
                    <strong>{{ $order->user->name }}</strong><br>
                    {{ $order->user->email }}<br>
                    @if($order->user->phone)
                        Telp: {{ $order->user->phone }}<br>
                    @endif
                    @if($order->user->address)
                        {{ $order->user->address }}
                    @endif
                </div>
            </div>
            <div class="info-box">
                <div class="info-title">Dikirim Ke</div>
                <div class="info-content">
                    @if($order->shippingAddress)
                        <strong>{{ $order->shippingAddress->recipient_name }}</strong><br>
                        {{ $order->shippingAddress->address }}<br>
                        {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->province }}<br>
                        {{ $order->shippingAddress->postal_code }}<br>
                        Telp: {{ $order->shippingAddress->phone }}
                    @else
                        <em>Alamat tidak tersedia</em>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 45%;">Produk</th>
                    <th style="width: 18%;">Harga</th>
                    <th style="width: 12%;">Qty</th>
                    <th style="width: 20%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="product-name">{{ $item->product_name }}</span></td>
                    @php
                        $qtyLabel = $item->quantity >= 1000 ? (rtrim(rtrim(number_format($item->quantity / 1000, 2, ',', '.'), '0'), ',') . ' kg') : (number_format($item->quantity, 0, ',', '.') . ' gram');
                        $pricePerKg = (float) $item->price * 1000;
                    @endphp
                    <td>Rp {{ number_format($pricePerKg, 0, ',', '.') }}/kg</td>
                    <td>{{ $qtyLabel }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Summary Section -->
        <div class="summary-section">
            <div class="summary-notes">
                @if($order->notes)
                <div class="info-box-styled info-box-warning">
                    <div class="title">📝 Catatan Pesanan</div>
                    <div class="content">{{ $order->notes }}</div>
                </div>
                @endif
                
                @if($order->tracking_number)
                <div class="info-box-styled info-box-info">
                    <div class="title">🚚 Nomor Resi Pengiriman</div>
                    <div class="content">{{ $order->tracking_number }}</div>
                </div>
                @endif
                
                @if($order->isPaid())
                <div class="info-box-styled info-box-success">
                    <div class="title">✓ Informasi Pembayaran</div>
                    <div class="content">
                        <strong>Status:</strong> LUNAS<br>
                        @if($order->payment_method)
                        <strong>Metode:</strong> {{ strtoupper($order->payment_method) }}<br>
                        @endif
                        @if($order->paid_at)
                        <strong>Tanggal:</strong> {{ $order->paid_at->format('d F Y, H:i') }} WIB
                        @endif
                    </div>
                </div>
                @endif
            </div>
            
            <div class="summary-totals">
                <table class="totals-table">
                    <tr>
                        <td>Subtotal</td>
                        <td>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Ongkos Kirim</td>
                        <td>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                    </tr>
                    @if($order->discount > 0)
                    <tr>
                        <td>Diskon</td>
                        <td>- Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td>TOTAL</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="invoice-footer">
            <div class="footer-text">
                Invoice ini sah dan diproses secara elektronik oleh sistem Kelompok Usaha Bersama Bahari.
            </div>
            <div class="footer-text">
                Jika ada pertanyaan, silakan hubungi kami di info@kubbahari.com atau (0721) 123-4567
            </div>
            <div class="footer-thank-you">
                Terima kasih atas kepercayaan Anda! 🙏
            </div>
        </div>
    </div>
</body>
</html>
