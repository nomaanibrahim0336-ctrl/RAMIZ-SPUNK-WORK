<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Rules\PakistaniPhone;
use App\Services\CartService;
use App\Support\PakistanPhone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): Response|RedirectResponse
    {
        if ($this->cart->items()->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return Inertia::render('store/Checkout', [
            'items' => $this->cart->items()->values(),
            'subtotal' => $this->cart->subtotal(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->cart->items()->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $request->merge([
            'phone' => PakistanPhone::normalize($request->input('phone')) ?? $request->input('phone'),
            'whatsapp' => PakistanPhone::normalize($request->input('whatsapp')) ?? $request->input('whatsapp'),
            'alt_phone' => $request->filled('alt_phone')
                ? (PakistanPhone::normalize($request->input('alt_phone')) ?? $request->input('alt_phone'))
                : null,
            'email' => $request->filled('email')
                ? strtolower(trim($request->input('email')))
                : null,
        ]);

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'house_number' => 'required|string|max:100',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:20', new PakistaniPhone],
            'alt_phone' => ['nullable', 'string', 'max:20', new PakistaniPhone],
            'whatsapp' => ['required', 'string', 'max:20', new PakistaniPhone],
        ]);

        $subtotal = $this->cart->subtotal();
        $orderNumber = 'SPK-'.strtoupper(Str::random(8));

        $order = DB::transaction(function () use ($validated, $subtotal, $orderNumber) {
            $customer = Customer::updateOrCreate(
                ['phone' => $validated['phone']],
                [
                    'name' => $validated['customer_name'],
                    'email' => $validated['email'] ?? null,
                    'alt_phone' => $validated['alt_phone'],
                    'whatsapp' => $validated['whatsapp'],
                    'house_number' => $validated['house_number'],
                    'street' => $validated['street'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                ],
            );

            $order = Order::create([
                ...$validated,
                'customer_id' => $customer->id,
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'status' => 'pending',
            ]);

            foreach ($this->cart->items() as $item) {
                $articleCode = $item['article_code']
                    ?? Product::find($item['product_id'])?->article_code;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'article_code' => $articleCode,
                    'size' => $item['size'],
                    'color' => $item['color'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('order.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber): Response
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return Inertia::render('store/OrderConfirmation', [
            'order' => $order,
        ]);
    }
}
