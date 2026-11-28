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
    Schema::table('submissions', function (Blueprint $table) {
        $table->string('placement_province', 100)->nullable()->after('placement_education');
        $table->string('placement_regency', 100)->nullable()->after('placement_province');
        $table->string('placement_district', 100)->nullable()->after('placement_regency');
        $table->string('placement_sub_district', 100)->nullable()->after('placement_district');
        $table->string('placement_country', 100)->nullable()->after('placement_sub_district');
    });
}

public function down(): void
{
    Schema::table('submissions', function (Blueprint $table) {
        $table->dropColumn([
            'placement_province',
            'placement_regency',
            'placement_district',
            'placement_sub_district',
            'placement_country',
        ]);
    });
}
};
