<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLebarPerkerasanToPemetaansTable extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('pemetaans', 'lebar_perkerasan')) {
            Schema::table('pemetaans', function (Blueprint $table) {
                $table->decimal('lebar_perkerasan', 10, 2)->nullable()->after('lebar_jalan');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('pemetaans', 'lebar_perkerasan')) {
            Schema::table('pemetaans', function (Blueprint $table) {
                $table->dropColumn('lebar_perkerasan');
            });
        }
    }
}
