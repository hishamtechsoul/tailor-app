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
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->decimal('neck', 8, 2)->nullable();
            $table->decimal('chest', 8, 2)->nullable();
            $table->decimal('waist', 8, 2)->nullable();
            $table->decimal('shoulder', 8, 2)->nullable();
            $table->decimal('sleeve', 8, 2)->nullable();
            $table->decimal('hip', 8, 2)->nullable();
            $table->decimal('length', 8, 2)->nullable();
            $table->decimal('arm_hole', 8, 2)->nullable();
            $table->decimal('bicep', 8, 2)->nullable();
            $table->decimal('elbow_round', 8, 2)->nullable();
            $table->decimal('thigh_circumference', 8, 2)->nullable();
            $table->decimal('knee_round', 8, 2)->nullable();
            $table->decimal('leg_opening', 8, 2)->nullable();
            $table->decimal('inseam', 8, 2)->nullable();
            $table->decimal('bottom_opening', 8, 2)->nullable();
            $table->decimal('bust', 8, 2)->nullable();
            $table->decimal('underbust', 8, 2)->nullable();
            $table->decimal('front_neck', 8, 2)->nullable();
            $table->decimal('back_neck', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('measurements');
    }
};
