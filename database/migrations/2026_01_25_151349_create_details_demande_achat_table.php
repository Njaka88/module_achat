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
        Schema::create('details_demande_achat', function (Blueprint $table) {
            $table->id('id_details_da');
            $table->unsignedBigInteger('id_da');
            $table->unsignedBigInteger('id_produit');
            $table->integer('quantite');
            $table->timestamps();

            $table->foreign('id_da')->references('id_da')->on('demandes_achat')->onDelete('cascade');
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
        Schema::dropIfExists('details_demande_achat');
    }
};
