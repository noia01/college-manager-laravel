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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->comment('Имя студента');
            $table->string('last_name')->comment('Фамилия студента');
            $table->string('middle_name')->nullable()->comment('Отчество студента');
            $table->string('email')->unique()->comment('Электронная почта');
            $table->date('birth_date')->nullable()->comment('Дата рождения');
            $table->boolean('is_active')->default(true)->comment('Статус');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
