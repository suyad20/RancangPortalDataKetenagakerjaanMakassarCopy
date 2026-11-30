<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('submissions', 'pmi_program')) {
                $table->string('pmi_program', 80)->nullable()->after('placement_country');
            }
            if (! Schema::hasColumn('submissions', 'p3mi_name')) {
                $table->string('p3mi_name')->nullable()->after('pmi_program');
            }
            if (! Schema::hasColumn('submissions', 'pmi_sector_category')) {
                $table->string('pmi_sector_category', 80)->nullable()->after('p3mi_name');
            }
            if (! Schema::hasColumn('submissions', 'bkk_registration_number')) {
                $table->string('bkk_registration_number', 100)->nullable()->after('bkk_partner');
            }
            if (! Schema::hasColumn('submissions', 'bkk_valid_until')) {
                $table->date('bkk_valid_until')->nullable()->after('bkk_registration_number');
            }
            if (! Schema::hasColumn('submissions', 'bkk_monitoring_checklist')) {
                $table->json('bkk_monitoring_checklist')->nullable()->after('bkk_valid_until');
            }
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('submissions', 'pmi_program') ? 'pmi_program' : null,
                Schema::hasColumn('submissions', 'p3mi_name') ? 'p3mi_name' : null,
                Schema::hasColumn('submissions', 'pmi_sector_category') ? 'pmi_sector_category' : null,
                Schema::hasColumn('submissions', 'bkk_registration_number') ? 'bkk_registration_number' : null,
                Schema::hasColumn('submissions', 'bkk_valid_until') ? 'bkk_valid_until' : null,
                Schema::hasColumn('submissions', 'bkk_monitoring_checklist') ? 'bkk_monitoring_checklist' : null,
            ]);

            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};