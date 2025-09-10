<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStoryAndSizeToPrayerMatsTable extends Migration
{
    public function up()
    {
        Schema::table('prayer_mats', function (Blueprint $table) {
            $table->text('story')->nullable();
        });
    }

    public function down()
    {
        Schema::table('prayer_mats', function (Blueprint $table) {
            $table->dropColumn('story');
        });
    }
}