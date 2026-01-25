<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventairesTables extends Migration
{
    public function up()
    {
        Schema::create('inventaires', function (Blueprint $table) {
            $table->id('id_inventaire');
            $table->string('reference');
            $table->unsignedBigInteger('id_depot');
            $table->date('date_inventaire');
            $table->enum('statut', ['brouillon', 'valide', 'annule'])->default('brouillon');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('id_depot')->references('id_depot')->on('depots')->onDelete('cascade');
        });

        Schema::create('details_inventaire', function (Blueprint $table) {
            $table->id('id_details_inventaire');
            $table->unsignedBigInteger('id_inventaire');
            $table->unsignedBigInteger('id_produit');
            $table->decimal('stock_theorique', 15, 2);
            $table->decimal('stock_reel', 15, 2);
            $table->decimal('ecart', 15, 2);
            $table->timestamps();

            $table->foreign('id_inventaire')->references('id_inventaire')->on('inventaires')->onDelete('cascade');
            $table->foreign('id_produit')->references('id_produit')->on('produit')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('details_inventaire');
        Schema::dropIfExists('inventaires');
    }
}
