<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create rack_locations table
        Schema::create('rack_locations', function (Blueprint $table) {
            $table->id();
            $table->string('rack_name');
            $table->integer('rack_no');
            $table->timestamps();
        });

        // 2. Insert default racks A, B, C with 1-6 positions
        $racks = ['Rack A', 'Rack B', 'Rack C'];
        $insertData = [];
        foreach ($racks as $rack) {
            for ($no = 1; $no <= 6; $no++) {
                $insertData[] = [
                    'rack_name' => $rack,
                    'rack_no' => $no,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        DB::table('rack_locations')->insert($insertData);

        // 3. Alter status column in orders table to varchar
        if (Schema::connection(null)->getConnection()->getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Pending'");
        }

        // 4. Add rack_location_id foreign key on orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('rack_location_id')->nullable()->constrained('rack_locations')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['rack_location_id']);
            $table->dropColumn('rack_location_id');
        });

        Schema::dropIfExists('rack_locations');
    }
};
