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
        Schema::table('sous_locations', function (Blueprint $table) {
            $table->string('client_name')->nullable()->after('Statut');
            $table->string('client_phone')->nullable()->after('client_name');
            $table->string('sub_agency_id')->nullable()->after('client_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sous_locations', function (Blueprint $table) {
            $table->dropColumn(['client_name', 'client_phone', 'sub_agency_id']);
        });
    }
};
