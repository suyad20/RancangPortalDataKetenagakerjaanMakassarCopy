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
    Schema::create('vacancy_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('submission_id')->constrained('submissions')->cascadeOnDelete();
    $table->string('position_title');
    $table->unsignedInteger('vacancy_count')->default(1);
    $table->unsignedInteger('male_count')->default(0);
    $table->unsignedInteger('female_count')->default(0);
    $table->string('education_level', 50)->default('SMA/SMK');
    $table->boolean('disability_inclusive')->default(false);
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancy_items');
    }
};
