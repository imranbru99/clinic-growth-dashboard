<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0311_record', function (Blueprint $table) {
            $table->id();
            $table->string('chart_no');
            $table->string('clinician_name');
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->string('owner_name');
            $table->string('external_ref');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0311_record');
    }
};
