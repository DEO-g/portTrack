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
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passage_id')->constrained('passages')->onDelete('cascade');
            $table->enum('type_alerte', ['sejour_depasse', 'balise_inactive', 'deviation_trajet', 'immobilite_prolongee']);
            $table->string('message', 500);
            $table->enum('statut', ['non_lue', 'lue'])->default('non_lue');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
