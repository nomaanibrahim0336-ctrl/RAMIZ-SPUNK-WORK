<?php

use App\Models\Customer;
use App\Models\Order;
use App\Support\PakistanPhone;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Order::query()->each(function (Order $order) {
            $order->update([
                'phone' => PakistanPhone::normalize($order->phone) ?? $order->phone,
                'whatsapp' => PakistanPhone::normalize($order->whatsapp) ?? $order->whatsapp,
                'alt_phone' => $order->alt_phone
                    ? (PakistanPhone::normalize($order->alt_phone) ?? $order->alt_phone)
                    : null,
            ]);
        });

        Customer::query()->each(function (Customer $customer) {
            $normalizedPhone = PakistanPhone::normalize($customer->phone);

            if (! $normalizedPhone || $normalizedPhone === $customer->phone) {
                $customer->update([
                    'whatsapp' => PakistanPhone::normalize($customer->whatsapp) ?? $customer->whatsapp,
                    'alt_phone' => $customer->alt_phone
                        ? (PakistanPhone::normalize($customer->alt_phone) ?? $customer->alt_phone)
                        : null,
                ]);

                return;
            }

            $existing = Customer::where('phone', $normalizedPhone)
                ->where('id', '!=', $customer->id)
                ->first();

            if ($existing) {
                Order::where('customer_id', $customer->id)->update(['customer_id' => $existing->id]);
                $customer->delete();

                return;
            }

            $customer->update([
                'phone' => $normalizedPhone,
                'whatsapp' => PakistanPhone::normalize($customer->whatsapp) ?? $customer->whatsapp,
                'alt_phone' => $customer->alt_phone
                    ? (PakistanPhone::normalize($customer->alt_phone) ?? $customer->alt_phone)
                    : null,
            ]);
        });
    }

    public function down(): void
    {
        //
    }
};
