
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {

            if (!Schema::hasColumn('recipes', 'review_status')) {
                $table->string('review_status')
                    ->default('pending_review');
            }

            if (!Schema::hasColumn('recipes', 'last_edited_at')) {
                $table->timestamp('last_edited_at')
                    ->nullable();
            }

        });

        // Resep yang sudah terbit tetap berstatus disetujui
        if (Schema::hasColumn('recipes', 'is_published')) {
            DB::table('recipes')
                ->where('is_published', true)
                ->update(['review_status' => 'approved']);
        }
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {

            if (Schema::hasColumn('recipes', 'review_status')) {
                $table->dropColumn('review_status');
            }

            if (Schema::hasColumn('recipes', 'last_edited_at')) {
                $table->dropColumn('last_edited_at');
            }

        });
    }
};
