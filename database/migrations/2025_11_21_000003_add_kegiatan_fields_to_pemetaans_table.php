<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKegiatanFieldsToPemetaansTable extends Migration
{
    public function up()
    {
        Schema::table('pemetaans', function (Blueprint $table) {
            if (!Schema::hasColumn('pemetaans', 'paket')) {
                $table->string('paket')->nullable();
            }
            if (!Schema::hasColumn('pemetaans', 'no_kontrak')) {
                $table->string('no_kontrak')->nullable();
            }
            if (!Schema::hasColumn('pemetaans', 'nilai')) {
                $table->decimal('nilai', 15, 2)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('pemetaans', function (Blueprint $table) {
            if (Schema::hasColumn('pemetaans', 'paket')) {
                $table->dropColumn('paket');
            }
            if (Schema::hasColumn('pemetaans', 'no_kontrak')) {
                $table->dropColumn('no_kontrak');
            }
            if (Schema::hasColumn('pemetaans', 'nilai')) {
                $table->dropColumn('nilai');
            }
        });
    }
}
