<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activites', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('type')->nullable();
            $table->date('date_activite');
            $table->string('lieu')->nullable();
            $table->text('description')->nullable();
            $table->integer('budget')->nullable();
            $table->string('statut')->default('Planifiee');
            $table->foreignId('association_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activites');
    }
};