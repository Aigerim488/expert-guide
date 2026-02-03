<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRealtorIdToPropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('properties', function (Blueprint $table) {
        $table->unsignedBigInteger('realtor_id')->nullable()->after('deal');
    });
}

public function down()
{
    Schema::table('properties', function (Blueprint $table) {
        $table->dropColumn('realtor_id');
    });
}

}
