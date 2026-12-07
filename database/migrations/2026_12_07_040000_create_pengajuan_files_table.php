<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name', 255);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
            $table->index(['pengajuan_id', 'created_at']);
        });

        DB::table('pengajuan')
            ->whereNotNull('file_pendukung')
            ->where('file_pendukung', '<>', '')
            ->orderBy('id')
            ->each(function (object $pengajuan): void {
                $path = $pengajuan->file_pendukung;
                $name = basename(str_replace('\\', '/', $path));

                DB::table('pengajuan_files')->insert([
                    'pengajuan_id' => $pengajuan->id,
                    'path' => $path,
                    'original_name' => $name !== '' ? $name : 'Berkas pendukung',
                    'created_at' => $pengajuan->created_at,
                    'updated_at' => $pengajuan->updated_at,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_files');
    }
};
