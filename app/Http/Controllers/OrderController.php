<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Страница оформления заказа
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('basket.index')->with('error', 'Корзина пуста');
        }

        $total = array_sum(array_map(fn($item) => $item['cost'] * $item['quantity'], $cart));
        $user  = Auth::user();

        return view('checkout', compact('cart', 'total', 'user'));
    }

    /**
     * Создать заказ и отправить на оплату в ЮКасса
     */
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('basket.index')->with('error', 'Корзина пуста');
        }

        $total = array_sum(array_map(fn($item) => $item['cost'] * $item['quantity'], $cart));

        // Сохраняем заказ в БД
        $orderId = DB::table('orders')->insertGetId([
            'user_id'    => Auth::id(),
            'total'      => $total,
            'status'     => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($cart as $item) {
            DB::table('order_items')->insert([
                'order_id'   => $orderId,
                'product_id' => $item['id'],
                'name'       => $item['name'],
                'price'      => $item['cost'],
                'quantity'   => $item['quantity'],
            ]);
        }

        // Создаём платёж в ЮКасса
        $idempotenceKey = Str::uuid()->toString();
        $shopId         = config('services.yookassa.shop_id');
        $secretKey      = config('services.yookassa.secret_key');

        try {
            $response = Http::withBasicAuth($shopId, $secretKey)
                ->withHeaders(['Idempotence-Key' => $idempotenceKey])
                ->post('https://api.yookassa.ru/v3/payments', [
                    'amount' => [
                        'value'    => number_format($total, 2, '.', ''),
                        'currency' => 'RUB',
                    ],
                    'capture'      => true,
                    'confirmation' => [
                        'type'       => 'redirect',
                        'return_url' => route('payment.success', ['order' => $orderId]),
                    ],
                    'description' => 'Заказ №' . $orderId . ' в F1 STORE',
                    'metadata'    => ['order_id' => $orderId],
                ]);

            if ($response->successful()) {
                $payment = $response->json();

                // Сохраняем payment_id
                DB::table('orders')->where('id', $orderId)->update([
                    'payment_id' => $payment['id'],
                ]);

                // Очищаем корзину и редиректим на оплату
                session()->forget('cart');
                return redirect($payment['confirmation']['confirmation_url']);
            }

            // Если ЮКасса вернула ошибку
            DB::table('orders')->where('id', $orderId)->update(['status' => 'failed']);
            return redirect()->route('checkout')->with('error', 'Ошибка при создании платежа. Попробуйте ещё раз.');

        } catch (\Exception $e) {
            DB::table('orders')->where('id', $orderId)->update(['status' => 'failed']);
            return redirect()->route('checkout')->with('error', 'Сервис оплаты временно недоступен.');
        }
    }

    /**
     * Страница успешной оплаты
     */
    public function success(Request $request)
    {
        $orderId = $request->order;
        $order   = DB::table('orders')->where('id', $orderId)->where('user_id', Auth::id())->first();

        if (!$order) {
            return redirect()->route('catalog');
        }

        // Проверяем статус платежа в ЮКасса
        if ($order->payment_id) {
            $shopId    = config('services.yookassa.shop_id');
            $secretKey = config('services.yookassa.secret_key');

            try {
                $response = Http::withBasicAuth($shopId, $secretKey)
                    ->get('https://api.yookassa.ru/v3/payments/' . $order->payment_id);

                if ($response->successful()) {
                    $payment = $response->json();
                    if ($payment['status'] === 'succeeded') {
                        DB::table('orders')->where('id', $orderId)->update(['status' => 'paid']);
                        $order->status = 'paid';
                    }
                }
            } catch (\Exception $e) {
                // Оставляем статус как есть, webhook обновит позже
            }
        }

        $items = DB::table('order_items')->where('order_id', $orderId)->get();

        return view('order_success', compact('order', 'items'));
    }

    /**
     * Webhook от ЮКасса (обновление статуса)
     */
    public function webhook(Request $request)
    {
        $payload = $request->json()->all();

        if (!isset($payload['event'], $payload['object'])) {
            return response('Bad Request', 400);
        }

        if ($payload['event'] === 'payment.succeeded') {
            $paymentId = $payload['object']['id'];
            $orderId   = $payload['object']['metadata']['order_id'] ?? null;

            if ($orderId) {
                DB::table('orders')->where('id', $orderId)->where('payment_id', $paymentId)->update([
                    'status'     => 'paid',
                    'updated_at' => now(),
                ]);
            }
        }

        if ($payload['event'] === 'payment.canceled') {
            $paymentId = $payload['object']['id'];
            DB::table('orders')->where('payment_id', $paymentId)->update([
                'status'     => 'canceled',
                'updated_at' => now(),
            ]);
        }

        return response('OK', 200);
    }
}
