<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('mahasiswas', 'bio')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->text('bio')->nullable()->after('status');
            });
        }

        if (! Schema::hasColumn('mahasiswas', 'motivasi')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->text('motivasi')->nullable()->after('bio');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('mahasiswas', 'motivasi')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->dropColumn('motivasi');
            });
        }
    }
};
