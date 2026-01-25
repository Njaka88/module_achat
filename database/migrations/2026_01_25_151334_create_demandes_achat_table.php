<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('demandes_achat', function (Blueprint $table) {
            $table->id('id_da');
            $table->string('reference', 20)->unique();
            $table->unsignedBigInteger('id_demandeur');
            $table->date('date_demande');
            $table->enum('statut', ['brouillon', 'en_attente', 'approuve', 'rejete', 'transforme'])->default('brouillon');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('id_demandeur')->references('id_users')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('demandes_achat');
    }
};
