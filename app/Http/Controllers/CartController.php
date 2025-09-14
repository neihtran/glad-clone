<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller {
    public function index() {
        $cart = session('cart', []);
        $subtotal = array_sum(array_column($cart,'line_total'));
        return view('cart.index', compact('cart','subtotal'));
    }

    public function add(Request $r) {
        $product = Product::with('variants')->findOrFail($r->product_id);
        $variant = $r->variant_id ? $product->variants->firstWhere('id',$r->variant_id) : null;
        $price = ($product->sale_price ?? $product->price) + ($variant->extra_price ?? 0);

        $key = $product->id.'-'.($variant->id ?? '0');
        $cart = session('cart', []);
        if(isset($cart[$key])) $cart[$key]['qty'] += (int)$r->qty;
        else {
            $cart[$key] = [
                'product_id'=>$product->id,
                'variant_id'=>$variant->id ?? null,
                'name'=>$product->name,
                'variant_name'=>$variant->name ?? null,
                'price'=>$price,
                'qty'=>(int)$r->qty,
                'line_total'=>$price * (int)$r->qty,
            ];
        }
        $cart[$key]['line_total'] = $cart[$key]['price'] * $cart[$key]['qty'];
        session(['cart'=>$cart]);
        return redirect()->route('cart.index')->with('ok','Đã thêm vào giỏ');
    }

    public function update(Request $r) {
        $cart = session('cart', []);
        foreach($r->items ?? [] as $key => $qty){
            if(isset($cart[$key])){
                $cart[$key]['qty'] = max(1,(int)$qty);
                $cart[$key]['line_total'] = $cart[$key]['price'] * $cart[$key]['qty'];
            }
        }
        session(['cart'=>$cart]);
        return back();
    }

    public function remove(Request $r) {
        $cart = session('cart', []);
        unset($cart[$r->key]);
        session(['cart'=>$cart]);
        return back();
    }

    public function checkout(Request $r) {
        $cart = session('cart', []);
        if(empty($cart)) return back()->with('err','Giỏ hàng trống');

        $subtotal = array_sum(array_column($cart,'line_total'));
        $shipping = 0; // miễn phí > 150k có thể xử lý theo rule riêng
        $total = $subtotal + $shipping;

        $order = Order::create([
            'fullname'=>$r->fullname, 'phone'=>$r->phone, 'email'=>$r->email,
            'address'=>$r->address, 'subtotal'=>$subtotal,
            'shipping_fee'=>$shipping, 'total'=>$total, 'status'=>'pending'
        ]);
        foreach($cart as $item){
            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$item['product_id'],
                'product_variant_id'=>$item['variant_id'],
                'name'=>$item['name'],
                'variant_name'=>$item['variant_name'],
                'price'=>$item['price'],
                'qty'=>$item['qty'],
                'line_total'=>$item['line_total'],
            ]);
        }
        session()->forget('cart');
        return redirect('/')->with('ok','Đặt hàng thành công!');
    }
}

