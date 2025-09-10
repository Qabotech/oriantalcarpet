<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('prayer_mats', function (Blueprint $table) {
            $table->id();
            $table->string('logo');
            $table->string('name');
            $table->text('description');
            $table->json('stars');
            $table->decimal('price', 8, 2);
            $table->string('colors')->nullable();
            $table->json('images')->nullable();
            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('prayer_mats');
    }
};
