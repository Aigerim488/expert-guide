<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewBuildingToPropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
{
    Schema::table('properties', function (Blueprint $table) {
        $table->boolean('new_building')->default(false);
    });
}

public function down()
{
    Schema::table('properties', function (Blueprint $table) {
        $table->dropColumn('new_building');
    });
}

}
