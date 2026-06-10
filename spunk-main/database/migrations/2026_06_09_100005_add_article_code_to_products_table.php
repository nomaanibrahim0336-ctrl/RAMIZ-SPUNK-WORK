<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('article_code')->nullable()->after('slug');
        });

        Product::orderBy('id')->each(function (Product $product) {
            $product->update([
                'article_code' => 'SPK-'.str_pad((string) $product->id, 5, '0', STR_PAD_LEFT),
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('article_code')->unique()->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['article_code']);
            $table->dropColumn('article_code');
        });
    }
};
