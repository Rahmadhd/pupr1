<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuantityToPemetaansTable extends Migration
{
    public function up()
    {
        Schema::table('pemetaans', function (Blueprint $table) {
            if (!Schema::hasColumn('pemetaans', 'quantity')) {
                $table->integer('quantity')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('pemetaans', function (Blueprint $table) {
            if (Schema::hasColumn('pemetaans', 'quantity')) {
                $table->dropColumn('quantity');
            }
        });
    }
}
