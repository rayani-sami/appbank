<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories_offres', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('icone')->nullable();
            $table->timestamps();
        });

        Schema::create('offres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('categorie_id')->nullable()->constrained('categories_offres')->onDelete('set null');
            $table->string('titre');
            $table->text('description');
            $table->string('image')->nullable();
            $table->decimal('taux_interet', 5, 2)->nullable();
            $table->integer('duree_mois')->nullable();
            $table->decimal('montant_min', 15, 3)->nullable();
            $table->decimal('montant_max', 15, 3)->nullable();
            $table->boolean('est_active')->default(true);
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->timestamps();
        });

        Schema::create('avis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('offre_id')->nullable()->constrained('offres')->onDelete('set null');
            $table->integer('note')->default(5);
            $table->text('commentaire');
            $table->boolean('est_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('messages_chatbot', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->text('message_user');
            $table->text('reponse_bot');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('messages_chatbot');
        Schema::dropIfExists('avis');
        Schema::dropIfExists('offres');
        Schema::dropIfExists('categories_offres');
    }
};
