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
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'gender')) {
                $table->string('gender')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('customers', 'selected_item')) {
                $table->string('selected_item')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('customers', 'gender')) {
                // Only drop gender if it was added by this migration, or we can just leave it if it is safe.
                // But normally we only drop if it exists.
                $columnsToDrop[] = 'gender';
            }
            if (Schema::hasColumn('customers', 'selected_item')) {
                $columnsToDrop[] = 'selected_item';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
