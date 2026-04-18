<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contrats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apprenti_id')
                  ->constrained('apprentis')
                  ->onDelete('cascade');
            $table->string('type_contrat');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('cv')->nullable();
            $table->enum('statut', ['actif', 'terminé'])->default('actif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};