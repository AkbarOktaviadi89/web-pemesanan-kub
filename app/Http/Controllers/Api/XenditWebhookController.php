<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class XenditWebhookController extends Controller
{
    public function handleCallback(Request $request)
    {
        try {
            // Log incoming request
            Log::info('Xendit Callback Received', $request->all());

            // Verify callback token
            $callbackToken = $request->header('X-CALLBACK-TOKEN');
            $expectedToken = config('services.xendit.callback_token');

            if ($expectedToken && $callbackToken !== $expectedToken) {
                Log::warning('Invalid Xendit callback token');

                return response()->json(['error' => 'Invalid token'], 401);
            }

            $data = $request->all();

            // Get identifiers
            $externalId = $data['external_id'] ?? null;
            $xenditId = $data['id'] ?? null;

            if (! $externalId && ! $xenditId) {
                Log::warning('No external_id or id in callback');

                return response()->json(['error' => 'No identifier'], 400);
            }

            // Find order by order_number OR by xendit_invoice_id
            $order = Order::where('order_number', $externalId)
                ->orWhere('xendit_invoice_id', $xenditId)
                ->first();

            if (! $order) {
                Log::warning('Order not found', [
                    'external_id' => $externalId,
                    'xendit_id' => $xenditId,
                ]);

                return response()->json(['error' => 'Order not found'], 404);
            }

            // Log payment
            PaymentLog::create([
                'order_id' => $order->id,
                'xendit_id' => $xenditId,
                'event' => 'invoice.paid', // ← TAMBAHKAN INI
                'status' => $data['status'] ?? 'UNKNOWN',
                'payload' => json_encode($data),
            ]);
            // Update order status based on payment status
            $status = $data['status'] ?? '';

            if ($status === 'PAID' || $status === 'SETTLED') {
                $paymentMethod = $data['payment_method'] ?? $data['payment_channel'] ?? null;
                $order->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'payment_method' => $paymentMethod,
                ]);
                Log::info('Order marked as paid: '.$order->order_number);
            } elseif ($status === 'EXPIRED') {
                $order->update([
                    'status' => 'expired',
                ]);
                Log::info('Order marked as expired: '.$order->order_number);
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Xendit callback error: '.$e->getMessage());

            return response()->json(['error' => 'Failed to process callback', 'message' => $e->getMessage()], 500);
        }
    }
}
