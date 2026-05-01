<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Qui a créé la dépense

            $table->string('label'); // Nom de l'item
            $table->decimal('amount', 10, 2); // Somme (ex: 1250.50)
            $table->string('category'); // flight, accommodation, activity

            // Champs dynamiques pour tes vues
            $table->string('location')->nullable();       // Ville ou adresse
            $table->string('origin')->nullable();         // Pour les vols (ex: Lyon)
            $table->string('destination_city')->nullable(); // Pour les vols (ex: Paris)
            $table->dateTime('start_time')->nullable();   // Départ / Check-in
            $table->dateTime('end_time')->nullable();     // Arrivée / Check-out
            $table->string('transport_number')->nullable(); // Numéro de vol (ex: AF123)
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
