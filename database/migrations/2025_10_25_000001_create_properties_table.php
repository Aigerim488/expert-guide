<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertiesTable extends Migration
{
    public function up()
{
    Schema::create('properties', function (Blueprint $table) {
        $table->id();
        $table->string('title');           // Название объекта
        $table->string('type');            // Тип: квартира, дом, участок
        $table->string('deal');            // Сделка: продажа / аренда
        $table->string('city');            
        $table->string('address');
        $table->decimal('price', 12, 2);  // Цена
        $table->integer('rooms')->nullable();
        $table->integer('floor')->nullable();
        $table->integer('total_floors')->nullable();
        $table->integer('area')->nullable();        // Общая площадь
        $table->integer('living_area')->nullable(); // Жилая площадь
        $table->integer('kitchen_area')->nullable();
        $table->boolean('published')->default(true);
        $table->text('description')->nullable();
        $table->string('main_image')->nullable();
        $table->timestamps();
    });
}


    public function down()
    {
        Schema::dropIfExists('properties');
    }
}
