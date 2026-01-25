<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('stock_details', function (Blueprint $table) {
            $table->id('id_stock_detail');
            $table->unsignedBigInteger('id_produit');
            $table->unsignedBigInteger('id_depot');
            $table->string('numero_lot')->nullable();
            $table->date('date_peremption')->nullable(); // DLUO
            $table->string('emplacement')->nullable();
            $table->decimal('quantite', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('id_produit')->references('id_produit')->on('produit')->onDelete('cascade');
            $table->foreign('id_depot')->references('id_depot')->on('depots')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_details');
    }
}
