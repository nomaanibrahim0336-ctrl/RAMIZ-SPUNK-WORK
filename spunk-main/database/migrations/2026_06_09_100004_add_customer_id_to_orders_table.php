<?php

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Order::query()->each(function (Order $order) {
            $customer = Customer::updateOrCreate(
                ['phone' => $order->phone],
                [
                    'name' => $order->customer_name,
                    'alt_phone' => $order->alt_phone,
                    'whatsapp' => $order->whatsapp,
                    'house_number' => $order->house_number,
                    'street' => $order->street,
                    'city' => $order->city,
                    'province' => $order->province,
                ],
            );

            $order->update(['customer_id' => $customer->id]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
        });
    }
};
