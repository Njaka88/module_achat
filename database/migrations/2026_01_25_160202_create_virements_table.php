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
        Schema::create('virements', function (Blueprint $table) {
            $table->id('id_virement');
            $table->string('reference')->unique();
            $table->unsignedBigInteger('id_depot_depart');
            $table->unsignedBigInteger('id_depot_arrivee');
            $table->timestamp('date_virement');
            $table->enum('statut', ['en_attente', 'complete', 'annule'])->default('en_attente');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('id_depot_depart')->references('id_depot')->on('depots');
            $table->foreign('id_depot_arrivee')->references('id_depot')->on('depots');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('virements');
    }
};
