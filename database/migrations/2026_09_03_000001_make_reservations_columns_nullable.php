<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE reservations MODIFY Adresse VARCHAR(255) NULL');
        DB::statement('ALTER TABLE reservations MODIFY PhotoPermis LONGTEXT NULL');
        DB::statement('ALTER TABLE reservations MODIFY PhotoCin LONGTEXT NULL');
        DB::statement('ALTER TABLE reservations MODIFY Type_Documment VARCHAR(255) NULL');
        DB::statement('ALTER TABLE reservations MODIFY Date_Début VARCHAR(255) NULL');
        DB::statement('ALTER TABLE reservations MODIFY Date_Fin VARCHAR(255) NULL');
        DB::statement('ALTER TABLE reservations MODIFY Contrat LONGTEXT NULL');
        DB::statement('ALTER TABLE reservations MODIFY Cin VARCHAR(255) NULL');
        DB::statement('ALTER TABLE reservations MODIFY NomComplet VARCHAR(255) NULL');
        DB::statement('ALTER TABLE reservations MODIFY Téléphone VARCHAR(255) NULL');
        DB::statement('ALTER TABLE reservations MODIFY Id_Voiture INT NULL');
    }

    public function down(): void
    {
    }
};
