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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string("Cin")->nullable();
            $table->string("NomComplet")->nullable();
            $table->string("Téléphone")->nullable();
            $table->string("Adresse")->nullable();
            $table->longText("PhotoPermis")->nullable();
            $table->longText("PhotoCin")->nullable();
            $table->string("Status")->default("En attente");
            $table->integer('Id_Voiture')->nullable();
            $table->string("Type_Documment")->nullable();
            $table->string("Date_Début")->nullable();
            $table->string("Date_Fin")->nullable();
            $table->longText("Contrat")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
