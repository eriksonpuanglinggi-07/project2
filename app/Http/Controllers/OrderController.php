<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        $total = $carts->sum(fn($c) => $c->product ? $c->product->harga * $c->qty : 0);
        return view('user.checkout', compact('carts', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate(['alamat' => 'required']);

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $total = $carts->sum(fn($c) => $c->product ? $c->product->harga * $c->qty : 0);

        $order = Order::create([
            'user_id'     => Auth::id(),
            'total_harga' => $total,
            'status'      => 'pending',
            'alamat'      => $request->alamat,
        ]);

        foreach ($carts as $cart) {
            if (!$cart->product) continue;
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cart->product_id,
                'qty'        => $cart->qty,
                'harga'      => $cart->product->harga,
            ]);
            $cart->product->decrement('stok', $cart->qty);
        }

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('order.riwayat')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function riwayat()
    {
        $orders = Order::with('items.product')
                       ->where('user_id', Auth::id())
                       ->orderBy('created_at', 'desc')
                       ->get();
        return view('user.riwayat', compact('orders'));
    }

    public function adminIndex()
    {
        $orders = Order::with('items.product')
                       ->orderBy('created_at', 'desc')
                       ->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return redirect()->route('admin.orders')->with('success', 'Status diupdate!');
    }
}