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
        Schema::create('unites_mesure', function (Blueprint $table) {
            $table->id('id_unite');
            $table->string('libelle', 50); // ex: Kilogramme, Pièce, Litre
            $table->string('symbole', 10); // ex: kg, pc, L
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('unites_mesure');
    }
};
