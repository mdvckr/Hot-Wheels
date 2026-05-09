<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Set your Merchant Server Key
        Config::$serverKey = config('midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        Config::$isProduction = config('midtrans.is_production');
        // Set sanitization on (default)
        Config::$isSanitized = config('midtrans.is_sanitized');
        // Set 3DS transaction for credit card to true
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function process(Request $request)
    {
        if ($request->has('cart_checkout')) {
            $cart = session()->get('cart', []);
            if (empty($cart)) {
                return response()->json(['error' => 'Cart is empty'], 400);
            }

            $grossAmount = 0;
            $itemDetails = [];
            foreach ($cart as $id => $item) {
                $grossAmount += $item['price'] * $item['quantity'];
                $itemDetails[] = [
                    'id' => $id,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'name' => substr($item['name'], 0, 50),
                ];
            }
            
            // Add shipping
            $shipping = 15000;
            $grossAmount += $shipping;
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => $shipping,
                'quantity' => 1,
                'name' => 'Shipping Cost'
            ];

        } else {
            // Validate single product request
            $request->validate([
                'product_name' => 'required|string',
                'price' => 'required|numeric',
                'quantity' => 'required|integer|min:1',
            ]);

            $price = $request->price;
            $qty = $request->quantity;
            $grossAmount = $price * $qty;

            $itemDetails = [
                [
                    'id' => 'ITEM1',
                    'price' => $price,
                    'quantity' => $qty,
                    'name' => substr($request->product_name, 0, 50),
                ]
            ];
        }

        // Generate a random order ID since we don't have a database orders table yet
        $orderId = 'HW-' . time() . '-' . rand(100, 999);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => 'HotWheels',
                'last_name' => 'Collector',
                'email' => 'collector@example.com',
                'phone' => '08111222333',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
