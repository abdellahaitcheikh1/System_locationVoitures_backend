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
        Schema::create('sous_locations', function (Blueprint $table) {
            $table->id();
            $table->String("Nom_voiture");
            $table->String("Immatriculation");
            $table->String("Date_début");
            $table->String("Date_fin");
            $table->String("Prix_total");
            $table->String("Statut");
            


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sous-_locations');
    }
};
