<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $carts->sum(fn($c) => $c->product ? $c->product->harga * $c->qty : 0);
        return view('user.cart', compact('carts', 'total'));
    }

    public function add(Request $request)
    {
        $product_id = $request->product_id;
        $qty = max(1, (int) $request->input('quantity', 1));

        $product = Product::find($product_id);
        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan!');
        }

        if ($product->stok < 1) {
            return redirect()->back()->with('error', 'Stok produk habis!');
        }

        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $product_id)
                    ->first();

        if ($cart) {
            $cart->increment('qty', $qty);
        } else {
            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $product_id,
                'qty'        => $qty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambah ke keranjang!');
    }

    public function remove($id)
    {
        Cart::findOrFail($id)->delete();
        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang!');
    }

    public function updateQty(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);
        if ($request->qty < 1) {
            $cart->delete();
        } else {
            $cart->update(['qty' => $request->qty]);
        }
        return redirect()->route('cart.index');
    }
}