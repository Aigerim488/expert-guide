<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberPropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
{
    Schema::create('member_properties', function (Blueprint $table) {
        $table->id();
        $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
        $table->string('title');
        $table->text('description')->nullable();
        $table->boolean('active')->default(true); // активное/неактивное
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
        Schema::dropIfExists('member_properties');
    }
}
