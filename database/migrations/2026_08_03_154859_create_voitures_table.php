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
        Schema::create('voitures', function (Blueprint $table) {
            $table->id();
            $table->String("Nom_Voiture");
            $table->String("Annee");
            $table->String("Couleur");
            $table->String("Immatriculation");
            $table->longText("Image")->nullable();
            $table->String("Marque");
            $table->String("carburant");
            $table->integer("Kilometrage")->default(0);
            $table->String("Statut")->default("Disponible");
            $table->decimal("Prix_Jour");
            $table->decimal("Prix_Semain");
            $table->decimal("Prix_Mois");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voitures');
    }
};
