<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->integer('rooms')->nullable();
            $table->integer('floor')->nullable();
            $table->integer('total_floors')->nullable();
            $table->integer('area')->nullable();
            $table->integer('living_area')->nullable();
            $table->integer('kitchen_area')->nullable();
            $table->boolean('published')->default(false);
            $table->text('description')->nullable();
            $table->string('main_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'rooms', 'floor', 'total_floors',
                'area', 'living_area', 'kitchen_area',
                'published', 'description', 'main_image'
            ]);
        });
    }
};
