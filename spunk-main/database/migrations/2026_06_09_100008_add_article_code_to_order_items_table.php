<?php

use App\Models\OrderItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('article_code')->nullable()->after('product_name');
        });

        OrderItem::query()->with('product')->each(function (OrderItem $item) {
            if ($item->product?->article_code) {
                $item->update(['article_code' => $item->product->article_code]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('article_code');
        });
    }
};
