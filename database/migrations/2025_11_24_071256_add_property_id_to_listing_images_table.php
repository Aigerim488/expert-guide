<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPropertyIdToListingImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::table('listing_images', function (Blueprint $table) {
        $table->unsignedBigInteger('property_id')->nullable()->after('id');
        $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('listing_images', function (Blueprint $table) {
        $table->dropForeign(['property_id']);
        $table->dropColumn('property_id');
    });
}
}