<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class XenditService
{
    protected string $apiKey;

    protected string $baseUrl;

    protected string $callbackToken;

    public function __construct()
    {
        $this->apiKey = config('services.xendit.secret_key');
        $this->baseUrl = config('services.xendit.base_url', 'https://api.xendit.co');
        $this->callbackToken = config('services.xendit.callback_token');
    }

    public function createInvoice(Order $order): array
    {
        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->post("{$this->baseUrl}/v2/invoices", [
                    'external_id' => $order->order_number,
                    'amount' => (int) $order->total,
                    'payer_email' => $order->user->email,
                    'description' => "Pembayaran pesanan #{$order->order_number} - Kelompok Usaha Bersama Bahari",
                    'invoice_duration' => 86400,
                    'customer' => [
                        'given_names' => $order->user->name,
                        'email' => $order->user->email,
                        'mobile_number' => $order->user->phone ?? null,
                    ],
                    'success_redirect_url' => route('checkout.success', $order),
                    'failure_redirect_url' => route('checkout.failed', $order),
                    'currency' => 'IDR',
                    'items' => $order->items->map(function ($item) {
                        return [
                            'name' => $item->product_name,
                            'quantity' => $item->quantity,
                            'price' => (int) $item->price,
                        ];
                    })->toArray(),
                ]);

            if ($response->successful()) {
                $data = $response->json();

                $order->update([
                    'xendit_invoice_id' => $data['id'],
                    'xendit_invoice_url' => $data['invoice_url'],
                ]);

                PaymentLog::create([
                    'order_id' => $order->id,
                    'xendit_id' => $data['id'],
                    'event' => 'invoice_created',
                    'status' => 'PENDING',
                    'payload' => $data,
                ]);

                return [
                    'success' => true,
                    'invoice_url' => $data['invoice_url'],
                    'invoice_id' => $data['id'],
                    'data' => $data,
                ];
            }

            Log::error('Xendit Invoice Creation Failed', [
                'order_id' => $order->id,
                'response' => $response->json(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal membuat invoice pembayaran',
                'error' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('Xendit Service Exception', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function verifyCallbackToken(string $token): bool
    {
        return hash_equals($this->callbackToken, $token);
    }

    public function handleCallback(array $payload): bool
    {
        try {
            $externalId = $payload['external_id'] ?? null;
            $status = $payload['status'] ?? null;

            if (! $externalId || ! $status) {
                return false;
            }

            $order = Order::where('order_number', $externalId)->first();

            if (! $order) {
                return false;
            }

            PaymentLog::create([
                'order_id' => $order->id,
                'xendit_id' => $payload['id'] ?? null,
                'event' => 'callback_received',
                'status' => $status,
                'payload' => $payload,
            ]);

            switch ($status) {
                case 'PAID':
                case 'SETTLED':
                    $paymentMethod = $payload['payment_method'] ?? $payload['payment_channel'] ?? null;
                    $order->markAsPaid($paymentMethod);
                    break;
                case 'EXPIRED':
                    $order->update(['status' => Order::STATUS_EXPIRED]);
                    break;
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Xendit Callback Handler Error', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);

            return false;
        }
    }

    public function getAvailablePaymentMethods(): array
    {
        return [
            'virtual_account' => [
                'BCA' => 'BCA Virtual Account',
                'BNI' => 'BNI Virtual Account',
                'BRI' => 'BRI Virtual Account',
                'MANDIRI' => 'Mandiri Virtual Account',
            ],
            'ewallet' => [
                'OVO' => 'OVO',
                'DANA' => 'Dana',
                'SHOPEEPAY' => 'ShopeePay',
            ],
            'qris' => [
                'QRIS' => 'QRIS (Semua E-Wallet)',
            ],
        ];
    }
}
