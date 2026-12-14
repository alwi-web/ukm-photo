<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Kode dari Admin UKM untuk anggota aktif yang membuat akun sendiri di /daftar. Kosong = ditutup. */
    public function up(): void
    {
        Schema::table('organization_profiles', function (Blueprint $table) {
            $table->string('member_code', 32)->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('organization_profiles', function (Blueprint $table) {
            $table->dropColumn('member_code');
        });
    }
};
