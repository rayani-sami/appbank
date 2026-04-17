<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('agences', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('adresse');
            $table->string('ville');
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->time('heure_ouverture')->default('08:00:00');
            $table->time('heure_fermeture')->default('16:00:00');
            $table->boolean('est_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('agences'); }
};
