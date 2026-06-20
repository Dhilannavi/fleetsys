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
        Schema::create('dea_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dea_analysis_id');
            $table->unsignedBigInteger('armada_id');
            $table->double('input_total_cost', 15, 2)->default(0);
            $table->double('output1_distance', 15, 2)->default(0);
            $table->double('output2_income', 15, 2)->default(0);
            $table->double('efisiensi', 8, 4)->default(0);
            $table->string('status')->nullable();
            $table->string('peers')->nullable();
            $table->double('slack_input', 15, 2)->default(0);
            $table->double('slack_output1', 15, 2)->default(0);
            $table->double('slack_output2', 15, 2)->default(0);
            $table->double('biaya_ideal', 15, 2)->default(0);
            $table->double('potensi_penghematan', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('dea_analysis_id')->references('id')->on('dea_analyses')->onDelete('cascade');
            $table->foreign('armada_id')->references('id')->on('armadas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dea_results');
    }
};
