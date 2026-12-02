<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('luach_days', function (Blueprint $table) {
            $table->id();
            $table->string('civil_label');
            $table->date('civil_on')->nullable();
            $table->string('hebrew_date');
            $table->string('parasha');
            $table->string('festival');
            $table->string('candle_note');
            $table->boolean('erev')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('luach_days');
    }
};
