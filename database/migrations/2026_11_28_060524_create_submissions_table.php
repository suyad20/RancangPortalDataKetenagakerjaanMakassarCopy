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
   Schema::create('submissions', function (Blueprint $table) {
    $table->id();
    $table->string('reference_code')->unique();
    $table->string('official_id', 30)->index(); // NIB / Identitas Resmi
    $table->string('organization_type', 50); // company, umkm, university, school, disability-organization, other
    $table->string('report_type', 50); // profile, vacancies, placement, foreign-workers, disability, bkk, profile-change
    $table->string('organization_name');
    $table->string('sector')->nullable();
    $table->string('district'); // Kecamatan
    $table->string('sub_district')->nullable(); // Kelurahan
    $table->string('email');
    $table->string('phone', 30);
    $table->text('address');
    $table->string('period_month', 2);
    $table->unsignedSmallInteger('period_year');

    // Rekap Tenaga Kerja
    $table->unsignedInteger('local_workers')->default(0);
    $table->unsignedInteger('foreign_workers')->default(0);
    $table->unsignedInteger('disabled_workers')->default(0);

    // Lowongan & Penempatan
    $table->unsignedInteger('vacancy_count')->default(0);
    $table->text('vacancy_requirements')->nullable();
    $table->string('placement_type', 20)->nullable(); // AKL, AKAD, AKAN, AKSUS
    $table->unsignedInteger('male_placed')->default(0);
    $table->unsignedInteger('female_placed')->default(0);
    $table->unsignedInteger('placement_count')->default(0);
    $table->unsignedInteger('disability_placed')->default(0);
    $table->string('placement_education', 50)->nullable();
    $table->string('placement_location')->nullable();

    // Data BKK / Lulusan
    $table->string('study_program')->nullable();
    $table->unsignedInteger('graduate_count')->default(0);
    $table->unsignedInteger('job_ready_count')->default(0);
    $table->unsignedInteger('employed_graduate_count')->default(0);
    $table->boolean('bkk_partner')->default(false);

    $table->text('notes')->nullable();
    $table->enum('status', ['submitted', 'verified', 'revision'])->default('submitted');
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
