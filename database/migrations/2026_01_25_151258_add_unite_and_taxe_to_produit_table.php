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
        Schema::table('produit', function (Blueprint $table) {
            $table->unsignedBigInteger('id_unite')->nullable()->after('id_categorie');
            $table->unsignedBigInteger('id_taxe')->nullable()->after('id_unite');
            
            $table->foreign('id_unite')->references('id_unite')->on('unites_mesure')->onDelete('set null');
            $table->foreign('id_taxe')->references('id_taxe')->on('taxes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('produit', function (Blueprint $table) {
            //
        });
    }
};
