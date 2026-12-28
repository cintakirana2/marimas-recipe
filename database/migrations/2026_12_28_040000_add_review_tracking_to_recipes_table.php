
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            if (!Schema::hasColumn('recipes', 'review_status')) {
                $table->string('review_status', 30)
                    ->default('approved')
                    ->after('is_published');
            }

            if (!Schema::hasColumn('recipes', 'last_edited_at')) {
                $table->timestamp('last_edited_at')
                    ->nullable()
                    ->after('review_status');
            }
        });

        // Resep yang sudah terbit dianggap disetujui
        DB::table('recipes')
            ->where('is_published', true)
            ->update(['review_status' => 'approved']);

        // Resep yang belum terbit menunggu review
        DB::table('recipes')
            ->where('is_published', false)
            ->update(['review_status' => 'pending_review']);
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('recipes', 'last_edited_at')) {
                $columns[] = 'last_edited_at';
            }

            if (Schema::hasColumn('recipes', 'review_status')) {
                $columns[] = 'review_status';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
