<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->enum('method', ['efectivo', 'tarjeta', 'transferencia'])->default('efectivo');
            $table->decimal('amount', 10, 2);
            $table->decimal('change', 10, 2)->default(0);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // cajero/mesero que cobró
            $table->timestamp('paid_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
