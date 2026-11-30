<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('submissions', 'placement_channel')) {
                $table->string('placement_channel', 50)->nullable()->after('placement_type');
            }

            if (! Schema::hasColumn('submissions', 'employment_status')) {
                $table->string('employment_status', 60)->nullable()->after('placement_channel');
            }
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {$columns = array_filter([
                Schema::hasColumn('submissions', 'placement_channel') ? 'placement_channel' : null,
                Schema::hasColumn('submissions', 'employment_status') ? 'employment_status' : null,
            ]);

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};