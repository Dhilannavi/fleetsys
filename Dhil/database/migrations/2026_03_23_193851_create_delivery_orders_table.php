<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('contract_id')
                  ->nullable()
                  ->constrained('contracts')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->foreignId('client_id')
                  ->constrained('clients')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->foreignId('driver_id')
                  ->constrained('drivers')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->foreignId('armada_id')
                  ->constrained('armadas')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->string('loading_area', 150);
            $table->string('tujuan', 150);
            $table->decimal('jarak', 10, 2)->default(0.00);
            $table->decimal('beban_muatan', 12, 2)->default(0.00);
            $table->decimal('jumlah_muatan', 12, 2)->default(0.00);
            $table->decimal('uang_jalan', 12, 2)->default(0.00);
            $table->decimal('income', 12, 2)->default(0.00);
            $table->string('status', 50);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_orders');
    }
};