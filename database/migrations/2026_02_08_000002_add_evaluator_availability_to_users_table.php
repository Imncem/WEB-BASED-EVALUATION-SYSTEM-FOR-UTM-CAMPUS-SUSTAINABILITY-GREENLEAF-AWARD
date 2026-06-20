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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_available')) {
                $table->boolean('is_available')->default(true)->after('evaluator_id');
            }

            if (!Schema::hasColumn('users', 'max_assignments')) {
                $table->unsignedInteger('max_assignments')->default(5)->after('is_available');
            }

            if (!Schema::hasColumn('users', 'current_assignments')) {
                $table->unsignedInteger('current_assignments')->default(0)->after('max_assignments');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'current_assignments')) {
                $table->dropColumn('current_assignments');
            }

            if (Schema::hasColumn('users', 'max_assignments')) {
                $table->dropColumn('max_assignments');
            }

            if (Schema::hasColumn('users', 'is_available')) {
                $table->dropColumn('is_available');
            }
        });
    }
};
