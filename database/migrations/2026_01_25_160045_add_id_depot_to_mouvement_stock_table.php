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
        Schema::table('mouvement_stock', function (Blueprint $table) {
            $table->unsignedBigInteger('id_depot')->nullable()->after('id_produit');
            $table->foreign('id_depot')->references('id_depot')->on('depots');
            
            // On change aussi le type enum pour inclure 'transfert'
            DB::statement("ALTER TABLE mouvement_stock MODIFY COLUMN type_mouvement_stock ENUM('entree', 'sortie', 'transfert')");
        });
    }

    public function down()
    {
        Schema::table('mouvement_stock', function (Blueprint $table) {
            $table->dropForeign(['id_depot']);
            $table->dropColumn('id_depot');
            DB::statement("ALTER TABLE mouvement_stock MODIFY COLUMN type_mouvement_stock ENUM('entree', 'sortie')");
        });
    }
};
