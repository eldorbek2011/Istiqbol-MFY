<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mahalla_chairmen', function (Blueprint $table) {
            $table->string('name_en')->after('name_ru');
            $table->text('description_uz')->after('name_en');
            $table->text('description_ru')->after('description_uz');
            $table->text('description_en')->after('description_ru');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahalla_chairmen', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'description_uz', 'description_ru', 'description_en']);
        });
    }
};