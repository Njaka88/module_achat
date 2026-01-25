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
        Schema::create('stock_depots', function (Blueprint $table) {
            $table->id('id_stock_depot');
            $table->unsignedBigInteger('id_produit');
            $table->unsignedBigInteger('id_depot');
            $table->integer('quantite')->default(0);
            $table->timestamps();

            $table->foreign('id_produit')->references('id_produit')->on('produit')->onDelete('cascade');
            $table->foreign('id_depot')->references('id_depot')->on('depots')->onDelete('cascade');
            $table->unique(['id_produit', 'id_depot']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stock_depots');
    }
};
