<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0311_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->unsignedInteger('hours_week')->default(0);
            $table->string('station_name');
            $table->string('badge_code');
            $table->text('crew_note')->nullable();
            $table->string('shift_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0311_crew');
    }
};
