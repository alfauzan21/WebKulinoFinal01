<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = session()->get('cart', []);
        return view('cart.index', compact('cartItems'));
    }

    public function addToCart(Request $request)
    {
        $product = $request->json()->all(); // Expecting product object from Alpine

        $cart = session()->get('cart', []);

        // Check if item exists
        $found = false;
        foreach ($cart as &$item) {
            if ($item['id'] == $product['id']) {
                $item['qty'] += $product['qty'];
                $found = true;
                break;
            }
        }

        if (!$found) {
            $cart[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'description' => $product['description'] ?? '',
                'price' => $product['price_khc'],
                'price_idr' => $product['price_idr'] ?? ($product['price_usd'] * 15000), // Fallback if no IDR
                'image' => $product['image'],
                'qty' => $product['qty'],
                'selected' => true
            ];
        }

        session()->put('cart', $cart);

        return response()->json(['success' => true, 'message' => 'Item added to cart']);
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        // Filter out the item with specific index or id. Since array index in session might shift, rely on ID if possible or pass index.
        // For simplicity with Alpine index, we might need to sync. 
        // Better: receive the updated cart from frontend OR remove by ID.
        // Let's rely on full cart sync or ID removal. 
        // Simplest for now: Remove by ID

        if ($request->id) {
            $cart = array_filter($cart, function ($item) use ($request) {
                return $item['id'] != $request->id;
            });
            session()->put('cart', array_values($cart));
        }

        return response()->json(['success' => true]);
    }

    public function clearCart()
    {
        session()->forget('cart');
        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        // Calculate Totals
        $totalKHC = 0;
        $totalIDR = 0;
        foreach ($cart as $item) {
            if ($item['selected'] ?? true) {
                $totalKHC += $item['price'] * $item['qty'];
                $totalIDR += $item['price_idr'] * $item['qty'];
            }
        }

        // Create Order
        $order = new \App\Models\Order();
        $order->user_id = auth()->id(); // Nullable
        $order->customer_email = $request->email;
        $order->total_khc = $totalKHC;
        $order->total_idr = $totalIDR;
        $order->payment_method = $request->payment_method;
        $order->payment_status = 'pending'; // In real app, pending until callback
        $order->save();

        // Create Order Items
        foreach ($cart as $item) {
            if ($item['selected'] ?? true) {
                $orderItem = new \App\Models\OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item['id'];
                $orderItem->product_name = $item['name'];
                $orderItem->qty = $item['qty'];
                $orderItem->price_khc_at_purchase = $item['price'];
                $orderItem->price_idr_at_purchase = $item['price_idr'];
                $orderItem->save();
            }
        }

        // Clear Cart
        session()->forget('cart');

        return redirect()->route('cart.success')->with('order_id', $order->id);
    }

    public function success()
    {
        return view('cart.success');
    }
}
