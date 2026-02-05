<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'user_game_id' => 'required|string',
            'user_zone' => 'nullable|string',
            'item_name' => 'required|string',
            'amount' => 'required|integer',
            'price' => 'required|numeric',
            'payment_method' => 'required|string',
            'payment_category' => 'required|string',
            'customer_email' => 'nullable|email',
        ]);

        $game = Game::findOrFail($validated['game_id']);

        // Create order
        $order = new Order();
        $order->order_number = $order->generateOrderNumber();
        $order->game_id = $validated['game_id'];
        $order->user_game_id = $validated['user_game_id'];
        $order->server = $validated['user_zone'] ?? null;
        $order->item_name = $validated['item_name'];
        $order->amount = $validated['amount'];
        $order->price = $validated['price'];
        $order->payment_method = $validated['payment_method'];
        $order->payment_category = $validated['payment_category'];
        $order->customer_email = $validated['customer_email'] ?? null;
        $order->status = 'pending';
        
        // Set expiration (1 hour from now)
        $order->expires_at = now()->addHour();
        
        // Generate QR code URL for QRIS payments
        if ($validated['payment_category'] === 'qris') {
            $order->qr_code_url = $this->generateQRCode($order->order_number, $order->price);
        }

        $order->save();

        return redirect()->route('payment.checkout', ['order' => $order->order_number]);
    }

    public function checkout($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('game.category')
            ->firstOrFail();

        // Redirect to success if already completed
        if ($order->status === 'completed') {
            return redirect()->route('payment.success', ['order' => $orderNumber]);
        }

        // Check if order is expired
        if ($order->isExpired()) {
            $order->status = 'expired';
            $order->save();
        }

        return view('payment.checkout', compact('order'));
    }

    public function checkStatus($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        
        if ($order->isExpired() && $order->status === 'pending') {
            $order->status = 'expired';
            $order->save();
        }

        return response()->json([
            'status' => $order->status,
            'time_remaining' => $order->getTimeRemaining(),
            'is_expired' => $order->isExpired(),
        ]);
    }

    /**
     * Generate QR Code URL (placeholder - in production use real QR payment gateway)
     */
    private function generateQRCode($orderNumber, $amount)
    {
        // In production, integrate with payment gateway like Midtrans, Xendit, etc.
        // For now, generate a QR code image URL using placeholder
        $data = "Order: {$orderNumber}, Amount: Rp {$amount}";
        return "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($data);
    }

    /**
     * Display payment success page
     */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('game.category')
            ->firstOrFail();

        // Only show success page for completed orders
        if ($order->status !== 'completed') {
            return redirect()->route('payment.checkout', ['order' => $orderNumber]);
        }

        return view('payment.success', compact('order'));
    }

    /**
     * Simulate payment confirmation (for demo purposes)
     */
    public function confirmPayment($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        
        if ($order->status === 'pending') {
            $order->status = 'completed';
            $order->save();
        }

        return redirect()->route('payment.success', ['order' => $orderNumber]);
    }
}
