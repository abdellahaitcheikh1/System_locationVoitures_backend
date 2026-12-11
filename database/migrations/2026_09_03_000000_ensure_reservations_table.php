<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('réservations') && !Schema::hasTable('reservations')) {
            Schema::rename('réservations', 'reservations');
        }

        if (!Schema::hasTable('reservations')) {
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
    }

    public function down(): void
    {
    }
};
