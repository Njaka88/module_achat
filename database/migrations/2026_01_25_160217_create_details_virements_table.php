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
        Schema::create('details_virements', function (Blueprint $table) {
            $table->id('id_details_virement');
            $table->unsignedBigInteger('id_virement');
            $table->unsignedBigInteger('id_produit');
            $table->decimal('quantite', 15, 2);
            $table->timestamps();

            $table->foreign('id_virement')->references('id_virement')->on('virements')->onDelete('cascade');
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
        Schema::dropIfExists('details_virements');
    }
};
