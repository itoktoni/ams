<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            if (! Schema::hasColumn('aset', 'aset_nilai_buku')) {
                $table->decimal('aset_nilai_buku', 15, 2)->nullable()->after('aset_nilai_sisa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            $table->dropColumn('aset_nilai_buku');
        });
    }
};
