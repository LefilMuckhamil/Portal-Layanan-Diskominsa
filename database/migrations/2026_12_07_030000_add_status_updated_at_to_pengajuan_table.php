<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->timestamp('status_updated_at')->nullable()->after('status');
        });

        DB::table('pengajuan')->update([
            'status_updated_at' => DB::raw(
                'COALESCE((
                    SELECT MAX(pengajuan_logs.created_at)
                    FROM pengajuan_logs
                    WHERE pengajuan_logs.pengajuan_id = pengajuan.id
                      AND pengajuan_logs.status = pengajuan.status
                      AND pengajuan_logs.status_lama <> pengajuan_logs.status
                ), pengajuan.created_at)'
            ),
        ]);
    }

    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropColumn('status_updated_at');
        });
    }
};
