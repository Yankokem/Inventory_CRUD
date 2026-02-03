<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id('itemID');
            $table->string('itemName');
            $table->integer('stockQty')->default(0);
            $table->date('lastBuyDate')->nullable();
            $table->decimal('unitPrice', 10, 2)->nullable();
            $table->string('category', 100)->nullable();
            $table->string('brand', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('barNumber', 50)->unique()->nullable();
            $table->string('shelfNumber', 50)->nullable();
            $table->string('boxLevel', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
