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
        Schema::table('samples', function (Blueprint $table) {
            $table->string('delivery_method')->default('courier')->after('quantity');
            $table->string('analysis_type')->default('sexage')->after('sample_type');
            $table->string('custom_species_name')->nullable()->after('species_id');
            $table->integer('estimated_price')->nullable()->after('is_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn(['delivery_method', 'analysis_type', 'custom_species_name', 'estimated_price']);
        });
    }
};
