<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->index('tanggal_kunjungan');
            $table->index('status');
            $table->index(['tanggal_kunjungan', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dropIndex(['tanggal_kunjungan']);
            $table->dropIndex(['status']);
            $table->dropIndex(['tanggal_kunjungan', 'status']);
        });
    }
};
