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
        Schema::create('bons_commande', function (Blueprint $table) {
            $table->id('id_bc');
            $table->string('reference', 20)->unique();
            $table->unsignedBigInteger('id_fournisseur');
            $table->unsignedBigInteger('id_da')->nullable();
            $table->date('date_commande');
            $table->enum('statut', ['en_attente', 'approuve', 'recu_partiel', 'recu_total', 'annule'])->default('en_attente');
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('total_tva', 15, 2)->default(0);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('id_fournisseur')->references('id_fournisseur')->on('fournisseurs');
            $table->foreign('id_da')->references('id_da')->on('demandes_achat')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bons_commande');
    }
};
