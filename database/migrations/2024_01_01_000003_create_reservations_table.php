<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('agent_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('agence_id')->constrained('agences')->onDelete('cascade');
            $table->date('date_rdv');
            $table->time('heure_rdv');
            $table->string('motif');
            $table->text('description')->nullable();
            $table->enum('statut', ['en_attente', 'accepte', 'refuse', 'annule'])->default('en_attente');
            $table->text('note_agent')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('reservations'); }
};
