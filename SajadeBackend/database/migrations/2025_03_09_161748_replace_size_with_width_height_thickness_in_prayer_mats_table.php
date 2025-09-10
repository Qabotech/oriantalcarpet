<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReplaceSizeWithWidthHeightThicknessInPrayerMatsTable extends Migration
{
    public function up()
    {
        Schema::table('prayer_mats', function (Blueprint $table) {
            $table->decimal('width', 8, 2)->nullable(); // Add width
            $table->decimal('height', 8, 2)->nullable(); // Add height
            $table->decimal('thickness', 8, 2)->nullable(); // Add thickness
            $table->text('story')->nullable();
        });
    }

    public function down()
    {
        Schema::table('prayer_mats', function (Blueprint $table) {
            $table->dropColumn(['width', 'height', 'thickness']); // Remove new columns
            $table->dropColumn('story');
        });
    }
}