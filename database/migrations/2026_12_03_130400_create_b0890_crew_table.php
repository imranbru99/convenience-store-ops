<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0890_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->string('station_name');
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->text('crew_note')->nullable();
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0890_crew');
    }
};
