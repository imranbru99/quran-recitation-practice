<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tajweed_drills', function (Blueprint $table) {
            $table->id();
            $table->string('surah_name');
            $table->string('rule_name');
            $table->date('drilled_on')->nullable();
            $table->string('teacher_name');
            $table->string('correction');
            $table->boolean('passed')->default(false);
            $table->unsignedInteger('minutes')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tajweed_drills');
    }
};
