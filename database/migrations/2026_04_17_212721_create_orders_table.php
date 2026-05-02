<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('service_type', ['reparacion', 'hechura']);
            $table->boolean('is_urgent')->default(false);
            $table->json('items'); 
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('advance', 10, 2)->default(0);
            $table->date('delivery_date')->nullable();
            $table->enum('status', ['en_proceso','terminado','entregado','cancelado'])->default('en_proceso');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};