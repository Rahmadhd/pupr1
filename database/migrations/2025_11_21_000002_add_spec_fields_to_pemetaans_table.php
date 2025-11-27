<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSpecFieldsToPemetaansTable extends Migration
{
    public function up()
    {
        Schema::table('pemetaans', function (Blueprint $table) {
            if (!Schema::hasColumn('pemetaans', 'fungsional')) {
                $table->string('fungsional')->nullable();
            }
            if (!Schema::hasColumn('pemetaans', 'efektif')) {
                $table->string('efektif')->nullable();
            }
            if (!Schema::hasColumn('pemetaans', 'jenis_perkerasan')) {
                $table->string('jenis_perkerasan')->nullable();
            }
            if (!Schema::hasColumn('pemetaans', 'ac_wc')) {
                $table->string('ac_wc')->nullable();
            }
            if (!Schema::hasColumn('pemetaans', 'ac_bc')) {
                $table->string('ac_bc')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('pemetaans', function (Blueprint $table) {
            if (Schema::hasColumn('pemetaans', 'fungsional')) {
                $table->dropColumn('fungsional');
            }
            if (Schema::hasColumn('pemetaans', 'efektif')) {
                $table->dropColumn('efektif');
            }
            if (Schema::hasColumn('pemetaans', 'jenis_perkerasan')) {
                $table->dropColumn('jenis_perkerasan');
            }
            if (Schema::hasColumn('pemetaans', 'ac_wc')) {
                $table->dropColumn('ac_wc');
            }
            if (Schema::hasColumn('pemetaans', 'ac_bc')) {
                $table->dropColumn('ac_bc');
            }
        });
    }
}
