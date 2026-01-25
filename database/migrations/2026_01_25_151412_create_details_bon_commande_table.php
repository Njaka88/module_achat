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
        Schema::create('details_bon_commande', function (Blueprint $table) {
            $table->id('id_details_bc');
            $table->unsignedBigInteger('id_bc');
            $table->unsignedBigInteger('id_produit');
            $table->integer('quantite_commandee');
            $table->integer('quantite_recue')->default(0);
            $table->decimal('prix_unitaire_ht', 15, 2);
            $table->decimal('total_ligne_ht', 15, 2);
            $table->timestamps();

            $table->foreign('id_bc')->references('id_bc')->on('bons_commande')->onDelete('cascade');
            $table->foreign('id_produit')->references('id_produit')->on('produit');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('details_bon_commande');
    }
};
