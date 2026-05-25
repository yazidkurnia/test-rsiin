<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            $table->string('diagnosis_awal', 500)->nullable()->after('pemeriksaan_fisik');
            $table->text('tindakan')->nullable()->after('diagnosis_awal');
        });
    }

    public function down(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            $table->dropColumn(['diagnosis_awal', 'tindakan']);
        });
    }
};
