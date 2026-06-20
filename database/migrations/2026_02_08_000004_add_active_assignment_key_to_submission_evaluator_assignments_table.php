<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('submission_evaluator_assignments', function (Blueprint $table) {
            if (!Schema::hasColumn('submission_evaluator_assignments', 'active_assignment_key')) {
                $table->string('active_assignment_key', 16)->nullable()->after('status');
            }
        });

        DB::table('submission_evaluator_assignments')
            ->whereIn('status', ['assigned', 'accepted'])
            ->update(['active_assignment_key' => 'active']);

        DB::table('submission_evaluator_assignments')
            ->whereIn('status', ['completed', 'cancelled'])
            ->update(['active_assignment_key' => null]);

        Schema::table('submission_evaluator_assignments', function (Blueprint $table) {
            $table->unique(
                ['submission_id', 'active_assignment_key'],
                'submission_active_assignment_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submission_evaluator_assignments', function (Blueprint $table) {
            $table->dropUnique('submission_active_assignment_unique');
            if (Schema::hasColumn('submission_evaluator_assignments', 'active_assignment_key')) {
                $table->dropColumn('active_assignment_key');
            }
        });
    }
};
