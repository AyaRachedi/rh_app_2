<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suivis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apprenti_id')
                  ->constrained('apprentis')
                  ->onDelete('cascade');
            $table->integer('mois');
            $table->integer('annee');
            $table->integer('jour');
            $table->enum('presence', [
                'present',
                'absent',
                'justifie',
                'retard'
            ])->default('present');
            $table->time('heure_arrivee')->nullable();
            $table->time('heure_depart')->nullable();
            $table->string('observation')->nullable();
            $table->timestamps();

            // Un seul enregistrement par jour par apprenti
            $table->unique(['apprenti_id', 'mois', 'annee', 'jour']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivis');
    }
};