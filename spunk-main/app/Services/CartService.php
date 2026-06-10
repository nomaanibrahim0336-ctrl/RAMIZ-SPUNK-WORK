<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart';

    public function items(): Collection
    {
        return collect(session(self::SESSION_KEY, []));
    }

    public function count(): int
    {
        return $this->items()->sum('quantity');
    }

    public function subtotal(): float
    {
        return $this->items()->sum(fn (array $item) => $item['price'] * $item['quantity']);
    }

    public function add(Product $product, int $quantity, ?string $size = null, ?string $color = null): void
    {
        $cart = $this->items();
        $key = $this->itemKey($product->id, $size, $color);

        if ($cart->has($key)) {
            $item = $cart->get($key);
            $item['quantity'] += $quantity;
            $cart->put($key, $item);
        } else {
            $cart->put($key, [
                'key' => $key,
                'product_id' => $product->id,
                'name' => $product->name,
                'article_code' => $product->article_code,
                'slug' => $product->slug,
                'image' => $product->image,
                'price' => (float) $product->price,
                'quantity' => $quantity,
                'size' => $size,
                'color' => $color,
            ]);
        }

        session([self::SESSION_KEY => $cart->all()]);
    }

    public function update(string $key, int $quantity): void
    {
        $cart = $this->items();

        if (! $cart->has($key)) {
            return;
        }

        if ($quantity <= 0) {
            $cart->forget($key);
        } else {
            $item = $cart->get($key);
            $item['quantity'] = $quantity;
            $cart->put($key, $item);
        }

        session([self::SESSION_KEY => $cart->all()]);
    }

    public function remove(string $key): void
    {
        $cart = $this->items();
        $cart->forget($key);
        session([self::SESSION_KEY => $cart->all()]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    private function itemKey(int $productId, ?string $size, ?string $color): string
    {
        return "{$productId}-{$size}-{$color}";
    }
}
