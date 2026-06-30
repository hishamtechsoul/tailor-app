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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->string('dress_type');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2);
            $table->date('delivery_date');
            $table->enum('status', [
                'Pending',
                'Cutting',
                'Stitching',
                'Finishing',
                'Ready',
                'Delivered',
                'Cancelled'
            ])->default('Pending');
            $table->foreignId('tailor_id')->nullable()->constrained('tailors')->onDelete('cascade');
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('cascade');
            $table->text('measurement')->nullable();
            $table->string('design_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
