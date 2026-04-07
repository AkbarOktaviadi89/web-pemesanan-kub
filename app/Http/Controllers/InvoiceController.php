<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Display invoice for an order (HTML view)
     */
    public function show(Order $order)
    {
        if (! $this->canAccessInvoice($order)) {
            abort(403, 'Unauthorized access to invoice');
        }

        if (! $order->isPaid()) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Invoice hanya tersedia untuk pesanan yang sudah dibayar');
        }

        $order->load(['items.product', 'shippingAddress', 'user']);

        return view('customer.invoices.show', compact('order'));
    }

    /**
     * Download invoice as PDF
     */
    public function download(Order $order)
    {
        if (! $this->canAccessInvoice($order)) {
            abort(403, 'Unauthorized access to invoice');
        }

        if (! $order->isPaid()) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Invoice hanya tersedia untuk pesanan yang sudah dibayar');
        }

        $order->load(['items.product', 'shippingAddress', 'user']);

        $pdf = Pdf::loadView('customer.invoices.pdf', compact('order'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Invoice-'.$order->order_number.'.pdf');
    }

    /**
     * Stream invoice PDF (view in browser)
     */
    public function stream(Order $order)
    {
        if (! $this->canAccessInvoice($order)) {
            abort(403, 'Unauthorized access to invoice');
        }

        if (! $order->isPaid()) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Invoice hanya tersedia untuk pesanan yang sudah dibayar');
        }

        $order->load(['items.product', 'shippingAddress', 'user']);

        $pdf = Pdf::loadView('customer.invoices.pdf', compact('order'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Invoice-'.$order->order_number.'.pdf');
    }

    /**
     * Print invoice (opens print dialog)
     */
    public function print(Order $order)
    {
        if (! $this->canAccessInvoice($order)) {
            abort(403, 'Unauthorized access to invoice');
        }

        if (! $order->isPaid()) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Invoice hanya tersedia untuk pesanan yang sudah dibayar');
        }

        $order->load(['items.product', 'shippingAddress', 'user']);

        return view('customer.invoices.print', compact('order'));
    }

    /**
     * Check if current user can access the invoice
     */
    protected function canAccessInvoice(Order $order): bool
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return true;
        }

        return $order->user_id === $user->id;
    }
}
