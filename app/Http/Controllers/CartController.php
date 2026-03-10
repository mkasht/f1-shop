<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Показать корзину
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_map(fn($item) => $item['cost'] * $item['quantity'], $cart));

        return view('basket', compact('cart', 'total'));
    }

    /**
     * Добавить товар в корзину
     */
    public function add(Request $request, $id)
    {
        $product = DB::table('catalog')->where('id_products', $id)->first();

        if (!$product) {
            return back()->with('error', 'Товар не найден');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id'       => $product->id_products,
                'name'     => $product->name,
                'cost'     => $product->cost,
                'image'    => $product->image,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', '«' . $product->name . '» добавлен в корзину');
    }

    /**
     * Изменить количество
     */
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $qty = (int) $request->quantity;
            if ($qty > 0) {
                $cart[$id]['quantity'] = $qty;
            } else {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('basket.index');
    }

    /**
     * Удалить из корзины
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->route('basket.index')->with('success', 'Товар удалён из корзины');
    }

    /**
     * Очистить корзину
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('basket.index');
    }
}
