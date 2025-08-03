<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('category_purchase', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Purchase::class, 'purchase_id');
            $table->foreignIdFor(App\Models\Category::class, 'category_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_purchase');
    }
};
