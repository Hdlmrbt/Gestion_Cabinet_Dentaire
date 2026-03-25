<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajoute la colonne 'type' avec les valeurs 'patient', 'medecin', 'admin'
            $table->enum('type', ['patient', 'medecin', 'admin'])->default('patient');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Supprime la colonne 'type' si la migration est annulée
            $table->dropColumn('type');
        });
    }
}
