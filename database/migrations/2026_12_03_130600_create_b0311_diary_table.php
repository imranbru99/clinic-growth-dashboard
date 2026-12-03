<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0311_diary', function (Blueprint $table) {
            $table->id();
            $table->string('next_step');
            $table->dateTime('happened_at')->nullable();
            $table->date('follow_up_on')->nullable();
            $table->text('entry_body')->nullable();
            $table->string('severity');
            $table->boolean('public_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0311_diary');
    }
};
