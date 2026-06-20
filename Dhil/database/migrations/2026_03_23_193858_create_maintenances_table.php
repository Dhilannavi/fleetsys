<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('armada_id')
                  ->constrained('armadas')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->foreignId('maintenance_type_id')
                  ->constrained('maintenance_types')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->decimal('odometer', 12, 2)->default(0.00);
            $table->decimal('biaya_maintenance', 12, 2)->default(0.00);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};