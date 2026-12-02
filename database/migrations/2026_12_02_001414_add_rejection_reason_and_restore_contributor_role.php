<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add rejection_reason & reviewer metadata to contributor_requests,
     * and safely migrate existing approved contributors (role = 'user' with can_submit_recipes = true)
     * to the genuine independent 'contributor' role without affecting Admin, Helper, or ordinary Users.
     */
    public function up(): void
    {
        if (Schema::hasTable('contributor_requests')) {
            Schema::table('contributor_requests', function (Blueprint $table) {
                if (! Schema::hasColumn('contributor_requests', 'rejection_reason')) {
                    $table->text('rejection_reason')->nullable()->after('status');
                }
                if (! Schema::hasColumn('contributor_requests', 'reviewed_by')) {
                    $table->foreignId('reviewed_by')
                        ->nullable()
                        ->after('rejection_reason')
                        ->constrained('users')
                        ->nullOnDelete();
                }
                if (! Schema::hasColumn('contributor_requests', 'reviewed_at')) {
                    $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
                }
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'can_submit_recipes')) {
            DB::table('users')
                ->where('role', 'user')
                ->where('can_submit_recipes', true)
                ->update(['role' => 'contributor']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('contributor_requests')) {
            Schema::table('contributor_requests', function (Blueprint $table) {
                if (Schema::hasColumn('contributor_requests', 'reviewed_by')) {
                    $table->dropConstrainedForeignId('reviewed_by');
                }
                if (Schema::hasColumn('contributor_requests', 'reviewed_at')) {
                    $table->dropColumn('reviewed_at');
                }
                if (Schema::hasColumn('contributor_requests', 'rejection_reason')) {
                    $table->dropColumn('rejection_reason');
                }
            });
        }
    }
};
